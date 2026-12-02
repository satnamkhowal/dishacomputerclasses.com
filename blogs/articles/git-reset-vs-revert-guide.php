<?php
return [
    'intro' => 'Git reset and git revert can both undo committed work, but they change history in different ways. This guide explains reset modes, when shared history calls for a revert commit, safe inspection steps, and how to handle merge commits without losing collaborators’ work.',
    'body_html' => <<<'HTML'
<p>When a commit contains a mistake, Git offers more than one way to correct the branch. <code>git reset</code> moves the current branch reference to another commit and can also change the staging area or working tree. <code>git revert</code> creates a new commit that applies the inverse of an earlier change. Choosing between them depends largely on whether the commit has already been shared.</p>

<h2>Use reset to move your own branch pointer</h2>
<p>On a private branch, reset is useful when you want to remove recent commits from that branch's visible history or move their changes back into the working tree for editing. For example:</p>
<pre><code># Move the branch back one commit; keep changes staged
git reset --soft HEAD~1

# Move the branch back one commit; keep changes, but unstage them
git reset --mixed HEAD~1

# Move the branch back one commit and discard tracked working-tree changes
git reset --hard HEAD~1</code></pre>
<p><code>--soft</code> moves <code>HEAD</code> while leaving the index and working tree unchanged. <code>--mixed</code> (the default mode) also resets the index, leaving file changes in the working tree. <code>--hard</code> updates the index and working tree to match the target commit; uncommitted changes to tracked files can be lost. Check <code>git status</code> and save anything important before using it.</p>
<p>Because reset changes the branch tip, resetting commits that teammates have already based work on can require a force push and disrupt their history. Even on a personal branch, a commit already used by another branch or deployment may be shared in practice. Treat “pushed” as a prompt to check who may depend on the commit, not as a magic rule that every pushed commit is impossible to reset.</p>

<h2>Use revert to undo shared history transparently</h2>
<p>Revert keeps the original commit in history and records a new commit that reverses its patch:</p>
<pre><code>git revert &lt;commit-sha&gt;</code></pre>
<p>This is usually the safer choice for a change already merged into a shared branch such as <code>main</code>. Teammates can fetch the same history without their branch pointers being rewritten. Review the resulting diff and commit message, resolve any conflicts carefully, and run the project's checks before pushing the revert.</p>
<p>A revert does not erase the original commit, and it may not be a perfect inverse if later commits depend on the change or edited the same lines. Git applies the inverse patch to the current tree, so conflicts or follow-up fixes may be needed. For a merge commit, Git needs a mainline parent selection, commonly supplied with <code>-m</code>; identify which parent represents the line of history to keep before attempting it.</p>

<h2>Quick decision guide</h2>
<table>
<thead><tr><th>Situation</th><th>Typical choice</th><th>Why</th></tr></thead>
<tbody>
<tr><td>Undo your latest local commit but keep its staged edits</td><td><code>git reset --soft HEAD~1</code></td><td>Moves the branch tip and leaves the index and files intact.</td></tr>
<tr><td>Undo a local commit but keep edits unstaged</td><td><code>git reset HEAD~1</code></td><td>Default mixed reset moves the branch and resets the index.</td></tr>
<tr><td>Discard local committed and working changes intentionally</td><td><code>git reset --hard &lt;target&gt;</code></td><td>Destructive for tracked changes; inspect and back up first.</td></tr>
<tr><td>Undo a commit already shared on a team branch</td><td><code>git revert &lt;sha&gt;</code></td><td>Adds an auditable inverse commit without moving the shared branch backward.</td></tr>
<tr><td>Unstage one file without changing its contents</td><td><code>git restore --staged &lt;path&gt;</code></td><td>Changes the index, not the branch history or working file.</td></tr>
</tbody>
</table>

<h2>Inspect before and after</h2>
<ol>
<li>Run <code>git status</code> and check whether there are uncommitted changes.</li>
<li>Use <code>git log --oneline --decorate -n 8</code> to identify the commit and current branch tip.</li>
<li>Inspect the exact patch with <code>git show &lt;sha&gt;</code> before deciding what to undo.</li>
<li>For reset, consider creating a temporary branch at the current tip so the old commit remains easy to find.</li>
<li>Choose reset only when moving that branch pointer is acceptable; choose revert when history is shared and should remain intact.</li>
<li>Review <code>git diff</code> and <code>git status</code> afterward, then run relevant tests before publishing changes.</li>
</ol>
<p>Git often retains prior branch positions in the reflog for recovery, but recovery is not a substitute for a backup: reflog entries can expire, and destructive commands can remove uncommitted work. If you are unsure who has fetched a commit, prefer a revert or coordinate the history rewrite explicitly.</p>

<h2>Do not confuse commit undo with file restore</h2>
<p>Reset has several related forms. With a path, older <code>git reset &lt;path&gt;</code> syntax updates the index for that path; <code>git restore --staged</code> is clearer for unstaging. To discard or recover working-tree content, inspect <code>git restore</code> separately. Knowing whether you intend to change the branch pointer, index, or file contents helps avoid using a broad reset for a narrow task.</p>
<p>For the related choice of how to combine branch histories, see our guide to <a href="blogs/post?slug=git-merge-vs-rebase-guide">git merge versus rebase</a>.</p>

<h2>References</h2>
<ul>
<li><a href="https://git-scm.com/docs/git-reset">Official Git documentation: git-reset</a></li>
<li><a href="https://git-scm.com/docs/git-revert">Official Git documentation: git-revert</a></li>
<li><a href="https://git-scm.com/docs/git-restore">Official Git documentation: git-restore</a></li>
</ul>
HTML
];
