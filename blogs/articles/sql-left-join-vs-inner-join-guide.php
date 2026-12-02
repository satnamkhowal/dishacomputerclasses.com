<?php
return [
    'intro' => 'INNER JOIN returns only rows that have a match on both sides. LEFT JOIN keeps every row from the left table and fills right-side columns with NULL when no match exists. The correct choice depends on whether unmatched left rows are meaningful in your result.',
    'body_html' => <<<'HTML'
<h2>SQL LEFT JOIN vs INNER JOIN: keep or remove unmatched rows?</h2>
<p>SQL joins combine related information stored in separate tables. A training platform might keep learners in one table and enrollments in another; an online store may keep customers separate from orders. The join type decides which rows survive when a related row does not exist. This is why a query can look correct, return valid columns, and still silently exclude the people or records you needed to see.</p>
<p><code>INNER JOIN</code> returns only matching pairs. <code>LEFT JOIN</code>, also called <code>LEFT OUTER JOIN</code>, keeps all rows from the table on the left side of the join and matches rows from the right when possible. If no right-side match exists, columns from the right table are NULL. Neither option is universally better; each tells a different story about the data.</p>

<h2>The short comparison</h2>
<table>
<thead><tr><th>Question</th><th>INNER JOIN</th><th>LEFT JOIN</th></tr></thead>
<tbody>
<tr><td>Are unmatched left rows returned?</td><td>No</td><td>Yes</td></tr>
<tr><td>Are unmatched right columns NULL?</td><td>Not applicable; row is removed</td><td>Yes</td></tr>
<tr><td>Typical question</td><td>Which learners have an enrollment?</td><td>Which learners exist, including those without enrollment?</td></tr>
<tr><td>Risk</td><td>Accidentally losing unmatched records</td><td>Accidentally turning it into an inner join with a WHERE filter</td></tr>
</tbody>
</table>

<h2>Sample tables</h2>
<p>Assume two tables. <code>learners</code> has one row for every registered learner. <code>enrollments</code> records each course enrollment. Learner three has registered but has not enrolled yet.</p>
<div class="je-code-example"><pre><code>learners
id | name
---+------
1  | Asha
2  | Dev
3  | Mina

enrollments
id | learner_id | course
---+------------+------------
10 | 1          | Core Java
11 | 2          | Python</code></pre></div>
<p>The relationship is one-to-many: one learner can have many enrollments. The join condition is <code>learners.id = enrollments.learner_id</code>. A correct join condition represents a real relationship; joining unrelated columns merely because they contain similar values creates misleading results.</p>

<h2>INNER JOIN: return matching rows only</h2>
<div class="je-code-example"><pre><code>SELECT l.name, e.course
FROM learners AS l
INNER JOIN enrollments AS e
    ON e.learner_id = l.id;</code></pre></div>
<p>The result contains Asha and Dev because they have enrollment rows. Mina is absent because no row in <code>enrollments</code> matches her ID:</p>
<div class="je-code-example"><pre><code>name | course
-----+------------
Asha | Core Java
Dev  | Python</code></pre></div>
<p>Use an inner join when the answer requires the relationship itself. “Show every enrolled learner and course” is an inner-join question. A missing enrollment means there is no valid combined row, so excluding the learner is correct. An inner join is also common when you must access a required foreign-key row, such as an order together with its customer.</p>

<h2>LEFT JOIN: preserve the left table</h2>
<div class="je-code-example"><pre><code>SELECT l.name, e.course
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id;</code></pre></div>
<p>This result begins with every learner. Asha and Dev receive matching courses. Mina remains, but the right-side course value is NULL:</p>
<div class="je-code-example"><pre><code>name | course
-----+------------
Asha | Core Java
Dev  | Python
Mina | NULL</code></pre></div>
<p>Use a left join when the left table defines the complete population. “Show every registered learner and their course if they have one” is a left-join question. It is especially useful for reports, dashboards, onboarding lists, and audits where absence is meaningful information rather than a reason to remove a record.</p>

<h2>Read the query from left to right</h2>
<p>The word “left” refers to table placement, not an inherent property of a table. In <code>learners l LEFT JOIN enrollments e</code>, learners is the preserved table. Reversing the tables changes the question:</p>
<div class="je-code-example"><pre><code>SELECT e.course, l.name
FROM enrollments AS e
LEFT JOIN learners AS l
    ON l.id = e.learner_id;</code></pre></div>
<p>Now every enrollment is preserved, even if it points to a missing learner. With proper foreign keys that missing learner should not occur, but the query shape still matters. Before writing SQL, say the desired result in plain language: “I need every X, plus related Y where available.” Put X on the left.</p>

<h2>ON versus WHERE: the most common LEFT JOIN mistake</h2>
<p>A LEFT JOIN can accidentally behave like an INNER JOIN when a filter on the right table is placed in <code>WHERE</code>. Consider a report that should show every learner but include only Core Java enrollments:</p>
<div class="je-code-example"><pre><code>-- This removes learners without a Core Java match
SELECT l.name, e.course
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id
WHERE e.course = 'Core Java';</code></pre></div>
<p>For Mina, <code>e.course</code> is NULL. The WHERE condition is not true for NULL, so her row is removed. The result has lost the left-join benefit. Put the right-table matching condition in <code>ON</code> instead:</p>
<div class="je-code-example"><pre><code>SELECT l.name, e.course
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id
   AND e.course = 'Core Java';</code></pre></div>
<p>Now every learner remains. Only a matching Core Java enrollment fills the course column. The rule is practical: conditions that decide which right-side rows can match belong in <code>ON</code>; conditions that decide which final rows to keep generally belong in <code>WHERE</code>. There are exceptions, but this model prevents a large class of report bugs.</p>

<h2>Find records with no match</h2>
<p>A classic LEFT JOIN pattern finds left rows that have no related row. Join the tables, then keep rows where a required right-side key is NULL:</p>
<div class="je-code-example"><pre><code>SELECT l.id, l.name
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id
WHERE e.id IS NULL;</code></pre></div>
<p>This returns Mina: she is registered but has no enrollment. Check a right-side column that is guaranteed non-null for a real match, usually its primary key. Do not write <code>= NULL</code>; SQL uses three-valued logic, and NULL means unknown or absent. The correct predicate is <code>IS NULL</code> or <code>IS NOT NULL</code>.</p>

<h2>One-to-many joins can create more rows</h2>
<p>Joins do not automatically return one row per left record. If Asha enrolls in three courses, a join produces three rows for Asha—one for each matching enrollment. That is correct relational behaviour, but it can surprise developers who expected one learner row.</p>
<div class="je-code-example"><pre><code>SELECT l.name, e.course
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id
ORDER BY l.name, e.course;</code></pre></div>
<p>If the report needs one row per learner, aggregate the many-side values or calculate a count:</p>
<div class="je-code-example"><pre><code>SELECT l.name, COUNT(e.id) AS enrollment_count
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id
GROUP BY l.id, l.name;</code></pre></div>
<p><code>COUNT(e.id)</code> returns zero for a learner with no enrollment because NULL values are not counted. In contrast, <code>COUNT(*)</code> counts the preserved left-join row itself and would return one for Mina. Choose the count expression deliberately.</p>

<h2>Duplicate rows are a clue, not a reason to add DISTINCT blindly</h2>
<p>When a join returns unexpected duplicates, investigate cardinality first. A duplicate may be valid because the relationship is one-to-many. It may also reveal duplicate reference data, an incomplete join condition, or an accidental join through the wrong key. Adding <code>DISTINCT</code> can hide the symptom while also removing valid rows that happen to share selected columns.</p>
<p>Start by selecting the key columns from both tables and counting matches. Ask which table is supposed to be one and which is supposed to be many. Add a database constraint where the business rule truly requires uniqueness. SQL becomes more predictable when schema rules and query expectations agree.</p>

<h2>NULL values need explicit treatment</h2>
<p>A NULL from a left join means there was no matching right-side row, but a NULL can also exist in an actual matched row if that column is nullable. Do not use a nullable description field to detect unmatched rows. Use the right table’s primary key. For display, <code>COALESCE</code> can replace NULL with a readable value:</p>
<div class="je-code-example"><pre><code>SELECT l.name,
       COALESCE(e.course, 'Not enrolled') AS course_status
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id;</code></pre></div>
<p><code>COALESCE</code> is useful for presentation, but it should not obscure data meaning in a diagnostic query. When debugging a join, inspect raw keys and raw NULL values first.</p>

<h2>Performance and indexing</h2>
<p>For large tables, indexes on join keys can make a major difference. A primary key is normally indexed, and a foreign key column such as <code>enrollments.learner_id</code> is often a good index candidate because it is frequently used to find related rows. The best index depends on the database, table size, filters, and query plan; do not add indexes blindly because they have write and storage costs.</p>
<p>Use your database’s explain-plan tool to see how it executes a slow query. Select only the columns the feature needs, filter early where appropriate, and verify row counts on realistic data. A correct join that reads millions of unused columns is still not an efficient application query.</p>

<h2>Build joins in small, verifiable steps</h2>
<p>When a query is complicated, begin with the primary table and add one relationship at a time. First select only the primary key and the foreign key. Confirm how many rows exist before the join and how many rows exist afterward. Then add display columns, filters, grouping, and ordering. This avoids debugging a large query where joins, calculations, and filters all change results at once.</p>
<div class="je-code-example"><pre><code>-- Step 1: inspect parent rows
SELECT id, name FROM learners;

-- Step 2: inspect the relationship keys
SELECT l.id AS learner_id, e.id AS enrollment_id
FROM learners AS l
LEFT JOIN enrollments AS e
    ON e.learner_id = l.id;</code></pre></div>
<p>Use clear aliases such as <code>l</code> and <code>e</code> consistently, and qualify column names when more than one table has a column called <code>id</code>, <code>name</code>, or <code>created_at</code>. Qualified names prevent ambiguity and make a query easier for another developer to review.</p>

<h2>Joins in reports versus application queries</h2>
<p>A reporting query often preserves complete populations, so LEFT JOIN is common. An application query that loads a valid order with its required customer may naturally use INNER JOIN. Neither choice is an SEO or style preference; it is a statement about which missing relationships are acceptable. Write that statement in the feature requirement before choosing the SQL.</p>

<h2>Common mistakes to avoid</h2>
<ol>
<li><strong>Using INNER JOIN for a completeness report.</strong> It silently removes unmatched left rows.</li>
<li><strong>Filtering right-table columns in WHERE after a LEFT JOIN.</strong> It can eliminate NULL rows and act like an inner join.</li>
<li><strong>Checking a nullable right column with IS NULL.</strong> Check the right table’s non-null primary key instead.</li>
<li><strong>Ignoring one-to-many relationships.</strong> Repeated left values often reflect valid child rows.</li>
<li><strong>Using DISTINCT as a first response.</strong> Diagnose keys and cardinality before hiding rows.</li>
</ol>

<h2>Quick decision checklist</h2>
<ul>
<li>Need only records with a required match? Use INNER JOIN.</li>
<li>Need every row from one table, with optional details from another? Use LEFT JOIN.</li>
<li>Need rows with no relationship? LEFT JOIN plus <code>WHERE right_table.primary_key IS NULL</code>.</li>
<li>Need one row per parent after joining children? Aggregate or use a clearly defined subquery.</li>
<li>Need to filter optional right rows but retain every left row? Put that condition in ON.</li>
</ul>
<p>Practice these patterns with learners and enrollments, customers and orders, or products and sales. For structured database learning, explore Disha Computer Classes’ <a href="sql-course-jaipur.php">SQL course</a> and use small sample tables to predict results before running each query. For more detail on joins and NULL behaviour, consult your database vendor’s SQL documentation.</p>
<p>Always validate a join with representative missing, matching, and multiple-match records.</p>
HTML,
    'faq' => [
        ['question' => 'What is the main difference between LEFT JOIN and INNER JOIN?', 'answer' => 'INNER JOIN returns only rows with matches on both sides. LEFT JOIN keeps all rows from the left table and uses NULL for right-side columns when no match exists.'],
        ['question' => 'Why does a LEFT JOIN sometimes act like an INNER JOIN?', 'answer' => 'A WHERE condition on a right-table column removes rows where that column is NULL. Move a condition that limits right-side matches into the ON clause when the left rows must remain.'],
        ['question' => 'How do I find rows with no matching record in SQL?', 'answer' => 'Use a LEFT JOIN and filter with WHERE right_table.primary_key IS NULL. Use a required key from the right table, not an optional descriptive column.'],
    ],
];
?>
