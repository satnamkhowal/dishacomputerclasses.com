<?php
return [
    'intro' => 'Python generators produce values one at a time, which can make data pipelines clearer and avoid building an entire result list in memory. This guide explains iterables, iterators, yield, generator expressions, exhaustion, and practical limits with examples you can adapt.',
    'body_html' => <<<'HTML'
<h2>Iterable, iterator, and generator: how they relate</h2>
<p>An <strong>iterable</strong> is an object Python can obtain an iterator from, commonly with <code>iter(value)</code>. Lists, strings, dictionaries, and files are familiar examples. An <strong>iterator</strong> produces the next value when asked; it implements <code>__next__()</code> and raises <code>StopIteration</code> when exhausted. A <strong>generator</strong> is a convenient kind of iterator created by a generator function or generator expression.</p>
<p>A list stores its values for reuse. An iterator is usually consumed as it is read. That difference matters when you need to loop twice, index values, or keep the results around.</p>

<h2>Use yield to produce a stream</h2>
<p>A function containing <code>yield</code> is a generator function. Calling it creates a generator object; the body begins running when iteration asks for its first value. At each <code>yield</code>, execution pauses while local state is retained. The next request resumes from that point.</p>
<div class="je-code-example"><pre><code>def even_numbers(limit):
    for number in range(limit + 1):
        if number % 2 == 0:
            yield number

values = even_numbers(6)
print(next(values))  # 0
print(next(values))  # 2

for value in values:
    print(value)     # 4, then 6</code></pre></div>
<p>The loop and calls to <code>next()</code> share the same iterator. After the two explicit calls, the loop continues at the next value rather than starting over. A later attempt to read an exhausted generator raises <code>StopIteration</code>; a <code>for</code> loop handles that signal automatically.</p>
<p>Use <code>return</code> when a function should finish with one result. In a generator, <code>return</code> ends iteration; it does not emit another item for a normal <code>for</code> loop.</p>

<h2>Transform data without an intermediate list</h2>
<p>Generators are useful when values can be processed one by one. For example, filter a large stream of log lines and parse only matching records:</p>
<div class="je-code-example"><pre><code>def error_lines(file_object):
    for line in file_object:
        if "ERROR" in line:
            yield line.rstrip()

with open("application.log", encoding="utf-8") as log_file:
    for line in error_lines(log_file):
        print(line)</code></pre></div>
<p>The generator does not first create a second list containing every matching line. It requests each line as the loop needs it. The surrounding file context manager keeps the file open while the generator is consumed and closes it afterward. If a generator owns a resource itself, make cleanup explicit with a context manager or <code>try/finally</code>, and ensure callers consume or close it appropriately.</p>

<h2>Generator expressions for short pipelines</h2>
<p>For a simple transformation, parentheses create a generator expression. Compare it with a list comprehension:</p>
<div class="je-code-example"><pre><code>squares_list = [number * number for number in range(1_000_000)]
squares_stream = (number * number for number in range(1_000_000))

total = sum(squares_stream)</code></pre></div>
<p>The list comprehension constructs and stores all the square values. The generator expression computes each value as it is requested. This can reduce the memory needed for an intermediate result, but it does not make every operation constant-memory: a consumer such as <code>sorted()</code> must retain values to order them, and the generator's input or other pipeline stages may also store data.</p>
<p>Prefer a list when you need repeated iteration, random access, or a stable snapshot. Prefer a generator when you can consume values once, in order, and incrementally.</p>

<h2>Chaining generators and built-in tools</h2>
<p>A generator can feed another iterator-friendly operation. This keeps transformations readable without manually managing indexes:</p>
<div class="je-code-example"><pre><code>def normalized_words(lines):
    for line in lines:
        for word in line.split():
            yield word.casefold()

with open("notes.txt", encoding="utf-8") as source:
    words = normalized_words(source)
    long_words = (word for word in words if len(word) >= 8)
    for word in long_words:
        print(word)</code></pre></div>
<p>Python's <code>itertools</code> module provides building blocks such as <code>islice</code> for consuming a bounded portion of an iterator. Check whether each operation consumes its input, returns a new iterator, or buffers values when designing a large pipeline.</p>

<h2>Common pitfalls</h2>
<ul>
<li><strong>Trying to reuse a consumed generator:</strong> create a fresh generator by calling its function again, or materialize values into a list when reuse is required.</li>
<li><strong>Assuming a generator runs when created:</strong> its body normally starts when the first value is requested, so exceptions inside it may occur during iteration.</li>
<li><strong>Calling <code>list()</code> too early:</strong> this collects all remaining values and removes the streaming memory benefit.</li>
<li><strong>Returning a generator from a closed resource:</strong> if the generator reads a file, keep that file open for the full iteration or have the generator manage its own resource scope.</li>
<li><strong>Expecting infinite input to finish:</strong> a generator may produce values forever; use a limit or a condition when the consumer needs a bounded result.</li>
</ul>

<h2>When a generator is the right tool</h2>
<p>Use a generator when the output is naturally a sequence, each item can be produced on demand, and consumers can process it in order. It is a good fit for reading files, transforming records, generating ranges of derived values, and composing filters.</p>
<p>A generator is not automatically faster, and it does not make an expensive calculation cheap. It trades stored results for incremental production. Measure the real workload and choose the simplest structure that fits its memory, reuse, and resource-lifetime needs.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.python.org/3/howto/functional.html#generators">Python Functional Programming HOWTO: generators</a></li>
<li><a href="https://docs.python.org/3/reference/expressions.html#yield-expressions">Python Language Reference: yield expressions</a></li>
<li><a href="https://docs.python.org/3/library/itertools.html">Python itertools documentation</a></li>
</ul>
HTML,
];
?>