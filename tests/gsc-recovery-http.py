"""Run only against an isolated local Apache/PHP copy; never submit real leads."""
import json
import sys
import urllib.request
import urllib.error
from pathlib import Path
from html.parser import HTMLParser
from urllib.parse import urljoin, urlsplit

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
if not BASE.startswith(("http://127.0.0.1:", "http://localhost:")):
    raise SystemExit("Use an isolated localhost server only")
ROOT = Path(__file__).resolve().parents[1]
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args, **kwargs):
        return None
opener = urllib.request.build_opener(NoRedirect)
def request(path, method="GET"):
    req = urllib.request.Request(BASE + path, method=method)
    try:
        response = opener.open(req, timeout=20)
    except urllib.error.HTTPError as error:
        response = error
    return response.code, response.headers, response.read().decode("utf-8", "replace")
def request_follow(path, max_redirects=5):
    """Follow same-site GET redirects on the isolated local server."""
    current = path
    base_host = urlsplit(BASE).hostname
    for _ in range(max_redirects + 1):
        status, headers, body = request(current)
        if status not in (301, 302, 303, 307, 308):
            return status, current, body
        location = headers.get("Location")
        assert location, ("redirect missing Location", current, status)
        target = urlsplit(urljoin(BASE + current, location))
        assert target.hostname in (base_host, "jaipurengineers.com"), ("external redirect in local test", current, location)
        current = target.path + (("?" + target.query) if target.query else "")
    raise AssertionError(("redirect limit exceeded", path, max_redirects))
class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.h1 = 0
        self.canonicals = []
    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == "h1":
            self.h1 += 1
        if tag == "link" and attrs.get("rel") == "canonical":
            self.canonicals.append(attrs.get("href"))

aliases = json.loads((ROOT / "docs/gsc-recovery-20261017/aliases.json").read_text())
for alias in aliases:
    for suffix in ("", "/"):
        for method in ("GET", "HEAD"):
            status, headers, _ = request(alias["from"] + suffix + "?utm_source=recovery-test", method)
            assert status == 301, (alias, method, status)
            expected = alias["to"] + "?utm_source=recovery-test"
            location = headers["Location"]
            assert location in (expected, BASE + expected), (alias, location)
    # Exercise a legacy course URL, never the lead-submit handler.
    if alias["from"].startswith("/courses/"):
        status, _, _ = request(alias["from"], "POST")
        assert status not in (301, 302, 303, 307, 308), (alias, "POST redirected")
pages = json.loads((ROOT / "includes/recovered-learning-pages.json").read_text())
for slug in list(pages) + ["recovered-learning-guides"]:
    status, _, body = request("/" + slug)
    assert status == 200, (slug, status)
    parsed = Page()
    parsed.feed(body)
    assert parsed.h1 == 1, (slug, parsed.h1)
    assert parsed.canonicals == ["https://jaipurengineers.com/" + slug], (slug, parsed.canonicals)
    assert not any(marker in body for marker in ("Warning:", "Fatal error:", "Parse error:")), slug
    status, headers, _ = request("/" + slug + "/")
    assert status == 301 and headers["Location"] in ("/" + slug, BASE + "/" + slug), slug
for path in ("/gsc-unknown-path-test", "/courses/no-such-course/",
             "/courses/data-analyst-course/lessons/gsc-unknown-lesson/",
             "/tag/gsc-unknown-tag/"):
    status, _, _ = request(path)
    assert status == 404, (path, status)
for path in ("/courses", "/sitemap.xml", "/robots.txt"):
    status, headers, _ = request(path)
    assert status == 200, (path, status, dict(headers))
print(f"PASS: {len(aliases)} aliases, query/method contracts, {len(pages)+1} rendered resources and negative paths")

status, headers, _ = request("/courses/?q=java")
assert status == 301 and headers["Location"] in ("/courses?q=java", BASE + "/courses?q=java"), (status, dict(headers))
status, headers, body = request("/courses?q=java")
assert status == 200, (status, dict(headers))
parsed = Page()
parsed.feed(body)
assert parsed.h1 == 1 and parsed.canonicals == ["https://jaipurengineers.com/courses"]
status, headers, _ = request("/assets")
assert status == 301 and headers["Location"] in ("/assets/", BASE + "/assets/"), (status, dict(headers))
print("PASS: canonical catalog/filter route; real asset-directory slash handling retained")

# Historical 5xx paths have no corresponding content in this repository.
# An isolated clean checkout must return a genuine 404, not a 500 or generic 200.
audit = json.loads((ROOT / "docs/gsc-recovery-20261017/live-5xx-audit-20261020.json").read_text())
for row in audit["results"]:
    path = row["url"].removeprefix("https://jaipurengineers.com")
    for method in ("GET", "HEAD"):
        status, _, _ = request(path, method)
        assert status == 404, ("historical 5xx negative route", path, method, status)
print(f"PASS: {len(audit['results'])} historical 5xx paths return 404 in isolated checkout")

# The rewrite-recursion fix must preserve existing root and nested clean routes.
existing = json.loads((ROOT / "docs/gsc-recovery-20261017/existing-page-audit-20261020.json").read_text())
for row in existing["results"]:
    path = row["url"].removeprefix("https://jaipurengineers.com")
    status, _, body = request(path)
    assert status == 200, ("existing root page", path, status)
    parsed = Page()
    parsed.feed(body)
    assert parsed.h1 == 1 and parsed.canonicals == [row["url"]], (path, parsed.h1, parsed.canonicals)
    assert not any(marker in body for marker in ("Warning:", "Fatal error:", "Parse error:")), path
# /blog is a legacy directory alias. Verify its intentional redirect
# reaches the canonical /blogs/ hub instead of treating the first 301 as a failure.
for path in ("/blog", "/blog/"):
    for method in ("GET", "HEAD"):
        status, headers, _ = request(path, method)
        assert status == 301, ("legacy blog alias", path, method, status)
        assert headers["Location"] in ("/blogs/", BASE + "/blogs/"), (path, headers.get("Location"))
status, final_path, body = request_follow("/blog")
assert status == 200 and final_path == "/blogs/", ("existing blog route", "/blog", status, final_path)
parsed = Page()
parsed.feed(body)
assert parsed.h1 == 1, (final_path, parsed.h1)
for path in ("/blogs/", "/blogs/post?slug=java-nullpointerexception-debugging-guide"):
    status, _, body = request(path)
    assert status == 200, ("existing blog route", path, status)
    parsed = Page()
    parsed.feed(body)
    assert parsed.h1 == 1, (path, parsed.h1)
for path in ("/blog/page/999/", "/header/no-such-template/", "/footer/no-such-template/",
             "/blogs/post/not-a-real-article/", "/courses/not-a-real-course/deeper/"):
    status, _, _ = request(path)
    assert status == 404, ("nested unknown route", path, status)
print(f"PASS: {len(existing['results'])} existing root pages, nested blog routes and deeper negative paths")

# Keep triage evidence and inventory in sync without changing historical flags.
import csv
with (ROOT / "docs/gsc-recovery-20261017/url-inventory.csv").open(newline="") as source:
    inventory = list(csv.DictReader(source))
assert len(inventory) == len({row["url"] for row in inventory}) == 1367
reviewed = {row["url"]: row for row in inventory if row["action"] == "existing_live"}
assert set(reviewed) == {row["url"] for row in existing["results"]}
for url, row in reviewed.items():
    assert row["gsc_404_example"] == row["gsc_5xx_example"] == "false"
    assert row["performance_example"] == "true"
    assert row["target"] == url.removeprefix("https://jaipurengineers.com")
print("PASS: 32 existing_live classifications retain original evidence flags")
