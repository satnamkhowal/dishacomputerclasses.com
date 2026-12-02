<?php
return [
    'intro' => 'Semantic HTML gives browsers and assistive technologies meaningful structure to work with. Replacing every element with a div can make a page harder to navigate and maintain, even when it looks correct. This guide shows how to choose native elements, map a page into landmarks, and avoid common accessibility mistakes.',
    'body_html' => <<<'HTML'
<h2>What semantic HTML adds</h2>
<p>A <code>div</code> is a generic container. It is useful when you need a wrapper for styling or scripting and no more specific element fits. Elements such as <code>main</code>, <code>nav</code>, <code>article</code>, and <code>button</code> communicate purpose through built-in browser semantics. That helps browsers expose the right roles and behavior to assistive technologies, and gives other developers clearer markup to read.</p>
<p>Semantics do not replace visual design or JavaScript. They describe what a part of the document is. CSS can still control its appearance, and JavaScript can still enhance interaction.</p>

<h2>Start with the page's major regions</h2>
<p>For a typical page, identify the site-wide header, primary navigation, unique main content, and footer. Use the HTML elements that match those roles:</p>
<div class="je-code-example"><pre><code>&lt;body&gt;
  &lt;header&gt;
    &lt;a href="/"&gt;Site name&lt;/a&gt;
  &lt;/header&gt;

  &lt;nav aria-label="Primary"&gt;
    &lt;a href="/courses"&gt;Courses&lt;/a&gt;
    &lt;a href="/blog"&gt;Blog&lt;/a&gt;
  &lt;/nav&gt;

  &lt;main&gt;
    &lt;article&gt;
      &lt;h1&gt;A page-specific heading&lt;/h1&gt;
      &lt;p&gt;The main information for this page goes here.&lt;/p&gt;
    &lt;/article&gt;
  &lt;/main&gt;

  &lt;footer&gt;
    &lt;p&gt;Contact and site information&lt;/p&gt;
  &lt;/footer&gt;
&lt;/body&gt;</code></pre></div>
<p>A <code>main</code> element marks the dominant content of the document. In an ordinary page, use one visible <code>main</code> element and keep it outside header, navigation, and footer regions. The HTML standard defines <code>nav</code> for sections containing major navigation links; a short group of footer links does not always need its own <code>nav</code>.</p>
<p>Use a <code>header</code> and <code>footer</code> according to their context. At the page level they can identify site-wide introductory and closing material. Inside an <code>article</code> or <code>section</code>, they can instead introduce or close that section. A <code>header</code> is not automatically the page's banner landmark if it is nested inside sectioning content.</p>

<h2>Choose article, section, and div deliberately</h2>
<ul>
<li><strong><code>article</code>:</strong> a self-contained composition that could make sense on its own, such as a blog post, news item, or forum post.</li>
<li><strong><code>section</code>:</strong> a thematic grouping of related content, usually with a heading. It is not a generic wrapper for every block.</li>
<li><strong><code>div</code>:</strong> a generic container when no more meaningful element applies.</li>
<li><strong><code>aside</code>:</strong> content related to the surrounding content but separate from its main flow, such as a related-links panel.</li>
</ul>
<p>These elements express structure, but not every one creates a landmark. For example, a <code>section</code> is exposed as a region landmark when it has an accessible name. Do not add a label to every section automatically: reserve named regions for sections important enough to navigate to, and make each label clear.</p>
<div class="je-code-example"><pre><code>&lt;section aria-labelledby="schedule-heading"&gt;
  &lt;h2 id="schedule-heading"&gt;How to plan your study week&lt;/h2&gt;
  &lt;p&gt;Group related lessons and leave time for practice.&lt;/p&gt;
&lt;/section&gt;</code></pre></div>
<p>Here the visible heading supplies the section's accessible name. If a section is only a styling wrapper and does not form a meaningful thematic group, use a <code>div</code> instead.</p>

<h2>Give repeated landmarks useful names</h2>
<p>A page can contain more than one navigation area, such as site navigation and a table of contents. Assistive technology users may encounter both as navigation landmarks, so label them when their purposes differ:</p>
<div class="je-code-example"><pre><code>&lt;nav aria-label="Primary"&gt;...&lt;/nav&gt;
&lt;nav aria-label="On this page"&gt;...&lt;/nav&gt;</code></pre></div>
<p>Use concise labels that distinguish the destinations. When two landmarks have the same role and similar content, a name can help users tell them apart. Avoid repeating the word “navigation” in every label unless it adds clarity; the landmark role already conveys that information.</p>
<p>Prefer native HTML elements over adding ARIA roles that duplicate their built-in meaning. For instance, <code>&lt;main&gt;</code> already exposes the main landmark; adding <code>role="main"</code> is unnecessary in ordinary HTML. ARIA is useful when native HTML does not provide the needed semantics, but it should not override correct native elements.</p>

<h2>Use native controls for interaction</h2>
<p>Use <code>&lt;a&gt;</code> for navigation to another URL or location, and <code>&lt;button&gt;</code> for an action such as opening a dialog or submitting a control. A clickable <code>div</code> does not gain keyboard behavior, focus handling, or a meaningful role just because a click listener was attached.</p>
<div class="je-code-example"><pre><code>&lt;a href="/courses"&gt;Browse courses&lt;/a&gt;
&lt;button type="button"&gt;Show filters&lt;/button&gt;</code></pre></div>
<p>For a form, associate every field with a label and use the appropriate input type. Add an accessible name to a form only when users need to distinguish it as a landmark, such as when a page has several major forms. Search forms can use the native <code>search</code> element where supported by the document's HTML target; check project browser requirements before adopting newer markup.</p>

<h2>Keep headings and landmarks in sync</h2>
<p>Landmarks help people move between broad regions; headings help them scan the content within a region. Give the page a clear main heading, then use headings to describe the sections that follow. Choose heading levels by document structure rather than their default font size; CSS can style a correctly ordered heading to look however the design requires.</p>
<p>Do not rely on landmark tags alone to create an outline. A section still needs an informative heading for visual readers, and a heading does not replace a landmark when a page region needs one. Check that the labels and headings describe the same content instead of creating conflicting names.</p>

<h2>A practical review checklist</h2>
<ol>
<li>Can you point to the unique primary content and wrap it in one page-level <code>main</code>?</li>
<li>Are navigation elements reserved for meaningful groups of major links?</li>
<li>Does each <code>article</code> stand on its own, and does each <code>section</code> group related content with a heading?</li>
<li>Are repeated landmarks distinguishable with concise accessible names?</li>
<li>Are actions buttons and destinations links, with native keyboard behavior?</li>
<li>Do heading levels describe the content hierarchy, independent of visual styling?</li>
<li>Have you checked the rendered accessibility tree and tested keyboard navigation, rather than relying on source appearance alone?</li>
</ol>
<p>Automated accessibility tools can catch some structural issues, but a quick keyboard and screen-reader check is still useful. Confirm that landmark navigation is not cluttered with many redundant regions and that names make sense out of context.</p>

<h2>Common mistakes to avoid</h2>
<ul>
<li>Using <code>section</code> as a synonym for <code>div</code> without a thematic heading or purpose.</li>
<li>Wrapping every group of links in <code>nav</code>, including small lists that are not major navigation.</li>
<li>Adding <code>role</code> values that simply repeat native HTML semantics.</li>
<li>Using a clickable <code>div</code> instead of a link or button.</li>
<li>Creating many named landmarks that make navigation harder to scan.</li>
<li>Using heading levels only to get a desired font size.</li>
</ul>

<h2>Conclusion</h2>
<p>Good semantic markup starts by describing the content and interaction, then choosing the native element that expresses that meaning. Use landmarks for major page regions, headings for the structure inside those regions, and generic containers only when no more specific element fits. This gives your page a clearer structure while preserving flexibility for styling and future changes.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://html.spec.whatwg.org/multipage/sections.html">WHATWG HTML Standard: sections and headings</a></li>
<li><a href="https://www.w3.org/WAI/ARIA/apg/practices/landmark-regions/">W3C WAI-ARIA Authoring Practices: landmark regions</a></li>
<li><a href="https://www.w3.org/WAI/WCAG22/Techniques/html/H101">W3C WCAG technique H101: semantic HTML regions</a></li>
</ul>
HTML,
];
?>