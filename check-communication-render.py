"""Render the actual course with PHP; no server, network or lead submission.

Run from repository root: python3 check-communication-render.py
This validates HTML output, not browser layout or form delivery.
"""
import json
import subprocess
from html.parser import HTMLParser


class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.tags = []
        self.schemas = []
        self.script = None
        self.text = []

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        self.tags.append((tag, attrs))
        if tag == 'script' and attrs.get('type') == 'application/ld+json':
            self.script = []

    def handle_data(self, data):
        if self.script is not None:
            self.script.append(data)
        else:
            self.text.append(data)

    def handle_endtag(self, tag):
        if tag == 'script' and self.script is not None:
            self.schemas.append(json.loads(''.join(self.script)))
            self.script = None


def check(html):
    p = Page()
    p.feed(html)
    tags = lambda name: [a for t, a in p.tags if t == name]
    canonical = 'https://dishacomputerclasses.com/java-interview-preparation-jaipur'
    assert len(tags('h1')) == 1, 'Expected one H1'
    assert len(tags('title')) == 1, 'Expected one title'
    assert [a['href'] for a in tags('link') if a.get('rel') == 'canonical'] == [canonical]
    descriptions = [a.get('content', '') for a in tags('meta') if a.get('name') == 'description']
    assert len(descriptions) == 1 and 'clear English' in descriptions[0]
    assert not any('noindex' in a.get('content', '').lower() for a in tags('meta') if a.get('name', '').lower() == 'robots')
    courses = [s for s in p.schemas if isinstance(s, dict) and s.get('@type') == 'Course']
    assert len(courses) == 1, 'Expected one Course schema'
    course = courses[0]
    assert course['url'] == canonical
    assert course['name'] == 'Java Interview Preparation in Jaipur'
    assert course['description'] == descriptions[0]
    assert course['provider']['name'] == 'Disha Computer Classes'
    visible = ' '.join(p.text)
    for phrase in ['Structure a technical answer', 'Explain OOP', 'Describe a Collections choice', 'Walk through a backend request', 'Think aloud while debugging', 'Present a Spring Boot project', 'Handle interview follow-ups in English', 'Review a practice recording']:
        assert phrase in visible, phrase
    for phrase in [
        'Define the concept in one sentence',
        'Trace one request from endpoint and validation',
        'separates your contribution, evidence, trade-off',
        'whether order or duplicates matter',
    ]:
        assert phrase in visible, phrase
    assert 'Learn with trainer-led examples, hands-on practice and project-oriented exercises.' not in visible
    for phrase in [
        'Map a real or learning-project request',
        'required operations',
        'expected versus observed behavior',
        'your own contribution, one design trade-off',
    ]:
        assert phrase in visible, phrase
    assert 'Build and present this project using the course workflow.' not in visible
    links = [a.get('href') for a in tags('a')]
    for href in ['core-java-course-jaipur', 'spring-boot-course-jaipur', 'java-rest-api-course-jaipur', 'personality-development-course-jaipur', '#enquiry', '#curriculum']:
        assert href in links, href
    related_descriptions = [
        'Review J2SE, object-oriented programming, collections, exceptions and JDBC',
        'Connect Spring Boot, REST APIs, JPA, validation and microservices',
        'Practise describing REST endpoints, JSON payloads, validation and Postman checks',
        'Practise clear English explanations of your project contribution, technical reasoning',
    ]
    assert len(set(related_descriptions)) == 4, 'Related course descriptions must be distinct'
    for description in related_descriptions:
        assert description in visible, description
    assert 'Review the focused syllabus and practical learning path.' not in visible
    ids = [a['id'] for _, a in p.tags if 'id' in a]
    assert ids.count('enquiry') == ids.count('curriculum') == 1
    assert any(a.get('action') == '/lead-submit' and a.get('method', '').lower() == 'post' for a in tags('form'))
    inputs = {a.get('name'): a for a in tags('input')}
    assert 'required' in inputs['name'] and 'required' in inputs['phone']
    assert inputs['course']['value'] == course['name']
    assert inputs['source']['value'] == course['name']
    assert inputs['course']['type'] == 'hidden'
    assert inputs['email']['type'] == 'email'
    assert sum(a.get('name') == 'message' for a in tags('textarea')) == 1


if __name__ == '__main__':
    result = subprocess.run(['php', '-d', 'display_errors=stderr', '-d', 'error_reporting=32767', 'java-interview-preparation-jaipur.php'], capture_output=True, text=True, timeout=30)
    assert result.returncode == 0, result.stderr
    assert not result.stderr.strip(), result.stderr
    check(result.stdout)
    print('PASS: actual PHP output; metadata, Course schema, eight modules, related links, anchors and form markup. Browser layout and form delivery NOT tested.')
