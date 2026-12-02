import assert from "node:assert/strict";
import fs from "node:fs";
import { rankCandidates } from "./cloud-decision-matrix.mjs";

const criteria = [
  {name: "team fit", weight: 3},
  {name: "required region", weight: 2},
  {name: "operational model", weight: 1}
];
const candidates = [
  {name: "Candidate A", scores: {"team fit": 5, "required region": 3, "operational model": 4}},
  {name: "Candidate B", scores: {"team fit": 3, "required region": 5, "operational model": 5}}
];
const snapshot = structuredClone({criteria, candidates});
assert.deepEqual(rankCandidates(criteria, candidates), [
  {name: "Candidate A", score: 25 / 6},
  {name: "Candidate B", score: 4}
]);
assert.deepEqual({criteria, candidates}, snapshot);
assert.deepEqual(rankCandidates([{name: "fit", weight: 1}], [
  {name: "B", scores: {fit: 4}},
  {name: "A", scores: {fit: 4}}
]), [{name: "A", score: 4}, {name: "B", score: 4}]);
assert.throws(() => rankCandidates([], candidates), TypeError);
assert.throws(() => rankCandidates([{name: "fit", weight: 0}], candidates), RangeError);
assert.throws(() => rankCandidates([{name: "fit", weight: 1}, {name: "fit", weight: 2}], candidates), TypeError);
assert.throws(() => rankCandidates([{name: "fit", weight: 1}], [{name: "A", scores: {fit: 6}}]), RangeError);

const pageData = JSON.parse(fs.readFileSync("includes/recovered-learning-pages.json", "utf8"));
assert.equal(pageData["aws-vs-azure-cloud-comparison"].examples[0].code.trim(), fs.readFileSync(new URL("./cloud-decision-matrix.mjs", import.meta.url), "utf8").trim());
console.log("PASS: weighted ranking, deterministic ties, validation, immutability and displayed/source consistency");
