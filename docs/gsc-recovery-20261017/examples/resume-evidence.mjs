export function buildEvidenceBullet(project) {
  if (!project || typeof project !== "object" || Array.isArray(project)) {
    throw new TypeError("project must be an object");
  }
  const textFields = ["dataset", "method", "artifact", "limitation"];
  for (const field of textFields) {
    if (typeof project[field] !== "string" || !project[field].trim()) {
      throw new TypeError(`${field} must be non-empty text`);
    }
  }
  if (!Number.isSafeInteger(project.records) || project.records < 1) {
    throw new RangeError("records must be a positive safe integer");
  }

  return `Analyzed ${project.records} records from ${project.dataset.trim()} using ${project.method.trim()}; produced ${project.artifact.trim()}; limitation: ${project.limitation.trim()}.`;
}
