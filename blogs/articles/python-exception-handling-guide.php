<?php
return [
    'intro' => 'Python exceptions are signals that normal execution cannot continue as planned. Good exception handling does not mean hiding every error; it means recovering from expected failures, preserving useful context, and letting unexpected bugs remain visible enough to fix.',
    'body_html' => <<<'HTML'
<h2>Python Exception Handling: try, except, else, finally, and raise</h2>
<p>Every useful Python program interacts with uncertain input. A user may type text where a number is required, a file may be missing, a network request may time out, or external data may not contain the expected key. Exceptions are Python’s mechanism for reporting those problems. Handling them well makes an application more reliable; handling them badly can hide defects and produce incorrect results.</p>
<p>The goal is not to wrap an entire program in <code>try: ... except: pass</code>. That pattern silences information that developers need. The goal is to keep the <code>try</code> block small, catch only failures you can explain or recover from, and give callers either a useful result or a useful error.</p>

<h2>The basic shape of exception handling</h2>
<div class="je-code-example"><pre><code>try:
    value = int(user_input)
except ValueError:
    print("Enter a whole number.")</code></pre></div>
<p>Python runs the code inside <code>try</code>. If <code>int()</code> raises <code>ValueError</code>, Python skips the rest of that try block and runs the matching <code>except</code> block. If conversion succeeds, the except block is ignored. This is appropriate because invalid numeric text is an expected input problem and the program has a clear response.</p>
<p>Common built-in exceptions include <code>ValueError</code> for a value with the wrong form, <code>TypeError</code> for an incompatible operation or argument type, <code>KeyError</code> for a missing dictionary key, <code>IndexError</code> for an invalid sequence index, <code>FileNotFoundError</code> for a missing file, and <code>ZeroDivisionError</code> for division by zero. Read the exception message and documentation before deciding which type belongs in an except clause.</p>

<h2>Catch specific exceptions, not everything</h2>
<p>A bare <code>except:</code> catches almost every exception, including <code>KeyboardInterrupt</code> and some system-level signals. It can make a program impossible to stop cleanly and can disguise programming errors as normal input mistakes. Even <code>except Exception:</code> is too broad unless you are at a deliberate application boundary where you log and report an unexpected failure.</p>
<div class="je-code-example"><pre><code>try:
    discount = 100 / int(quantity)
except ValueError:
    print("Quantity must be a whole number.")
except ZeroDivisionError:
    print("Quantity cannot be zero.")</code></pre></div>
<p>These handlers communicate two different recovery paths. A spelling mistake such as calling an undefined variable should still raise <code>NameError</code>, because the developer needs to fix the bug rather than show a misleading quantity message. Specific handling keeps that debugging signal intact.</p>

<h2>Keep the try block narrow</h2>
<p>A broad try block makes it hard to know which operation failed. Compare these two versions:</p>
<div class="je-code-example"><pre><code># Too broad
try:
    number = int(text)
    result = calculate_discount(number)
    save_result(result)
except ValueError:
    print("Invalid number")

# Focused
try:
    number = int(text)
except ValueError:
    print("Invalid number")
else:
    result = calculate_discount(number)
    save_result(result)</code></pre></div>
<p>In the broad version, a <code>ValueError</code> raised by <code>calculate_discount()</code> could be incorrectly reported as invalid user input. The focused version protects only conversion, so its message is trustworthy. Small try blocks also make code reviews and tests easier because each handler has one obvious purpose.</p>

<h2>Use else for work that needs successful setup</h2>
<p>An <code>else</code> block runs only if the try block finishes without an exception. It is useful when you want to separate risky setup from work that depends on the successful result:</p>
<div class="je-code-example"><pre><code>try:
    with open("students.csv", encoding="utf-8") as file:
        rows = file.readlines()
except FileNotFoundError:
    print("The student file was not found.")
else:
    print(f"Loaded {len(rows)} rows")
    process_rows(rows)</code></pre></div>
<p>Here the program tries to open and read a known file. If the file is missing, it gives a user-facing message. If it opens successfully but <code>process_rows</code> has a programming bug, that bug remains visible instead of being mislabeled as a missing file. This separation is one of the simplest ways to make error handling accurate.</p>

<h2>Use finally for cleanup that must happen</h2>
<p>The <code>finally</code> block runs whether the try block succeeds, handles an exception, or re-raises an exception. It is suited to cleanup such as closing a manually opened resource, releasing a lock, or restoring temporary state:</p>
<div class="je-code-example"><pre><code>connection = open_connection()
try:
    connection.send(payload)
finally:
    connection.close()</code></pre></div>
<p>In everyday file code, a <code>with</code> statement is cleaner because Python closes the file automatically even if an exception occurs:</p>
<div class="je-code-example"><pre><code>with open("report.txt", "w", encoding="utf-8") as report:
    report.write(summary)</code></pre></div>
<p>Do not put a <code>return</code>, <code>break</code>, or new exception in finally unless you fully understand the effect. A return in finally can suppress an exception from the try block, which makes real failures difficult to trace.</p>

<h2>Read the exception object when it helps</h2>
<p>You can bind an exception object with <code>as</code> to inspect or log the message:</p>
<div class="je-code-example"><pre><code>try:
    age = int(raw_age)
except ValueError as error:
    print(f"Invalid age: {error}")</code></pre></div>
<p>For a command-line tool or service, structured logging is usually better than printing. Include useful context such as a request ID or filename, but never log passwords, access tokens, or private personal data merely because an exception occurred. Error handling is part of application security as well as usability.</p>

<h2>Raise exceptions when a function cannot honour its contract</h2>
<p><code>raise</code> lets your code signal an invalid state to its caller. A function that calculates a percentage should reject a negative total rather than quietly produce nonsense:</p>
<div class="je-code-example"><pre><code>def completion_percent(done, total):
    if total &lt;= 0:
        raise ValueError("total must be greater than zero")
    if done &lt; 0 or done &gt; total:
        raise ValueError("done must be between zero and total")
    return done / total * 100</code></pre></div>
<p>This validation puts the rule close to the data. Callers can handle <code>ValueError</code> at the level where they know how to respond: a web handler might return a validation message, while a batch job might record a rejected row. The function should not print an error and then return a magic value such as zero, because zero could be a valid result and hide the failure.</p>

<h2>Re-raise and preserve the original cause</h2>
<p>Sometimes a function should add domain context while keeping the original exception available for debugging. Use exception chaining with <code>raise ... from error</code>:</p>
<div class="je-code-example"><pre><code>def load_settings(path):
    try:
        with open(path, encoding="utf-8") as file:
            return json.load(file)
    except json.JSONDecodeError as error:
        raise ValueError(f"Settings file is not valid JSON: {path}") from error</code></pre></div>
<p>The new error is easier for the caller to understand, while the traceback records the original <code>JSONDecodeError</code> as its cause. In contrast, <code>raise ValueError(...)</code> without <code>from error</code> can make investigation harder because the relationship between failures is less clear. If you simply need cleanup and want the same exception to continue, use plain <code>raise</code> inside the except block.</p>

<h2>Create custom exceptions for meaningful domain failures</h2>
<p>Custom exceptions help callers distinguish a business-rule failure from a generic technical one. For example, an enrollment system may need to signal that a course is full:</p>
<div class="je-code-example"><pre><code>class CourseFullError(Exception):
    """Raised when no seats remain in a course."""

def enrol(course, learner):
    if course.available_seats == 0:
        raise CourseFullError(f"{course.name} has no seats left")
    course.add(learner)</code></pre></div>
<p>The exception name becomes part of the program’s vocabulary. A user interface can catch <code>CourseFullError</code> and show a waitlist option without catching unrelated <code>ValueError</code> instances. Keep custom exception hierarchies small until the application truly needs more detail; too many classes can make ordinary flow harder to follow.</p>

<h2>Exceptions are not a substitute for ordinary control flow</h2>
<p>Use an if statement when a condition is normal and cheap to test. For example, if a dictionary key is optional, <code>record.get("phone")</code> may communicate the intent better than deliberately accessing a missing key and catching <code>KeyError</code>. Similarly, check a list before taking a first item when an empty list is a routine state.</p>
<p>Use an exception when the operation itself can fail in a way that the caller should handle, especially for parsing, I/O, network work, or a violated function contract. Python often follows the “Easier to Ask Forgiveness than Permission” style, but that is not an instruction to catch broad errors. It means attempting an operation and handling its specific expected failure can be cleaner than a fragile pre-check.</p>

<h2>Common mistakes to avoid</h2>
<ol>
<li><strong>Using bare except.</strong> It hides unexpected errors and may catch signals your program should not intercept.</li>
<li><strong>Catching Exception too low in the code.</strong> Handle only errors a function can meaningfully recover from.</li>
<li><strong>Making try blocks huge.</strong> Keep the protected operation narrow so messages remain accurate.</li>
<li><strong>Swallowing errors with pass.</strong> Log, re-raise, or recover deliberately; silent failure creates corrupted state.</li>
<li><strong>Returning magic fallback values.</strong> A caller may treat a fake result as valid data. Use a documented optional result or raise a meaningful exception.</li>
<li><strong>Ignoring cleanup.</strong> Use context managers or finally for resources that must be released.</li>
</ol>

<h2>Testing exception behaviour</h2>
<p>Exception handling needs tests just as successful behaviour does. Test the normal result, the specific invalid input, and the important cleanup or chaining behaviour. With pytest, <code>pytest.raises</code> can assert that a function rejects an invalid value; with unittest, use <code>assertRaises</code>. Test the exception type and, when useful, a stable part of the message. Avoid tests that only check that “some error” happened.</p>
<p>A practical test question is: after the exception, is the program in a safe state? A failed file import should not leave half-written output. A failed enrollment should not consume a seat. Thinking about recovery boundaries produces better application design than adding handlers after an error reaches production.</p>

<h2>Handle external services with clear boundaries</h2>
<p>Network calls, databases, and third-party APIs deserve an explicit error boundary. They can fail because of timeouts, unavailable servers, authentication, or invalid responses. Catch the library’s documented exception types near the integration layer, add concise context, and let higher layers choose the user-facing response. Do not report every network failure as “invalid input,” and do not retry every failure blindly. A bad request will usually fail again; a short timeout may be worth retrying with a controlled limit and backoff.</p>
<div class="je-code-example"><pre><code>def fetch_profile(client, learner_id):
    try:
        response = client.get(f"/learners/{learner_id}", timeout=3)
        response.raise_for_status()
        return response.json()
    except TimeoutError as error:
        raise RuntimeError("Profile service timed out") from error</code></pre></div>
<p>The exact exception type depends on the client library, so consult its documentation rather than guessing. Keep a timeout on external operations, preserve the original cause, and avoid exposing internal URLs or tokens in an error returned to users. Logging can contain operational detail when it is protected; a user message should explain the next useful action.</p>

<h2>Use error messages as part of the interface</h2>
<p>A useful error message says what was wrong and, when possible, what the caller can do next. “Invalid value” is less helpful than “start date must be before end date.” A message should not claim a fact the code has not checked, and it should not reveal implementation details that confuse the user. For developer-facing errors, include the relevant variable or file path. For public forms, use plain language and preserve the user’s other valid input so they can correct only the failed field.</p>

<h2>Quick checklist for reliable Python errors</h2>
<ul>
<li>Catch the narrowest exception type you can handle.</li>
<li>Keep the try block limited to the operation expected to fail.</li>
<li>Use else for success-only work and finally or context managers for cleanup.</li>
<li>Raise clear exceptions when a function’s inputs violate its contract.</li>
<li>Chain exceptions when adding context to a lower-level failure.</li>
<li>Test both successful and failing paths.</li>
</ul>
<p>For structured practice, connect these examples with file handling, functions, data structures, and APIs in Disha Computer Classes’ <a href="python-programming-course-jaipur.php">Python Programming course</a>. The official <a href="https://docs.python.org/3/tutorial/errors.html" target="_blank" rel="noopener noreferrer">Python errors and exceptions tutorial</a> is also a useful reference for built-in exception types and custom classes.</p>
HTML,
    'faq' => [
        ['question' => 'What is the difference between try, except, else, and finally in Python?', 'answer' => 'try contains work that may fail; except handles a matching exception; else runs only when try succeeds; finally runs whether the operation succeeds or fails and is useful for cleanup.'],
        ['question' => 'Why should I avoid a bare except in Python?', 'answer' => 'A bare except catches almost every exception, including interruptions and unexpected programming bugs. Catching specific exception types keeps failures visible and recovery behaviour accurate.'],
        ['question' => 'When should I create a custom exception?', 'answer' => 'Create one when callers need to distinguish a meaningful domain failure, such as a full course or invalid workflow state, from ordinary technical errors.'],
    ],
];
?>
