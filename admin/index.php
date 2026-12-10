<?php
require __DIR__ . '/../config.php';
requireAdmin();

$stats = $pdo->query("SELECT COUNT(*) AS total,
    COALESCE(SUM(status='delivered'),0) AS delivered,
    COALESCE(SUM(status IN ('picked_up','in_transit','out_for_delivery')),0) AS active,
    COALESCE(SUM(status='pending'),0) AS pending,
    COALESCE(SUM(CASE WHEN status<>'cancelled' THEN shipping_cost END),0) AS revenue
    FROM shipments")->fetch();
$customerCount = (int)$pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$dist   = $pdo->query('SELECT status, COUNT(*) AS c FROM shipments GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$recent = $pdo->query('SELECT * FROM shipments ORDER BY id DESC LIMIT 8')->fetchAll();

layoutHeader('Admin Dashboard', 'admin');
?>
<h3 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h3>
<div class="row g-3 mb-4">
  <div class="col-md-3 col-6"><div class="card p-3 text-center"><div class="display-6 fw-bold text-primary"><?= (int)$stats['total'] ?></div><div class="text-muted small">Total Shipments</div></div></div>
  <div class="col-md-3 col-6"><div class="card p-3 text-center"><div class="display-6 fw-bold text-warning"><?= (int)$stats['active'] ?></div><div class="text-muted small">In Progress</div></div></div>
  <div class="col-md-3 col-6"><div class="card p-3 text-center"><div class="display-6 fw-bold text-success"><?= (int)$stats['delivered'] ?></div><div class="text-muted small">Delivered</div></div></div>
  <div class="col-md-3 col-6"><div class="card p-3 text-center"><div class="display-6 fw-bold text-dark">$<?= e(number_format($stats['revenue'], 2)) ?></div><div class="text-muted small">Revenue</div></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Recent Shipments</h5>
        <a class="btn btn-sm btn-primary" href="<?= url('admin/shipment_add.php') ?>"><i class="bi bi-plus-lg"></i> New Shipment</a>
      </div>
      <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Tracking #</th><th>Receiver</th><th>Status</th><th>Created</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($recent as $s): ?>
          <tr>
            <td class="fw-bold"><?= e($s['tracking_number']) ?></td>
            <td><?= e($s['receiver_name']) ?></td>
            <td><?= statusBadge($s['status']) ?></td>
            <td class="small text-muted"><?= e(timeAgo($s['created_at'])) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('admin/shipment_view.php?id=' . $s['id']) ?>">Manage</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?><tr><td colspan="5" class="text-center text-muted py-4">No shipments yet.</td></tr><?php endif; ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card p-3 mb-4">
      <h5><i class="bi bi-people"></i> Customers</h5>
      <div class="display-6 fw-bold"><?= $customerCount ?></div>
      <a class="small" href="<?= url('admin/customers.php') ?>">Manage customers →</a>
    </div>
    <div class="card p-3">
      <h5 class="mb-3"><i class="bi bi-pie-chart"></i> Status Breakdown</h5>
      <?php foreach (statuses() as $key => $info):
          $c = (int)($dist[$key] ?? 0);
          $pct = $stats['total'] ? round($c / $stats['total'] * 100) : 0; ?>
        <div class="d-flex justify-content-between small"><span><?= e($info['label']) ?></span><span><?= $c ?></span></div>
        <div class="progress mb-2" style="height:6px"><div class="progress-bar bg-<?= $info['color'] ?>" style="width:<?= $pct ?>%"></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php layoutFooter(); ?>