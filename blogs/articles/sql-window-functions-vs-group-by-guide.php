<?php
return [
    'intro' => 'GROUP BY and SQL window functions both calculate across rows, but they preserve different result shapes. This guide uses a sales table to show when to summarize rows into groups and when to add rankings or running totals while keeping each detail row visible.',
    'body_html' => <<<'HTML'
<h2>GROUP BY reduces rows to one row per group</h2>
<p>Suppose a <code>sales</code> table contains one row per transaction, with <code>region</code>, <code>sale_date</code> and <code>amount</code>. To calculate total sales per region, use an aggregate with <code>GROUP BY</code>:</p>
<div class="je-code-example"><pre><code>SELECT region, SUM(amount) AS region_total
FROM sales
GROUP BY region;</code></pre></div>
<p>The result has one row per region. Individual transactions are no longer shown because the query has summarized them.</p>

<h2>A window function adds a calculation to each row</h2>
<p>If you need each transaction and its region's total side by side, use an aggregate as a window function:</p>
<div class="je-code-example"><pre><code>SELECT
    sale_date,
    region,
    amount,
    SUM(amount) OVER (PARTITION BY region) AS region_total
FROM sales;</code></pre></div>
<p>The output keeps the transaction rows and repeats the region total on each row in that region. <code>PARTITION BY region</code> defines which rows contribute to each calculation; it does not collapse them.</p>

<h2>Rank rows inside each group</h2>
<p>Window functions are useful for questions such as “rank transactions within each region” or “show the three largest transactions per region.” Add a window ordering:</p>
<div class="je-code-example"><pre><code>SELECT
    sale_date,
    region,
    amount,
    ROW_NUMBER() OVER (
        PARTITION BY region
        ORDER BY amount DESC, sale_date, sale_id
    ) AS position
FROM sales;</code></pre></div>
<p>The extra tie-breakers make row numbering deterministic when amounts are equal, assuming <code>sale_date</code> and <code>sale_id</code> together distinguish the order you want. To return the top three, calculate the row number in a subquery and filter outside it:</p>
<div class="je-code-example"><pre><code>SELECT sale_date, region, amount, position
FROM (
    SELECT
        sale_date,
        region,
        amount,
        ROW_NUMBER() OVER (
            PARTITION BY region
            ORDER BY amount DESC, sale_date, sale_id
        ) AS position
    FROM sales
) AS ranked_sales
WHERE position &lt;= 3;</code></pre></div>
<p>In PostgreSQL, window functions are evaluated after <code>WHERE</code>, <code>GROUP BY</code> and <code>HAVING</code>, so a subquery or another supported query layer is needed to filter on the computed window result.</p>

<h2>Calculate a running total</h2>
<p>Add <code>ORDER BY</code> inside <code>OVER</code> when the calculation should progress through rows in a sequence:</p>
<div class="je-code-example"><pre><code>SELECT
    sale_date,
    region,
    amount,
    SUM(amount) OVER (
        PARTITION BY region
        ORDER BY sale_date, sale_id
        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
    ) AS running_total
FROM sales;</code></pre></div>
<p>The explicit <code>ROWS</code> frame means the total starts at the first row in the region and includes rows through the current row in that ordering. Including a stable tie-breaker avoids ambiguity when multiple transactions share a date.</p>

<h2>Compare the result shape</h2>
<table>
<thead><tr><th>Question</th><th>Typical approach</th><th>Result rows</th></tr></thead>
<tbody>
<tr><td>What is the total amount per region?</td><td><code>GROUP BY region</code></td><td>One row per region</td></tr>
<tr><td>What is each sale and its region total?</td><td><code>SUM() OVER (PARTITION BY region)</code></td><td>One row per sale</td></tr>
<tr><td>What is each sale's position within its region?</td><td><code>ROW_NUMBER() OVER (...)</code></td><td>One row per sale with a rank</td></tr>
<tr><td>What is the cumulative amount by date?</td><td><code>SUM() OVER (ORDER BY ... frame)</code></td><td>One row per sale with a running value</td></tr>
</tbody>
</table>

<h2>Common mistakes</h2>
<ul>
<li><strong>Expecting GROUP BY to keep detail rows.</strong> Grouping produces one output row per group; use a window function when each original row must remain.</li>
<li><strong>Putting a window function directly in WHERE.</strong> In PostgreSQL, calculate it in a subquery and filter in the outer query.</li>
<li><strong>Ranking without a tie-breaker.</strong> If ordering values tie, row numbering among those peers may not be stable. Add a unique key when deterministic order matters.</li>
<li><strong>Forgetting that the query filters input rows first.</strong> Rows removed by WHERE are not available to the window calculation.</li>
<li><strong>Using an unclear running-total frame.</strong> Specify a frame and ordering that match the intended sequence, especially when duplicate ordering values are possible.</li>
</ul>

<h2>Decision checklist</h2>
<ol>
<li>Do you want one summary row per category? Use GROUP BY.</li>
<li>Do you need the original details plus a total, rank or comparison? Use a window function.</li>
<li>Which rows belong together? Define PARTITION BY.</li>
<li>Does the calculation depend on sequence? Define ORDER BY and, for running calculations, an explicit frame.</li>
<li>Will you filter on the calculated rank or value? Put the window calculation in a subquery, then filter outside it.</li>
</ol>
<p>For practice, compare the number of transaction rows with the number of result rows after each query. This simple check often reveals whether you need a grouped summary or a windowed calculation.</p>
<p>Explore the <a href="sql-course-jaipur.php">SQL course details</a> or the <a href="courses.php">Disha Computer Classes course catalog</a> for structured learning options.</p>
<h2>Official PostgreSQL reference</h2>
<p>The <a href="https://www.postgresql.org/docs/current/tutorial-window.html" target="_blank" rel="noopener noreferrer">PostgreSQL window functions tutorial</a> explains <code>OVER</code>, <code>PARTITION BY</code>, ordering and why window calculations preserve rows. SQL details can differ across database engines, so check the documentation for the system you use.</p>
HTML,
];
?>