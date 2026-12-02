#!/usr/bin/env python3
"""Static contract for the 2027 roadmap hub and its image-planning document."""

from pathlib import Path

root = Path(__file__).resolve().parents[1]
page = (root / "career-roadmaps-2027.php").read_text(encoding="utf-8")
footer = (root / "footer.php").read_text(encoding="utf-8")
prompts = (root / "docs/2027-course-roadmap-image-prompts.md").read_text(encoding="utf-8")

assert "$siteCanonical = $roadmapBase . '/career-roadmaps-2027';" in page
assert "$siteCanonical = $roadmapBase . '/career-roadmaps-2027.php';" not in page
assert 'href="career-roadmaps-2027.php"' not in footer
assert footer.count('href="career-roadmaps-2027"') == 2

required_prompt_guards = [
    "PROMPTS ONLY",
    "not a bulk-production queue",
    "Do not generate one graphic per course automatically",
    "docs/IMAGE-PRODUCTION-WORKFLOW.md",
    "SKIP-DUPLICATE",
    "does not contain a course-roadmap image slot",
    "Add a complete queue row",
    "do not pre-generate an inventory for every course",
    "Do not call this prompt library, a prompt row or a commit an image or deployment",
]
for guard in required_prompt_guards:
    assert guard in prompts, f"missing prompt guard: {guard}"

assert "Create a unique graphic for EVERY VERIFIED course" not in prompts
print("PASS: roadmap canonical, internal-link and image-production guardrails")
