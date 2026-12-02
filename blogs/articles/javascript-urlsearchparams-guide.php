<?php
return [
    'intro' => 'URLSearchParams provides a safer, clearer way to read and build query strings in JavaScript. Learn how to parse values, preserve repeated keys, update URLs, handle encoding correctly, and validate untrusted parameters before using them.',
    'body_html' => <<<'HTML'
<p>Query strings carry filters, search terms, pagination, and other state in a URL. Splitting them by <code>&amp;</code> and <code>=</code> seems simple, but percent encoding, repeated keys, and spaces quickly make manual parsing error-prone. The URL and URLSearchParams APIs handle the format for you.</p>
<h2>Parse a URL using URL.searchParams</h2>
<pre><code>const url = new URL(window.location.href);
const params = url.searchParams;

const query = params.get("q") ?? "";
const pageText = params.get("page");
const page = Number(pageText);

if (!Number.isInteger(page) || page < 1) {
  // Use a safe default or show a validation message.
}</code></pre>
<p><code>get()</code> returns the first value for a key, or <code>null</code> when it is missing. Query parameters are user-controlled input. Convert and validate them before using them as page numbers, sort fields, database filters, or navigation destinations.</p>
<h2>Repeated parameters need explicit handling</h2>
<p>A URL can contain the same key more than once, such as <code>?tag=css&amp;tag=html</code>. <code>get("tag")</code> returns the first value. Use <code>getAll("tag")</code> to read every value, or iterate over <code>params</code> to inspect all key-value pairs.</p>
<pre><code>const tags = params.getAll("tag");
for (const tag of tags) {
  addTagFilter(tag);
}</code></pre>
<p>Choose a rule for duplicates based on your application contract: accept a list, use the first, use the last, or reject ambiguous input. Do not assume a parameter appears only once if clients can construct the URL.</p>
<h2>Build and update parameters</h2>
<p>Create a <code>URL</code> object and modify its <code>searchParams</code>. Use <code>set()</code> for a single value, which replaces existing values for that key, and <code>append()</code> when another value should be added.</p>
<pre><code>const url = new URL("/courses", window.location.origin);
url.searchParams.set("q", "web development");
url.searchParams.append("level", "beginner");
url.searchParams.append("level", "intermediate");

history.replaceState(null, "", url);</code></pre>
<p>Use <code>delete()</code> to remove a filter and <code>has()</code> to check whether a key is present. When modifying the current URL, decide whether to use <code>pushState</code> (adds a history entry) or <code>replaceState</code> (updates the current entry). For substantial navigation state, ensure the page also handles back and forward navigation.</p>
<h2>Let the API encode values</h2>
<p>Pass decoded values to <code>set()</code> and <code>append()</code>; the API handles serialization. Avoid manually concatenating a dynamic string into the constructor, since a literal plus sign in form-style query syntax is interpreted as a space. Passing a value to <code>append()</code> preserves the value and encodes it for the query string.</p>
<pre><code>const params = new URLSearchParams();
params.append("token", "A+B/C");
const queryString = params.toString();</code></pre>
<p><code>toString()</code> returns the query string without a leading question mark. Spaces serialize as <code>+</code> under the form URL-encoding rules. Re-serializing a URL may normalize encoding and character choices; do not expect the exact original query-string bytes to remain unchanged.</p>
<h2>Safely use query values</h2>
<p>Encoding protects the URL structure; it does not make a value trusted or safe for every context. Validate allowed values, bound list sizes, and use allowlists for choices such as sort fields. Never treat a query value as authorization. Do not insert it into HTML with <code>innerHTML</code>; use text nodes or context-appropriate escaping. On the server, validate again because clients can bypass browser-side checks.</p>
<h2>Test practical edge cases</h2>
<ul><li>Missing, empty, malformed, and out-of-range values.</li><li>Repeated keys and the difference between <code>get()</code> and <code>getAll()</code>.</li><li>Spaces, plus signs, ampersands, Unicode, and percent-encoded data.</li><li>Whether changing filters should create a browser history entry.</li><li>Whether the server and client agree on duplicate-value behavior.</li></ul>
<p>Use URLSearchParams for structured query manipulation, define how duplicate keys work, and validate every value at the point it is used. That keeps links readable while avoiding fragile manual parsing and accidental trust in URL input.</p>
HTML,
];
