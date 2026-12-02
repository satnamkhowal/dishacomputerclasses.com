<?php
return [
    'intro' => 'SQL NULL represents missing or unknown information, not an ordinary value such as zero or an empty string. Because comparisons involving NULL can be unknown rather than true or false, filters, aggregates, and subqueries may behave differently than expected. This guide shows safe ways to test and work with NULL, using PostgreSQL examples where behavior is engine-specific.',
    'body_html' => <<<'HTML'
<h2>NULL is not zero, blank, or equal to itself</h2>
<p>A nullable column can contain a value or no known value. The database cannot infer that a missing salary is zero, or that an unknown date is an empty string. Keep those meanings separate in your data model.</p>
<p>Ordinary comparisons with NULL return unknown rather than true or false. Therefore, this filter does not find missing email addresses:</p>
<div class="je-code-example"><pre><code>SELECT id
FROM customers
WHERE email = NULL;  -- does not test for missing values</code></pre></div>
<p>Use <code>IS NULL</code> or <code>IS NOT NULL</code> to test for missing values:</p>
<div class="je-code-example"><pre><code>SELECT id
FROM customers
WHERE email IS NULL;</code></pre></div>
<p>Two unknown values are not proven equal, so <code>NULL = NULL</code> is also unknown. Some databases provide a null-safe equality operator; PostgreSQL uses <code>IS NOT DISTINCT FROM</code> when a comparison should treat two NULLs as matching. Check your database's syntax before relying on that predicate.</p>

<h2>Understand three-valued logic in WHERE</h2>
<p>SQL predicates can evaluate to TRUE, FALSE, or UNKNOWN. A <code>WHERE</code> clause keeps rows only when its condition is TRUE; FALSE and UNKNOWN rows are both filtered out. For a nullable <code>discount</code> column, <code>discount &gt; 0</code> excludes rows whose discount is NULL because the comparison is unknown.</p>
<p>Negating an unknown result does not turn it into true: <code>NOT UNKNOWN</code> is still UNKNOWN. This explains why <code>discount &lt;= 0</code> does not automatically include rows with no discount value. If the business rule treats missing discount as zero, make that policy explicit with <code>COALESCE(discount, 0) &lt;= 0</code>. If missing means “not yet evaluated,” keep the row separate instead.</p>

<h2>Watch for NULL inside NOT IN</h2>
<p>A nullable value returned by a <code>NOT IN</code> subquery can make the result unknown for otherwise non-matching values. For example, if <code>blocked_ids</code> contains a NULL, a test like <code>customer_id NOT IN (SELECT customer_id FROM blocked_ids)</code> may return no rows you expect, because comparisons against that NULL cannot prove a non-match.</p>
<p>When the intent is “there is no matching row,” <code>NOT EXISTS</code> usually expresses that more safely:</p>
<div class="je-code-example"><pre><code>SELECT c.id
FROM customers AS c
WHERE NOT EXISTS (
    SELECT 1
    FROM blocked_ids AS b
    WHERE b.customer_id = c.id
);</code></pre></div>
<p>For matching non-null identifiers this avoids the NULL-poisoning behavior of <code>NOT IN</code>. Decide separately whether a customer row with a NULL identifier is meaningful; comparisons involving it still need an explicit policy.</p>

<h2>COALESCE supplies a value, but changes meaning</h2>
<p><code>COALESCE(a, b, ...)</code> returns the first argument that is not NULL. It is useful for a display fallback or an intentional calculation default:</p>
<div class="je-code-example"><pre><code>SELECT COALESCE(display_name, 'Name not provided') AS label
FROM customers;</code></pre></div>
<p>Do not replace NULL with zero, an empty string, or a label automatically just to make output look tidy. A default can hide incomplete data or change a calculation. Use a replacement only when it matches the meaning of the field and the requirement of the query.</p>

<h2>Count rows and count known values differently</h2>
<p>In PostgreSQL, <code>COUNT(*)</code> counts input rows, while <code>COUNT(column_name)</code> counts rows where that column is not NULL. That distinction matters in reports:</p>
<div class="je-code-example"><pre><code>SELECT
    COUNT(*) AS customer_rows,
    COUNT(phone) AS customers_with_phone
FROM customers;</code></pre></div>
<p>Most aggregate functions ignore NULL inputs; an aggregate over no non-NULL values may return NULL rather than zero. If a report needs zero, apply <code>COALESCE</code> deliberately to the aggregate result. Verify the specific aggregate's behavior in your database documentation.</p>

<h2>Make NULL rules explicit in schema and queries</h2>
<ul>
<li>Use <code>NOT NULL</code> when a value is required for valid records.</li>
<li>Use <code>IS NULL</code> and <code>IS NOT NULL</code> for missing-value filters.</li>
<li>Decide whether unknown data should be included, excluded, or treated as a chosen default in each business rule.</li>
<li>Test subqueries containing NULL before using <code>NOT IN</code>; consider <code>NOT EXISTS</code> for an absence check.</li>
<li>Distinguish row counts from counts of non-null values.</li>
<li>Check database-specific syntax and behavior for null-safe comparisons and aggregates.</li>
</ul>
<p>NULL handling is less surprising when the query states what missing information means. Before adding a fallback, ask whether the value is truly equivalent to the substitute or whether it should remain visibly unknown.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://www.postgresql.org/docs/current/functions-comparison.html">PostgreSQL: Comparison functions and operators</a></li>
<li><a href="https://www.postgresql.org/docs/current/functions-subquery.html">PostgreSQL: Subquery expressions</a></li>
<li><a href="https://www.postgresql.org/docs/current/functions-aggregate.html">PostgreSQL: Aggregate functions</a></li>
</ul>
HTML,
];
?>