#!/usr/bin/env python3
"""Static contract checks, not a substitute for PHP/rendered HTTP QA."""
from pathlib import Path
from urllib.parse import urljoin
import sys

root = Path(sys.argv[1]) if len(sys.argv) > 1 else Path(__file__).resolve().parents[1]
source = (root / "blogs/post.php").read_text()
expected = "$canonical = 'https://dishacomputerclasses.com/blogs/post?slug=' . rawurlencode($post['slug']);"
assert expected in source, "Canonical must use the extensionless route and retain rawurlencode(slug)"
assert "'mainEntityOfPage' => $canonical" in source, "BlogPosting must reuse canonical"
assert 'htmlspecialchars($canonical, ENT_QUOTES' in source, "HTML canonical must remain escaped"
assert '<base href="../">' in source, "Relative links rely on site-root base"
slug = "java-nullpointerexception-debugging-guide"
for path in ("blogs/post.php", "blogs/post"):
    page = "https://dishacomputerclasses.com/" + path + "?slug=" + slug
    base = urljoin(page, "../")
    for target in ("resources/java/NullPointerDebuggingLab.java", "enquiry.php", "core-java-course-jaipur.php"):
        assert urljoin(base, target) == "https://dishacomputerclasses.com/" + target
print("PASS: clean canonical expression, schema reuse, escaping, and six link-resolution cases")

# Editorial hub canonicals must agree with their existing sitemap entries.
import xml.etree.ElementTree as ET
index = (root / "blogs/index.php").read_text()
sidebar = (root / "blogs/sidebar.php").read_text()
locs = {n.text for n in ET.parse(root / "sitemap.xml").findall(".//{http://www.sitemaps.org/schemas/sitemap/0.9}loc")}
for hub in ("career-guides", "free-tutorials", "interview-questions"):
    url = "https://dishacomputerclasses.com/" + hub
    assert "'canonical' => '" + url + "'" in index, hub + " has a redirecting canonical"
    assert url in locs, hub + " missing from sitemap"
assert "blogs/post.php?slug=" not in index + sidebar, "Blog cards/sidebar must link directly to clean posts"
assert index.count('href="blogs/post?slug=') == 3
assert sidebar.count('href="blogs/post?slug=') == 1
for page in ("https://dishacomputerclasses.com/blogs/", "https://dishacomputerclasses.com/career-guides"):
    base = urljoin(page, "../") if page.endswith("/blogs/") else page
    assert urljoin(base, "blogs/post?slug=" + slug) == "https://dishacomputerclasses.com/blogs/post?slug=" + slug
assert "$noindexFilteredView = !$jeRootBlogProxy" in index
assert '<form action="lead-submit.php" method="post">' in sidebar
print("PASS: three sitemap-aligned hubs, four clean link templates, two base contexts, filter/form guards")
