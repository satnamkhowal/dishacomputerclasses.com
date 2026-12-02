<?php
return [
    'intro' => 'JavaScript event delegation lets one listener on a stable parent handle events from many child controls, including controls added later. It works because many DOM events bubble from their target toward ancestor elements. This guide explains the event path, the difference between target and currentTarget, and a safe pattern for delegated clicks.',
    'body_html' => <<<'HTML'
<h2>How a DOM event moves</h2>
<p>When a user clicks a button nested inside a list, the browser dispatches a click event along the DOM event path. During the capture phase, it travels from ancestors toward the target. At the target, listeners on the clicked element can run. If the event bubbles, it then travels back up through the ancestors.</p>
<p>A listener registered with <code>addEventListener()</code> normally listens during the bubbling phase. Pass <code>{ capture: true }</code> to listen during capture. For most interface actions, bubbling is the simpler default.</p>

<h2>Read target and currentTarget correctly</h2>
<ul>
<li><code>event.target</code> is the element where the event originated. It may be a child inside the control the user intended to activate.</li>
<li><code>event.currentTarget</code> is the element whose listener is running now.</li>
</ul>
<p>For example, clicking an icon inside a button can make the icon the target, while the button is the current target for a listener attached to that button. A delegated listener is attached to a parent, so its current target is that parent; use the target and a selector such as <code>closest()</code> to identify which child control was activated.</p>

<h2>Delegate actions from a stable list</h2>
<p>Suppose a task list has a remove button in each row. Attaching a separate listener to every button takes extra work, and a button added after setup would have no listener. A listener on the list itself can handle both existing and future rows:</p>
<div class="je-code-example"><pre><code>const list = document.querySelector("#tasks");

list.addEventListener("click", (event) => {
  if (!(event.target instanceof Element)) return;

  const button = event.target.closest("button[data-action='remove']");
  if (!button || !list.contains(button)) return;

  button.closest("li")?.remove();
});</code></pre></div>
<p>The selector makes the action explicit, <code>closest()</code> handles clicks on nested button content, and <code>list.contains(button)</code> ensures the match belongs to this list. Use a real <code>&lt;button&gt;</code> for an action: it already supports keyboard activation and exposes the right control semantics to assistive technology.</p>

<h2>Why delegation helps with dynamic content</h2>
<p>After the list listener is registered, JavaScript can append another row with a matching remove button. The new button does not need its own listener. When it is clicked, the event bubbles to the existing list listener, which inspects the event target and finds the matching action. Delegation is especially useful for tables, menus, search results, and other collections whose rows change over time.</p>
<p>Choose a parent that remains in the document and is close enough to the controls to keep the handler easy to reason about. A single listener on <code>document</code> can work, but it may catch unrelated controls and makes event ownership less clear.</p>

<h2>When to use capture and when events do not bubble</h2>
<p>Use capture only when the listener needs to run on the way down the event path, before target and bubbling listeners. Most click delegation does not need it. Some event types, including <code>focus</code> and <code>blur</code>, do not bubble in the usual way; use bubbling alternatives such as <code>focusin</code> and <code>focusout</code>, or register a capture listener where appropriate. Check the event type before assuming delegation will work.</p>

<h2>Do not stop propagation by default</h2>
<p><code>stopPropagation()</code> prevents the event from continuing to other elements along the path. It is not required just to make a parent listener handle a child action. It can also break unrelated components that depend on the same event. <code>preventDefault()</code> has a different job: it cancels a browser default action, such as following a link, but does not stop propagation.</p>

<h2>Common implementation mistakes</h2>
<ol>
<li>Comparing <code>event.target</code> directly with a button when users can click an icon or span inside it. Find the closest matching control instead.</li>
<li>Matching a selector without checking that the matched element is inside the intended parent.</li>
<li>Assuming every event bubbles. Confirm the behavior for the event type you want to delegate.</li>
<li>Using propagation controls to hide duplicate handlers instead of fixing where listeners are registered.</li>
<li>Delegating from an overly broad ancestor, which can make unrelated interactions trigger the same code.</li>
</ol>

<h2>Practical checklist</h2>
<ul>
<li>Attach the listener to a stable parent near the changing controls.</li>
<li>Use <code>event.target</code> to locate the originating control and <code>currentTarget</code> to understand which listener is running.</li>
<li>Use <code>closest()</code> and confirm containment before performing an action.</li>
<li>Keep controls semantic and check whether the event bubbles.</li>
<li>Reserve capture, <code>stopPropagation()</code>, and <code>preventDefault()</code> for cases where their specific behavior is needed.</li>
</ul>
<p>Event delegation is a small pattern with a clear rule: let a bubbling event reach a stable ancestor, identify the intended descendant, then perform only that descendant's action. This keeps dynamic interfaces easier to maintain without hiding how events travel.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting/Event_bubbling">MDN: Event bubbling</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/Document_Object_Model/Events">MDN: DOM events</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/EventTarget/addEventListener">MDN: addEventListener()</a></li>
</ul>
HTML,
];
?>