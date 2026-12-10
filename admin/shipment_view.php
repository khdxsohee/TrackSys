<?php
require __DIR__ . '/../config.php';
requireAdmin();
checkCsrf();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = $pdo->prepare('SELECT s.*, c.name AS customer_name, c.email AS customer_email
    FROM shipments s LEFT JOIN customers c ON c.id = s.customer_id WHERE s.id = ?');
$q->execute([$id]);
$s = $q->fetch();
if (!$s) { flash('Shipment not found.', 'danger'); redirect('admin/shipments.php'); }

$stList = statuses();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        if (isset($stList[$status])) {
            $location = trim($_POST['location'] ?? '');
            $desc     = trim($_POST['description'] ?? '');
            $pdo->prepare('UPDATE shipments SET status = ?, current_location = ? WHERE id = ?')
                ->execute([$status, $location !== '' ? $location : $s['current_location'], $id]);
            addEvent($pdo, $id, $status, $location ?: $s['current_location'], $desc ?: $stList[$status]['label']);
            flash('Status updated to "' . $stList[$status]['label'] . '". Customer can now see it live.');
        }
        redirect('admin/shipment_view.php?id=' . $id);
    }
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM shipments WHERE id = ?')->execute([$id]);
        flash('Shipment ' . $s['tracking_number'] . ' deleted.', 'warning');
        redirect('admin/shipments.php');
    }
}

$q = $pdo->prepare('SELECT * FROM tracking_events WHERE shipment_id = ? ORDER BY created_at DESC, id DESC');
$q->execute([$id]);
$events = $q->fetchAll();
$trackUrl = absoluteUrl('index.php?tracking=' . $s['tracking_number']);

layoutHeader('Shipment ' . $s['tracking_number'], 'admin');
?>
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
  <h3 class="mb-0"><?= e($s['tracking_number']) ?> <?= statusBadge($s['status']) ?></h3>
  <div>
    <a class="btn btn-outline-primary" target="_blank" href="<?= url('index.php?tracking=' . $s['tracking_number']) ?>"><i class="bi bi-box-arrow-up-right"></i> Public View</a>
    <button class="btn btn-outline-dark" onclick="window.print()"><i class="bi bi-printer"></i> Print Label</button>
    <a class="btn btn-outline-secondary" href="<?= url('admin/shipments.php') ?>">← Back</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <!-- Printable shipping label -->
    <div class="card p-4 mb-4 label-box">
      <div class="d-flex justify-content-between">
        <div>
          <h5 class="fw-bold mb-0"><?= APP_NAME ?> SHIPPING LABEL</h5>
          <div class="fs-4 fw-bold"><?= e($s['tracking_number']) ?></div>
          <div class="small text-muted">Created: <?= e(date('d M Y', strtotime($s['created_at']))) ?></div>
        </div>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($trackUrl) ?>" alt="QR">
      </div>
      <hr>
      <div class="row">
        <div class="col-6"><strong>FROM:</strong><br><?= e($s['sender_name']) ?><br><span class="small"><?= e($s['sender_phone']) ?><br><?= e($s['sender_address']) ?><br><?= e($s['origin_city']) ?></span></div>
        <div class="col-6"><strong>TO:</strong><br><?= e($s['receiver_name']) ?><br><span class="small"><?= e($s['receiver_phone']) ?><br><?= e($s['receiver_address']) ?><br><?= e($s['destination_city']) ?></span></div>
      </div>
      <hr>
      <div class="d-flex justify-content-between small">
        <span><strong>Weight:</strong> <?= e($s['weight_kg']) ?> kg</span>
        <span><strong>Service:</strong> <?= e(ucfirst($s['service_type'])) ?></span>
        <span><strong>Cost:</strong> $<?= e(number_format($s['shipping_cost'], 2)) ?></span>
        <span><strong>ETA:</strong> <?= e($s['estimated_delivery'] ?: '-') ?></span>
      </div>
      <?php if ($s['customer_name']): ?><div class="small mt-2"><strong>Account:</strong> <?= e($s['customer_name']) ?> (<?= e($s['customer_email']) ?>)</div><?php endif; ?>
      <?php if ($s['notes']): ?><div class="small mt-2"><strong>Notes:</strong> <?= e($s['notes']) ?></div><?php endif; ?>
    </div>

    <div class="card p-4 no-print">
      <h5 class="mb-3"><i class="bi bi-clock-history"></i> Tracking History</h5>
      <ul class="timeline">
        <?php foreach ($events as $i => $ev): ?>
        <li class="<?= $i === 0 ? 'current' : 'done' ?>">
          <?= statusBadge($ev['status']) ?>
          <div class="small mt-1"><?= e($ev['description']) ?></div>
          <div class="text-muted small"><i class="bi bi-geo"></i> <?= e($ev['location'] ?: '-') ?> · <?= e(timeAgo($ev['created_at'])) ?></div>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div class="col-lg-5 no-print">
    <div class="card p-4 mb-4">
      <h5 class="mb-3"><i class="bi bi-arrow-repeat"></i> Update Status</h5>
      <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="action" value="update_status">
        <div class="mb-3"><label class="form-label">New Status</label>
          <select class="form-select" name="status">
            <?php foreach ($stList as $key => $info): ?><option value="<?= $key ?>" <?= $s['status'] === $key ? 'selected' : '' ?>><?= e($info['label']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Current Location</label><input class="form-control" name="location" value="<?= e($s['current_location']) ?>" placeholder="e.g. Karachi Hub"></div>
        <div class="mb-3"><label class="form-label">Description (shown to customer)</label><input class="form-control" name="description" placeholder="e.g. Parcel arrived at destination city"></div>
        <button class="btn btn-primary w-100"><i class="bi bi-check2"></i> Update &amp; Notify Timeline</button>
      </form>
    </div>
    <div class="card p-4 border border-danger">
      <h6 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h6>
      <form method="post" onsubmit="return confirm('Delete this shipment and its full history? This cannot be undone.');">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="action" value="delete">
        <button class="btn btn-outline-danger btn-sm">Delete Shipment</button>
      </form>
    </div>
  </div>
</div>
<?php layoutFooter(); ?>