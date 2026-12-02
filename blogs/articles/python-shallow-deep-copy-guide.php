<?php
return [
    'intro' => 'Assigning a Python list to a second variable does not make an independent copy. This practical guide explains references, shallow copies and deep copies, with small examples to help you choose the right approach for nested data.',
    'body_html' => <<<'HTML'
<h2>Assignment creates another reference</h2>
<p>In Python, an assignment binds a name to an object. It does not copy that object. When two names refer to the same mutable list, a change through either name is visible through both:</p>
<div class="je-code-example"><pre><code>scores = [70, 82, 91]
backup = scores

backup.append(88)
print(scores)  # [70, 82, 91, 88]
print(scores is backup)  # True</code></pre></div>
<p>This is useful when two names should point to the same data. If you want to modify one list independently, make a copy.</p>

<h2>Make a shallow copy of a flat list</h2>
<p>A list's <code>.copy()</code> method, a full slice, or <code>copy.copy()</code> creates a new outer list. For a flat list of immutable values such as integers or strings, this usually gives the independent list you expect:</p>
<div class="je-code-example"><pre><code>scores = [70, 82, 91]
draft = scores.copy()

draft.append(88)
print(scores)  # [70, 82, 91]
print(draft)   # [70, 82, 91, 88]</code></pre></div>
<p>The outer lists are different objects. A shallow copy does not recursively duplicate objects stored inside the list.</p>

<h2>Why a nested list behaves differently</h2>
<p>Consider a list of learner records, where each record is itself a mutable dictionary:</p>
<div class="je-code-example"><pre><code>import copy

learners = [
    {"name": "Asha", "skills": ["Python"]},
    {"name": "Dev", "skills": ["Java"]}
]

shallow = learners.copy()
shallow[0]["skills"].append("SQL")

print(learners[0]["skills"])  # ['Python', 'SQL']</code></pre></div>
<p>The new outer list still contains references to the same dictionaries, and the dictionaries still contain references to the same skills lists. The append therefore changes data visible through the original structure too.</p>
<p>Shallow copy is not broken; it follows a specific rule. It creates a new outer compound object and inserts references to the original object's contents. That is often efficient and exactly what you want when nested objects are intentionally shared.</p>

<h2>Use deepcopy when nested mutable objects must be independent</h2>
<p><code>copy.deepcopy()</code> recursively copies compound objects it encounters. For the nested learner example:</p>
<div class="je-code-example"><pre><code>independent = copy.deepcopy(learners)
independent[0]["skills"].append("SQL")

print(learners[0]["skills"])      # ['Python']
print(independent[0]["skills"])   # ['Python', 'SQL']</code></pre></div>
<p>Now the nested dictionaries and lists are copied too, so the edit is isolated. Deep copying can take more time and memory than a shallow copy, and it may duplicate objects you intended to share. Use it when that independence is required, not as a default replacement for assignment.</p>

<h2>Choose the operation by the data you plan to change</h2>
<table>
<thead><tr><th>Situation</th><th>Useful approach</th><th>What stays shared?</th></tr></thead>
<tbody>
<tr><td>Both names should refer to the same list</td><td>Assignment, such as <code>alias = items</code></td><td>The entire object</td></tr>
<tr><td>Copy a flat list of numbers or strings</td><td><code>items.copy()</code> or <code>items[:]</code></td><td>References to any contained objects</td></tr>
<tr><td>Copy the outer collection but intentionally share nested values</td><td>Shallow copy</td><td>Nested objects</td></tr>
<tr><td>Independently edit nested mutable values</td><td><code>copy.deepcopy(items)</code></td><td>Usually no nested mutable objects, subject to custom copy behavior</td></tr>
</tbody>
</table>
<p>Before copying, ask: which part will I mutate? If only the outer list changes, a shallow copy may be enough. If you will mutate dictionaries or inner lists too, a shallow copy leaves those nested objects shared.</p>

<h2>Common copying mistakes</h2>
<ul>
<li><strong>Using assignment as a copy.</strong> <code>new_list = old_list</code> creates another reference to the same list.</li>
<li><strong>Assuming a shallow copy duplicates everything.</strong> It duplicates the outer collection, not every object inside it.</li>
<li><strong>Deep-copying every value automatically.</strong> This may copy more than needed and can be expensive for large structures.</li>
<li><strong>Confusing equality with identity.</strong> Two lists can contain equal values while still being separate objects. Use <code>is</code> to check identity and <code>==</code> to compare values.</li>
<li><strong>Copying resources that are meant to be shared.</strong> Files, sockets, modules and similar runtime objects do not behave like ordinary lists; the copy module treats many of them specially or leaves them unchanged.</li>
</ul>

<h2>Small experiment: inspect identity at each level</h2>
<div class="je-code-example"><pre><code>original = [["Java"], ["Python"]]
outer_copy = original.copy()
deep_copy = copy.deepcopy(original)

print(original is outer_copy)          # False
print(original[0] is outer_copy[0])     # True
print(original[0] is deep_copy[0])      # False</code></pre></div>
<p>These checks show the difference directly: the shallow copy has a different outer list but shares its first inner list; the deep copy has a separate nested list.</p>

<h2>Practical checklist</h2>
<ol>
<li>Is the object mutable? Immutable values such as integers and strings do not need independent mutation.</li>
<li>Does assignment intentionally share the object? If yes, keep the reference.</li>
<li>Will you mutate only the outer collection? A shallow copy may be sufficient.</li>
<li>Will you mutate nested lists, dictionaries or custom objects? Consider a deep copy or explicitly copy just the fields you need.</li>
<li>Could copying too much break shared references or increase cost? Prefer a targeted copy when the data model is known.</li>
</ol>

<h2>Continue learning Python</h2>
<p>Understanding references and mutability makes Python collections easier to reason about. Try the examples with your own nested data and observe which changes reach the original. For structured study, explore the <a href="python-programming-course-jaipur.php">Python Programming course details</a> and the <a href="courses.php">Disha Computer Classes course catalog</a>.</p>
<h2>Official Python reference</h2>
<p>The Python documentation explains assignment, shallow copies, deep copies, recursive objects, the memo dictionary and custom <code>__copy__()</code> or <code>__deepcopy__()</code> methods in the <a href="https://docs.python.org/3.13/library/copy.html" target="_blank" rel="noopener noreferrer"><code>copy</code> module reference</a>.</p>
HTML,
];
?>