<?php
return [
    'intro' => 'Python type hints describe the values a function or variable is expected to use. They help editors and static type checkers find mistakes and make interfaces easier to understand, but Python does not automatically enforce them at runtime. This guide starts with useful annotations, then shows unions, TypedDict, Protocol, and practical limits.',
    'body_html' => <<<'HTML'
<h2>What a type hint does—and does not do</h2>
<p>Python annotations provide information for tools such as IDEs and static type checkers. The interpreter generally does not reject a call just because an argument disagrees with its annotation. Treat hints as a documented contract that a checker can analyze, not as automatic input validation.</p>
<div class="je-code-example"><pre><code>def format_name(first: str, last: str) -> str:
    return f"{first.strip()} {last.strip()}"</code></pre></div>
<p>The parameter annotations describe expected inputs and the arrow describes the return type. A checker can flag a call such as <code>format_name(12, "Shah")</code>, while normal Python execution may still run until the code encounters an operation that cannot handle that value.</p>

<h2>Annotate collections and optional results</h2>
<p>Use built-in collection types with type arguments to document what they contain:</p>
<div class="je-code-example"><pre><code>def average(scores: list[float]) -> float:
    if not scores:
        raise ValueError("scores cannot be empty")
    return sum(scores) / len(scores)

def find_email(users: dict[int, str], user_id: int) -> str | None:
    return users.get(user_id)</code></pre></div>
<p>The union <code>str | None</code> is supported in Python 3.10 and later. For older supported versions, use <code>Optional[str]</code> from <code>typing</code>. The return type communicates that callers must account for no match; it does not remove the need to check the value before using string methods.</p>

<h2>Use TypedDict for dictionary-shaped data</h2>
<p>When a function expects a dictionary with known keys and value types, <code>TypedDict</code> can describe that shape for static analysis:</p>
<div class="je-code-example"><pre><code>from typing import TypedDict

class UserPayload(TypedDict):
    id: int
    name: str
    email: str | None

def display_user(payload: UserPayload) -> str:
    return f"{payload['name']} ({payload['id']})"</code></pre></div>
<p>A TypedDict is still a regular dictionary at runtime. Its required keys and value types are not automatically validated when arbitrary JSON is loaded. Use a runtime validation layer when data comes from an untrusted request, file, or external service.</p>

<h2>Use Protocol for behavior-based interfaces</h2>
<p>A <code>Protocol</code> describes methods or attributes that an object must provide. A class can satisfy it by having the required behavior, without explicitly inheriting from the protocol. This is useful when a function accepts several compatible implementations:</p>
<div class="je-code-example"><pre><code>from typing import Protocol

class HasName(Protocol):
    @property
    def name(self) -> str: ...

def greet(person: HasName) -> str:
    return f"Hello, {person.name}"</code></pre></div>
<p>Static type checkers can verify that an object passed to <code>greet</code> provides the required property. A protocol is not the same as runtime validation; a protocol decorated with <code>@runtime_checkable</code> performs only limited runtime attribute-presence checks, not full signature or value validation.</p>

<h2>Keep annotations useful and readable</h2>
<ul>
<li><strong>Start at public boundaries:</strong> annotate function inputs and outputs that form a reusable interface.</li>
<li><strong>Prefer precise types:</strong> use <code>str | None</code> when a value may be absent instead of broad <code>Any</code>.</li>
<li><strong>Do not over-annotate trivial locals:</strong> let type inference work when the assignment is clear.</li>
<li><strong>Use a checker consistently:</strong> choose the team's checker and configuration, then fix warnings that reveal real ambiguity.</li>
<li><strong>Keep runtime checks separate:</strong> validate external data explicitly, even when a TypedDict or annotation documents the expected shape.</li>
</ul>
<p><code>Any</code> can be useful at an untyped integration boundary, but it disables many checks as values flow through the code. Narrow the value to a known type as soon as practical rather than spreading <code>Any</code> through the application.</p>

<h2>Common mistakes</h2>
<ol>
<li>Assuming annotations prevent invalid values during ordinary execution.</li>
<li>Writing a non-optional return type when the function can return <code>None</code>.</li>
<li>Using <code>cast()</code> as if it converts or validates data; it only informs the type checker.</li>
<li>Using <code>TypedDict</code> as a substitute for validating untrusted JSON.</li>
<li>Adding annotations that conflict with behavior and then ignoring checker diagnostics instead of resolving the mismatch.</li>
</ol>
<p>Type hints work best when they clarify a real contract. Add them progressively, run static analysis in development or CI, and keep runtime validation for runtime trust boundaries.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.python.org/3/library/typing.html">Python typing module documentation</a></li>
<li><a href="https://typing.python.org/en/latest/spec/type-system.html">Python typing specification: type system</a></li>
<li><a href="https://typing.python.org/en/latest/spec/typeddict.html">Python typing specification: TypedDict</a></li>
</ul>
HTML,
];
?>