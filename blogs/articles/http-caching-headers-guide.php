<?php
return [
    'intro' => 'HTTP caching can reduce repeat downloads while keeping changing content fresh. Learn how Cache-Control, ETag, conditional requests, and 304 responses work together, and choose directives based on whether a response is public, private, or sensitive.',
    'body_html' => <<<'HTML'
<p>A browser that caches a response can often avoid downloading the same bytes again. A shared cache or CDN may serve a reusable response to multiple users. These benefits depend on clear HTTP rules: how long a response is fresh, whether it may be stored, and how a stale copy can be checked against the origin.</p>
<h2>Freshness and validation are different</h2>
<p>Freshness says whether a stored response can be reused without contacting the origin. Validation checks whether a stale response is still current. <code>Cache-Control: max-age=...</code> primarily sets a freshness lifetime. An <code>ETag</code> or <code>Last-Modified</code> value can help validate a response once it becomes stale.</p>
<p>For example, a versioned static asset can be cached for a long time when its URL changes whenever its contents change:</p>
<pre><code>Cache-Control: public, max-age=31536000, immutable</code></pre>
<p>Use this only when the URL is genuinely versioned or fingerprinted. If the file can change while its URL stays the same, a long freshness lifetime may keep users on old content.</p>
<h2>Choose directives for the kind of response</h2>
<ul>
<li><code>public</code> allows shared caches to store a response where other rules permit it. Use it only when the response is safe to reuse across users.</li>
<li><code>private</code> restricts storage to a private cache, such as a user’s browser, and prevents shared caches from reusing that response.</li>
<li><code>no-cache</code> does not mean “do not store.” It means a stored response must be validated before reuse.</li>
<li><code>no-store</code> tells caches not to store the response. Use for data that should not be retained by caches; it does not replace access control or erase copies already made.</li>
<li><code>max-age</code> sets the freshness lifetime in seconds for a response.</li>
</ul>
<p>For a frequently changing page that is safe to retain but must be checked before reuse, a policy might include <code>Cache-Control: no-cache</code>. For sensitive account data, consider <code>private, no-store</code> according to the application’s threat model. Choose the policy at the server based on the response content, not just the URL path.</p>
<h2>Use validators for efficient revalidation</h2>
<p>An entity tag identifies a representation version. A client with a stale response can send its saved tag in <code>If-None-Match</code>. If the representation is unchanged, the server can return <code>304 Not Modified</code> with no response body, and the cache can reuse its stored copy. If it changed, the server sends a new <code>200</code> response and a new validator.</p>
<pre><code>Response:
ETag: "catalog-v17"
Cache-Control: public, max-age=60

Later request:
If-None-Match: "catalog-v17"

Unchanged response:
304 Not Modified</code></pre>
<p>ETags may be strong or weak. A strong tag represents byte-for-byte equivalence; a weak tag, prefixed by <code>W/</code>, indicates semantic equivalence where byte identity is not required. Servers should generate validators consistently for the representation they send. Content negotiation and compression can affect which representation is being validated.</p>
<h2>What Last-Modified adds</h2>
<p><code>Last-Modified</code> records a modification time. A client can later send <code>If-Modified-Since</code>; an unchanged resource can receive a <code>304</code>. Timestamp precision and clocks make this validator less exact than an ETag in some cases. Servers can provide both validators; clients and intermediaries use conditional request rules to select the appropriate check.</p>
<h2>Account for shared caches and variation</h2>
<p>A shared cache must not accidentally serve one user’s personalized response to another. Mark user-specific responses <code>private</code> or <code>no-store</code> as appropriate, and avoid mixing authorization, cookies, and public cache rules carelessly. The <code>Vary</code> header tells caches which request headers distinguish representations, such as language or accepted encoding. Excessive variation can reduce cache reuse, so include only dimensions that actually change the response.</p>
<p>Do not assume a response is uncacheable just because the server omitted Cache-Control. HTTP caches can apply heuristic freshness in some circumstances. Set an explicit policy for important resources and inspect the actual response headers in developer tools or with an HTTP client.</p>
<h2>Debug caching step by step</h2>
<ol>
<li>Inspect the response’s <code>Cache-Control</code>, <code>ETag</code>, <code>Last-Modified</code>, and <code>Vary</code> headers.</li>
<li>Check whether the response is fresh or whether the browser sends a conditional request.</li>
<li>Look for <code>If-None-Match</code> or <code>If-Modified-Since</code> on the request and a matching <code>304</code> response.</li>
<li>Check the URL and any version fingerprint before concluding that a long-lived asset is stale.</li>
<li>Test personalized and anonymous requests separately, including language or encoding variants.</li>
</ol>
<p>Good caching is a contract between the server and every cache on the path. Set freshness deliberately, use validators for revalidation, and treat user-specific data as a separate policy decision. A <code>304</code> saves a body transfer, but it still involves a request to validate; it is not the same as a fresh cache hit.</p>
HTML,
];
