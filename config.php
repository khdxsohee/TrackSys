<?php
// ============================================================
// TrackSys - Core configuration, DB connection & helper functions
// ============================================================
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'tracksys');
define('DB_USER', 'root');
define('DB_PASS', '');          // set your MySQL password
define('APP_NAME', 'TrackSys');

// Auto-detect base URL so the app works in any subfolder (e.g. /tracksys)
$script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$base = $script;
foreach (['/admin/', '/customer/', '/api/'] as $sub) {
    if (($p = strpos($script, $sub)) !== false) { $base = substr($script, 0, $p); break; }
}
if ($base === $script) $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
define('BASE_URL', $base);

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage() . ' - Import database.sql first.');
}

// ---------- General helpers ----------
function url($path = '') { return BASE_URL . '/' . ltrim($path, '/'); }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect($path) { header('Location: ' . url($path)); exit; }
function absoluteUrl($path) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($path);
}

// ---------- Auth ----------
function isAdmin()    { return !empty($_SESSION['admin_id']); }
function isCustomer() { return !empty($_SESSION['customer_id']); }
function requireAdmin()    { if (!isAdmin())    redirect('admin/login.php'); }
function requireCustomer() { if (!isCustomer()) redirect('customer/login.php'); }

// ---------- CSRF protection ----------
function csrfToken() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField() { return '<input type="hidden" name="csrf" value="' . csrfToken() . '">'; }
function checkCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('Invalid CSRF token. Please go back and try again.');
    }
}

// ---------- Flash messages ----------
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = ['msg' => $msg, 'type' => $type]; return ''; }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show">' . e($f['msg']) .
               '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    return '';
}

// ---------- Tracking domain helpers ----------
function statuses() {
    return [
        'pending'          => ['label' => 'Pending Pickup',   'color' => 'secondary', 'step' => 1],
        'picked_up'        => ['label' => 'Picked Up',        'color' => 'info',      'step' => 2],
        'in_transit'       => ['label' => 'In Transit',       'color' => 'primary',   'step' => 3],
        'out_for_delivery' => ['label' => 'Out for Delivery', 'color' => 'warning',   'step' => 4],
        'delivered'        => ['label' => 'Delivered',        'color' => 'success',   'step' => 5],
        'cancelled'        => ['label' => 'Cancelled',        'color' => 'danger',    'step' => 0],
        'returned'         => ['label' => 'Returned',         'color' => 'dark',      'step' => 0],
    ];
}
function statusBadge($s) {
    $info = statuses()[$s] ?? ['label' => $s, 'color' => 'secondary'];
    return '<span class="badge bg-' . $info['color'] . '">' . e($info['label']) . '</span>';
}
function newTrackingNumber(PDO $pdo) {
    do {
        $tn = 'TS' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        $q = $pdo->prepare('SELECT id FROM shipments WHERE tracking_number = ?');
        $q->execute([$tn]);
    } while ($q->fetch());
    return $tn;
}
function addEvent(PDO $pdo, $shipmentId, $status, $location, $description) {
    $pdo->prepare('INSERT INTO tracking_events (shipment_id, status, location, description) VALUES (?,?,?,?)')
        ->execute([$shipmentId, $status, $location, $description]);
}
function shippingCost($weight, $service) {
    $rate = ['standard' => 3.0, 'express' => 5.5, 'overnight' => 9.0][$service] ?? 3.0;
    return round(5 + max(0.5, (float)$weight) * $rate, 2);
}
function etaDays($service) { return ['standard' => 5, 'express' => 2, 'overnight' => 1][$service] ?? 5; }
function timeAgo($dt) {
    $diff = time() - strtotime($dt);
    if ($diff < 60) return 'just now';
    foreach ([31536000=>'year',2592000=>'month',604800=>'week',86400=>'day',3600=>'hour',60=>'minute'] as $sec=>$name) {
        if ($diff >= $sec) { $n = floor($diff / $sec); return $n . ' ' . $name . ($n > 1 ? 's' : '') . ' ago'; }
    }
    return 'just now';
}
function isDelayed($shipment) {
    return !empty($shipment['estimated_delivery'])
        && strtotime($shipment['estimated_delivery']) < strtotime('today')
        && !in_array($shipment['status'], ['delivered', 'cancelled', 'returned']);
}

// ---------- Shared layout ----------
function layoutHeader($title = '', $area = 'public', $refresh = 0) {
    $app = APP_NAME; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ($refresh > 0): ?><meta http-equiv="refresh" content="<?= (int)$refresh ?>"><?php endif; ?>
<title><?= e($title ? "$title · $app" : $app) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
 body{background:#f4f6fb}
 .navbar-brand{font-weight:700}
 .hero{background:linear-gradient(135deg,#0d6efd,#6610f2);color:#fff;border-radius:1rem}
 .card{border:0;box-shadow:0 2px 10px rgba(20,30,60,.06);border-radius:.8rem}
 .timeline{list-style:none;padding-left:0;position:relative;margin:0}
 .timeline:before{content:'';position:absolute;left:9px;top:6px;bottom:6px;width:2px;background:#dee2e6}
 .timeline li{position:relative;padding:0 0 1.1rem 2rem}
 .timeline li:before{content:'';position:absolute;left:2px;top:4px;width:16px;height:16px;border-radius:50%;background:#adb5bd;border:3px solid #fff;box-shadow:0 0 0 2px #dee2e6}
 .timeline li.done:before{background:#198754;box-shadow:0 0 0 2px #198754}
 .timeline li.current:before{background:#0d6efd;box-shadow:0 0 0 2px #0d6efd}
 .label-box{border:2px dashed #333;border-radius:.5rem}
 @media print{.no-print{display:none!important}body{background:#fff}}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 no-print">
 <div class="container">
  <a class="navbar-brand" href="<?= url('index.php') ?>"><i class="bi bi-box-seam"></i> <?= $app ?></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>"><i class="bi bi-search"></i> Track</a></li>
    <?php if ($area === 'admin' && isAdmin()): ?>
     <li class="nav-item"><a class="nav-link" href="<?= url('admin/index.php') ?>">Dashboard</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= url('admin/shipments.php') ?>">Shipments</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= url('admin/customers.php') ?>">Customers</a></li>
     <li class="nav-item"><a class="nav-link text-warning" href="<?= url('admin/logout.php') ?>">Logout (<?= e($_SESSION['admin_name'] ?? 'admin') ?>)</a></li>
    <?php elseif ($area === 'customer' && isCustomer()): ?>
     <li class="nav-item"><a class="nav-link" href="<?= url('customer/index.php') ?>">My Shipments</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= url('customer/book.php') ?>">Book Pickup</a></li>
     <li class="nav-item"><a class="nav-link text-warning" href="<?= url('customer/logout.php') ?>">Logout (<?= e($_SESSION['customer_name'] ?? '') ?>)</a></li>
    <?php else: ?>
     <li class="nav-item"><a class="nav-link" href="<?= url('customer/login.php') ?>">Customer Login</a></li>
     <li class="nav-item"><a class="nav-link" href="<?= url('admin/login.php') ?>">Admin</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<div class="container pb-5">
<?= flash() ?>
<?php
}

function layoutFooter() { ?>
</div>
<footer class="text-center text-muted py-4 no-print">&copy; <?= date('Y') ?> <?= APP_NAME ?> - Courier &amp; Shipment Tracking</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}