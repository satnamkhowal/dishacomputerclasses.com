<?php
return [
    'intro' => 'Parameterized queries keep user-supplied values separate from SQL syntax. This practical guide shows how prepared statements help prevent SQL injection, where placeholders cannot be used, how to build variable filters safely, and what validation still needs to do.',
    'body_html' => <<<'HTML'
<p>SQL injection occurs when an application builds a query by mixing SQL syntax with untrusted input. A search field, account identifier, or sort option can become part of the command instead of being treated only as data. The reliable default is to write the query structure separately and pass values through the database driver's parameter-binding API.</p>

<h2>Keep SQL structure separate from values</h2>
<p>Unsafe construction inserts input directly into query text:</p>
<pre><code>// Unsafe: input changes the SQL text
$sql = "SELECT id, email FROM users WHERE email = '" . $email . "'";</code></pre>
<p>With PDO, prepare a fixed statement and bind the value:</p>
<pre><code>$stmt = $pdo-&gt;prepare(
    'SELECT id, email FROM users WHERE email = :email'
);
$stmt-&gt;execute(['email' =&gt; $email]);
$user = $stmt-&gt;fetch();</code></pre>
<p>The database driver treats the bound value as data rather than executable SQL syntax. Do not add quotes around the placeholder, and do not first concatenate input into the SQL string and then prepare that already-unsafe string. Follow the database driver's documented rules for placeholders and binding.</p>

<h2>Placeholders represent values, not identifiers</h2>
<p>A parameter marker can stand for a value in a condition, but generally not for a table name, column name, keyword, or sort direction. This does not work as a safe dynamic column selector:</p>
<pre><code>$stmt = $pdo-&gt;prepare('SELECT id, name FROM products ORDER BY :column');
$stmt-&gt;execute(['column' =&gt; $sortColumn]);</code></pre>
<p>The placeholder is interpreted as a value, not as SQL grammar. For dynamic structure, map a small user-facing choice to fixed application-owned SQL fragments:</p>
<pre><code>$sortOptions = [
    'newest' =&gt; 'created_at DESC, id DESC',
    'name'   =&gt; 'name ASC, id ASC',
];
$orderBy = $sortOptions[$requestedSort] ?? $sortOptions['newest'];

$sql = 'SELECT id, name FROM products ORDER BY ' . $orderBy;
$stmt = $pdo-&gt;query($sql);</code></pre>
<p>Only the fixed fragments from the allowlist enter the SQL text. Never use a user's raw column name or sort direction as the fallback. Validation can reject unknown values, while a safe default keeps the query structure controlled.</p>

<h2>Build an IN list with one placeholder per value</h2>
<p>A single placeholder cannot represent an entire list of values. Generate the correct number of placeholders from the number of items, then bind each value separately:</p>
<pre><code>$ids = [12, 24, 37];

if ($ids === []) {
    return []; // Define the empty-filter behavior explicitly.
}

$marks = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo-&gt;prepare(
    "SELECT id, name FROM products WHERE id IN ($marks)"
);
$stmt-&gt;execute($ids);
$products = $stmt-&gt;fetchAll();</code></pre>
<p>The SQL fragment is generated only from the integer count, while each ID remains a bound value. Decide what an empty list means for the application—no results, no filter, or a validation error—and handle it before building the query. Also enforce a reasonable maximum list length to control resource use.</p>

<h2>Parameterization is not input validation</h2>
<p>Binding prevents input from becoming SQL syntax, but it does not guarantee that the value is meaningful or allowed. Validate types, ranges, lengths, and business rules. For example, bind a page size safely and still cap it to an application-approved maximum. Check that an account identifier belongs to the current user's authorized scope. Authorization must be enforced independently of SQL injection defenses.</p>
<p>Wildcards are another example: binding a value for <code>LIKE</code> prevents it from changing query structure, but characters such as <code>%</code> and <code>_</code> still have wildcard meaning within the pattern. If the feature is intended to search those characters literally, escape them according to the database and query's documented pattern rules.</p>

<h2>Common mistakes to avoid</h2>
<ul>
<li><strong>Escaping by hand:</strong> manual quoting is database-specific and easy to get wrong. Prefer the driver's parameter API.</li>
<li><strong>Preparing a concatenated query:</strong> <code>prepare()</code> only helps when user values remain outside the SQL string and are bound separately.</li>
<li><strong>Binding identifiers:</strong> choose table, column, and sort fragments from strict fixed allowlists.</li>
<li><strong>Assuming one marker expands to a list:</strong> create one marker per value for <code>IN (...)</code> and bind each value.</li>
<li><strong>Trusting stored procedures automatically:</strong> a procedure that builds and executes unsafe dynamic SQL can still be injectable.</li>
<li><strong>Relying on validation alone:</strong> input validation supports application rules, but it does not replace parameterization for SQL values.</li>
</ul>

<h2>Test the data boundary</h2>
<p>For each query that uses user-controlled data, review where the SQL text is formed and where each value is bound. Include edge cases such as apostrophes, empty input, unexpected sort keys, large lists, and characters meaningful to <code>LIKE</code>. Tests should verify the expected result and ensure invalid structural choices fall back or fail safely. Avoid logging full sensitive values while troubleshooting database calls.</p>
<p>Use the query builder or ORM parameter API correctly if one is already part of the application. Abstractions do not make unsafe raw-query concatenation safe. Keep query structure under application control, bind data values, and apply validation and authorization as separate checks.</p>

<h2>References and related learning</h2>
<ul>
<li><a href="https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html">OWASP SQL Injection Prevention Cheat Sheet</a></li>
<li><a href="https://www.php.net/manual/en/pdo.prepared-statements.php">PHP PDO prepared statements</a></li>
<li><a href="https://www.php.net/manual/en/pdo.prepare.php">PHP PDO::prepare and placeholder limitations</a></li>
</ul>
<p>For more database fundamentals, continue with our guides to <a href="blogs/post?slug=sql-transactions-isolation-guide">SQL transactions and isolation</a> and <a href="blogs/post?slug=sql-indexes-query-plans-guide">SQL indexes and query plans</a>.</p>
HTML
];
