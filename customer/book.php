<?php
require __DIR__ . '/../config.php';
requireCustomer();
checkCsrf();

$q = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$q->execute([$_SESSION['customer_id']]);
$me = $q->fetch();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver = trim($_POST['receiver_name'] ?? '');
    $rphone   = trim($_POST['receiver_phone'] ?? '');
    $raddress = trim($_POST['receiver_address'] ?? '');
    $origin   = trim($_POST['origin_city'] ?? '');
    $dest     = trim($_POST['destination_city'] ?? '');
    $weight   = max(0.5, (float)($_POST['weight_kg'] ?? 0.5));
    $service  = in_array($_POST['service_type'] ?? '', ['standard','express','overnight']) ? $_POST['service_type'] : 'standard';
    $notes    = trim($_POST['notes'] ?? '');

    if ($receiver === '' || $raddress === '' || $origin === '' || $dest === '')
        $errors[] = 'Receiver name, address, origin and destination cities are required.';

    if (!$errors) {
        $tn   = newTrackingNumber($pdo);
        $cost = shippingCost($weight, $service);
        $eta  = date('Y-m-d', strtotime('+' . etaDays($service) . ' days'));
        $pdo->prepare('INSERT INTO shipments (tracking_number, customer_id, sender_name, sender_phone, sender_address,
            receiver_name, receiver_phone, receiver_address, origin_city, destination_city, weight_kg, service_type,
            shipping_cost, status, current_location, estimated_delivery, notes)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,"pending",?,?,?)')
            ->execute([$tn, $me['id'], $me['name'], $me['phone'], $me['address'], $receiver, $rphone, $raddress,
                       $origin, $dest, $weight, $service, $cost, $origin, $eta, $notes]);
        addEvent($pdo, $pdo->lastInsertId(), 'pending', $origin, 'Pickup request created by customer');
        flash('Pickup booked successfully! Your tracking number is ' . $tn);
        redirect('customer/index.php');
    }
}
layoutHeader('Book Pickup', 'customer');
?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card p-4">
  <h4 class="mb-3"><i class="bi bi-truck"></i> Book a Pickup</h4>
  <div class="alert alert-light border small"><i class="bi bi-person"></i> <strong>Sender:</strong> <?= e($me['name']) ?> · <?= e($me['phone'] ?: 'no phone') ?> · <?= e($me['address'] ?: 'no address on file') ?></div>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrfField() ?>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Receiver Name *</label><input class="form-control" name="receiver_name" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Receiver Phone</label><input class="form-control" name="receiver_phone"></div>
    </div>
    <div class="mb-3"><label class="form-label">Receiver Address *</label><textarea class="form-control" name="receiver_address" rows="2" required></textarea></div>
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Origin City *</label><input class="form-control" name="origin_city" required></div>
      <div class="col-md-4 mb-3"><label class="form-label">Destination City *</label><input class="form-control" name="destination_city" required></div>
      <div class="col-md-4 mb-3"><label class="form-label">Weight (kg)</label><input type="number" step="0.1" min="0.5" class="form-control" name="weight_kg" id="weight" value="1"></div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Service Type</label>
        <select class="form-select" name="service_type" id="service">
          <option value="standard">Standard (5 days)</option>
          <option value="express">Express (2 days)</option>
          <option value="overnight">Overnight (1 day)</option>
        </select>
      </div>
      <div class="col-md-6 mb-3"><label class="form-label">Estimated Cost</label><input class="form-control bg-light" id="estimate" readonly></div>
    </div>
    <div class="mb-3"><label class="form-label">Notes (optional)</label><textarea class="form-control" name="notes" rows="2" placeholder="Fragile items, delivery instructions..."></textarea></div>
    <button class="btn btn-primary w-100"><i class="bi bi-check2-circle"></i> Confirm Booking</button>
  </form>
</div>
</div></div>
<script>
function calc(){const r={standard:3,express:5.5,overnight:9}[document.getElementById('service').value];
const w=Math.max(0.5,parseFloat(document.getElementById('weight').value)||0.5);
document.getElementById('estimate').value='$'+(5+w*r).toFixed(2);}
document.getElementById('service').addEventListener('change',calc);
document.getElementById('weight').addEventListener('input',calc);calc();
</script>
<?php layoutFooter(); ?>