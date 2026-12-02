<?php
require_once dirname(__DIR__).'/includes/network-leads.php';
nl_auth();
$p=nl_pdo();
$r=$p->query("SELECT id,brand,name,email,phone,course,status,created_at,next_followup_at FROM ga_leads ORDER BY id DESC LIMIT 1000")->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>All Brand Leads</title>
<style>body{font-family:Arial;background:#f4f6f8;margin:20px}.t{overflow:auto}table{width:100%;border-collapse:collapse;background:#fff}th,td{padding:9px;border-bottom:1px solid #ddd;text-align:left;white-space:nowrap}</style></head><body>
<h1>All Brand Leads</h1><p><a href="../xpanel/">Brand Panel</a> · <a href="?logout=1">Logout</a></p><div class="t"><table><tr><th>ID</th><th>Brand</th><th>Date</th><th>Name</th><th>Phone</th><th>Email</th><th>Course</th><th>Status</th></tr>
<?php foreach($r as $x):?><tr><td><?=$x['id']?></td><td><?=htmlspecialchars($x['brand'])?></td><td><?=htmlspecialchars($x['created_at'])?></td><td><?=htmlspecialchars($x['name'])?></td><td><?=htmlspecialchars($x['phone'])?></td><td><?=htmlspecialchars((string)$x['email'])?></td><td><?=htmlspecialchars((string)$x['course'])?></td><td><?=htmlspecialchars($x['status'])?></td></tr><?php endforeach?>
</table></div></body></html>