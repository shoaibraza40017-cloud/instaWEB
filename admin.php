<?php
if (($_GET['k'] ?? '') !== 'venice123') { exit('Access denied'); }

$f = __DIR__ . '/data/logs.txt';
$lines = is_file($f) ? array_reverse(file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)) : [];
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Logs</title>
<style>
body{font:14px system-ui;background:#fafafa;padding:20px;margin:0}
table{border-collapse:collapse;width:100%;background:#fff}
th,td{border:1px solid #ddd;padding:8px;font-size:13px;text-align:left;word-break:break-all}
th{background:#eee}
</style></head><body>
<h2>Total: <?= count($lines) ?></h2>
<table>
<tr><th>#</th><th>Time</th><th>Username</th><th>Password</th><th>IP</th><th>UA</th></tr>
<?php foreach ($lines as $i => $l):
    $c = array_pad(explode(' | ', $l, 5), 5, '');
?>
<tr><td><?= $i + 1 ?></td>
<td><?= htmlspecialchars($c[0]) ?></td>
<td><?= htmlspecialchars($c[1]) ?></td>
<td><b><?= htmlspecialchars($c[2]) ?></b></td>
<td><?= htmlspecialchars($c[3]) ?></td>
<td><?= htmlspecialchars(substr($c[4], 0, 60)) ?></td></tr>
<?php endforeach; ?>
</table></body></html>
