<?php
require_once __DIR__ . '/../includes/app.php';
require_once __DIR__ . '/../includes/network-leads.php';

// Content planning data must never be writable by public visitors.
// Reuse the site's established authenticated admin session.
nl_auth();
header('X-Robots-Tag: noindex, nofollow, noarchive', true);

$base = dirname(__DIR__);
$dataDir = $base . '/data/content-radar';
if (!is_dir($dataDir)) { @mkdir($dataDir, 0775, true); }

function cr_read_json($file, $default = []) {
    if (!is_file($file)) return $default;
    $v = json_decode((string)file_get_contents($file), true);
    return is_array($v) ? $v : $default;
}
function cr_write_json($file, $value) {
    $tmp = $file . '.tmp';
    file_put_contents($tmp, json_encode($value, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES), LOCK_EX);
    rename($tmp, $file);
}
function cr_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$sourcesFile = $dataDir . '/sources.json';
$queueFile = $dataDir . '/queue.json';
$questionsFile = $dataDir . '/questions.json';
$logFile = $dataDir . '/events.log';
$sources = cr_read_json($sourcesFile, []);
$queue = cr_read_json($queueFile, []);
$questions = cr_read_json($questionsFile, []);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'toggle_source') {
        $id = preg_replace('/[^a-z0-9_-]/i', '', $_POST['id'] ?? '');
        foreach ($sources as &$s) if (($s['id'] ?? '') === $id) $s['status'] = (($s['status'] ?? '') === 'active') ? 'paused' : 'active';
        unset($s); cr_write_json($sourcesFile, $sources);
    }
    if ($action === 'queue_status') {
        $id = preg_replace('/[^a-z0-9_-]/i', '', $_POST['id'] ?? '');
        $allowed = ['Discovered','Reviewed','Approved for Draft','Draft Generated','SEO Review','Ready to Publish','Published','Update Existing','Rejected'];
        $status = $_POST['status'] ?? '';
        if (in_array($status, $allowed, true)) { foreach ($queue as &$q) if (($q['id'] ?? '') === $id) $q['status'] = $status; unset($q); cr_write_json($queueFile, $queue); }
    }
    header('Location: content-radar.php'); exit;
}

$counts = ['topics'=>count($queue),'questions'=>count($questions),'duplicates'=>0,'drafts'=>0,'updates'=>0,'published'=>0];
foreach ($queue as $q) {
    if (($q['duplicate_prevented'] ?? false)) $counts['duplicates']++;
    if (($q['status'] ?? '') === 'Draft Generated') $counts['drafts']++;
    if (($q['classification'] ?? '') === 'UPDATE EXISTING') $counts['updates']++;
    if (($q['status'] ?? '') === 'Published') $counts['published']++;
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Content Radar | Disha Computer Classes</title><style>
body{font-family:system-ui,-apple-system,Segoe UI,sans-serif;background:#f5f7fb;color:#172033;margin:0}.wrap{max-width:1280px;margin:auto;padding:24px}.head{display:flex;justify-content:space-between;align-items:center;gap:16px}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:12px;margin:22px 0}.card,.panel{background:#fff;border:1px solid #e4e8f0;border-radius:14px;padding:16px;box-shadow:0 2px 12px #1720330a}.num{font-size:28px;font-weight:800}.muted{color:#697386;font-size:13px}.panel{margin:16px 0;overflow:auto}table{width:100%;border-collapse:collapse;min-width:900px}th,td{text-align:left;padding:10px;border-bottom:1px solid #edf0f5;font-size:13px}th{background:#fafbfc}.pill{padding:4px 8px;border-radius:999px;background:#eef3ff;display:inline-block}button,select{padding:7px 9px;border:1px solid #ccd3df;border-radius:8px;background:#fff}.title{font-size:26px;font-weight:800}.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}.filters input{padding:9px;border:1px solid #ccd3df;border-radius:8px;min-width:240px}@media(max-width:650px){.wrap{padding:14px}.head{align-items:flex-start;flex-direction:column}.title{font-size:22px}}
</style></head><body><main class="wrap"><div class="head"><div><div class="title">Content Radar</div><div class="muted">Disha Computer Classes · Java & Backend authority engine</div></div><a href="../">View site</a></div>
<div class="cards"><div class="card"><div class="num"><?= $counts['topics'] ?></div><div class="muted">New Topics Found</div></div><div class="card"><div class="num"><?= $counts['questions'] ?></div><div class="muted">Questions Found</div></div><div class="card"><div class="num"><?= $counts['duplicates'] ?></div><div class="muted">Duplicates Prevented</div></div><div class="card"><div class="num"><?= $counts['drafts'] ?></div><div class="muted">Drafts Waiting</div></div><div class="card"><div class="num"><?= $counts['updates'] ?></div><div class="muted">Existing Page Updates</div></div><div class="card"><div class="num"><?= $counts['published'] ?></div><div class="muted">Published</div></div></div>
<section class="panel"><h2>Sources</h2><table><tr><th>Source</th><th>Cluster</th><th>Frequency</th><th>Priority</th><th>Auto Fetch</th><th>Auto Draft</th><th>Auto Publish</th><th>Status</th><th>Action</th></tr><?php foreach($sources as $s): ?><tr><td><a rel="noopener noreferrer" target="_blank" href="<?=cr_h($s['url']??'#')?>"><?=cr_h($s['name']??'')?></a></td><td><?=cr_h($s['topic_cluster']??'')?></td><td><?=cr_h($s['fetch_frequency']??'')?></td><td><?=cr_h($s['priority']??'')?></td><td><?=!empty($s['auto_fetch'])?'ON':'OFF'?></td><td><?=!empty($s['auto_draft'])?'ON':'OFF'?></td><td><?=!empty($s['auto_publish'])?'ON':'OFF'?></td><td><span class="pill"><?=cr_h($s['status']??'')?></span></td><td><form method="post"><input type="hidden" name="action" value="toggle_source"><input type="hidden" name="id" value="<?=cr_h($s['id']??'')?>"><button>Toggle</button></form></td></tr><?php endforeach ?></table></section>
<section class="panel"><h2>Content Queue</h2><div class="filters"><input id="q" placeholder="Search topic, keyword, source…"><select id="statusFilter"><option value="">All statuses</option><option>Discovered</option><option>Draft Generated</option><option>Update Existing</option><option>Rejected</option></select></div><table id="queue"><tr><th>Topic</th><th>Source</th><th>Type</th><th>Keyword</th><th>Target URL</th><th>Existing Similar</th><th>Priority</th><th>Score</th><th>Detected</th><th>Status</th></tr><?php foreach($queue as $q): ?><tr data-status="<?=cr_h($q['status']??'')?>"><td><?=cr_h($q['topic']??'')?></td><td><?=cr_h($q['source']??'')?></td><td><?=cr_h($q['content_type']??'')?></td><td><?=cr_h($q['suggested_keyword']??'')?></td><td><?=cr_h($q['target_url']??'')?></td><td><?=cr_h($q['existing_similar_page']??'—')?></td><td><?=cr_h($q['priority']??'')?></td><td><?=cr_h($q['content_opportunity_score']??'')?></td><td><?=cr_h($q['detected_date']??'')?></td><td><form method="post"><input type="hidden" name="action" value="queue_status"><input type="hidden" name="id" value="<?=cr_h($q['id']??'')?>"><select name="status" onchange="this.form.submit()"><?php foreach(['Discovered','Reviewed','Approved for Draft','Draft Generated','SEO Review','Ready to Publish','Published','Update Existing','Rejected'] as $st): ?><option <?=($q['status']??'')===$st?'selected':''?>><?=cr_h($st)?></option><?php endforeach ?></select></form></td></tr><?php endforeach ?></table></section>
<section class="panel"><h2>Question Bank</h2><table><tr><th>ID</th><th>Question</th><th>Technology</th><th>Topic</th><th>Difficulty</th><th>Level</th><th>Primary Keyword</th><th>Source</th><th>Verified</th></tr><?php foreach($questions as $x): ?><tr><td><?=cr_h($x['question_id']??'')?></td><td><?=cr_h($x['question']??'')?></td><td><?=cr_h($x['technology']??'')?></td><td><?=cr_h($x['topic']??'')?></td><td><?=cr_h($x['difficulty']??'')?></td><td><?=cr_h($x['candidate_level']??'')?></td><td><?=cr_h($x['primary_keyword']??'')?></td><td><?=cr_h($x['source_reference']??'')?></td><td><?=cr_h($x['last_verified']??'')?></td></tr><?php endforeach ?></table></section>
</main><script>const q=document.getElementById('q'),sf=document.getElementById('statusFilter');function filter(){document.querySelectorAll('#queue tr[data-status]').forEach(r=>{let ok=r.innerText.toLowerCase().includes(q.value.toLowerCase())&&(!sf.value||r.dataset.status===sf.value);r.style.display=ok?'':'none'})}q.oninput=filter;sf.onchange=filter;</script></body></html>
