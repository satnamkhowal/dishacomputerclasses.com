<?php
return [
    'intro' => 'A Python decorator wraps or replaces a function with another callable, often to add behavior such as timing, logging, or access checks. This guide explains how @ syntax works, how to preserve function metadata with functools.wraps, how decorator factories capture options, and when a decorator is the right abstraction.',
    'body_html' => <<<'HTML'
<h2>What the @ syntax does</h2>
<p>A decorator is a callable applied to a function when the function is defined. The common syntax <code>@decorate</code> above a function is roughly equivalent to defining the function and then assigning <code>function = decorate(function)</code>. The decorator's returned object is bound to the function's name.</p>
<p>This means decorators are not automatically run every time the decorated function is called. The decorator expression is evaluated at definition time; a wrapper function returned by the decorator may then run on each later call.</p>

<h2>Build a simple timing decorator</h2>
<p>A decorator often defines an inner wrapper that receives the original function's arguments, performs extra work, and returns the original result:</p>
<div class="je-code-example"><pre><code>from functools import wraps
from time import perf_counter

def timed(function):
    @wraps(function)
    def wrapper(*args, **kwargs):
        started = perf_counter()
        try:
            return function(*args, **kwargs)
        finally:
            elapsed = perf_counter() - started
            print(f"{function.__name__}: {elapsed:.4f}s")
    return wrapper

@timed
def total_price(prices):
    return sum(prices)

print(total_price([10, 20, 30]))</code></pre></div>
<p>The wrapper uses <code>*args</code> and <code>**kwargs</code> so it can forward positional and keyword arguments. Its <code>try/finally</code> records elapsed time even if the wrapped function raises an exception, while allowing that exception to propagate. In reusable code, prefer a logger or injected reporting function over printing directly.</p>

<h2>Preserve metadata with functools.wraps</h2>
<p>Without <code>@wraps(function)</code>, tools that inspect the decorated callable may see the inner function's name and docstring instead of the original's. <code>functools.wraps</code> copies useful metadata and sets <code>__wrapped__</code>, which helps documentation tools, debuggers, and introspection. Include it on wrappers unless you have a deliberate reason not to.</p>
<p>A wrapper should also preserve the wrapped function's return value and exception behavior unless changing them is the explicit purpose of the decorator. A decorator that swallows errors or forgets to return a result can silently change a function's contract.</p>

<h2>Use a decorator factory for options</h2>
<p>When a decorator needs configuration, add an outer function that accepts the options and returns the actual decorator:</p>
<div class="je-code-example"><pre><code>from functools import wraps

def require_role(role):
    def decorate(function):
        @wraps(function)
        def wrapper(user, *args, **kwargs):
            if role not in user.roles:
                raise PermissionError(f"Requires role: {role}")
            return function(user, *args, **kwargs)
        return wrapper
    return decorate

@require_role("editor")
def publish_article(user, article_id):
    return f"Published {article_id}"</code></pre></div>
<p>Here <code>require_role("editor")</code> creates a decorator configured with the required role; that decorator then wraps <code>publish_article</code>. In a real application, authentication and authorization should use the framework's supported security mechanisms. A small example is not a substitute for a complete security design.</p>

<p>For a configured decorator, keep the configuration and the wrapper's job separate: the outer factory captures options once, the decorator receives the function, and the inner wrapper handles each call. This separation makes it easier to unit-test the policy independently and to see which values are fixed when the function is defined.</p>
<p>For example, a retry decorator would need an explicit policy for which exceptions are retryable, how many attempts are allowed, and whether delay is appropriate. Retrying every exception can hide programming errors or repeat a non-idempotent side effect. Prefer a library or framework mechanism when it already provides the required behavior.</p>

<h2>Stacking decorators</h2>
<p>Multiple decorators are applied from the closest one to the function outward. For example:</p>
<div class="je-code-example"><pre><code>@first
@second
def work():
    pass</code></pre></div>
<p>is equivalent in effect to <code>work = first(second(work))</code>. Order matters because each decorator receives the result returned by the one below it. When wrappers change arguments, exceptions, or return values, document the order and test the combined behavior.</p>

<h2>Common mistakes and practical limits</h2>
<ul>
<li><strong>Forgetting <code>wraps</code>:</strong> metadata and introspection become misleading.</li>
<li><strong>Dropping the return value:</strong> return the wrapped call's result unless intentionally changing the API.</li>
<li><strong>Changing exception behavior unexpectedly:</strong> cleanup can use <code>finally</code> without hiding exceptions.</li>
<li><strong>Capturing mutable options:</strong> be careful with shared mutable state in decorator factories, especially when wrappers are called concurrently.</li>
<li><strong>Overusing decorators:</strong> a helper function or explicit call may be easier to understand when behavior is local or highly stateful.</li>
<li><strong>Assuming sync wrappers handle async functions:</strong> an ordinary wrapper does not automatically await an asynchronous function; write an <code>async def</code> wrapper when the decorated callable is async.</li>
</ul>
<p>Decorators fit cross-cutting behavior applied consistently around functions. Keep them small, preserve the callable's contract, and make important effects visible to readers.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.python.org/3/reference/compound_stmts.html#function-definitions">Python Language Reference: function definitions</a></li>
<li><a href="https://docs.python.org/3/library/functools.html#functools.wraps">Python functools: wraps</a></li>
<li><a href="https://docs.python.org/3/glossary.html#term-decorator">Python glossary: decorator</a></li>
</ul>
HTML,
];
?>