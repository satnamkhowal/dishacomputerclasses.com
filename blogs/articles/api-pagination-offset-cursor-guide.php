<?php
return [
    'intro' => 'Pagination keeps collection endpoints responsive as data grows, but the choice between offsets and continuation tokens affects ordering, performance, and what clients must preserve between requests. This guide compares the approaches and gives a practical checklist for designing and consuming paginated APIs.',
    'body_html' => <<<'HTML'
<p>Returning an entire collection in one response can create large payloads, slow queries, and brittle clients. Pagination sets a manageable upper bound on each response and gives a client a defined way to continue. The two common designs are numbered pages built with offsets and continuation cursors built around a position in the ordered result set.</p>

<h2>Start with a stable order</h2>
<p>Before choosing a paging mechanism, decide which records are in the collection and define an order that is deterministic. Sorting only by a timestamp is often insufficient because multiple records can share the same timestamp. Add a unique tie-breaker such as an ID so every item has one position.</p>
<p>For example, a PostgreSQL query might use <code>ORDER BY created_at DESC, id DESC</code>. The exact syntax depends on the database, but the principle applies to any API: every page must use the same filter and ordering rules. Without a unique order, an item can appear twice or disappear between pages even when the collection has not changed.</p>

<h2>Offset pagination: simple pages and direct jumps</h2>
<p>An offset request says how many ordered rows to skip and how many to return. In PostgreSQL, a request for the third group of 20 might look like:</p>
<pre><code>SELECT id, title, created_at
FROM articles
ORDER BY created_at DESC, id DESC
LIMIT 20 OFFSET 40;</code></pre>
<p>This maps naturally to page numbers and supports a “jump to page 8” interface. It is often a reasonable choice for small, relatively stable result sets, administrative tables, or interfaces where page-number navigation is important.</p>
<p>There are two trade-offs. First, a large offset may be costly because the database still has to compute rows that it skips. Second, inserts or deletes before the current offset can shift the boundaries: a client that requests page 1 and then page 2 may see a duplicate or miss a record if the collection changes between requests. A unique <code>ORDER BY</code> makes each individual query predictable, but it does not freeze the collection across multiple requests.</p>

<h2>Cursor pagination: continue after a position</h2>
<p>A cursor identifies where the previous response ended. With keyset pagination, the next query asks for rows after the last sort key rather than counting from the beginning. If the order is newest first by <code>created_at</code> and <code>id</code>, the next page can use a matching comparison:</p>
<pre><code>SELECT id, title, created_at
FROM articles
WHERE (created_at, id) &lt; (:last_created_at, :last_id)
ORDER BY created_at DESC, id DESC
LIMIT 20;</code></pre>
<p>This tuple comparison is a PostgreSQL example; other databases may require an equivalent expression. The comparison direction must match the sort direction, and the cursor must carry every sort value needed to resume. A cursor can avoid the growing skip work associated with deep offsets and is often a better fit for feeds, event streams, or large collections.</p>
<p>Many public APIs expose an opaque <code>page_token</code> instead of raw sort values. The server returns a <code>next_page_token</code>, and the client sends it back on the next request. The token should represent continuation state, not grant access: authenticate and authorize every request as usual. Keep filters and sort options unchanged while following a token unless the API explicitly documents otherwise. Tokens may expire, so clients should be prepared to restart the listing when the server says one is invalid.</p>

<h2>Design the response contract clearly</h2>
<p>A predictable API contract answers four questions: what is the maximum page size, how does a client request the next page, how does the response signal completion, and which request parameters must remain the same? A common shape is <code>?page_size=20&amp;page_token=...</code> with a response containing <code>items</code> and <code>next_page_token</code>. If the token is absent or empty, the API can define that there is no next page.</p>
<p>Document whether the service may return fewer items than requested. It can do so because of server limits, filtering, or a time budget; therefore, do not infer that a short page is always the last page. Follow the continuation field. Also define a sensible default and maximum page size, reject invalid negative values, and cap oversized requests so a client cannot ask the server for an unbounded response.</p>
<p>A total count is optional. Computing an exact count can be expensive on a large or frequently changing collection, and a count may be stale by the time the client reaches the last page. Include one only when the product needs it, and document whether it is exact, estimated, or tied to a snapshot.</p>

<h2>Consume pages without gaps or runaway loops</h2>
<ol>
<li>Send the documented filters, sort order, and requested page size.</li>
<li>Process each item in the response, then read the documented continuation token or link.</li>
<li>Stop only when the API's end-of-collection signal says there is no next page.</li>
<li>For long-running exports, persist the token and relevant query parameters, and handle token expiry or transient errors according to the API contract.</li>
<li>Use a request limit, retry policy, and duplicate-safe processing when the job may be restarted.</li>
</ol>
<p>Cursor pagination can reduce boundary shifts caused by new rows inserted before the cursor, but it does not automatically provide a consistent snapshot. Updates to sort keys, deletions, permissions, or records added later can still affect what a client observes. If an export must represent one precise point in time, the API needs an explicit snapshot or versioning mechanism.</p>

<h2>Choose based on the user journey</h2>
<table>
<thead><tr><th>Need</th><th>Likely fit</th><th>Watch for</th></tr></thead>
<tbody>
<tr><td>Jump to a numbered page</td><td>Offset and limit</td><td>Deep offsets and shifting results</td></tr>
<tr><td>Walk a large or changing feed forward</td><td>Cursor or keyset token</td><td>Stable sort keys and token handling</td></tr>
<tr><td>Export one consistent snapshot</td><td>Cursor plus snapshot/version support</td><td>A cursor alone is not a snapshot</td></tr>
<tr><td>Simple, small, mostly static list</td><td>Either; choose the simplest contract</td><td>Always document bounds and ordering</td></tr>
</tbody>
</table>
<p>There is no universal winner. Keep offset pagination where direct page jumps are useful and data volume is manageable. Prefer a cursor for deep sequential traversal, while designing stable ordering and a clear token contract. For more lessons on backend API design, explore the <a href="courses.php">Disha Computer Classes course catalog</a>.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://google.aip.dev/158">Google AIP-158: Pagination</a> describes page size, page tokens, continuation responses, and token opacity for Google-style APIs.</li>
<li><a href="https://www.postgresql.org/docs/current/queries-limit.html">PostgreSQL documentation: LIMIT and OFFSET</a> explains ordering requirements and the cost of skipped rows in PostgreSQL queries.</li>
</ul>
HTML
];
