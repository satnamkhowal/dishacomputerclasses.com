<?php
return [
    'intro' => 'Python context managers define setup and cleanup around a block of code. The with statement makes resource handling easier to read and safer when exceptions occur. This guide explains how built-in managers work, how to write one with a class or contextlib, and when exception suppression is appropriate.',
    'body_html' => <<<'HTML'
<h2>What a context manager does</h2>
<p>A context manager establishes a temporary runtime context for a block and performs exit behavior when the block ends. Files are the familiar example: opening a file acquires a resource, while leaving a <code>with</code> block closes it, including when the block raises an exception.</p>
<div class="je-code-example"><pre><code>with open("notes.txt", encoding="utf-8") as file:
    contents = file.read()

# file has been closed after the block</code></pre></div>
<p>The <code>as</code> target receives the value returned by the manager's <code>__enter__()</code> method. The object returned there can be the manager itself or a related object, such as a file handle.</p>

<h2>How with handles cleanup</h2>
<p>For a regular context manager, Python calls <code>__enter__()</code> before running the block and calls <code>__exit__()</code> when the block finishes, including during exception unwinding. The exit method receives exception details when an exception leaves the block. If it returns a true value, that exception is suppressed; otherwise the exception continues outward.</p>
<p>That makes cleanup reliable, but also means a poorly written <code>__exit__()</code> can accidentally hide errors. Most managers should return false or <code>None</code> so unexpected exceptions remain visible.</p>

<h2>Write a class-based context manager</h2>
<p>Implement <code>__enter__</code> and <code>__exit__</code> when the resource needs explicit state or multiple methods. This small example tracks a temporary timing scope:</p>
<div class="je-code-example"><pre><code>from time import perf_counter

class Timer:
    def __enter__(self):
        self.started = perf_counter()
        return self

    def __exit__(self, exc_type, exc_value, traceback):
        self.elapsed = perf_counter() - self.started
        print(f"Elapsed: {self.elapsed:.3f}s")
        return False

with Timer() as timer:
    result = sum(range(100_000))

print(timer.elapsed)</code></pre></div>
<p>Returning <code>False</code> makes the example's intent explicit: exceptions are not swallowed. In production, avoid printing from a general-purpose utility; expose the measured value or send it to an injected logger. If setup in <code>__enter__()</code> can fail after acquiring part of a resource, it must clean up that partial acquisition itself because a successful enter did not occur.</p>

<h2>Use contextlib.contextmanager for simple cases</h2>
<p>For a straightforward setup/cleanup pair, <code>contextlib.contextmanager</code> lets a generator function describe the block boundary. Code before <code>yield</code> is setup, the yielded value is bound by <code>as</code>, and code in <code>finally</code> performs cleanup:</p>
<div class="je-code-example"><pre><code>from contextlib import contextmanager
from time import perf_counter

@contextmanager
def elapsed_time():
    started = perf_counter()
    try:
        yield
    finally:
        print(f"Elapsed: {perf_counter() - started:.3f}s")

with elapsed_time():
    do_work()</code></pre></div>
<p>The <code>try/finally</code> ensures cleanup runs when the block exits normally or through an exception. If code after <code>yield</code> catches an exception, re-raise it unless suppression is specifically intended; otherwise the caller may believe the block succeeded.</p>

<h2>Manage several resources cleanly</h2>
<p>Multiple managers can appear in one <code>with</code> statement. Python enters them from left to right and exits them in reverse order, which mirrors nested resource scopes:</p>
<div class="je-code-example"><pre><code>with open("source.txt", encoding="utf-8") as source, \
     open("copy.txt", "w", encoding="utf-8") as destination:
    for line in source:
        destination.write(line.upper())</code></pre></div>
<p>When the number of managers is only known at runtime, <code>contextlib.ExitStack</code> can register them dynamically and still unwind in the correct order if a later acquisition fails.</p>

<h2>Useful contextlib tools</h2>
<ul>
<li><strong><code>closing(object)</code>:</strong> calls an object's <code>close()</code> method when the block exits, useful for compatible objects that are not themselves context managers.</li>
<li><strong><code>nullcontext(value)</code>:</strong> provides a no-op manager when code conditionally has a resource to manage.</li>
<li><strong><code>suppress(SomeError)</code>:</strong> suppresses only specified exceptions. Use it only when continuing is known to be correct; avoid broad <code>Exception</code> suppression.</li>
<li><strong><code>ExitStack</code>:</strong> composes a variable number of context managers and cleanup callbacks.</li>
</ul>
<p>These helpers are documented in Python's standard library. Prefer a focused manager over a custom class when it expresses the needed lifecycle clearly.</p>

<h2>Common mistakes</h2>
<ol>
<li>Opening a resource before the <code>with</code> and forgetting to close it if setup fails.</li>
<li>Returning true from <code>__exit__()</code> or suppressing broad exceptions without a clear recovery policy.</li>
<li>Using a generator context manager as if it were reusable: a generator-based manager instance normally represents one use; call its decorated function again to create another.</li>
<li>Putting unrelated work inside a resource scope, which keeps locks, files, or connections open longer than needed.</li>
<li>Assuming cleanup can reverse external side effects. A context manager can release local resources, but it cannot automatically undo a remote API call or sent email.</li>
</ol>
<p>Use <code>with</code> whenever an operation has a well-defined enter/exit lifecycle. Keep the scope narrow, make cleanup deterministic, and suppress exceptions only when the code has a specific safe way to continue.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.python.org/3/reference/compound_stmts.html#the-with-statement">Python Language Reference: the with statement</a></li>
<li><a href="https://docs.python.org/3/library/contextlib.html">Python contextlib documentation</a></li>
<li><a href="https://docs.python.org/3/library/stdtypes.html#context-manager-types">Python built-in types: context manager types</a></li>
</ul>
HTML,
];
?>