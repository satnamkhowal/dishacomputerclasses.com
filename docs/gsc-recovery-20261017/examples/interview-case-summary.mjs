export function summarizeCases(cases) {
  if (!Array.isArray(cases) || cases.length === 0) {
    throw new TypeError("cases must be a non-empty array");
  }
  const seen = new Set();
  const failed = [];
  let passed = 0;

  for (const testCase of cases) {
    if (!testCase || typeof testCase.name !== "string" || !testCase.name.trim()) {
      throw new TypeError("each case needs a non-empty name");
    }
    if (seen.has(testCase.name)) {
      throw new TypeError("case names must be unique");
    }
    if (typeof testCase.passed !== "boolean") {
      throw new TypeError("passed must be boolean");
    }
    seen.add(testCase.name);
    if (testCase.passed) passed += 1;
    else failed.push(testCase.name);
  }

  return { total: cases.length, passed, failed };
}
