import assert from "node:assert/strict";
import fs from "node:fs";
import { buildEvidenceBullet } from "./resume-evidence.mjs";

const evidence = {
  dataset: "a synthetic classroom orders table",
  records: 3,
  method: "validated IDs and aggregated revenue by product",
  artifact: "a reproducible HTML case study with a 200 INR sample total",
  limitation: "the invented sample does not show real customer demand"
};
const snapshot = structuredClone(evidence);
assert.equal(
  buildEvidenceBullet(evidence),
  "Analyzed 3 records from a synthetic classroom orders table using validated IDs and aggregated revenue by product; produced a reproducible HTML case study with a 200 INR sample total; limitation: the invented sample does not show real customer demand."
);
assert.deepEqual(evidence, snapshot);
for (const invalid of [null, [], {}, {...evidence, records: 0}, {...evidence, records: 1.5}, {...evidence, method: "  "}]) {
  assert.throws(() => buildEvidenceBullet(invalid));
}
const pageData = JSON.parse(fs.readFileSync("includes/recovered-learning-pages.json", "utf8"));
const displayed = pageData["data-analyst-resume-building-guide"].examples[0].code.trim();
const source = fs.readFileSync(new URL("./resume-evidence.mjs", import.meta.url), "utf8").trim();
assert.equal(displayed, source + "\n\nconst evidence = {\n  dataset: \"a synthetic classroom orders table\",\n  records: 3,\n  method: \"validated IDs and aggregated revenue by product\",\n  artifact: \"a reproducible HTML case study with a 200 INR sample total\",\n  limitation: \"the invented sample does not show real customer demand\"\n};\n\nconsole.log(buildEvidenceBullet(evidence));");
console.log("PASS: resume evidence bullet, validation, immutability and displayed source");
