<?php
header('Content-Type: application/json');

// JSON file
$file = 'data.json';
$data = [];

// Read existing data
if(file_exists($file)) {
    $json = file_get_contents($file);
    $data = json_decode($json, true) ?? [];
}

// Get POST data
$productName = $_POST['productName'] ?? '';
$quantity = (int)($_POST['quantity'] ?? 0);
$price = (float)($_POST['price'] ?? 0);
$editIndex = isset($_POST['editIndex']) && $_POST['editIndex'] !== '' ? (int)$_POST['editIndex'] : null;

if($productName !== '') {
    $entry = [
        'productName' => $productName,
        'quantity' => $quantity,
        'price' => $price,
        'datetime' => date('Y-m-d H:i:s'),
        'totalValue' => $quantity * $price
    ];

    if($editIndex !== null && isset($data[$editIndex])) {
        // Edit existing
        $entry['datetime'] = $data[$editIndex]['datetime']; // keep original datetime
        $data[$editIndex] = $entry;
    } else {
        // Add new
        $data[] = $entry;
    }

    // Save back to JSON
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

echo json_encode($data);
