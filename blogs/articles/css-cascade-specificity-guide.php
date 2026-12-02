<?php
return [
    'intro' => 'When several CSS rules set the same property, the browser follows the cascade before comparing selector specificity. This guide gives a repeatable debugging order and explains origins, importance, cascade layers, specificity, inheritance, and maintainable ways to resolve conflicts.',
    'body_html' => <<<'HTML'
<p>A CSS declaration can look correct and still have no visible effect because another declaration wins for the same element and property. Adding a longer selector or another <code>!important</code> often hides the cause and makes the stylesheet harder to maintain. A better fix starts by following the browser's cascade order.</p>

<h2>Read the cascade in order</h2>
<p>For each property on an element, the browser first filters declarations that apply. It then sorts competing declarations by origin and importance, cascade layer, specificity, scoping proximity where relevant, and source order. Specificity is not the first tiebreaker. A selector with a high specificity can lose to a declaration from a higher-priority origin or layer.</p>
<p>When debugging, inspect one property at a time in the browser's computed styles panel. Find the declarations that matched, note which are crossed out, and compare them in this order:</p>
<ol>
<li><strong>Relevance:</strong> Does the selector match, and is its media or support condition active?</li>
<li><strong>Origin and importance:</strong> Is the rule from browser defaults, user styles, author styles, an animation, or a transition? Is it marked <code>!important</code>?</li>
<li><strong>Layer:</strong> If the declarations share an origin and importance, which cascade layer has precedence?</li>
<li><strong>Specificity:</strong> Compare the selectors only after origin, importance, and layer have been resolved.</li>
<li><strong>Scope and source order:</strong> If specificity ties, scoped proximity may matter; otherwise the later declaration wins.</li>
</ol>

<h2>Calculate specificity without guessing</h2>
<p>Specificity is commonly written as three columns: IDs, classes/attributes/pseudo-classes, and element types/pseudo-elements. For example, <code>#panel .notice p</code> has <code>1-1-1</code>; <code>.card.warning</code> has <code>0-2-0</code>; and <code>article p</code> has <code>0-0-2</code>. Compare the columns from left to right, not by adding them into one total: any ID column weight outranks any number of class-column weights in the same comparison context.</p>
<p>Pseudo-classes such as <code>:hover</code> count in the class column. The parameters of <code>:is()</code>, <code>:not()</code>, and <code>:has()</code> contribute according to their selector arguments; <code>:where()</code> has zero specificity. Inline styles are not ordinary selectors and are handled at a different point in the cascade. Specificity only decides between declarations that have already reached the same relevant precedence level.</p>

<h2>Use cascade layers to organize ownership</h2>
<p>Cascade layers let a stylesheet set an explicit priority order for groups of rules. A project might declare:</p>
<pre><code>@layer reset, vendor, base, components, utilities;

@layer base {
  button { color: #18324a; }
}

@layer components {
  .primary-button { color: white; }
}</code></pre>
<p>For normal declarations in author styles, later named layers outrank earlier layers, and normal unlayered author rules outrank layered normal rules. This makes a low-specificity utility or component override easier to reason about than a battle of selectors. Declare the layer order near the start of the stylesheet, because the first appearance establishes the order.</p>
<p>For <code>!important</code> declarations, layer order is reversed. Important declarations inside layers outrank important unlayered declarations, and earlier layers take precedence over later layers. This reversal helps protect important rules such as parts of a reset, but it can surprise teams that assume normal and important rules follow one identical layer order. Avoid using <code>!important</code> as a routine fix; document the few cases where it is required.</p>

<h2>Inheritance is different from a selector conflict</h2>
<p>Some properties, such as <code>color</code> and <code>font-family</code>, usually inherit from a parent when the child has no specified value. Others, such as <code>margin</code> and <code>border</code>, do not normally inherit. A directly applied value on a child wins over a value inherited from its parent, even if the parent's selector has high specificity. The computed styles panel can show whether a value is inherited or directly declared.</p>

<h2>A practical repair workflow</h2>
<ol>
<li>Select the affected element in browser devtools and identify the exact property whose value is unexpected.</li>
<li>Check whether the winning declaration comes from an active media query, a component stylesheet, a vendor stylesheet, an inline style, or an inherited value.</li>
<li>Compare origin, importance, and layer before changing selector specificity.</li>
<li>Prefer a small rule in the correct layer over a longer selector that depends on unrelated DOM structure.</li>
<li>Remove obsolete overrides after confirming the intended component still works in its relevant states and responsive layouts.</li>
<li>Use <code>!important</code> only for a documented reason, such as overriding a third-party declaration that cannot otherwise be controlled.</li>
</ol>
<p>For a stable codebase, assign clear ownership to layers, keep selectors close to the component they style, and test key states such as hover, focus, disabled, and narrow viewport layouts. A cascade problem is often a clue that two parts of the stylesheet have unclear ownership, not a reason to keep increasing selector weight.</p>

<h2>References and related learning</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Cascade/Introduction">MDN: Introduction to the CSS cascade</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Cascade/Specificity">MDN: Specificity</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics/Cascade_layers">MDN: Cascade layers</a></li>
</ul>
<p>For another practical CSS decision, see our guide to <a href="blogs/post?slug=css-grid-vs-flexbox-guide">CSS Grid versus Flexbox</a>.</p>
HTML
];
