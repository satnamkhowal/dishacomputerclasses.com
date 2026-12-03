#!/usr/bin/env python3
"""Rendered and executable contract for the recovered fresher interview guide."""

from __future__ import annotations

import json
import os
import re
import subprocess
from html.parser import HTMLParser
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
PAGE = ROOT / "technical-interview-preparation-guide-freshers.php"
REGISTRY = ROOT / "includes/recovered-learning-pages.json"
NODE_TEST = ROOT / "docs/gsc-recovery-20261017/examples/interview-case-summary.test.mjs"
CANONICAL = "https://dishacomputerclasses.com/technical-interview-preparation-guide-freshers"
SLUG = "technical-interview-preparation-guide-freshers"


class RenderedPage(HTMLParser):
    def __init__(self) -> None:
        super().__init__()
        self.h1 = 0
        self.canonicals: list[str | None] = []
        self.schemas: list[str] = []
        self.links: list[str] = []
        self.text: list[str] = []
        self._schema: list[str] | None = None

    def handle_starttag(self, tag: str, attrs) -> None:
        values = dict(attrs)
        if tag == "h1":
            self.h1 += 1
        if tag == "link" and values.get("rel") == "canonical":
            self.canonicals.append(values.get("href"))
        if tag == "a" and values.get("href"):
            self.links.append(values["href"])
        if tag == "script" and values.get("type") == "application/ld+json":
            self._schema = []

    def handle_data(self, data: str) -> None:
        self.text.append(data)
        if self._schema is not None:
            self._schema.append(data)

    def handle_endtag(self, tag: str) -> None:
        if tag == "script" and self._schema is not None:
            self.schemas.append("".join(self._schema))
            self._schema = None


wrapper = PAGE.read_text(encoding="utf-8")
assert wrapper == (
    "<?php\n"
    "$learningSlug = 'technical-interview-preparation-guide-freshers';\n"
    "require __DIR__ . '/includes/recovered-learning-template.php';\n"
)

pages = json.loads(REGISTRY.read_text(encoding="utf-8"))
page = pages[SLUG]
assert len(page["sections"]) >= 8
assert len(page["examples"]) == 1
assert page["course"] == "full-stack-development-course-jaipur"
assert "summarizeCases" in page["examples"][0]["code"]
source_urls = {source["url"] for source in page["sources"]}
assert any(url.startswith("https://docs.github.com/") for url in source_urls)
assert any(url.startswith("https://developer.mozilla.org/") for url in source_urls)
assert any(url.startswith("https://cheatsheetseries.owasp.org/") for url in source_urls)
assert all(term not in json.dumps(page).lower() for term in (
    "guaranteed placement", "100% placement", "salary guarantee", "best institute",
    "guaranteed job", "guaranteed selection",
))

env = os.environ.copy()
env["REQUEST_URI"] = "/technical-interview-preparation-guide-freshers"
render = subprocess.run(
    ["php", str(PAGE)],
    cwd=ROOT,
    env=env,
    text=True,
    capture_output=True,
    check=False,
)
assert render.returncode == 0, render.stderr
assert not re.search(r"(Warning:|Fatal error:|Parse error:)", render.stdout + render.stderr)
assert "jaipurengineers.in" not in render.stdout

parsed = RenderedPage()
parsed.feed(render.stdout)
assert parsed.h1 == 1, parsed.h1
assert parsed.canonicals == [CANONICAL], parsed.canonicals
decoded = [json.loads(item) for item in parsed.schemas]
learning = [item for item in decoded if item.get("@type") == "LearningResource"]
assert len(learning) == 1
assert learning[0]["url"] == CANONICAL
assert learning[0]["provider"]["name"] == "Disha Computer Classes"

visible = " ".join(parsed.text)
for phrase in (
    "Start from the role, not a universal question list",
    "Prepare truthful project evidence",
    "Make tests part of the answer",
    "Run a timed mock and keep a gap log",
):
    assert phrase in visible
for href in (
    "/full-stack-development-course-jaipur",
    "/recovered-learning-guides",
    "/courses",
    "/enquiry",
):
    assert href in parsed.links

node = subprocess.run(
    ["node", str(NODE_TEST)],
    cwd=ROOT,
    text=True,
    capture_output=True,
    check=False,
)
assert node.returncode == 0, node.stderr
assert node.stdout.strip() == (
    "PASS: interview case summary, validation, immutability "
    "and displayed/source consistency"
)

print("PASS: interview guide render/canonical/schema and executable case-summary contract")
