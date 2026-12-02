<?php
return [
    'intro' => 'The browser JavaScript event loop coordinates synchronous code, queued tasks, promise callbacks, and rendering. This guide traces the order with a runnable example, explains microtask starvation, and shows how to choose the right scheduling tool for responsive interfaces.',
    'body_html' => <<<'HTML'
<p>JavaScript in a browser often runs on a main thread that also handles user events and page rendering. The event loop coordinates when queued work gets a turn. Understanding that order explains why a promise callback can run before a timer, why <code>setTimeout(fn, 0)</code> is not immediate, and why a page may stop responding even when code uses asynchronous APIs.</p>

<h2>A practical model of one event-loop turn</h2>
<p>For browser code, a useful simplified model is: run one available task to completion, drain the microtask queue until it is empty, then give the browser a chance to update rendering before the loop continues. The browser may skip a render opportunity when no update is needed. The important point is that JavaScript execution in a task is run-to-completion: another event handler does not interrupt halfway through a synchronous function.</p>
<p>“Macrotask” is a common informal name for a task. The HTML Standard and browser documentation use task and microtask queues. Different task sources can be scheduled according to browser rules, so avoid assuming every timer, input event, and network callback has one universal global FIFO ordering.</p>

<h2>Trace synchronous code, promises, and timers</h2>
<pre><code>console.log('A: sync start');

setTimeout(() =&gt; console.log('D: timer task'), 0);

Promise.resolve().then(() =&gt; {
  console.log('C: promise microtask');
});

queueMicrotask(() =&gt; {
  console.log('C2: queued microtask');
});

console.log('B: sync end');</code></pre>
<p>The synchronous logs appear first: <code>A</code>, then <code>B</code>. After the current JavaScript stack finishes, promise reactions and <code>queueMicrotask()</code> callbacks run as microtasks in the order they were queued, so <code>C</code> then <code>C2</code> run before the timer callback. The timer callback is a later task; a zero delay means the timer is eligible after its delay, not that it interrupts the current code or runs at precisely zero milliseconds.</p>
<p>When an <code>async</code> function reaches <code>await</code>, its continuation is scheduled to resume later as a microtask after the awaited value settles. The synchronous code after calling the function can therefore run before the continuation. Treat <code>await</code> as a clear way to write promise-based asynchronous flow, not as a way to move CPU-heavy synchronous work off the main thread.</p>

<h2>Microtasks run before the next task</h2>
<p>Promise reactions and callbacks passed to <code>queueMicrotask()</code> use the microtask queue. Once microtask processing begins, the browser continues until that queue is empty, including microtasks added by other microtasks. This makes microtasks useful for short, ordered follow-up work after the current operation finishes.</p>
<p>That drain behavior can also cause trouble. If a microtask continually queues another microtask, the queue may never empty. The browser then has little opportunity to process another task or update the page. Keep microtask callbacks short; they are not a background-work queue and do not make expensive loops responsive.</p>

<h2>Rendering and long tasks</h2>
<p>Because a synchronous task runs to completion, a long loop or expensive computation can delay click handling, input, and painting. Splitting work into smaller chunks gives the event loop opportunities to process other work between chunks. For CPU-heavy calculations, a Web Worker can move computation away from the UI thread, though workers do not directly manipulate the page DOM.</p>
<p>Do not use a long chain of resolved promises as a yield strategy: each continuation remains a microtask, and the queue is drained before the next task. For visual updates, coordinate work with browser rendering APIs where appropriate. For background or non-urgent work, choose a scheduling mechanism based on its support and priority needs, and provide a fallback if the browser API is not universal for your target users.</p>

<h2>Choose the scheduling tool by intent</h2>
<table>
<thead><tr><th>Need</th><th>Typical tool</th><th>Remember</th></tr></thead>
<tbody>
<tr><td>Run after the current stack, before the next task</td><td><code>queueMicrotask()</code> or a promise reaction</td><td>Keep work short; recursive scheduling can starve other work.</td></tr>
<tr><td>Run after a delay or on a later task</td><td><code>setTimeout()</code></td><td>Delay is a minimum, not an exact execution time.</td></tr>
<tr><td>Continue after an asynchronous result</td><td><code>await</code> or <code>.then()</code></td><td>Continuation runs later; it does not offload CPU work.</td></tr>
<tr><td>Keep heavy computation away from the UI thread</td><td>Web Worker</td><td>Communicate through messages; DOM access stays on the main thread.</td></tr>
</tbody>
</table>
<p>The right choice depends on whether the code is ordering work, waiting for a timer, reacting to I/O, synchronizing a small follow-up, or doing expensive computation. A timer is not a precision clock, a microtask is not a worker, and an <code>async</code> keyword does not make a synchronous loop non-blocking.</p>

<h2>Debug execution order with small probes</h2>
<ol>
<li>Write a minimal example with labels in each log statement.</li>
<li>Separate synchronous logs, promise reactions, <code>queueMicrotask()</code>, timers, and rendering callbacks.</li>
<li>Observe the browser's console, then add one callback type at a time.</li>
<li>Measure long synchronous work with the Performance panel and look for delayed input or rendering.</li>
<li>For production logic, test observable outcomes instead of depending on incidental timing between unrelated task sources.</li>
</ol>
<p>Once you know which queue a callback uses, unexpected ordering becomes easier to explain. The event loop coordinates the browser's work; your code should keep each turn short enough for the browser to remain responsive.</p>

<h2>References and related learning</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/HTML_DOM_API/Microtask_guide">MDN: Using microtasks in JavaScript</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/HTML_DOM_API/Microtask_guide/In_depth">MDN: Microtasks and the JavaScript runtime</a></li>
<li><a href="https://html.spec.whatwg.org/multipage/webappapis.html#event-loops">WHATWG HTML Standard: Event loops</a></li>
</ul>
<p>For related browser behavior patterns, see our guides to <a href="blogs/post?slug=javascript-debounce-throttle-guide">debounce and throttle</a> and <a href="blogs/post?slug=javascript-event-delegation-guide">event delegation</a>.</p>
HTML
];
