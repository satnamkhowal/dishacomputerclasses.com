#!/usr/bin/env python3
"""Read-only integration checks against an isolated local PHP/Apache server."""
import json
import sys
from html.parser import HTMLParser
from urllib.error import HTTPError
from urllib.parse import urlparse
from urllib.request import urlopen

class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.canonicals, self.robots, self.og, self.schemas = [], [], [], []
        self.h1 = 0
        self.capture = False
        self.buf = ""
    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "h1": self.h1 += 1
        if tag == "link" and a.get("rel") == "canonical": self.canonicals.append(a.get("href"))
        if tag == "meta" and a.get("name") == "robots": self.robots.append(a.get("content", ""))
        if tag == "meta" and a.get("property") == "og:url": self.og.append(a.get("content"))
        if tag == "script" and a.get("type") == "application/ld+json":
            self.capture, self.buf = True, ""
    def handle_data(self, data):
        if self.capture: self.buf += data
    def handle_endtag(self, tag):
        if tag == "script" and self.capture:
            self.schemas.append(json.loads(self.buf))
            self.capture = False

base = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
assert urlparse(base).hostname in ("127.0.0.1", "localhost"), "Local server only"
cases = [
    (
        "/blogs/post?slug=java-nullpointerexception-debugging-guide",
        "/blogs/post?slug=java-nullpointerexception-debugging-guide",
        200,
        False,
    ),
    (
        "/blogs/post?slug=java-full-stack-roadmap-for-beginners-jaipur",
        "/blogs/post?slug=java-full-stack-roadmap-for-beginners-jaipur",
        200,
        True,
    ),
]
cases += [(f"/{p}", f"/{p}", 200, False) for p in ("career-guides", "free-tutorials", "interview-questions")]
cases += [("/blogs/?q=java", "/blogs/", 200, True), ("/blogs/post?slug=je-nonexistent-qa", None, 404, True)]
for path, canonical, status, noindex in cases:
    try:
        response = urlopen(base + path, timeout=20)
    except HTTPError as error:
        response = error
    with response:
        body = response.read().decode()
        assert response.status == status, (path, response.status)
    for error in ("Fatal error", "Parse error", "Warning:", "Uncaught"):
        assert error not in body, (path, error)
    page = Page()
    page.feed(body)
    assert page.h1 == 1, (path, page.h1)
    if canonical:
        expected = "https://dishacomputerclasses.com" + canonical
        assert page.canonicals == [expected], (path, page.canonicals)
        assert page.og == [expected], (path, page.og)
        for schema in page.schemas:
            if schema.get("@type") == "BlogPosting":
                assert schema["mainEntityOfPage"] == expected
    assert any("noindex" in r for r in page.robots) == noindex, (path, page.robots)
    print("PASS", status, path)
print("PASS: seven rendered routes, original-vs-seed indexing, canonical/social/schema and H1 contracts")
