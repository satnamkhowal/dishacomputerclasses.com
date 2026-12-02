<?php
return [
    'intro' => 'Rate limits protect shared API capacity, but a useful design must tell clients what happened and how to recover. This guide explains HTTP 429 responses, Retry-After, limit dimensions, safe backoff, and practical server and client choices.',
    'body_html' => <<<'HTML'
<p>An API that accepts unlimited requests from every caller can become unreliable for everyone. A rate limit sets a boundary on request volume or concurrency and helps a service share capacity. The important design question is not only how to block excess traffic, but how to communicate the limit so a legitimate client can slow down and continue.</p>

<h2>What a 429 response communicates</h2>
<p>HTTP status <code>429 Too Many Requests</code> indicates that the client has sent too many requests in a given amount of time. The response may include <code>Retry-After</code> to indicate when the client should try again. The status-code specification intentionally leaves the counting policy and caller identity to the service: limits might be scoped per account, credential, resource, or service. That means a client should follow the API's documented policy rather than assume every endpoint shares one counter.</p>
<p>A useful error response says the request was throttled, when a retry is appropriate, and where to find limit details. Avoid returning internal implementation information such as database keys or another customer's usage. If the API provides remaining-quota headers, document their meaning and whether they are estimates; they are not a substitute for a clear 429 response.</p>

<h2>Choose a limit that matches the resource</h2>
<p>There is no single request-per-minute number that fits every service. A read-only lookup may be cheap, while a report-generation endpoint or bulk write may consume more CPU, storage, or downstream capacity. Limits can therefore account for different dimensions such as requests, concurrent work, bytes, or cost-weighted operations.</p>
<ul>
<li><strong>Per identity:</strong> apply a limit to an authenticated account, API key, or another documented principal. This helps separate tenants, but shared keys can cause one client to affect another.</li>
<li><strong>Per resource or operation:</strong> protect expensive endpoints without penalizing unrelated lightweight reads.</li>
<li><strong>Global capacity:</strong> add a service-wide safeguard for incidents and demand spikes. A global guard should not replace fair tenant-level limits.</li>
<li><strong>Burst and sustained rate:</strong> permit a short burst while bounding longer-term consumption, if the workload needs that behavior.</li>
</ul>
<p>Document the scope, measurement window, burst behavior, and reset policy in plain language. If limits change, clients should still be able to recover from a 429 using the response and published contract.</p>

<h2>Interpret Retry-After correctly</h2>
<p>The <code>Retry-After</code> field can contain either an HTTP date or a non-negative number of seconds. For example:</p>
<pre><code>HTTP/1.1 429 Too Many Requests
Retry-After: 30
Content-Type: application/json

{"error":"rate_limit_exceeded","message":"Try again later."}</code></pre>
<p>In that example, the client waits at least 30 seconds before retrying. If the field contains a date, the client compares it with the current time. Account for clock differences and never retry before the indicated minimum. If the service omits the field, use a bounded backoff policy that increases the delay between attempts.</p>

<h2>Use bounded backoff, not a retry storm</h2>
<p>When thousands of clients all retry at the same fixed interval, they can create a synchronized burst as soon as the interval expires. Exponential backoff with random jitter spreads retries out: each failure increases the delay up to a maximum, with a random component so clients do not all wake at once. Keep retries bounded by a maximum attempt count or an overall deadline.</p>
<pre><code>delay = min(base_delay * 2 ** attempt, max_delay)
wait = random_between(0, delay)
sleep(wait)
retry_if_policy_allows()</code></pre>
<p>This is pseudocode, not a universal formula. When a valid <code>Retry-After</code> value is present, honor it as a minimum; a client can add jitter after that minimum if appropriate. Do not retry a request indefinitely, and do not automatically replay a non-idempotent operation unless the API provides a safe deduplication mechanism. A timeout or throttle response does not prove that every operation is safe to repeat.</p>
<p>Retries also need a budget. Underlying HTTP libraries, service clients, and application code can each retry, multiplying the total attempts. Choose one clear layer to own retry policy or coordinate budgets across layers. Make retry behavior visible in logs and metrics so a retry loop does not masquerade as normal traffic.</p>

<h2>Server-side implementation checklist</h2>
<ol>
<li>Define the identity and resource scope for each limit, including how anonymous traffic is treated.</li>
<li>Choose a measurement policy that fits the endpoint: a fixed window, rolling window, token bucket, or concurrency cap each has different behavior at boundaries and bursts.</li>
<li>Return 429 when the policy declines a request, and include a useful explanation plus <code>Retry-After</code> when a reasonable retry time is known.</li>
<li>Apply limits consistently across server instances. A per-process counter can multiply the allowance when traffic is distributed across several instances.</li>
<li>Keep limit storage and decision logic efficient. Throttling itself should not become a costly bottleneck during an overload.</li>
<li>Monitor allowed requests, rejected requests, retry traffic, and latency by endpoint and tenant, while protecting sensitive identifiers in logs.</li>
</ol>
<p>The choice of algorithm depends on product behavior and infrastructure. A fixed window is straightforward but can allow a burst around a window boundary. A rolling window can smooth boundaries at additional cost. A token bucket can model bursts plus an average refill rate. A concurrency limit is useful when the main risk is too many expensive jobs running simultaneously. Explain the observable contract separately from internal mechanics so the implementation can evolve safely.</p>

<h2>Client-side recovery checklist</h2>
<ul>
<li>Read the HTTP status and documented error code; do not treat every 4xx response as retryable.</li>
<li>Honor a valid <code>Retry-After</code> value, or use bounded exponential backoff with jitter if it is absent.</li>
<li>Preserve the original request parameters and authentication context when retrying.</li>
<li>Retry only when the operation is safe according to its HTTP semantics or the API's explicit idempotency contract.</li>
<li>Stop after the retry budget or request deadline, surface a useful error, and avoid retrying after the user has cancelled the operation.</li>
<li>Record attempt count and final outcome without logging secrets or full sensitive payloads.</li>
</ul>

<h2>Test the contract, not just the happy path</h2>
<p>Test a request just below the configured limit, the first request above it, a retry before and after the indicated wait, malformed or missing retry guidance, and simultaneous clients sharing the same identity. Also test that independent tenants do not unexpectedly share a counter and that the global safeguard behaves as documented. Load tests should include bursts and sustained traffic, since those reveal different failure modes.</p>
<p>A rate limit is most useful when clients can understand it and recover without amplifying load. Define scope, return a clear 429, communicate a retry time when possible, and keep retries bounded and safe. For the related distinction between safe and idempotent HTTP operations, see our <a href="blogs/post?slug=http-api-methods-guide">HTTP methods and retry semantics guide</a>.</p>

<h2>References</h2>
<ul>
<li><a href="https://www.rfc-editor.org/rfc/rfc6585.html#section-4">RFC 6585, Section 4: 429 Too Many Requests</a></li>
<li><a href="https://www.rfc-editor.org/rfc/rfc9110.html#section-10.2.3">RFC 9110, Section 10.2.3: Retry-After</a></li>
</ul>
HTML
];
