<?php
return [
    'intro' => 'Cross-Origin Resource Sharing (CORS) controls when browser scripts may read responses from another origin. This guide explains origins, preflight requests, response headers, credential rules, common errors, and why CORS is not an authentication system.',
    'body_html' => <<<'HTML'
<p>A browser page can request resources from another origin, but browser scripts are not automatically allowed to read every cross-origin response. Cross-Origin Resource Sharing (CORS) is the HTTP-header-based protocol that lets a server state which browser origins may read a response. It is enforced by browsers; command-line clients and server-to-server requests do not use the browser's same-origin policy in the same way.</p>

<h2>What counts as a different origin?</h2>
<p>An origin is the combination of scheme, host, and port. A page at <code>https://app.example.com</code> and an API at <code>https://api.example.com</code> are different origins even though they share a parent domain. A change from HTTPS to HTTP, a different hostname, or a different port also creates a different origin. Paths do not define an origin.</p>

<h2>Simple requests and preflight</h2>
<p>Some cross-origin requests can be sent without a preliminary permission check. For requests that are more involved—for example, one that uses a non-safelisted method or request header—the browser first sends a preflight request using <code>OPTIONS</code>. The preflight includes the requesting origin and asks which method and headers are allowed. The server's response can include:</p>
<ul>
<li><code>Access-Control-Allow-Origin</code> to identify the allowed origin or, for suitable non-credentialed requests, the wildcard <code>*</code>.</li>
<li><code>Access-Control-Allow-Methods</code> to list methods the browser may use.</li>
<li><code>Access-Control-Allow-Headers</code> to list request headers the browser may send.</li>
<li><code>Access-Control-Max-Age</code> to indicate how long a successful preflight result may be cached by the browser, subject to browser limits.</li>
</ul>
<p>After a successful preflight, the browser sends the actual request. The actual response still needs the appropriate CORS headers: approving the preflight alone does not make a later response readable. For requests that do not need preflight, the server still has to return the matching CORS response header or the browser will withhold the response from the calling script.</p>

<h2>Credentialed requests need an explicit origin</h2>
<p>When a browser request includes credentials such as cookies or HTTP authentication, the client and server must opt into that behavior. The server uses <code>Access-Control-Allow-Credentials: true</code> and must return a specific allowed origin in <code>Access-Control-Allow-Origin</code>; it cannot use <code>*</code> for a credentialed CORS response. A frontend option such as <code>credentials: 'include'</code> does not grant itself permission.</p>
<p>If a server dynamically reflects an approved origin from the request's <code>Origin</code> header, it should validate that origin against an explicit allowlist and send <code>Vary: Origin</code> so caches distinguish the responses. Do not reflect arbitrary origins. CORS is not a substitute for authentication, authorization, CSRF defenses, or careful cookie settings.</p>

<h2>A safe configuration workflow</h2>
<ol>
<li>List the exact browser origins that should access the API, including scheme and any non-default port.</li>
<li>Allow only the methods and request headers the feature requires.</li>
<li>Decide whether cookies or other credentials are needed; if not, avoid enabling them.</li>
<li>Return the policy headers on relevant responses, including errors, and handle preflight <code>OPTIONS</code> requests before normal endpoint logic rejects them.</li>
<li>For dynamic origin selection, use an allowlist and emit <code>Vary: Origin</code>.</li>
<li>Test from an actual browser at each intended origin, then inspect the network panel for the preflight and actual response.</li>
</ol>
<p>A public read-only endpoint may allow any origin with <code>Access-Control-Allow-Origin: *</code> if exposing the response to all websites is intended and credentials are not involved. For private data, prefer an explicit allowlist and enforce the user's access rights on every request. The CORS header controls browser access to the response; it does not prevent a request from being sent by non-browser tools.</p>

<h2>Diagnose common CORS errors</h2>
<table>
<thead><tr><th>Symptom</th><th>Likely cause</th><th>What to inspect</th></tr></thead>
<tbody>
<tr><td>Missing allow-origin header</td><td>The server or an intermediary did not add CORS headers.</td><td>Check the actual response, including error responses and redirects.</td></tr>
<tr><td>Preflight fails</td><td>OPTIONS handling or allowed method/header values do not match the browser's request.</td><td>Compare <code>Access-Control-Request-Method</code> and <code>Access-Control-Request-Headers</code> with the preflight response.</td></tr>
<tr><td>Wildcard with credentials</td><td>The response uses <code>*</code> while the browser request includes credentials.</td><td>Return a validated explicit origin and the credentials header, or stop sending credentials.</td></tr>
<tr><td>Works in curl but not in browser</td><td>curl does not enforce the browser's same-origin policy.</td><td>Reproduce from the actual page origin and inspect browser devtools.</td></tr>
</tbody>
</table>
<p>Keep the browser console's exact error and the network response together when debugging. The console message often points to a missing or mismatched header, while the network panel shows whether the failure occurred on OPTIONS or on the actual request. Avoid changing the policy to allow every origin as a quick fix unless public access is truly intended.</p>

<h2>Related API design reading</h2>
<p>CORS config is one part of reliable browser APIs. See our guides to <a href="blogs/post?slug=http-api-methods-guide">HTTP method semantics</a> and <a href="blogs/post?slug=api-rate-limiting-429-retry-after-guide">API rate limits and safe retries</a> for related request and response behavior.</p>
<h2>References</h2>
<ul>
<li><a href="https://fetch.spec.whatwg.org/#http-cors-protocol">WHATWG Fetch Standard: CORS protocol</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CORS">MDN: Cross-Origin Resource Sharing</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/Security/Practical_implementation_guides/CORS">MDN: CORS configuration security guide</a></li>
</ul>
HTML
];
