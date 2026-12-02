(function () {
  'use strict';
  const node = document.getElementById('bc-config');
  const host = document.getElementById('batch-calendar');
  if (!node || !host || !window.BatchCalendar) return;
  const config = JSON.parse(node.textContent);
  const api = window.BatchCalendar;
  const courses = config.courses || [];
  if (!courses.length) return;
  const courseSelect = host.querySelector('[data-bc-course]');
  const dateInput = host.querySelector('[data-bc-date]');
  const modeSelect = host.querySelector('[data-bc-mode]');
  const list = host.querySelector('[data-bc-upcoming]');
  const activeList = host.querySelector('[data-bc-ongoing]');
  const summary = host.querySelector('[data-bc-summary]');
  const prev = host.querySelector('[data-bc-prev]');
  const next = host.querySelector('[data-bc-next]');
  const pageSize = config.full ? 24 : 6;
  let page = 0;
  function element(tag, text, cls) {
    const n = document.createElement(tag);
    if (text !== undefined) n.textContent = text;
    if (cls) n.className = cls;
    return n;
  }
  function localLink(path) {
    const u = new URL(path, window.location.href);
    if (u.origin !== window.location.origin || !['http:', 'https:'].includes(u.protocol)) throw new Error('Batch links must stay on this site.');
    return u;
  }
  function card(batch, course, isActive) {
    const article = element('article', undefined, 'bc-card');
    article.append(element('span', isActive ? 'Ongoing batch' : 'Upcoming batch', 'bc-badge' + (isActive ? ' bc-active' : '')));
    article.append(element('h3', course.name));
    const day = isActive ? new Intl.DateTimeFormat('en-IN', {timeZone: api.PLAN.timezone, day: 'numeric', month: 'short', year: 'numeric'}).format(new Date(batch.startsAt)) : new Intl.DateTimeFormat('en-IN', { timeZone: api.PLAN.timezone, weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(api.stamp(batch.date, batch.start)));
    const time = element('time', (isActive ? 'Started ' : '') + day);
    time.dateTime = batch.startsAt;
    article.append(time);
    if (batch.start && batch.end) article.append(element('p', api.timeLabel(batch.start) + ' – ' + api.timeLabel(batch.end) + ' IST', 'bc-time'));
    article.append(element('p', batch.mode === 'online' ? 'Online · Live instructor-led' : 'Offline · Classroom learning', 'bc-format'));
    const details = element('a', 'Course details', 'bc-details'); details.href = localLink(course.url).href;
    const enquiry = element('a', isActive ? 'Ask about joining' : 'Enquire about this batch', 'bc-button');
    const target = localLink(config.enquiryUrl);
    target.searchParams.set('course', course.name);
    target.searchParams.set('batch', batch.id);
    target.searchParams.set('mode', batch.mode);
    target.searchParams.set('start', batch.startsAt);
    enquiry.href = target.href;
    article.append(details, enquiry);
    return article;
  }
  const urlCourse = new URL(window.location.href).searchParams.get('course');
  const selected = courses.find(c => c.id === (config.currentCourse || urlCourse)) || courses.find(c => /full.stack/i.test(c.name)) || courses[0];
  courses.forEach(c => { const option = element('option', c.name); option.value = c.id; courseSelect.append(option); });
  courseSelect.value = selected.id;
  dateInput.min = api.PLAN.start; dateInput.max = api.PLAN.end;
  dateInput.value = [api.PLAN.start, api.istDate(Date.now()), api.PLAN.end].sort()[1];
  function render() {
    const course = courses.find(c => c.id === courseSelect.value) || courses[0];
    const options = { from: dateInput.value, mode: modeSelect.value, excludedDates: config.excludedDates || [] };
    const rows = api.upcoming(course, options);
    page = Math.max(0, Math.min(page, Math.ceil(rows.length / pageSize) - 1));
    list.replaceChildren();
    rows.slice(page * pageSize, (page + 1) * pageSize).forEach(r => list.append(card(r, course, false)));
    if (!rows.length) list.append(element('p', 'No upcoming starts match these filters in this six-month calendar. Ask the team about the next intake.', 'bc-empty'));
    const active = api.ongoing(config.ongoing, course.id, modeSelect.value);
    activeList.replaceChildren();
    active.forEach(r => activeList.append(card(r, course, true)));
    if (!active.length) activeList.append(element('p', 'For currently running batches and joining options, please contact the course team.', 'bc-empty'));
    summary.textContent = rows.length ? 'Showing ' + (page * pageSize + 1) + '–' + Math.min((page + 1) * pageSize, rows.length) + ' of ' + rows.length + ' upcoming starts for ' + course.name + '.' : 'No upcoming starts to show.';
    prev.disabled = page === 0; next.disabled = (page + 1) * pageSize >= rows.length;
    host.querySelector('[data-bc-all]').href = localLink(config.calendarUrl + '?course=' + encodeURIComponent(course.id)).href;
  }
  [courseSelect, dateInput, modeSelect].forEach(control => control.addEventListener('change', () => {
    if (!api.validDate(dateInput.value) || dateInput.value < api.PLAN.start || dateInput.value > api.PLAN.end) dateInput.value = [api.PLAN.start, api.istDate(Date.now()), api.PLAN.end].sort()[1];
    page = 0; render();
  }));
  prev.addEventListener('click', () => { page--; render(); });
  next.addEventListener('click', () => { page++; render(); });
  host.querySelector('[data-bc-controls]').hidden = false;
  render();
  setInterval(render, 60000);
}());
