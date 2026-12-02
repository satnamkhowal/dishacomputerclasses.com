<?php
return [
    'intro' => 'A common table expression (CTE) gives a subquery a name inside one SQL statement. It can make a long query easier to read by separating steps, and a recursive CTE can walk hierarchical data such as an employee reporting tree. This guide shows both patterns and explains why a CTE is not automatically a performance optimization.',
    'body_html' => <<<'HTML'
<h2>What a CTE does</h2>
<p>A CTE is introduced with <code>WITH</code> and can be referenced by name in the main statement. It exists for that statement; it does not create a permanent table. Think of it as a named query step that can make the intent of a larger statement clearer.</p>
<p>For example, suppose a report needs each region's total sales and then only wants regions above a threshold:</p>
<div class="je-code-example"><pre><code>WITH regional_sales AS (
    SELECT region_id, SUM(amount) AS total_sales
    FROM orders
    WHERE status = 'paid'
    GROUP BY region_id
)
SELECT region_id, total_sales
FROM regional_sales
WHERE total_sales &gt; 100000
ORDER BY total_sales DESC;</code></pre></div>
<p>The CTE names the aggregation step. A reader can understand how <code>regional_sales</code> is built before looking at the final filter and sort. The same query could often be written as a derived table in <code>FROM</code>; use the form that makes the logic clearest.</p>

<h2>Build a query in named steps</h2>
<p>Multiple CTEs can refer to earlier CTEs, which is useful when each step has one clear job. In this PostgreSQL example, the first step aggregates paid orders and the second adds a readable label from the region table:</p>
<div class="je-code-example"><pre><code>WITH regional_sales AS (
    SELECT region_id, SUM(amount) AS total_sales
    FROM orders
    WHERE status = 'paid'
    GROUP BY region_id
),
ranked_regions AS (
    SELECT region_id,
           total_sales,
           DENSE_RANK() OVER (ORDER BY total_sales DESC) AS sales_rank
    FROM regional_sales
)
SELECT r.name, rr.total_sales, rr.sales_rank
FROM ranked_regions AS rr
JOIN regions AS r ON r.id = rr.region_id
WHERE rr.sales_rank &lt;= 5
ORDER BY rr.sales_rank, r.name;</code></pre></div>
<p>Each step has a name and a defined output. Avoid splitting a short, obvious query into many tiny CTEs; extra layers can make a simple task harder to follow. Also give output columns useful names rather than relying on ambiguous <code>SELECT *</code> when later steps join multiple sources.</p>

<h2>Use a recursive CTE for a hierarchy</h2>
<p>A recursive CTE refers to its own name. It has a starting query, often called the anchor, and a recursive term that reads rows produced by the previous iteration. The database repeats the recursive term until it produces no more rows. The example below uses PostgreSQL array syntax to carry an ancestry path and avoid following a node twice on the same path:</p>
<div class="je-code-example"><pre><code>WITH RECURSIVE team_tree(id, manager_id, name, depth, path) AS (
    SELECT id, manager_id, name, 0, ARRAY[id]
    FROM employees
    WHERE id = 1  -- replace with the selected manager

    UNION ALL

    SELECT e.id, e.manager_id, e.name,
           t.depth + 1,
           t.path || e.id
    FROM employees AS e
    JOIN team_tree AS t ON e.manager_id = t.id
    WHERE NOT e.id = ANY(t.path)
)
SELECT id, manager_id, name, depth
FROM team_tree
ORDER BY path;</code></pre></div>
<p>The anchor returns the chosen starting employee. Each recursive pass finds direct reports for the current rows and increments their depth. The final query returns the accumulated hierarchy. The path check prevents cycles along a branch, which matters if malformed data lets a manager chain point back to an earlier employee. This path syntax is PostgreSQL-specific; check your database's documentation before reusing it elsewhere.</p>

<h2>Make recursion terminate safely</h2>
<p>Every recursive query needs a clear stopping condition. In the example, recursion stops naturally when the current employees have no matching reports; the path guard also prevents a cycle from repeating forever. Add a domain-appropriate depth bound when a maximum hierarchy depth is known, and consider what the query should do if the data contains invalid relationships.</p>
<p><code>UNION</code> and <code>UNION ALL</code> have different duplicate behavior. <code>UNION</code> removes duplicate complete rows between iterations, while <code>UNION ALL</code> keeps them and often avoids that deduplication work. Neither choice replaces understanding the graph: if a recursive row includes a changing depth or path, revisiting the same entity may still produce a different row. Use explicit cycle detection when cycles are possible.</p>

<h2>CTEs do not guarantee faster execution</h2>
<p>A CTE is primarily a way to express a query. Whether it is materialized, inlined, or optimized together with the surrounding statement depends on the database engine, query shape, and sometimes engine version. In PostgreSQL, a side-effect-free, non-recursive CTE used once can generally be folded into its parent query; other cases may be handled differently. Do not assume that adding <code>WITH</code> creates an optimization fence or makes the query faster.</p>
<p>When a query is slow, inspect its execution plan and test with representative data. In PostgreSQL, <code>EXPLAIN (ANALYZE, BUFFERS)</code> executes the statement to measure it; use caution with statements that modify data. Compare the actual plan and timings before deciding whether a CTE, derived table, or another design is better.</p>

<h2>Practical checklist</h2>
<ul>
<li>Use a CTE when naming a meaningful step makes a larger statement easier to understand.</li>
<li>Keep each step focused and name its output columns clearly.</li>
<li>Use a recursive CTE only when the data is naturally hierarchical or graph-shaped.</li>
<li>Design a termination condition and cycle strategy instead of relying on accidental duplicate behavior.</li>
<li>Check your database's syntax and planner rules; do not assume every engine treats CTEs the same way.</li>
<li>Use execution plans and representative measurements to investigate performance.</li>
</ul>
<p>A well-designed CTE improves the explanation of a query by making its stages visible. For recursive data, the anchor, repeated step, and stopping rule should be understandable on their own before the query is used in production.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://www.postgresql.org/docs/current/queries-with.html">PostgreSQL: WITH queries (common table expressions)</a></li>
<li><a href="https://www.postgresql.org/docs/current/sql-select.html">PostgreSQL: SELECT and WITH clause reference</a></li>
</ul>
HTML,
];
?>