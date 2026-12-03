#!/usr/bin/env python3
"""Contract and executable lab checks for the full-stack DSA guide."""

from __future__ import annotations

import json
import os
import re
import subprocess
from html.parser import HTMLParser
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
PAGE = ROOT / "dsa-for-full-stack-developers-is-it-necessary.php"
JAVA = ROOT / "resources/java/FullStackDsaLookupLab.java"
CANONICAL = "https://dishacomputerclasses.com/dsa-for-full-stack-developers-is-it-necessary"
EXPECTED = [
    "LINEAR: order=102 status=PAID",
    "INDEXED: order=102 status=PAID",
    "MISSING: not-found",
    "DUPLICATE: rejected id=102",
    "SUMMARY: orders=3 index=3",
]


class RenderedPage(HTMLParser):
    def __init__(self) -> None:
        super().__init__()
        self.h1 = 0
        self.canonicals: list[str | None] = []
        self.schemas: list[str] = []
        self._schema: list[str] | None = None

    def handle_starttag(self, tag: str, attrs) -> None:
        values = dict(attrs)
        if tag == "h1":
            self.h1 += 1
        if tag == "link" and values.get("rel") == "canonical":
            self.canonicals.append(values.get("href"))
        if tag == "script" and values.get("type") == "application/ld+json":
            self._schema = []

    def handle_data(self, data: str) -> None:
        if self._schema is not None:
            self._schema.append(data)

    def handle_endtag(self, tag: str) -> None:
        if tag == "script" and self._schema is not None:
            self.schemas.append("".join(self._schema))
            self._schema = None


source = PAGE.read_text(encoding="utf-8")
assert "https://www.jaipurengineers.in" not in source
assert "jaipurengineers.in" not in source
assert "$canonical = '" + CANONICAL + "';" in source
assert "FullStackDsaLookupLab.java" in source
assert "Java Programming" in source and "Spring Boot Backend" in source
assert "constant-time" in source and "properly dispersed hash function" in source
assert all(term not in source.lower() for term in (
    "guaranteed placement", "100% placement", "salary guarantee", "best institute",
))

env = os.environ.copy()
env["REQUEST_URI"] = "/dsa-for-full-stack-developers-is-it-necessary"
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

parsed = RenderedPage()
parsed.feed(render.stdout)
assert parsed.h1 == 1, parsed.h1
assert parsed.canonicals == [CANONICAL], parsed.canonicals
decoded = [json.loads(item) for item in parsed.schemas]
learning = [item for item in decoded if item.get("@type") == "LearningResource"]
assert len(learning) == 1
assert learning[0]["url"] == CANONICAL
assert learning[0]["provider"]["name"] == "Disha Computer Classes"

run = subprocess.run(
    ["java", str(JAVA)],
    cwd=ROOT,
    text=True,
    capture_output=True,
    check=False,
)
assert run.returncode == 0, run.stderr
assert run.stdout.splitlines() == EXPECTED, run.stdout
assert run.stderr == "", run.stderr

print("PASS: canonical/render/schema contract and Java 17 DSA lab")
