<?php
return [
    'intro' => 'Indexes can help a database find rows without scanning an entire table, but they also use storage and add work to writes. This practical guide explains when an index may help, how composite indexes work, how to inspect a PostgreSQL query plan, and why an index scan is not always the fastest choice.',
    'body_html' => <<<'HTML'
<h2>What an index does</h2>
<p>An index is a separate data structure that helps the database locate rows matching a query. Instead of checking every row, the database may use an index to narrow candidates and then fetch matching records. Many systems use B-tree indexes for common equality and range lookups, while other index types suit different data and operators.</p>
<p>Indexes are not free. They consume disk and memory, and inserts, updates, and deletes may need to maintain each affected index. A table with many unnecessary indexes can make writes slower and increase storage and maintenance costs.</p>

<h2>Start with the query, not a guess</h2>
<p>Find a real, frequent, slow query and inspect its filters, joins, sort order, and result size. For example, an orders table might commonly fetch one customer's newest orders:</p>
<div class="je-code-example"><pre><code>SELECT order_id, created_at, total
FROM orders
WHERE customer_id = 42
ORDER BY created_at DESC
LIMIT 20;</code></pre></div>
<p>An index beginning with <code>customer_id</code> and then <code>created_at</code> may be worth evaluating for this access pattern. Whether the planner uses it depends on the database, statistics, table size, selectivity, query shape, and cost estimates. Do not assume that adding an index guarantees a faster query.</p>

<h2>Understand composite index order</h2>
<p>A composite index stores keys from more than one column in a defined order. Its leading columns matter: an index on <code>(customer_id, created_at)</code> is suited to lookup patterns that constrain <code>customer_id</code> and may also help with ordering by <code>created_at</code>. It generally does not serve a query filtering only by <code>created_at</code> as directly as an index that begins with that column. Exact optimizer behavior varies by database and index type.</p>
<div class="je-code-example"><pre><code>CREATE INDEX orders_customer_created_idx
ON orders (customer_id, created_at DESC);</code></pre></div>
<p>Before creating a similar index, check whether a primary key, unique constraint, or existing composite index already covers the workload. Use production-like data distributions where possible, and measure both read and write effects.</p>

<h2>Inspect the plan with EXPLAIN</h2>
<p>In PostgreSQL, <code>EXPLAIN</code> displays the plan chosen by the planner. It can show sequential scans, index scans, joins, sorts, estimated row counts, and estimated costs. Compare estimated rows with actual workload knowledge; poor estimates can lead to a poor plan.</p>
<div class="je-code-example"><pre><code>EXPLAIN
SELECT order_id, created_at, total
FROM orders
WHERE customer_id = 42
ORDER BY created_at DESC
LIMIT 20;</code></pre></div>
<p>For actual timing and row counts, PostgreSQL's <code>EXPLAIN ANALYZE</code> executes the statement and reports measured plan details. Start with a read-only <code>SELECT</code> when learning. With data-changing statements, <code>ANALYZE</code> really performs the changes; use a safe transaction or a non-production environment when experimenting. Planner costs are estimates, not milliseconds, and timings vary with cache state and system load.</p>

<h2>Why a sequential scan can be correct</h2>
<p>An index is most helpful when it can avoid reading a large share of the table. If a query returns a large fraction of rows, reading the table sequentially may cost less than looking up many index entries and then fetching rows individually. A small table may also be cheaper to scan directly. A visible sequential scan is not automatically a bug.</p>
<p>Indexes may not help when a condition transforms the indexed column in a way the optimizer cannot match to that index, when the compared types or collations differ, or when the query needs most columns and rows. Some databases support expression or generated-column indexes for specific cases; choose these only after reviewing the engine's rules and the query plan.</p>

<h2>Practical tuning workflow</h2>
<ol>
<li>Capture the exact SQL, representative parameters, table sizes, and the performance symptom.</li>
<li>Read the execution plan and note scans, estimated versus actual rows, sorts, and repeated loops.</li>
<li>Check table statistics and whether existing indexes match the query's leading filters and ordering.</li>
<li>Test one focused index change on representative data; compare latency and resource use.</li>
<li>Check write-heavy workloads too, because every extra index has a maintenance cost.</li>
<li>Keep or remove the index based on measured workload benefit, and document why it exists.</li>
</ol>
<p>Database engines differ in supported index types, planner behavior, online index creation, and diagnostic syntax. Use the manual for your exact engine and version. The general habit is stable: measure a query, understand its plan, test a targeted change, then measure the full workload again.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://www.postgresql.org/docs/current/indexes.html">PostgreSQL: indexes</a></li>
<li><a href="https://www.postgresql.org/docs/current/using-explain.html">PostgreSQL: using EXPLAIN</a></li>
<li><a href="https://dev.mysql.com/doc/refman/8.4/en/optimization-indexes.html">MySQL 8.4: optimization and indexes</a></li>
</ul>
HTML,
];
?>