import React, { useEffect, useState } from "react";

export function Orders({ url, request = fetch }) {
  const [result, setResult] = useState({ status: "loading", rows: [], error: "" });
  useEffect(() => {
    const controller = new AbortController();
    let active = true;
    setResult({ status: "loading", rows: [], error: "" });
    async function load() {
      try {
        const response = await request(url, { signal: controller.signal });
        if (!response.ok) throw new Error("HTTP " + response.status);
        const rows = await response.json();
        if (!Array.isArray(rows) || rows.some(row =>
          !row || typeof row.id !== "string" || typeof row.label !== "string"
        ) || new Set(rows.map(row => row.id)).size !== rows.length) {
          throw new Error("Unexpected data");
        }
        if (active) setResult({ status: "ready", rows, error: "" });
      } catch (error) {
        if (active && error.name !== "AbortError") {
          setResult({ status: "error", rows: [], error: error.message });
        }
      }
    }
    load();
    return () => { active = false; controller.abort(); };
  }, [url, request]);

  if (result.status === "loading") return <p role="status">Loading orders...</p>;
  if (result.status === "error") return <p role="alert">{result.error}</p>;
  if (result.rows.length === 0) return <p role="status">No orders found.</p>;
  return <ul>{result.rows.map(row => <li key={row.id}>{row.label}</li>)}</ul>;
}
