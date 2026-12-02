export function firstAtLeast(sorted, target) {
  if (!Array.isArray(sorted)) throw new TypeError("Expected an array");
  for (let index = 1; index < sorted.length; index++) {
    if (sorted[index] < sorted[index - 1]) {
      throw new RangeError("Input must be sorted in ascending order");
    }
  }

  let low = 0;
  let high = sorted.length;
  while (low < high) {
    const middle = low + Math.floor((high - low) / 2);
    if (sorted[middle] < target) {
      low = middle + 1;
    } else {
      high = middle;
    }
  }
  return low < sorted.length ? low : -1;
}
