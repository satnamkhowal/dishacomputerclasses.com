<?php
return [
    'intro' => 'Python logging records events that help you understand what an application did and diagnose problems later. The standard logging package separates loggers, handlers, and formatters so one event can be sent to a console, file, or other destination. This guide covers a useful starter setup, log levels, exceptions, and common configuration mistakes.',
    'body_html' => <<<'HTML'
<h2>Use logging for events, not ordinary output</h2>
<p>Use <code>print()</code> for output intended for a program's user, such as a command-line result. Use logging for operational events: progress, warnings, failures, and diagnostic details that may help you investigate behavior.</p>
<p>Python's standard library exposes severity levels from least to most severe: <code>DEBUG</code>, <code>INFO</code>, <code>WARNING</code>, <code>ERROR</code>, and <code>CRITICAL</code>. Choose a level based on what the event means, not just how urgent it feels. By default the system commonly shows WARNING and above unless configured otherwise.</p>

<h2>Create a module-level logger</h2>
<p>In each module, a common convention is <code>logging.getLogger(__name__)</code>. The logger name then follows the module hierarchy, making it easier to tell where an event came from:</p>
<div class="je-code-example"><pre><code>import logging

logger = logging.getLogger(__name__)

def load_profile(profile_id):
    logger.info("Loading profile id=%s", profile_id)
    try:
        return read_profile(profile_id)
    except OSError:
        logger.exception("Could not load profile id=%s", profile_id)
        raise</code></pre></div>
<p>Pass variable data as arguments instead of building the full message with an f-string. The logging system can defer formatting until it needs to emit the event. <code>logger.exception()</code> records exception information and is intended to be called from an exception handler. Re-raise when the current layer cannot recover.</p>

<h2>Configure the application once</h2>
<p>A small script can use <code>basicConfig()</code> near program startup to choose the minimum level, destination, and message format:</p>
<div class="je-code-example"><pre><code>import logging

logging.basicConfig(
    level=logging.INFO,
    format="%(asctime)s %(levelname)s %(name)s: %(message)s",
)

logger = logging.getLogger(__name__)
logger.info("Application started")</code></pre></div>
<p>For a script that needs a log file, configure a filename and encoding, and decide how the file should be rotated or retained. For a service, container, or hosted application, writing to standard output may fit the surrounding log collection system better. Choose the destination based on the deployment environment.</p>
<p><code>basicConfig()</code> is a convenient one-time setup. In larger applications that need multiple destinations or structured configuration, configure handlers and formatters deliberately or use the application's established logging configuration.</p>

<h2>Understand logger, handler, and formatter</h2>
<ul>
<li><strong>Logger:</strong> application code calls it to create an event and assign a severity.</li>
<li><strong>Handler:</strong> sends records to a destination such as a stream or file.</li>
<li><strong>Formatter:</strong> controls how a record is rendered, including time, level, logger name, and message.</li>
<li><strong>Filter:</strong> can accept or reject records for more specific routing.</li>
</ul>
<p>Logger names form a dotted hierarchy, similar to module names. A child logger's records can propagate to parent handlers. Attaching handlers repeatedly to both a child and an ancestor may print the same event more than once, so attach a handler at the appropriate point and understand propagation before adding another.</p>

<h2>Use levels consistently</h2>
<ul>
<li><code>DEBUG</code>: detailed diagnostic information useful while investigating behavior.</li>
<li><code>INFO</code>: notable normal operation, such as a job starting or completing.</li>
<li><code>WARNING</code>: something unexpected occurred, but the program can continue.</li>
<li><code>ERROR</code>: an operation failed and needs attention or recovery.</li>
<li><code>CRITICAL</code>: a serious failure may prevent the application from continuing.</li>
</ul>
<p>Do not log every loop iteration at INFO or turn a recoverable user input error into CRITICAL. A useful record gives enough context to explain what happened without flooding the output.</p>

<h2>Library authors and application owners have different roles</h2>
<p>Application code generally owns logging configuration: destinations, formats, and level policy. A reusable library should create named loggers and emit events, but should avoid configuring the root logger or attaching output handlers behind the application's back. The Python documentation recommends a <code>NullHandler</code> for libraries that do not want fallback warning output when no application configuration exists.</p>

<h2>Common mistakes to avoid</h2>
<ol>
<li>Using the root-level convenience functions throughout a multi-module package instead of named loggers.</li>
<li>Calling <code>basicConfig()</code> in multiple modules and expecting it to reconfigure existing handlers.</li>
<li>Attaching handlers at multiple levels without checking propagation, which can duplicate messages.</li>
<li>Logging secrets, passwords, access tokens, or unnecessary personal data. Redact sensitive values before emitting records.</li>
<li>Using <code>logger.error()</code> when an exception should be raised, or catching an error and silently continuing without a clear recovery path.</li>
<li>Writing unbounded log files without a rotation or retention policy.</li>
</ol>

<h2>Practical checklist</h2>
<ol>
<li>Create a module logger with <code>getLogger(__name__)</code>.</li>
<li>Configure logging once in the application entry point.</li>
<li>Choose a level and include the identifiers needed to investigate an event.</li>
<li>Use <code>exception()</code> inside exception handlers when a traceback is useful.</li>
<li>Check logger propagation and handler placement before diagnosing duplicate messages.</li>
<li>Protect sensitive data and set retention for file destinations.</li>
</ol>
<p>Logging is most useful when events are consistent, appropriately leveled, and routed according to the application's environment. Start with one logger convention and one clear configuration point, then add destinations only when the operational need is known.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.python.org/3/howto/logging.html">Python Logging HOWTO</a></li>
<li><a href="https://docs.python.org/3/library/logging.html">Python logging module reference</a></li>
<li><a href="https://docs.python.org/3/howto/logging-cookbook.html">Python Logging Cookbook</a></li>
</ul>
HTML,
];
?>