<?php
return [
    'intro' => 'Content Security Policy (CSP) gives browsers rules for which scripts, styles, images, and other resources a page may load. This practical guide covers a safe rollout, nonce and hash strategies, report-only testing, common breakage, and what CSP cannot replace.',
    'body_html' => <<<'HTML'
<p>A cross-site scripting flaw can let injected content run in a visitor’s browser. Content Security Policy adds a browser-enforced layer that can restrict which scripts and other resources a page may execute or load. A useful policy must match the application’s real dependencies, so introducing one without observing existing behavior can unexpectedly break a site.</p>
<h2>Start with a policy that reflects your page</h2>
<p>The <code>Content-Security-Policy</code> response header is the normal way to deliver an enforced policy. A directive such as <code>default-src</code> supplies a fallback for resource types without a more specific directive. More specific directives include <code>script-src</code>, <code>style-src</code>, <code>img-src</code>, <code>font-src</code>, <code>connect-src</code>, <code>frame-src</code>, and <code>object-src</code>.</p>
<pre><code>Content-Security-Policy:
  default-src 'self';
  script-src 'self';
  img-src 'self' https://images.example;
  object-src 'none';
  base-uri 'self'</code></pre>
<p>This is an illustrative starting shape, not a drop-in policy. Applications often use payment providers, analytics, embedded media, APIs, inline bootstrapping code, or a content delivery network. Inventory those dependencies and test the policy against real pages before enforcement. Avoid adding broad sources simply to silence a violation; allow only resources the application needs.</p>
<h2>Roll out with report-only mode</h2>
<p>Use the <code>Content-Security-Policy-Report-Only</code> response header to observe which resources a proposed policy would block without enforcing it. Configure a reporting endpoint if reports are useful, and review browser console messages and representative user flows. A report-only policy cannot be delivered through a <code>meta</code> element. If both report-only and enforced headers are present, the enforced policy still applies while the report-only policy records its own violations.</p>
<p>Test pages that use authentication, checkout, forms, embedded tools, and dynamically loaded scripts. Reports may include noisy or malicious requests, so aggregate them and avoid treating every report as a defect. After adjusting the policy, enforce it gradually and monitor real traffic.</p>
<h2>Use nonces or hashes for inline scripts</h2>
<p>A strict script policy can allow specific inline script elements without permitting every inline script. With a nonce, the server generates an unpredictable random value for each response, places it in the policy’s <code>script-src</code> directive, and adds the same value to trusted script elements. Reusing or making a nonce predictable weakens the protection.</p>
<pre><code>Content-Security-Policy: script-src 'nonce-RANDOM_PER_RESPONSE'

&lt;script nonce="RANDOM_PER_RESPONSE"&gt;
  initializePage();
&lt;/script&gt;</code></pre>
<p>For static inline code that does not change, a CSP hash can authorize the exact script bytes. Whitespace and capitalization affect the hash. Nonces and hashes apply to script or style elements; they do not authorize inline event-handler attributes such as <code>onclick</code>. Prefer event listeners in external scripts rather than event-handler attributes.</p>
<h2>Understand common directives and mistakes</h2>
<ul>
<li><code>default-src 'self'</code> is a fallback, not a complete inventory of every desired source. Add narrower directives where needed.</li>
<li><code>object-src 'none'</code> blocks plugin content such as object and embed resources.</li>
<li><code>base-uri</code> restricts which URLs a document’s base element may set.</li>
<li><code>connect-src</code> controls script-driven connections such as fetch, WebSocket, and EventSource.</li>
<li><code>frame-ancestors</code> controls which sites may embed the page; unlike many fetch directives, it cannot be delivered in a meta element.</li>
</ul>
<p>Do not use <code>'unsafe-inline'</code> as a quick fix for blocked inline scripts if the goal is to constrain script execution. Avoid relying on domain allowlists alone as a complete XSS defense: a permitted host may expose scripts that are unsafe to include. Keep policies understandable and test all legitimate third-party integrations.</p>
<h2>Know what CSP does not do</h2>
<p>CSP is a defense-in-depth control, not a replacement for output encoding, safe DOM APIs, input validation, authorization, or fixing the underlying injection flaw. It also does not guarantee that a permitted script is trustworthy. Keep third-party dependencies limited and reviewed, and use integrity checks where they fit the resource delivery model.</p>
<h2>Debug policy violations methodically</h2>
<ol>
<li>Read the browser console message to identify the blocked directive and resource URL.</li>
<li>Check whether the resource is genuinely required and whether the correct directive governs it.</li>
<li>Update the policy narrowly, then repeat the page and interaction tests.</li>
<li>Confirm report-only behavior separately from enforced behavior.</li>
<li>Check production headers and caching so a corrected policy reaches the intended pages.</li>
</ol>
<p>A good CSP is developed from observed application behavior, tested in report-only mode, and then enforced with a narrow set of trusted execution paths. The policy should reduce the impact of mistakes while the application continues to use safe coding practices as its primary defense.</p>
HTML,
];
