<?php
return [
    'intro' => 'Git merge and git rebase both integrate work from one branch with another, but they record history differently. This guide shows the result of each command, when to use it, how to handle conflicts, and why rebasing shared commits needs care.',
    'body_html' => <<<'HTML'
<h2>Two ways to integrate branch work</h2>
<p>Imagine your feature branch and the main branch have each received commits since they split. <code>git merge</code> combines the branch histories, often by creating a merge commit. <code>git rebase</code> replays commits from your branch onto a newer base commit, creating new commit IDs for the replayed commits.</p>

<h2>Merge preserves the branch relationship</h2>
<p>To bring the latest main branch into your feature branch, you can merge it:</p>
<div class="je-code-example"><pre><code>git switch feature/search
git fetch origin
git merge origin/main</code></pre></div>
<p>If the histories have diverged, Git records a merge commit that joins them, unless the merge can be completed as a fast-forward. This keeps the original commits and makes the integration point visible. Merge is often a straightforward choice for shared branches because it does not rewrite the commits already published on the feature branch.</p>

<h2>Rebase creates a linear sequence</h2>
<p>On a private feature branch, you can replay your work on top of the latest main commit:</p>
<div class="je-code-example"><pre><code>git switch feature/search
git fetch origin
git rebase origin/main</code></pre></div>
<p>Git reapplies each feature commit onto the new base. The resulting history can be easier to read as a straight line, but the replayed commits have new IDs. Rebase changes history; it does not change the actual intent of the changes, but the rewritten commit identities matter to anyone else using the old branch.</p>

<h2>Choose by collaboration and history needs</h2>
<table>
<thead><tr><th>Situation</th><th>Common choice</th><th>Reason</th></tr></thead>
<tbody>
<tr><td>Integrating a shared branch used by teammates</td><td>Merge</td><td>Preserves published commits and their branch relationship</td></tr>
<tr><td>Cleaning up your own unpublished feature branch</td><td>Rebase</td><td>Replays your work on the latest base for a linear history</td></tr>
<tr><td>Keeping explicit integration points in project history</td><td>Merge</td><td>A merge commit can record when branches were joined</td></tr>
<tr><td>Updating a private branch before opening a review</td><td>Rebase or merge</td><td>Follow the repository's contribution convention</td></tr>
</tbody>
</table>
<p>There is no universal rule that one command is always better. Team conventions, branch protection and whether commits are already shared should guide the choice.</p>

<h2>Resolve conflicts carefully</h2>
<p>Both operations can stop when Git cannot combine changes automatically. During a merge, inspect the conflict markers, edit the file to the intended result, stage the resolution and complete the merge. During a rebase, resolve each stopped commit, stage the files and continue with <code>git rebase --continue</code>. If you need to abandon a rebase, <code>git rebase --abort</code> returns to the state from before the operation.</p>
<div class="je-code-example"><pre><code>git status
# edit conflicted files
git add path/to/resolved-file
git rebase --continue</code></pre></div>
<p>After resolving conflicts, review the final diff and run the checks used by your project. A conflict-free command only means Git combined the text; it does not guarantee the resulting code is correct.</p>

<h2>Why rebasing public commits is risky</h2>
<p>Rebase creates replacement commits. If other people have based work on the old commits, changing the branch history can make their next integration confusing or require recovery steps. Avoid rebasing commits that teammates already depend on unless the team has agreed on the rewrite and knows how to synchronize afterward.</p>
<p>If you must update a published branch after a deliberate rewrite, coordinate first and use a lease-protected push such as <code>git push --force-with-lease</code> rather than an unconditional force push. This is still a history rewrite and should follow your team's review process.</p>

<h2>A safe everyday workflow</h2>
<ol>
<li>Check <code>git status</code> and commit or stash work before integrating another branch.</li>
<li>Fetch remote updates so you know the current base.</li>
<li>Check whether your feature commits are already shared with others.</li>
<li>Use merge for shared histories, or rebase your private work when the project prefers linear history.</li>
<li>Resolve conflicts, inspect the full diff and run project checks.</li>
<li>Push normally after a merge. After rebasing a published branch, coordinate before any force update.</li>
</ol>

<h2>Quick summary</h2>
<p>Use merge when preserving shared history and recording branch integration is important. Use rebase when replaying your own unpublished work onto a newer base helps keep the history linear. If you are unsure whether a branch is shared, ask the team or choose the option that does not rewrite its published commits.</p>
<p>For more hands-on learning, browse the <a href="courses.php">Disha Computer Classes course catalog</a> and practise the commands in a temporary repository before using them on a shared project.</p>
<h2>Official Git references</h2>
<p>The Git documentation explains <a href="https://git-scm.com/docs/git-merge" target="_blank" rel="noopener noreferrer">git merge</a> and <a href="https://git-scm.com/docs/git-rebase" target="_blank" rel="noopener noreferrer">git rebase</a>, including conflict handling and history rewriting.</p>
HTML,
];
?>