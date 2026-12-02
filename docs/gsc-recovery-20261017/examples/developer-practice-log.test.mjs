import assert from "node:assert/strict";
import fs from "node:fs";
import { summarizePracticeLog } from "./developer-practice-log.mjs";

const week = [
  {date: "2026-10-19", planned: true, tested: true, reviewed: false},
  {date: "2026-10-20", planned: true, tested: false, reviewed: true},
  {date: "2026-10-21", planned: true, tested: true, reviewed: true}
];
const snapshot = structuredClone(week);
assert.deepEqual(summarizePracticeLog(week), {
  days: 3,
  planned: 3,
  tested: 2,
  reviewed: 2,
  gaps: ["2026-10-19: reviewed", "2026-10-20: tested"]
});
assert.deepEqual(week, snapshot);
assert.deepEqual(summarizePracticeLog([]), {days: 0, planned: 0, tested: 0, reviewed: 0, gaps: []});
assert.throws(() => summarizePracticeLog(null), TypeError);
assert.throws(() => summarizePracticeLog([{date: "21-10-2026", planned: true, tested: true, reviewed: true}]), RangeError);
assert.throws(() => summarizePracticeLog([
  {date: "2026-10-21", planned: true, tested: true, reviewed: true},
  {date: "2026-10-21", planned: true, tested: true, reviewed: true}
]), RangeError);
assert.throws(() => summarizePracticeLog([{date: "2026-10-21", planned: "yes", tested: true, reviewed: true}]), TypeError);

const pageData = JSON.parse(fs.readFileSync("includes/recovered-learning-pages.json", "utf8"));
assert.equal(pageData["habits-of-successful-software-developers"].examples[0].code.trim(), fs.readFileSync(new URL("./developer-practice-log.mjs", import.meta.url), "utf8").trim());
console.log("PASS: practice summary, empty log, invalid/duplicate dates, boolean validation, immutability and displayed/source consistency");
