<?php
return [
    'intro' => 'Responsive images let the browser choose a suitable image file for the space and display it has, instead of sending the same oversized file to every device. HTML provides srcset and sizes for resolution switching, and picture for art direction or format alternatives. This guide shows how to choose between them and avoid common loading mistakes.',
    'body_html' => <<<'HTML'
<h2>Two different image problems</h2>
<p>Resolution switching means the picture content and crop stay the same, but the browser can choose among different pixel widths. Art direction means the composition changes for a layout, such as a tighter portrait crop on a narrow screen. Use <code>srcset</code> and <code>sizes</code> for the first problem; use <code>&lt;picture&gt;</code> with media-specific sources for the second.</p>

<h2>Offer width candidates with srcset</h2>
<p>For a flexible image whose rendered width changes with the layout, provide several files of the same image at known intrinsic widths. The width descriptor must match the actual pixel width of each file:</p>
<div class="je-code-example"><pre><code>&lt;img
  src="/images/workshop-800.jpg"
  srcset="
    /images/workshop-480.jpg 480w,
    /images/workshop-800.jpg 800w,
    /images/workshop-1280.jpg 1280w"
  sizes="(max-width: 640px) 100vw, 720px"
  width="1280"
  height="853"
  alt="Students working together at a laptop"&gt;</code></pre></div>
<p>The <code>sizes</code> value describes the expected rendered slot width: here it is about the viewport width up to 640 pixels, and 720 pixels on wider screens. The browser combines that hint with the candidate widths and display density to choose a resource. Tune <code>sizes</code> to your actual CSS layout; if the hint claims an image fills the viewport when it really occupies a narrow column, the browser may download a larger file than necessary.</p>
<p>The <code>width</code> and <code>height</code> attributes describe the image's intrinsic dimensions and let the browser reserve the correct aspect ratio before it loads. Keep their ratio consistent with the files, and use CSS such as <code>max-width: 100%; height: auto;</code> to make the image fit its container.</p>

<h2>Use picture when the crop or format changes</h2>
<p>For a different crop on small screens, provide art-directed sources in a <code>&lt;picture&gt;</code>. The browser checks the source conditions and uses the first compatible match; the nested <code>&lt;img&gt;</code> remains the fallback and supplies alternative text:</p>
<div class="je-code-example"><pre><code>&lt;picture&gt;
  &lt;source
    media="(max-width: 600px)"
    srcset="/images/workshop-portrait.jpg"&gt;
  &lt;source
    type="image/avif"
    srcset="/images/workshop-wide.avif"&gt;
  &lt;img
    src="/images/workshop-wide.jpg"
    width="1280"
    height="720"
    alt="Students collaborating on a project"&gt;
&lt;/picture&gt;</code></pre></div>
<p>Use <code>media</code> when the composition should change with the layout, and <code>type</code> when offering a preferred format with a fallback. Keep the sources visually equivalent when changing format, and make sure the final <code>&lt;img&gt;</code> works if none of the optional sources match. For alternative resolutions of one crop, use <code>srcset</code> on the <code>&lt;img&gt;</code> rather than creating a long list of nearly identical <code>&lt;source&gt;</code> elements.</p>

<h2>Choose meaningful alternative text</h2>
<p>For informative images, write concise alt text that communicates the relevant content or purpose. Do not repeat nearby captions word for word. For a decorative image that adds no information, use an empty <code>alt=""</code> so assistive technology can skip it. The alternative text belongs on the fallback <code>&lt;img&gt;</code>, not on the <code>&lt;picture&gt;</code> wrapper.</p>

<h2>Load images without slowing the page</h2>
<p>Use <code>loading="lazy"</code> for images that start below the fold, where delaying the request can avoid fetching unseen content. Avoid lazy-loading the main above-the-fold image; it may be the page's largest contentful element and should be discoverable early. For a likely hero image, <code>fetchpriority="high"</code> can be a useful hint, but use it sparingly and measure the result.</p>
<p>Responsive markup does not replace image optimization. Export files close to the needed dimensions, choose a suitable format, compress them, and avoid serving a 3000-pixel source into a small card. Keep file URLs valid and update all referenced variants together when replacing an image set.</p>

<h2>Common mistakes</h2>
<ul>
<li>Using <code>480w</code> for a file that is actually 600 pixels wide. Descriptors report intrinsic width, not a desired CSS width.</li>
<li>Adding width candidates but omitting <code>sizes</code> for a flexible layout. The browser then has a poor estimate of the rendered slot.</li>
<li>Using <code>&lt;picture&gt;</code> for every responsive image, even when the crop is identical and only resolution differs.</li>
<li>Changing the crop without checking that the alt text still describes the selected image's purpose.</li>
<li>Lazy-loading every image, including the visible hero image, or assigning high fetch priority to many images.</li>
</ul>

<h2>Practical checklist</h2>
<ul>
<li>Use <code>srcset</code> with width descriptors for the same image at multiple sizes.</li>
<li>Write an accurate <code>sizes</code> hint that matches the page layout.</li>
<li>Use <code>&lt;picture&gt;</code> for art direction or a format fallback, and keep an <code>&lt;img&gt;</code> with a valid <code>src</code> and alt text.</li>
<li>Set intrinsic dimensions to reserve layout space and prevent image shift.</li>
<li>Lazy-load below-the-fold images; keep the main visible image eager and prioritize it only when appropriate.</li>
<li>Inspect the chosen resource in browser developer tools at real viewport widths and device pixel ratios.</li>
</ul>
<p>The browser makes the final choice from the candidates and hints. Your job is to offer files that exist, describe their real dimensions, and describe the layout slot accurately. Start with a small set of well-sized variants, then confirm the browser selects them as expected.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Guides/Responsive_images">MDN: Using responsive images in HTML</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/img">MDN: The img element</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/picture">MDN: The picture element</a></li>
</ul>
HTML,
];
?>