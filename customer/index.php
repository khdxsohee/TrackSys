<?php
require __DIR__ . '/../config.php';
requireCustomer();

$q = $pdo->prepare('SELECT * FROM shipments WHERE customer_id = ? ORDER BY id DESC');
$q->execute([$_SESSION['customer_id']]);
$shipments = $q->fetchAll();

$total = count($shipments);
$delivered = count(array_filter($shipments, fn($s) => $s['status'] === 'delivered'));
$active = count(array_filter($shipments, fn($s) => in_array($s['status'], ['pending','picked_up','in_transit','out_for_delivery'])));

layoutHeader('My Shipments', 'customer');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h3 class="mb-0"><i class="bi bi-box-seam"></i> My Shipments</h3>
  <a class="btn btn-primary" href="<?= url('customer/book.php') ?>"><i class="bi bi-plus-lg"></i> Book Pickup</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card p-3 text-center"><div class="display-6 fw-bold text-primary"><?= $total ?></div><div class="text-muted">Total Shipments</div></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="display-6 fw-bold text-warning"><?= $active ?></div><div class="text-muted">Active</div></div></div>
  <div class="col-md-4"><div class="card p-3 text-center"><div class="display-6 fw-bold text-success"><?= $delivered ?></div><div class="text-muted">Delivered</div></div></div>
</div>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead><tr><th>Tracking #</th><th>Receiver</th><th>Route</th><th>Cost</th><th>Status</th><th>Booked</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($shipments as $s): ?>
    <tr>
      <td class="fw-bold"><?= e($s['tracking_number']) ?></td>
      <td><?= e($s['receiver_name']) ?></td>
      <td class="small"><?= e($s['origin_city']) ?> → <?= e($s['destination_city']) ?></td>
      <td>$<?= e(number_format($s['shipping_cost'], 2)) ?></td>
      <td><?= statusBadge($s['status']) ?> <?php if (isDelayed($s)): ?><span class="badge bg-danger">Delayed</span><?php endif; ?></td>
      <td class="small text-muted"><?= e(timeAgo($s['created_at'])) ?></td>
      <td><a class="btn btn-sm btn-outline-primary" href="<?= url('index.php?tracking=' . $s['tracking_number']) ?>"><i class="bi bi-geo-alt"></i> Track</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$shipments): ?><tr><td colspan="7" class="text-center text-muted py-4">No shipments yet. <a href="<?= url('customer/book.php') ?>">Book your first pickup!</a></td></tr><?php endif; ?>
  </tbody>
</table>
</div>
</div>
<?php layoutFooter(); ?>