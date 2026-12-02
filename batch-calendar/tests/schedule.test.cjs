const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const api = require('../schedule.js');
const course = { id: 'full-stack', name: 'Full Stack', url: '/full-stack/' };
test('182 days, every weekday including Tuesday, four offline and eight online each day', () => {
  const days = api.dates(api.PLAN.start, api.PLAN.end);
  assert.equal(days.length, 182);
  const rows = api.upcoming(course, { now: Date.parse('2026-10-18T00:00:00Z') });
  assert.equal(rows.length, 2184);
  assert.equal(new Set(rows.map(r => r.id)).size, rows.length);
  for (const date of days) {
    assert.equal(rows.filter(r => r.date === date && r.mode === 'offline').length, 4);
    assert.equal(rows.filter(r => r.date === date && r.mode === 'online').length, 8);
  }
  assert.equal(rows.filter(r => r.date === '2026-10-20').length, 12);
  assert.equal(rows[0].start, '05:00');
  assert.equal(rows.at(-1).date, '2027-04-18');
  assert.equal(rows.at(-1).end, '23:59');
});
test('start-time boundary, IST midnight and fixed plan expiry', () => {
  const now = api.stamp('2026-10-19', '08:00');
  const rows = api.upcoming(course, { now });
  assert.ok(rows.every(r => Date.parse(r.startsAt) > now));
  assert.ok(!rows.some(r => r.date === '2026-10-19' && r.start === '08:00'));
  assert.equal(api.istDate(Date.parse('2026-10-19T18:30:00Z')), '2026-10-20');
  assert.equal(api.upcoming(course, { now: api.stamp('2027-04-19', '00:00') }).length, 0);
  assert.equal(api.upcoming(course, { now: api.stamp('2027-04-18', '22:00') }).length, 0);
});
test('mode, start-date and explicit closure filters; late slot stays in its calendar day', () => {
  const rows = api.upcoming(course, { now: api.stamp('2026-10-19', '00:00'), mode: 'online', from: '2027-04-17', excludedDates: ['2027-04-17'] });
  assert.equal(rows.length, 8);
  assert.ok(rows.every(r => r.date === '2027-04-18' && r.mode === 'online'));
  assert.equal(api.stamp('2027-04-18', '23:59') - api.stamp('2027-04-18', '22:00'), 119 * 60000);
  assert.equal(api.validDate('2027-02-29'), false);
  assert.equal(api.validDate('2026-11-31'), false);
});
test('past starts never become ongoing without explicit active lifecycle data', () => {
  const now = api.stamp('2026-10-20', '12:00');
  assert.deepEqual(api.ongoing([], course.id, '', now), []);
  const record = { id: 'cohort-1', courseId: course.id, mode: 'offline', status: 'active', startsAt: '2026-10-19T08:00:00+05:30', endsAt: '2026-12-19T10:00:00+05:30' };
  assert.equal(api.ongoing([record], course.id, '', now).length, 1);
  assert.equal(api.ongoing([record], course.id, 'online', now).length, 0);
  for (const bad of [{ ...record, status: 'cancelled' }, { ...record, endsAt: '2026-10-20T12:00:00+05:30' }, { ...record, endsAt: 'invalid' }, { ...record, startsAt: '2026-12-01' }]) assert.equal(api.ongoing([bad], course.id, '', now).length, 0);
});
test('session windows are ordered, non-overlapping per mode and inside stated hours', () => {
  for (const mode of ['offline', 'online']) {
    const slots = api.SLOTS.filter(s => s.mode === mode);
    for (let i = 0; i < slots.length; i++) {
      assert.ok(slots[i].start < slots[i].end);
      assert.ok(slots[i].start >= (mode === 'offline' ? '08:00' : '05:00'));
      assert.ok(slots[i].end <= (mode === 'offline' ? '20:00' : '23:59'));
      if (i) assert.ok(slots[i - 1].end <= slots[i].start);
    }
  }
  assert.equal(api.timeLabel('00:00'), '12:00 AM');
  assert.equal(api.timeLabel('12:00'), '12:00 PM');
  assert.equal(api.timeLabel('23:59'), '11:59 PM');
});
test('markup has labelled filters, two statuses, bounded paging and responsive grids', () => {
  const root = path.resolve(__dirname, '..');
  const markup = fs.readFileSync(path.join(root, 'embed.php'), 'utf8');
  for (const token of ['data-bc-course', 'data-bc-date', 'data-bc-mode', 'data-bc-upcoming', 'data-bc-ongoing', 'data-bc-prev', 'data-bc-next', 'aria-live="polite"', '<noscript>']) assert.ok(markup.includes(token));
  const css = fs.readFileSync(path.join(root, 'calendar.css'), 'utf8');
  assert.ok(css.includes('@media(max-width:520px)'));
  const ui = fs.readFileSync(path.join(root, 'calendar.js'), 'utf8');
  assert.ok(!ui.includes('innerHTML'));
  assert.ok(ui.includes('u.origin !== window.location.origin'));
});
