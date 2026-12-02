<?php
return [
    'intro' => 'CSS container queries let a component respond to the space its parent gives it, rather than the size of the whole viewport. This guide builds a reusable card, explains named containers and common pitfalls, and shows how to keep a practical fallback.',
    'body_html' => <<<'HTML'
<p>A card can appear in a wide content column, a narrow sidebar, or a two-column grid. A viewport media query only knows the viewport width, so it may choose a layout that does not fit the card’s actual slot. A container query lets the component respond to its own available inline space.</p>
<h2>Declare the element whose size matters</h2>
<p>Put the query context on a wrapper, then style descendants inside the query. For most component layouts, <code>container-type: inline-size</code> is the right starting point: it enables queries on the inline axis while avoiding block-size containment.</p>
<pre><code>.course-card {
  container: course-card / inline-size;
}
.course-card__layout {
  display: grid;
  gap: 1rem;
}
@container course-card (min-width: 34rem) {
  .course-card__layout {
    grid-template-columns: 8rem minmax(0, 1fr);
    align-items: start;
  }
}</code></pre>
<p>The wrapper becomes a named query container. The browser applies the two-column rule only when that container is at least 34rem wide. The name makes the intended ancestor explicit, which helps when components are nested. Query rules style descendants; they do not style the container based on its own query.</p>
<h2>Choose a threshold from the content</h2>
<p>Do not copy a breakpoint simply because a device is called a tablet or desktop. Start with the narrow layout, then widen a preview until the image, title, and action fit without cramped text. Use that measured content threshold in the query. Test the card in every real slot: a wide viewport may still contain a narrow sidebar card.</p>
<p>Use <code>minmax(0, 1fr)</code> for flexible grid tracks when long content could otherwise force overflow. Give images a stable aspect ratio and <code>object-fit: cover</code> where cropping is acceptable. Check long titles, translated labels, and enlarged text; these often reveal a threshold that a short placeholder misses.</p>
<h2>Container queries versus media queries</h2>
<p>Use <code>@media</code> when a rule depends on the viewport or user environment, such as page-level navigation layout, reduced motion, or color scheme. Use <code>@container</code> when an embedded component should adapt to the size of its own region. The two can coexist: a page can rearrange columns at a viewport breakpoint while each card adapts independently inside its column.</p>
<h2>Understand container selection and containment</h2>
<p>An unnamed size query uses the nearest eligible ancestor container. A named query such as <code>@container course-card (min-width: 34rem)</code> selects an ancestor with that container name. The named ancestor still needs a supported container type. If no matching container exists, the rule does not apply; inspect the ancestor chain in browser developer tools.</p>
<p>Size containment affects how an element’s size is calculated. In particular, <code>container-type: size</code> contains both inline and block dimensions and can be surprising when the element’s content is expected to determine its height. Prefer <code>inline-size</code> for ordinary width-driven components. Set an explicit block size only when a two-axis size query is genuinely needed and the layout has been designed for containment.</p>
<h2>Keep a graceful baseline</h2>
<p>Write a usable default layout outside the query. Browsers that do not support container queries still show that baseline. For critical layouts, a simple media-query fallback can help older browser targets, but remember it responds to the viewport rather than the component slot. Avoid hiding essential content behind a query-only rule.</p>
<h2>Debug a component in its real context</h2>
<ul><li>Confirm the wrapper has <code>container-type</code> or the <code>container</code> shorthand.</li><li>Check whether the rule targets descendants and whether the expected named ancestor exists.</li><li>Inspect the container’s measured inline size, not just the viewport width.</li><li>Test narrow sidebars, grid columns, long text, zoom, and content changes.</li><li>Use container-relative units such as <code>cqi</code> only when they improve proportional sizing; provide a sensible minimum or maximum where needed.</li></ul>
<p>Container queries are most valuable when they make a component portable. Keep the base style understandable, name containers when that clarifies intent, and test the component in the narrowest and widest places where it will actually be reused.</p>
HTML,
];
