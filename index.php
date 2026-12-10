<?php
require __DIR__ . '/config.php';

$shipment = null; $events = []; $error = '';
$tn = trim($_GET['tracking'] ?? '');

if ($tn !== '') {
    $q = $pdo->prepare('SELECT * FROM shipments WHERE tracking_number = ?');
    $q->execute([$tn]);
    $shipment = $q->fetch();
    if ($shipment) {
        $q = $pdo->prepare('SELECT * FROM tracking_events WHERE shipment_id = ? ORDER BY created_at DESC, id DESC');
        $q->execute([$shipment['id']]);
        $events = $q->fetchAll();
    } else {
        $error = 'No shipment found for tracking number "' . $tn . '". Please check and try again.';
    }
}

layoutHeader($shipment ? 'Tracking ' . $shipment['tracking_number'] : 'Track Your Shipment', 'public', $shipment ? 60 : 0);
?>

<div class="hero p-4 p-md-5 mb-4">
  <h1 class="fw-bold"><i class="bi bi-geo-alt"></i> Track Your Shipment</h1>
  <p class="opacity-75 mb-4">Enter your tracking number to see live location and delivery status.</p>
  <form class="d-flex gap-2" method="get" style="max-width:600px">
    <input class="form-control form-control-lg" name="tracking" placeholder="e.g. TSDEMO1234" value="<?= e($tn) ?>" required>
    <button class="btn btn-light btn-lg px-4"><i class="bi bi-search"></i> Track</button>
  </form>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<?php if ($shipment):
    $st   = statuses();
    $step = $st[$shipment['status']]['step'] ?? 0;
    $pct  = $step ? ($step / 5) * 100 : 0;
    $trackUrl = absoluteUrl('index.php?tracking=' . $shipment['tracking_number']);
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <div class="text-muted small">Tracking Number</div>
          <h3 class="fw-bold mb-1"><?= e($shipment['tracking_number']) ?></h3>
          <?= statusBadge($shipment['status']) ?>
          <?php if (isDelayed($shipment)): ?><span class="badge bg-danger">Delayed</span><?php endif; ?>
        </div>
        <div class="text-center">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=<?= urlencode($trackUrl) ?>" alt="QR" class="border rounded">
          <div class="small text-muted mt-1">Scan to track</div>
        </div>
      </div>
      <button class="btn btn-outline-primary btn-sm mt-3 no-print" onclick="copyLink(this)" data-link="<?= e($trackUrl) ?>">
        <i class="bi bi-link-45deg"></i> Copy Tracking Link
      </button>
      <?php if ($step > 0): ?>
      <hr>
      <div class="progress mb-2" style="height:10px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
      <div class="d-flex justify-content-between small text-muted">
        <span>Pending</span><span>Picked Up</span><span>In Transit</span><span>Out for Delivery</span><span>Delivered</span>
      </div>
      <?php endif; ?>
      <p class="small text-muted mt-3 mb-0"><i class="bi bi-arrow-repeat"></i> This page auto-refreshes every 60 seconds.</p>
    </div>

    <div class="card p-4 mb-4">
      <h5 class="mb-3"><i class="bi bi-info-circle"></i> Shipment Details</h5>
      <div class="row g-3">
        <div class="col-md-6"><strong>Sender:</strong><br><?= e($shipment['sender_name']) ?><br><span class="text-muted small"><?= e($shipment['sender_phone']) ?></span></div>
        <div class="col-md-6"><strong>Receiver:</strong><br><?= e($shipment['receiver_name']) ?><br><span class="text-muted small"><?= e($shipment['receiver_phone']) ?><br><?= e($shipment['receiver_address']) ?></span></div>
        <div class="col-md-4"><strong>Route:</strong><br><?= e($shipment['origin_city']) ?> <i class="bi bi-arrow-right"></i> <?= e($shipment['destination_city']) ?></div>
        <div class="col-md-4"><strong>Current Location:</strong><br><?= e($shipment['current_location'] ?: '-') ?></div>
        <div class="col-md-4"><strong>Estimated Delivery:</strong><br><?= e($shipment['estimated_delivery'] ?: '-') ?></div>
        <div class="col-md-4"><strong>Weight:</strong> <?= e($shipment['weight_kg']) ?> kg</div>
        <div class="col-md-4"><strong>Service:</strong> <?= e(ucfirst($shipment['service_type'])) ?></div>
        <div class="col-md-4"><strong>Cost:</strong> $<?= e(number_format($shipment['shipping_cost'], 2)) ?></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card p-4">
      <h5 class="mb-3"><i class="bi bi-clock-history"></i> Tracking History</h5>
      <ul class="timeline">
        <?php foreach ($events as $i => $ev): ?>
        <li class="<?= $i === 0 ? 'current' : 'done' ?>">
          <?= statusBadge($ev['status']) ?>
          <div class="small mt-1"><?= e($ev['description']) ?></div>
          <div class="text-muted small"><i class="bi bi-geo"></i> <?= e($ev['location'] ?: '-') ?> · <?= e(timeAgo($ev['created_at'])) ?></div>
          <div class="text-muted" style="font-size:.75rem"><?= e(date('d M Y, h:i A', strtotime($ev['created_at']))) ?></div>
        </li>
        <?php endforeach; ?>
        <?php if (!$events): ?><li>No events recorded yet.</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>
<script>
function copyLink(btn){navigator.clipboard.writeText(btn.dataset.link).then(()=>{btn.innerHTML='<i class="bi bi-check2"></i> Copied!';setTimeout(()=>btn.innerHTML='<i class="bi bi-link-45deg"></i> Copy Tracking Link',2000);});}
</script>

<?php else: ?>
<div class="row g-4 mt-2">
  <div class="col-md-4"><div class="card p-4 h-100 text-center"><i class="bi bi-broadcast display-5 text-primary"></i><h5 class="mt-3">Real-Time Tracking</h5><p class="text-muted small mb-0">Live status timeline with location updates and auto-refresh.</p></div></div>
  <div class="col-md-4"><div class="card p-4 h-100 text-center"><i class="bi bi-code-slash display-5 text-primary"></i><h5 class="mt-3">Developer API</h5><p class="text-muted small mb-0">Integrate tracking into your own app via <code>api/track.php</code>.</p></div></div>
  <div class="col-md-4"><div class="card p-4 h-100 text-center"><i class="bi bi-person-check display-5 text-primary"></i><h5 class="mt-3">Customer Portal</h5><p class="text-muted small mb-0">Register, book pickups online and manage all your shipments.</p></div></div>
</div>
<div class="alert alert-info mt-4"><i class="bi bi-lightbulb"></i> Try the demo tracking number: <a href="<?= url('index.php?tracking=TSDEMO1234') ?>" class="fw-bold">TSDEMO1234</a></div>
<?php endif; ?>

<?php layoutFooter(); ?>