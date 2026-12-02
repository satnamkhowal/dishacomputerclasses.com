(function (root, factory) {
  'use strict';
  var api = factory();
  if (typeof module === 'object' && module.exports) module.exports = api;
  else root.BatchCalendar = api;
}(typeof globalThis !== 'undefined' ? globalThis : this, function () {
  'use strict';
  const PLAN = Object.freeze({ start: '2026-10-19', end: '2027-04-18', timezone: 'Asia/Kolkata' });
  const SLOTS = Object.freeze([
    ['O1', 'offline', '08:00', '10:00'], ['O2', 'offline', '11:00', '13:00'],
    ['O3', 'offline', '14:00', '16:00'], ['O4', 'offline', '18:00', '20:00'],
    ['N1', 'online', '05:00', '07:00'], ['N2', 'online', '07:00', '09:00'],
    ['N3', 'online', '09:00', '11:00'], ['N4', 'online', '11:00', '13:00'],
    ['N5', 'online', '14:00', '16:00'], ['N6', 'online', '17:00', '19:00'],
    ['N7', 'online', '20:00', '22:00'], ['N8', 'online', '22:00', '23:59']
  ].map(s => Object.freeze({ id: s[0], mode: s[1], start: s[2], end: s[3] })));
  function validDate(value) {
    return /^\d{4}-\d{2}-\d{2}$/.test(value) && !isNaN(Date.parse(value + 'T00:00:00Z')) && new Date(value + 'T00:00:00Z').toISOString().slice(0, 10) === value;
  }
  function istDate(now) { return new Date(Number(now) + 19800000).toISOString().slice(0, 10); }
  function stamp(date, time) { return Date.parse(date + 'T' + time + ':00+05:30'); }
  function timeLabel(value) {
    const [hour, minute] = value.split(':').map(Number);
    return (hour % 12 || 12) + ':' + String(minute).padStart(2, '0') + (hour < 12 ? ' AM' : ' PM');
  }
  function dates(from, to) {
    if (!validDate(from) || !validDate(to) || from > to) return [];
    const result = [];
    for (let t = Date.parse(from + 'T00:00:00Z'); t <= Date.parse(to + 'T00:00:00Z'); t += 86400000) result.push(new Date(t).toISOString().slice(0, 10));
    return result;
  }
  function upcoming(course, options = {}) {
    const now = options.now === undefined ? Date.now() : Number(options.now);
    const from = [PLAN.start, istDate(now), validDate(options.from || '') ? options.from : PLAN.start].sort().pop();
    const excluded = new Set(options.excludedDates || []);
    return dates(from, PLAN.end).flatMap(date => excluded.has(date) ? [] : SLOTS.filter(s => (!options.mode || s.mode === options.mode) && stamp(date, s.start) > now).map(s => ({
      id: [course.id, date, s.id].join(':'), courseId: course.id, name: course.name, url: course.url,
      date, mode: s.mode, start: s.start, end: s.end, startsAt: new Date(stamp(date, s.start)).toISOString(),
      label: 'Upcoming'
    }))).sort((a, b) => a.startsAt.localeCompare(b.startsAt) || a.id.localeCompare(b.id));
  }
  function ongoing(records, courseId, mode = '', now = Date.now()) {
    return (records || []).filter(r => r.status === 'active' && r.courseId === courseId && (!mode || r.mode === mode) &&
      ['online', 'offline'].includes(r.mode) && typeof r.id === 'string' && Number.isFinite(Date.parse(r.startsAt)) && Number.isFinite(Date.parse(r.endsAt)) &&
      Date.parse(r.startsAt) <= Number(now) && Date.parse(r.endsAt) > Number(now));
  }
  return { PLAN, SLOTS, validDate, istDate, stamp, timeLabel, dates, upcoming, ongoing };
}));
