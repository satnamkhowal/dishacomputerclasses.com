<?php
return [
    'intro' => 'HTTP method semantics affect API safety, retries, caching, and client behavior. GET and POST are not interchangeable labels: safe methods are intended to read, while idempotent methods can be repeated without changing the intended server result. This practical guide explains common methods and response codes using the HTTP Semantics standard.',
    'body_html' => <<<'HTML'
<h2>Safe and idempotent describe different things</h2>
<p>A <em>safe</em> method is defined as read-only from the client's requested point of view. An <em>idempotent</em> method has the same intended server effect when the same request is applied more than once. Idempotency does not mean every response must be byte-for-byte identical; logs and timestamps may still change.</p>
<p>Under HTTP semantics, GET, HEAD, and OPTIONS are safe and idempotent. PUT and DELETE are idempotent but not safe. POST is neither safe nor idempotent by default. PATCH does not have a general guarantee of idempotency; it depends on the patch operation and API design.</p>

<h2>Choose a method that matches the operation</h2>
<ul>
<li><strong>GET:</strong> retrieve a representation. Do not make a GET link perform a state-changing action; browsers, crawlers, caches, or prefetchers may request it automatically.</li>
<li><strong>POST:</strong> submit data for processing or create a subordinate resource when the server assigns its identifier. Repeating a POST can create duplicate effects unless the API provides an explicit deduplication mechanism.</li>
<li><strong>PUT:</strong> create or replace the state of the resource at the target URI. Repeating the same intended replacement should not create additional effects.</li>
<li><strong>PATCH:</strong> apply a partial modification. Whether it is idempotent depends on the patch document; “set quantity to 4” can be repeatable, while “increment quantity by 1” is not.</li>
<li><strong>DELETE:</strong> request removal of the target resource. Repeating the request should leave the intended state—resource absent—unchanged, though the server may return a different response the second time.</li>
</ul>
<p>Use the method to describe the action, and the URI to identify the resource. A route such as <code>/orders/42</code> can be read with GET, replaced with PUT, or removed with DELETE, while the method communicates the intended operation.</p>

<h2>Retry only when the operation is safe to repeat</h2>
<p>Networks can fail after a server has applied a request but before the client receives the response. If the request used an idempotent method, the client can generally retry it without changing the intended result. A non-idempotent POST should not be retried blindly: the first request may already have created a payment or order.</p>
<p>For operations that use POST but need retry protection, APIs commonly define an idempotency key or another deduplication token. The server must store and enforce that key consistently; merely adding a request header without server-side behavior does not make an operation idempotent. Confirm the API's contract before retrying after a timeout.</p>

<h2>Return a status code that says what happened</h2>
<table>
<thead><tr><th>Code</th><th>Meaning</th><th>Typical use</th></tr></thead>
<tbody>
<tr><td>200 OK</td><td>Request succeeded; a representation may be returned.</td><td>Successful read or update with a response body.</td></tr>
<tr><td>201 Created</td><td>Request succeeded and created a resource.</td><td>Return the new resource, often with a <code>Location</code> header.</td></tr>
<tr><td>202 Accepted</td><td>Accepted for processing, but not completed yet.</td><td>Background job; include a way to check its status.</td></tr>
<tr><td>204 No Content</td><td>Request succeeded and there is no response content.</td><td>Successful deletion or update with no body.</td></tr>
<tr><td>400 Bad Request</td><td>The request cannot be processed due to a client-side problem.</td><td>Malformed syntax or invalid framing.</td></tr>
<tr><td>401 Unauthorized</td><td>Valid authentication credentials are missing or unacceptable.</td><td>Authentication is required or failed.</td></tr>
<tr><td>403 Forbidden</td><td>The server understood but refuses the request.</td><td>Authenticated caller lacks permission.</td></tr>
<tr><td>404 Not Found</td><td>No current representation was found, or the server will not disclose one.</td><td>Unknown resource identifier.</td></tr>
<tr><td>409 Conflict</td><td>The request conflicts with the current resource state.</td><td>Duplicate or incompatible state transition.</td></tr>
<tr><td>422 Unprocessable Content</td><td>The content type and syntax are understood, but its instructions cannot be processed.</td><td>Well-formed body with a domain validation error.</td></tr>
</tbody>
</table>
<p>Frameworks and API conventions can refine how these codes are used, so keep one consistent contract. Do not return 200 for every outcome: clients need to distinguish success, accepted-but-pending work, authentication failures, missing resources, and validation errors.</p>

<h2>Common API design mistakes</h2>
<ul>
<li>Putting a delete or purchase action behind GET, which can be triggered by automated retrieval.</li>
<li>Assuming every request can be retried after a timeout. Check method semantics and the endpoint's documented contract.</li>
<li>Calling PUT “create only” or “update only” without defining what happens when the target exists or is absent.</li>
<li>Returning 201 without identifying the created resource when the client needs to find it.</li>
<li>Returning 202 while implying the job is already complete.</li>
<li>Using 401 and 403 interchangeably. 401 is about authentication; 403 is refusal despite understanding the request.</li>
</ul>

<h2>Practical checklist</h2>
<ul>
<li>Choose the method based on the requested action, not on convenience.</li>
<li>Keep safe methods free of requested state changes.</li>
<li>Document whether an endpoint is idempotent and how clients may retry it.</li>
<li>Use deduplication for non-idempotent operations that must survive client retries.</li>
<li>Return a status code and response body that accurately describe the result and next step.</li>
<li>Test duplicate requests, timeouts, and repeated deletes or updates against the API contract.</li>
</ul>
<p>Clear HTTP semantics make APIs easier to operate under retries and failures. Start by defining what repeating the request is allowed to do, then choose a method and response that make that behavior visible to clients.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://www.rfc-editor.org/rfc/rfc9110.html#section-9.2">RFC 9110: Safe and idempotent methods</a></li>
<li><a href="https://www.rfc-editor.org/rfc/rfc9110.html#section-15">RFC 9110: Status codes</a></li>
</ul>
HTML,
];
?>