#!/usr/bin/env python3
"""Contract and runtime checks for the Spring Boot idempotent-write learning lab."""

from pathlib import Path
import subprocess
import sys

root = Path(sys.argv[1]) if len(sys.argv) > 1 else Path(__file__).resolve().parents[1]
source = root / "resources/java/IdempotentOrderServiceLab.java"
page = (root / "spring-boot-course-jaipur.php").read_text()
adapter = (root / "course-page-quick.php").read_text()
template = (root / "course-page-extra-template.php").read_text()

run = subprocess.run(
    ["java", str(source)],
    check=True,
    capture_output=True,
    text=True,
    timeout=20,
)
expected = """PASS: same idempotency key returns the same order
PASS: conflicting payload is rejected
PASS: a new key creates a new order
SUMMARY: createdOrders=2
"""
assert run.stdout == expected, run.stdout
assert run.stderr == "", run.stderr

assert page.count("resources/java/IdempotentOrderServiceLab.java") == 2
assert "'command' => 'java resources/java/IdempotentOrderServiceLab.java'" in page
assert "spring.io/guides/gs/rest-service/" in page
assert "docs.spring.io/spring-framework/reference/web/webmvc/mvc-controller.html" in page
assert "datatracker.ietf.org/doc/html/rfc9110#section-9.2.2" in page
for claim in ("guaranteed placement", "salary", "100% placement", "job guarantee"):
    assert claim not in page.lower(), claim

assert "$lab = $quickCourse['lab'] ?? null;" in adapter
assert "'relatedLinks','lab'" in adapter
assert 'id="backend-lab"' in template
assert "Download tested Java source" in template
assert "Review rubric" in template
assert "htmlspecialchars((string)($course['lab']['download'] ?? '')" in template
assert "htmlspecialchars((string)($source['href'] ?? '')" in template

print("PASS: Java 17 lab output and Spring Boot page/template contracts")
