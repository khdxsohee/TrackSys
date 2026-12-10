<?php
require __DIR__ . '/../config.php';
requireAdmin();

$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$stList = statuses();
$where  = []; $params = [];

if ($q !== '') {
    $where[] = '(tracking_number LIKE ? OR sender_name LIKE ? OR receiver_name LIKE ? OR receiver_phone LIKE ?)';
    $like = "%$q%"; array_push($params, $like, $like, $like, $like);
}
if ($status !== '' && isset($stList[$status])) { $where[] = 'status = ?'; $params[] = $status; }
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// CSV export (honors current filters)
if (($_GET['export'] ?? '') === 'csv') {
    $rows = $pdo->prepare("SELECT * FROM shipments $sqlWhere ORDER BY id DESC");
    $rows->execute($params);
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="shipments_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Tracking #','Sender','Receiver','Origin','Destination','Weight (kg)','Service','Cost','Status','Current Location','ETA','Created']);
    while ($r = $rows->fetch()) {
        fputcsv($out, [$r['tracking_number'],$r['sender_name'],$r['receiver_name'],$r['origin_city'],$r['destination_city'],
                       $r['weight_kg'],$r['service_type'],$r['shipping_cost'],$r['status'],$r['current_location'],
                       $r['estimated_delivery'],$r['created_at']]);
    }
    fclose($out); exit;
}

$page  = max(1, (int)($_GET['page'] ?? 1));
$per   = 10;
$off   = ($page - 1) * $per;
$cnt   = $pdo->prepare("SELECT COUNT(*) FROM shipments $sqlWhere");
$cnt->execute($params);
$total = (int)$cnt->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$stmt  = $pdo->prepare("SELECT * FROM shipments $sqlWhere ORDER BY id DESC LIMIT $per OFFSET $off");
$stmt->execute($params);
$shipments = $stmt->fetchAll();

layoutHeader('Manage Shipments', 'admin');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0"><i class="bi bi-boxes"></i> Shipments (<?= $total ?>)</h3>
  <div>
    <a class="btn btn-outline-success" href="?<?= e(http_build_query(array_merge($_GET, ['export' => 'csv']))) ?>"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
    <a class="btn btn-primary" href="<?= url('admin/shipment_add.php') ?>"><i class="bi bi-plus-lg"></i> New Shipment</a>
  </div>
</div>

<div class="card p-3 mb-3">
  <form class="row g-2" method="get">
    <div class="col-md-6"><input class="form-control" name="q" placeholder="Search tracking #, sender, receiver, phone..." value="<?= e($q) ?>"></div>
    <div class="col-md-4">
      <select class="form-select" name="status">
        <option value="">All Statuses</option>
        <?php foreach ($stList as $key => $info): ?><option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($info['label']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100"><i class="bi bi-funnel"></i> Filter</button></div>
  </form>
</div>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead><tr><th>Tracking #</th><th>Sender → Receiver</th><th>Route</th><th>Service</th><th>Cost</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($shipments as $s): ?>
    <tr>
      <td class="fw-bold"><?= e($s['tracking_number']) ?></td>
      <td class="small"><?= e($s['sender_name']) ?> → <?= e($s['receiver_name']) ?></td>
      <td class="small"><?= e($s['origin_city']) ?> → <?= e($s['destination_city']) ?></td>
      <td class="small"><?= e(ucfirst($s['service_type'])) ?></td>
      <td>$<?= e(number_format($s['shipping_cost'], 2)) ?></td>
      <td><?= statusBadge($s['status']) ?> <?php if (isDelayed($s)): ?><span class="badge bg-danger">Delayed</span><?php endif; ?></td>
      <td><a class="btn btn-sm btn-outline-primary" href="<?= url('admin/shipment_view.php?id=' . $s['id']) ?>"><i class="bi bi-eye"></i> View</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$shipments): ?><tr><td colspan="7" class="text-center text-muted py-4">No shipments found.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php if ($pages > 1): ?>
<nav class="mt-3"><ul class="pagination justify-content-center mb-0">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
      <a class="page-link" href="?<?= e(http_build_query(array_merge($_GET, ['page' => $i]))) ?>"><?= $i ?></a>
    </li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>
</div>
<?php layoutFooter(); ?>