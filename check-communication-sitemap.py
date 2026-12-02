#!/usr/bin/env python3
"""Keep the Java interview course's canonical URL discoverable exactly once."""

import xml.etree.ElementTree as ET

TARGET = "https://dishacomputerclasses.com/java-interview-preparation-jaipur"
NS = {"sm": "http://www.sitemaps.org/schemas/sitemap/0.9"}

root = ET.parse("sitemap.xml").getroot()
urls = [
    (node.text or "").strip()
    for node in root.findall("sm:url/sm:loc", NS)
]
assert urls.count(TARGET) == 1, (
    f"{TARGET} must appear exactly once in sitemap.xml; found {urls.count(TARGET)}"
)
duplicates = sorted({url for url in urls if urls.count(url) > 1})
assert not duplicates, f"Duplicate sitemap URLs: {duplicates}"

assert f'{TARGET}/' not in urls, "Do not publish a trailing-slash sitemap variant"

print(f"OK: {TARGET} is present once; {len(urls)} sitemap URLs are unique.")
