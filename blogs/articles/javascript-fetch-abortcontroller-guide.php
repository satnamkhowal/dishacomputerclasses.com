<?php
return [
    'intro' => 'AbortController lets JavaScript cancel a fetch request when a user changes a search, leaves a screen, or a timeout expires. This guide explains signal lifetimes, AbortError handling, races between results, and cleanup patterns for responsive interfaces.',
    'body_html' => <<<'HTML'
<p>A search box can start a request for every query. If an earlier request takes longer than a later one, its stale response may arrive last and overwrite current results. Cancelling work that is no longer needed saves resources and helps keep the interface aligned with the user’s latest action. The Fetch API accepts an <code>AbortSignal</code> that an <code>AbortController</code> can trigger.</p>
<h2>Pass a signal to fetch</h2>
<pre><code>const controller = new AbortController();

try {
  const response = await fetch("/api/search?q=css", {
    signal: controller.signal
  });

  if (!response.ok) {
    throw new Error(`Request failed: ${response.status}`);
  }

  const results = await response.json();
  renderResults(results);
} catch (error) {
  if (error.name === "AbortError") {
    // Expected when this request is intentionally cancelled.
  } else {
    showError(error);
  }
}</code></pre>
<p>Call <code>controller.abort()</code> to abort work using its signal. An aborted fetch rejects, commonly with an <code>AbortError</code>. If cancellation happens after the response arrives but while its body is being read, body consumption may also reject. Handle cancellation around the entire request and parsing path.</p>
<h2>Keep one controller for the current search</h2>
<p>For type-ahead search, keep the latest controller outside the handler. Abort its request before starting a replacement, then store a fresh controller. A signal is single-use: once aborted, do not reuse it for the next request.</p>
<pre><code>let currentSearch;

async function search(query) {
  currentSearch?.abort();

  const controller = new AbortController();
  currentSearch = controller;

  try {
    const response = await fetch(
      `/api/search?q=${encodeURIComponent(query)}`,
      { signal: controller.signal }
    );
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const items = await response.json();

    // Do not let obsolete work update current UI.
    if (currentSearch !== controller) return;
    renderResults(items);
  } catch (error) {
    if (error.name !== "AbortError") showError(error);
  }
}</code></pre>
<p>Cancellation is not a substitute for checking which request is current. Some work may finish before the abort takes effect, so guarding the UI update with request identity makes the intent explicit. Also remember that aborting the browser request does not guarantee that a server has stopped processing work it already received.</p>
<h2>Combine cancellation with a timeout</h2>
<p>In modern browsers, <code>AbortSignal.timeout(milliseconds)</code> creates a signal that aborts after a time limit. <code>AbortSignal.any([...])</code> can combine it with a user-controlled signal:</p>
<pre><code>const controller = new AbortController();
const timeout = AbortSignal.timeout(5000);
const signal = AbortSignal.any([controller.signal, timeout]);

try {
  const response = await fetch("/api/report", { signal });
  return await response.json();
} catch (error) {
  if (error.name === "TimeoutError") {
    showError(new Error("The request took too long."));
  } else if (error.name === "AbortError") {
    // User navigated away or cancelled.
  } else {
    showError(error);
  }
}</code></pre>
<p>If the browser support target does not include these static methods, use a controller and a timer, and clear the timer when the operation settles. Keep timeout errors distinct from user cancellation so the UI can respond appropriately.</p>
<h2>Cancel when a component is removed</h2>
<p>When a page or component owns a request, its lifetime is a natural cancellation boundary. In a framework, abort pending requests in the effect cleanup or component teardown. For event listeners, the same signal can also remove listeners when aborted, which helps tie event subscriptions to a lifecycle.</p>
<p>Do not silently treat every failure as cancellation. Network errors, non-success HTTP responses, invalid JSON, and timeouts need their own handling. Fetch does not reject merely because the server returned an HTTP error status, so check <code>response.ok</code> before reading application data.</p>
<h2>Test the edge cases</h2>
<ul><li>Type quickly and confirm only the latest result is rendered.</li><li>Navigate away while the request is pending and make sure no stale UI update occurs.</li><li>Abort while reading a response body, not only before response headers arrive.</li><li>Distinguish intentional abort, timeout, HTTP error status, and network failure.</li><li>Verify that each new request receives a new controller and signal.</li></ul>
<p>Use cancellation when work has become irrelevant, and use a request identity check to protect UI state. Together they make search, route changes, and other asynchronous interactions more predictable without pretending that a client abort rolls back server-side work.</p>
HTML,
];
