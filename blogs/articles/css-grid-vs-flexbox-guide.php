<?php
return [
    'intro' => 'CSS Grid and Flexbox can both build responsive layouts, but their strengths differ. Grid is designed for placement across rows and columns; Flexbox arranges items along a main axis, with optional wrapping. This guide uses practical examples to help choose the right starting point.',
    'body_html' => <<<'HTML'
<h2>Start with the layout relationship</h2>
<p>Ask whether your design needs to control rows and columns together, or whether the items should flow along one axis. That question is more useful than treating Grid and Flexbox as competing replacements for each other.</p>
<ul>
<li><strong>Grid:</strong> define tracks across rows and columns, then place or auto-place items within that structure.</li>
<li><strong>Flexbox:</strong> distribute items along a main axis, align them along the cross axis, and allow them to wrap when needed.</li>
</ul>
<p>Many interfaces use both: Grid for the page or card matrix, and Flexbox inside a component for aligning a label and button.</p>

<h2>Use Grid when both axes matter</h2>
<p>A dashboard, gallery or page shell often needs shared column and row relationships. Grid lets the container define both:</p>
<div class="je-code-example"><pre><code>.dashboard {
  display: grid;
  grid-template-columns: 14rem minmax(0, 1fr);
  grid-template-rows: auto 1fr;
  gap: 1rem;
}

.dashboard-header {
  grid-column: 1 / -1;
}</code></pre></div>
<p>The two track definitions create a two-column, two-row structure, while the header spans the full column range. For repeating cards, responsive auto-fit tracks are often useful:</p>
<div class="je-code-example"><pre><code>.course-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr));
  gap: 1rem;
}</code></pre></div>
<p>This lets the grid fit as many cards as the available width permits, while each track respects the minimum size you set.</p>

<h2>Use Flexbox for one-dimensional flow</h2>
<p>A navigation bar, button group or card header usually has a primary direction. Flexbox handles the distribution and alignment of those items:</p>
<div class="je-code-example"><pre><code>.card-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}</code></pre></div>
<p>The main axis follows <code>flex-direction</code>. With <code>row</code>, items flow horizontally in the writing direction; with <code>column</code>, they flow vertically. Flex items can also grow or shrink to use the available space, and <code>flex-wrap</code> can move items onto additional lines.</p>

<h2>Comparison at a glance</h2>
<table>
<thead><tr><th>Question</th><th>Grid is a strong fit when…</th><th>Flexbox is a strong fit when…</th></tr></thead>
<tbody>
<tr><td>What structure drives placement?</td><td>Rows and columns work together</td><td>A main axis drives the order</td></tr>
<tr><td>What should align?</td><td>Items share track lines across the layout</td><td>Items align within a row or column</td></tr>
<tr><td>What is the component?</td><td>A page shell, dashboard or card gallery</td><td>A toolbar, navigation, button row or content stack</td></tr>
<tr><td>What happens when space changes?</td><td>Tracks resize or repeat to fit</td><td>Items flex, shrink or wrap along the flow</td></tr>
</tbody>
</table>
<p>This is a practical rule of thumb, not a restriction. Grid can create a single row, and Flexbox can wrap into multiple lines. Choose the model whose alignment and sizing rules map most directly to the design.</p>

<h2>Common layout mistakes</h2>
<ul>
<li><strong>Choosing by habit.</strong> Describe the rows, columns and flow first, then select the model.</li>
<li><strong>Using Flexbox for a strict shared matrix.</strong> Separate flex lines do not automatically share column tracks across rows; Grid is often easier for that relationship.</li>
<li><strong>Forcing Grid for a simple one-axis component.</strong> A small flex container may express the intent more clearly.</li>
<li><strong>Ignoring intrinsic minimum sizes.</strong> Long content can make grid or flex items overflow; constraints such as <code>min-width: 0</code> may be needed on the relevant item.</li>
<li><strong>Changing visual order without considering reading order.</strong> Keep the source order meaningful for keyboard and assistive-technology users.</li>
</ul>

<h2>A quick decision process</h2>
<ol>
<li>Sketch the layout and mark the relationships that must align.</li>
<li>If rows and columns are both part of the structure, begin with Grid.</li>
<li>If items flow in one direction and need distribution or alignment, begin with Flexbox.</li>
<li>Use the other layout model inside a component where it better expresses the local relationship.</li>
<li>Test narrow and wide viewports, long labels and keyboard navigation.</li>
</ol>
<p>For example, a course catalog page can use Grid for the card columns, while each card uses Flexbox to keep its title, summary and action aligned. The layout tools work well together when each handles the relationship it is designed to express.</p>
<p>Explore the <a href="web-development-course-jaipur.php">web development course page</a> or browse the <a href="courses.php">Disha Computer Classes course catalog</a> for more frontend learning options.</p>
<h2>Official specifications</h2>
<p>The <a href="https://www.w3.org/TR/css-grid-2/" target="_blank" rel="noopener noreferrer">W3C CSS Grid specification</a> defines grid tracks and item placement. The <a href="https://www.w3.org/TR/css-flexbox-1/" target="_blank" rel="noopener noreferrer">W3C Flexible Box Layout specification</a> describes main and cross axes and how flex items are arranged.</p>
HTML,
];
?>