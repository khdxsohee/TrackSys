<?php
// REST API: GET /api/track.php?tracking=TSDEMO1234
require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$tn = trim($_GET['tracking'] ?? $_GET['tracking_number'] ?? '');
if ($tn === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required parameter: tracking']);
    exit;
}

$q = $pdo->prepare('SELECT tracking_number, sender_name, receiver_name, receiver_address, origin_city,
    destination_city, weight_kg, service_type, shipping_cost, status, current_location,
    estimated_delivery, created_at, updated_at FROM shipments WHERE tracking_number = ?');
$q->execute([$tn]);
$s = $q->fetch();

if (!$s) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Shipment not found']);
    exit;
}

$q = $pdo->prepare('SELECT status, location, description, created_at FROM tracking_events WHERE shipment_id =
    (SELECT id FROM shipments WHERE tracking_number = ?) ORDER BY created_at DESC, id DESC');
$q->execute([$tn]);
$events = $q->fetchAll();

$st   = statuses();
$step = $st[$s['status']]['step'] ?? 0;

echo json_encode([
    'success' => true,
    'data' => [
        'shipment' => array_merge($s, [
            'status_label'     => $st[$s['status']]['label'] ?? $s['status'],
            'progress_percent' => $step ? (int)(($step / 5) * 100) : 0,
            'delayed'          => isDelayed($s),
        ]),
        'history' => array_map(fn($ev) => [
            'status'       => $ev['status'],
            'status_label' => $st[$ev['status']]['label'] ?? $ev['status'],
            'location'     => $ev['location'],
            'description'  => $ev['description'],
            'time'         => $ev['created_at'],
        ], $events),
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);