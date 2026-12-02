<?php
return [
    'intro' => 'Debouncing and throttling limit how often event-driven work runs, but they solve different timing problems. This guide compares the two patterns, gives reusable vanilla JavaScript examples, and covers cleanup, asynchronous search races, and when requestAnimationFrame is a better fit.',
    'body_html' => <<<'HTML'
<p>Typing, scrolling, resizing, and pointer movement can fire events far more often than an application needs to perform expensive work. Debouncing and throttling are two ways to control that work. They are related but not interchangeable: debounce waits for a pause, while throttle limits how frequently a callback can run during continued activity.</p>

<h2>Debounce waits for activity to pause</h2>
<p>A debounced function runs after calls have stopped arriving for a chosen delay. Each new call cancels the previous timer and starts a fresh one. This makes debounce useful when the latest value matters and intermediate values do not—for example, starting a search after the user pauses typing or recalculating a layout after resizing stops.</p>
<pre><code>function debounce(fn, wait) {
  let timer;

  return function (...args) {
    const context = this;
    clearTimeout(timer);

    timer = setTimeout(() =&gt; {
      fn.apply(context, args);
    }, wait);
  };
}

const searchAfterPause = debounce((query) =&gt; {
  search(query);
}, 300);

input.addEventListener('input', (event) =&gt; {
  searchAfterPause(event.target.value);
});</code></pre>
<p>The wrapper preserves the call's <code>this</code> value and arguments. Without that, a debounced object method may lose its expected receiver. Choose a delay based on the interaction and test it; a very long wait makes the interface feel unresponsive, while a very short wait may not reduce much work. A timer delay is a minimum scheduling delay, not a guarantee that the callback runs at an exact millisecond.</p>

<h2>Throttle allows periodic work during activity</h2>
<p>A throttled function runs at most once during each chosen interval. It is useful when updates should continue while an interaction is ongoing, such as sampling scroll position for a non-visual calculation or sending periodic progress updates. Here is a simple leading-only throttle:</p>
<pre><code>function throttleLeading(fn, wait) {
  let lastRun = 0;

  return function (...args) {
    const now = Date.now();
    if (now - lastRun &lt; wait) return;

    lastRun = now;
    return fn.apply(this, args);
  };
}

window.addEventListener(
  'scroll',
  throttleLeading(updateReadingPosition, 100),
  { passive: true }
);</code></pre>
<p>This small version intentionally drops calls during the wait interval and does not schedule a trailing call. If the last value must be processed after activity stops, use a throttle implementation with a trailing edge or combine a final update with the interaction's completion event. Libraries such as Lodash expose leading and trailing options, plus cancellation; read the options carefully because edge behavior affects what work is delivered.</p>

<h2>Choose by the result you need</h2>
<table>
<thead><tr><th>Question</th><th>Debounce</th><th>Throttle</th></tr></thead>
<tbody>
<tr><td>When does work run?</td><td>After calls pause for the delay.</td><td>At most once per interval while calls continue.</td></tr>
<tr><td>Which values matter?</td><td>Usually the latest value after the burst.</td><td>Periodic samples; edge behavior controls the final value.</td></tr>
<tr><td>Common fit</td><td>Search input, resize-end calculation, autosave after edits.</td><td>Rate-limited progress or non-visual scroll sampling.</td></tr>
<tr><td>Potential surprise</td><td>Continuous input can keep postponing work.</td><td>A leading-only version may drop the final event.</td></tr>
</tbody>
</table>
<p>For animation tied to visual frames—such as moving an element with scroll—consider <code>requestAnimationFrame()</code> instead of a fixed timer. It lets the browser schedule rendering work with its frame cycle. Debounce and throttle are about event frequency; they do not automatically make the callback itself cheap.</p>

<h2>Handle cleanup and asynchronous results</h2>
<p>A pending debounce timer can fire after the UI that created it has been removed. Keep a way to cancel pending work when a component unmounts or a page section is disposed. A wrapper can expose a <code>cancel()</code> method that clears its timer; established utility libraries often include cancellation and flush operations.</p>
<p>Debouncing a network search reduces how often requests begin, but it does not guarantee that responses arrive in the same order. A slower response for an older query can overwrite the newer results. Use an <code>AbortController</code> where supported, or tag requests with an incrementing ID and render only the latest response. This is a separate race-condition safeguard, not part of debounce itself.</p>
<p>Also think about failure and accessibility: show that a search is in progress when the wait and request are noticeable, keep the most recent query as the source of truth, and do not silently discard a user action that is important to save. For autosave, provide a clear saved or failed state and a retry path.</p>

<h2>Test timing behavior explicitly</h2>
<ol>
<li>For debounce, make several calls inside the delay and confirm only the expected final call runs after the pause.</li>
<li>For throttle, call repeatedly through several intervals and confirm the maximum frequency and edge behavior match the intended contract.</li>
<li>Test cancellation, rapid unmount/remount, and interactions that never pause.</li>
<li>For async callbacks, force responses to arrive out of order and ensure stale results do not replace current state.</li>
<li>Measure the callback and rendering cost; rate limiting should not conceal work that needs optimization.</li>
</ol>
<p>Pick debounce when you want to wait for quiet; choose throttle when you need bounded periodic updates. State whether the first and last calls should run, clean up pending timers, and protect asynchronous UI from stale results. For other browser event patterns, see our guide to <a href="blogs/post?slug=javascript-event-delegation-guide">JavaScript event delegation</a>.</p>

<h2>References</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/Window/setTimeout">MDN: Window.setTimeout()</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/Window/clearTimeout">MDN: Window.clearTimeout()</a></li>
<li><a href="https://lodash.com/docs/#debounce">Lodash documentation: debounce</a> and <a href="https://lodash.com/docs/#throttle">throttle</a> options.</li>
</ul>
HTML
];
