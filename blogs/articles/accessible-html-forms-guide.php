<?php
return [
    'intro' => 'A usable HTML form needs more than visible fields: controls need programmatic labels, clear instructions, keyboard access, helpful errors, and server-side validation. This guide builds an accessible form step by step and explains how native browser validation fits into the full request flow.',
    'body_html' => <<<'HTML'
<p>Forms connect a user's intent to an application, so unclear labels or silent validation failures can block an important task. A strong form works with a keyboard, gives each control a clear name, explains constraints before submission, and reports errors in a way users can find and fix. Semantic HTML provides a useful baseline before custom JavaScript is added.</p>

<h2>Associate every control with a visible label</h2>
<p>Use a <code>&lt;label&gt;</code> connected to its control by matching <code>for</code> and <code>id</code> values, or by nesting the control inside the label. The explicit form makes the relationship easy to inspect and lets a user activate the field by clicking the label:</p>
<pre><code>&lt;label for="email"&gt;Email address&lt;/label&gt;
&lt;input id="email" name="email" type="email"
       autocomplete="email" required&gt;</code></pre>
<p>A placeholder is a short example or hint, not a replacement for a label. It disappears when the user types and may have low visual contrast. Keep the label visible, and put additional instructions in nearby text that remains available while the user completes the field.</p>
<p>Use a unique <code>id</code> for each control and a meaningful <code>name</code> for submitted data. When a question has related radio buttons or checkboxes, group them with <code>&lt;fieldset&gt;</code> and describe the group with <code>&lt;legend&gt;</code>. The legend explains the shared question; each option still needs its own label.</p>

<h2>Choose native input types and describe constraints</h2>
<p>Select an input type that matches the expected data, such as <code>email</code>, <code>tel</code>, <code>date</code>, or <code>number</code>, when that type fits the task. Use attributes such as <code>required</code>, <code>min</code>, <code>max</code>, <code>minlength</code>, and <code>maxlength</code> to express simple constraints to the browser. Add autocomplete tokens when they help the browser fill familiar personal information.</p>
<p>Explain requirements before the user submits—for example, a password length rule or the accepted date range. Do not rely on color alone to identify a required or invalid field. Use text, a visible marker with an explanation, or both. The exact format should be clear to everyone, including people who do not see color.</p>

<h2>Make validation errors easy to locate and fix</h2>
<p>Native constraint validation can prevent a form from submitting when a required field is empty or a value does not match a basic type. For custom checks, an error should say what needs to change, stay associated with its field, and be perceivable to assistive technology. One pattern is to connect help or error text with <code>aria-describedby</code>:</p>
<pre><code>&lt;label for="postal-code"&gt;Postal code&lt;/label&gt;
&lt;input id="postal-code" name="postal_code"
       inputmode="numeric" aria-describedby="postal-help postal-error"
       aria-invalid="true"&gt;
&lt;p id="postal-help"&gt;Enter the code for your delivery address.&lt;/p&gt;
&lt;p id="postal-error"&gt;Enter a 6-digit postal code.&lt;/p&gt;</code></pre>
<p>Only set <code>aria-invalid="true"</code> when the field is actually invalid, and update it when the value is corrected. If several fields fail, show a concise error summary near the start of the form with links to the affected controls, while keeping each specific message beside its field. After submission, move focus to the summary or first invalid control when that fits the interaction; do not rely on a message that disappears before it can be read.</p>

<h2>Keep the form operable without a mouse</h2>
<p>Every field and action should be reachable using the keyboard in a logical sequence. Use native controls and buttons where possible, preserve visible focus indicators, and do not use a clickable <code>div</code> as a substitute for a button. Test that users can enter data, choose options, submit, and recover from errors without a pointer device.</p>
<p>For long forms, group related questions under headings or fieldsets and keep instructions near the controls they describe. Avoid unexpectedly moving focus while someone is typing. If dynamic validation updates the page, make the new error clear without taking control away from the user.</p>

<h2>Validate again on the server</h2>
<p>Browser validation improves feedback, but the server must validate submitted data independently. A client can disable JavaScript, alter the page, or send a request without using the form at all. On the server, check types, required values, length, permitted choices, and business rules before using the data. Enforce authorization and other security controls separately; a valid-looking field is not proof that the user may perform an action.</p>
<p>Return errors in a consistent structure and preserve safe user-entered values when redisplaying the form, while escaping output in the correct context. Avoid echoing secrets back into the page. Provide a clear success state after a completed submission so keyboard and assistive-technology users can tell the action finished.</p>

<h2>A practical review checklist</h2>
<ul>
<li>Each control has a visible, programmatically associated label.</li>
<li>Placeholders supplement labels rather than replacing them.</li>
<li>Related radio buttons and checkboxes have a group label.</li>
<li>Instructions explain formats and required fields before submission.</li>
<li>Errors name the field and describe a concrete correction.</li>
<li>Keyboard focus remains visible and the form can be completed without a mouse.</li>
<li>Native browser checks provide helpful feedback, and server-side validation remains authoritative.</li>
<li>Success and error outcomes are communicated after the form is submitted.</li>
</ul>
<p>Build with native HTML first, then add only the custom behavior that the task requires. This keeps the form easier to test and gives browsers and assistive technologies the structure they expect. For more frontend foundations, see our articles on <a href="blogs/post?slug=semantic-html-landmarks-guide">semantic HTML landmarks</a> and <a href="blogs/post?slug=html-responsive-images-guide">responsive images</a>.</p>

<h2>References</h2>
<ul>
<li><a href="https://www.w3.org/WAI/tutorials/forms/labels/">W3C WAI Forms Tutorial: Labels</a></li>
<li><a href="https://www.w3.org/WAI/tutorials/forms/instructions/">W3C WAI Forms Tutorial: Instructions</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Guides/Constraint_validation">MDN: HTML constraint validation</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation">MDN: Client-side form validation</a></li>
</ul>
HTML
];
