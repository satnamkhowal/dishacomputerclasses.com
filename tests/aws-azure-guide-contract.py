#!/usr/bin/env python3
"""Rendered and executable contract for the recovered AWS/Azure guide."""

from __future__ import annotations

import json
import os
import re
import subprocess
from html.parser import HTMLParser
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
PAGE = ROOT / "aws-vs-azure-cloud-comparison.php"
REGISTRY = ROOT / "includes/recovered-learning-pages.json"
NODE_TEST = ROOT / "docs/gsc-recovery-20261017/examples/cloud-decision-matrix.test.mjs"
CANONICAL = "https://dishacomputerclasses.com/aws-vs-azure-cloud-comparison"
SLUG = "aws-vs-azure-cloud-comparison"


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
    "$learningSlug = 'aws-vs-azure-cloud-comparison';\n"
    "require __DIR__ . '/includes/recovered-learning-template.php';\n"
)

pages = json.loads(REGISTRY.read_text(encoding="utf-8"))
page = pages[SLUG]
assert len(page["sections"]) >= 8
assert len(page["examples"]) == 1
assert page["course"] == "cloud-computing-course-jaipur"
assert "rankCandidates" in page["examples"][0]["code"]
source_urls = {source["url"] for source in page["sources"]}
assert any(url.startswith("https://docs.aws.amazon.com/") for url in source_urls)
assert any(url.startswith("https://learn.microsoft.com/") for url in source_urls)
assert any("pricing" in url for url in source_urls)
assert all(term not in json.dumps(page).lower() for term in (
    "guaranteed placement", "100% placement", "salary guarantee", "best institute",
    "aws is always better", "azure is always better",
))

env = os.environ.copy()
env["REQUEST_URI"] = "/aws-vs-azure-cloud-comparison"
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
    "Reject the universal-best question",
    "Verify region and service details directly",
    "Estimate the complete cost model",
    "Document the decision and exit triggers",
):
    assert phrase in visible
for href in (
    "/cloud-computing-course-jaipur",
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
    "PASS: weighted ranking, deterministic ties, validation, "
    "immutability and displayed/source consistency"
)

print("PASS: AWS/Azure guide render/canonical/schema and executable decision-matrix contract")
