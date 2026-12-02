import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { scanJoin, indexedJoin } from "./full-stack-lookup.mjs";
const products = [{ id: "book", price: 50 }, { id: "pen", price: 10 }];
const lines = [
  { productId: "pen", quantity: 2 },
  { productId: "book", quantity: 1 },
  { productId: "missing", quantity: 1 },
  { productId: "pen", quantity: 3 }
];
const expected = [
  { productId: "pen", total: 20 },
  { productId: "book", total: 50 },
  { productId: "missing", total: null },
  { productId: "pen", total: 30 }
];
const before = JSON.stringify({ products, lines });
assert.deepStrictEqual(scanJoin(products, lines).rows, expected);
assert.deepStrictEqual(indexedJoin(products, lines).rows, expected);
assert.equal(scanJoin(products, lines).probes, 7);
assert.equal(indexedJoin(products, lines).probes, 4);
assert.equal(indexedJoin(products, lines).indexedProducts, 2);
assert.equal(JSON.stringify({ products, lines }), before);
for (const [p, l] of [[[], []], [products, []], [[], lines]]) {
  assert.deepStrictEqual(scanJoin(p, l).rows, indexedJoin(p, l).rows);
}
assert.throws(() => indexedJoin([{ id: "x", price: 1 }, { id: "x", price: 2 }], []), /Duplicate/);
const manyProducts = Array.from({ length: 100 }, (_, i) => ({ id: "p" + i, price: i }));
const misses = Array.from({ length: 100 }, () => ({ productId: "not-found", quantity: 1 }));
assert.equal(scanJoin(manyProducts, misses).probes, 10000);
assert.equal(indexedJoin(manyProducts, misses).probes, 100);
assert.deepStrictEqual(scanJoin(manyProducts, misses).rows, indexedJoin(manyProducts, misses).rows);
console.log("PASS: lookup correctness, order, missing IDs, duplicates, empty data, immutability and 10000/100 probe counts");

const pages = JSON.parse(readFileSync(new URL("../../../includes/recovered-learning-pages.json", import.meta.url), "utf8"));
assert.equal(pages["dsa-for-full-stack-developers-is-it-necessary"].examples[0].code,
  readFileSync(new URL("./full-stack-lookup.mjs", import.meta.url), "utf8"));
