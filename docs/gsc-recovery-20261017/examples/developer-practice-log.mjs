export function summarizePracticeLog(entries) {
  if (!Array.isArray(entries)) throw new TypeError("entries must be an array");
  const dates = new Set();
  const summary = { days: entries.length, planned: 0, tested: 0, reviewed: 0, gaps: [] };

  for (const entry of entries) {
    if (!entry || typeof entry !== "object" || Array.isArray(entry)) {
      throw new TypeError("each entry must be an object");
    }
    if (!/^\d{4}-\d{2}-\d{2}$/.test(entry.date) || dates.has(entry.date)) {
      throw new RangeError("dates must use YYYY-MM-DD and be unique");
    }
    dates.add(entry.date);
    for (const field of ["planned", "tested", "reviewed"]) {
      if (typeof entry[field] !== "boolean") {
        throw new TypeError(`${field} must be boolean`);
      }
      if (entry[field]) summary[field] += 1;
      else summary.gaps.push(`${entry.date}: ${field}`);
    }
  }

  return summary;
}
