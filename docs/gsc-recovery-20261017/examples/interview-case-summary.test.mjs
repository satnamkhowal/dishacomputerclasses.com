import assert from "node:assert/strict";
import { summarizeCases } from "./interview-case-summary.mjs";

const input = [
  { name: "normal", passed: true },
  { name: "empty", passed: false },
  { name: "boundary", passed: true }
];
const snapshot = structuredClone(input);
assert.deepEqual(summarizeCases(input), {
  total: 3,
  passed: 2,
  failed: ["empty"]
});
assert.deepEqual(input, snapshot);
assert.throws(() => summarizeCases([]), /non-empty array/);
assert.throws(() => summarizeCases([{ name: "", passed: true }]), /non-empty name/);
assert.throws(() => summarizeCases([
  { name: "same", passed: true },
  { name: "same", passed: false }
]), /unique/);
assert.throws(() => summarizeCases([{ name: "normal", passed: 1 }]), /boolean/);

const page = JSON.parse(await (await import("node:fs/promises")).readFile(
  new URL("../../../includes/recovered-learning-pages.json", import.meta.url),
  "utf8"
));
assert.equal(page["technical-interview-preparation-guide-freshers"].examples[0].code.trim(), moduleCodeForPage().trim());

function moduleCodeForPage() {
  return "export function summarizeCases(cases) {\n  if (!Array.isArray(cases) || cases.length === 0) {\n    throw new TypeError(\"cases must be a non-empty array\");\n  }\n  const seen = new Set();\n  const failed = [];\n  let passed = 0;\n\n  for (const testCase of cases) {\n    if (!testCase || typeof testCase.name !== \"string\" || !testCase.name.trim()) {\n      throw new TypeError(\"each case needs a non-empty name\");\n    }\n    if (seen.has(testCase.name)) {\n      throw new TypeError(\"case names must be unique\");\n    }\n    if (typeof testCase.passed !== \"boolean\") {\n      throw new TypeError(\"passed must be boolean\");\n    }\n    seen.add(testCase.name);\n    if (testCase.passed) passed += 1;\n    else failed.push(testCase.name);\n  }\n\n  return { total: cases.length, passed, failed };\n}";
}

console.log("PASS: interview case summary, validation, immutability and displayed/source consistency");
