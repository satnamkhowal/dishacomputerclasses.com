export function rankCandidates(criteria, candidates) {
  if (!Array.isArray(criteria) || !criteria.length) {
    throw new TypeError("criteria must be a non-empty array");
  }
  const names = new Set();
  let totalWeight = 0;
  for (const item of criteria) {
    if (!item || typeof item.name !== "string" || !item.name.trim() || names.has(item.name)) {
      throw new TypeError("criterion names must be unique non-empty text");
    }
    if (!Number.isFinite(item.weight) || item.weight <= 0) {
      throw new RangeError("weights must be positive numbers");
    }
    names.add(item.name);
    totalWeight += item.weight;
  }
  if (!Array.isArray(candidates) || !candidates.length) {
    throw new TypeError("candidates must be a non-empty array");
  }

  return candidates.map(candidate => {
    if (!candidate || typeof candidate.name !== "string" || !candidate.name.trim()) {
      throw new TypeError("candidate names must be non-empty text");
    }
    let weighted = 0;
    for (const criterion of criteria) {
      const score = candidate.scores?.[criterion.name];
      if (!Number.isInteger(score) || score < 1 || score > 5) {
        throw new RangeError("every score must be an integer from 1 to 5");
      }
      weighted += score * criterion.weight;
    }
    return { name: candidate.name, score: weighted / totalWeight };
  }).sort((a, b) => b.score - a.score || a.name.localeCompare(b.name));
}
