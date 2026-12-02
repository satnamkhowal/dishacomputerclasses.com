// Synthetic classroom example: normalized string IDs and integer prices.
// Validate API data separately before using this in an application.
export function scanJoin(products, lines) {
  let probes = 0;
  const rows = lines.map(line => {
    let match;
    for (const product of products) {
      probes++;
      if (product.id === line.productId) {
        match = product;
        break;
      }
    }
    return {
      productId: line.productId,
      total: match ? match.price * line.quantity : null
    };
  });
  return { rows, probes };
}

export function indexedJoin(products, lines) {
  const byId = new Map();
  for (const product of products) {
    if (byId.has(product.id)) throw new Error("Duplicate product ID");
    byId.set(product.id, product);
  }
  let probes = 0;
  const rows = lines.map(line => {
    probes++;
    const match = byId.get(line.productId);
    return {
      productId: line.productId,
      total: match ? match.price * line.quantity : null
    };
  });
  return { rows, probes, indexedProducts: byId.size };
}
