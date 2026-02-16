<?php
/**
 * Test File - Debug JSON Encoding & Modal Data
 * Akses: http://localhost/duanafis/test-modal.php
 */

require_once 'includes/db.php';

// Ambil semua produk dari database
$produk = getAllProducts($pdo, 'all');

echo '<pre>';
echo '=== DEBUG: Produk Data JSON ===<br/>';
echo 'Jumlah Produk: ' . count($produk) . '<br/><br/>';

foreach ($produk as $item) {
    echo '--- Produk ID: ' . $item['id'] . ' ---<br/>';
    echo 'Nama: ' . $item['nama'] . '<br/>';
    echo 'Harga: ' . $item['harga'] . '<br/>';
    echo 'Stok: ' . $item['stok'] . '<br/>';
    echo 'Type: ' . $item['type'] . '<br/>';
    echo 'Deskripsi: ' . $item['deskripsi'] . '<br/>';
    echo 'JSON Encoded:<br/>';
    echo htmlspecialchars(json_encode($item)) . '<br/><br/>';
}

echo '</pre>';

echo '<h2>Button Onclick Test:</h2>';
echo '<div style="margin: 20px 0;">';

foreach ($produk as $item) {
    echo '<button type="button" onclick="alert(JSON.stringify(' . json_encode(json_encode($item)) . '))" style="padding: 10px 20px; margin: 5px; background: #22c55e; color: white; border: none; border-radius: 5px; cursor: pointer;">';
    echo 'Test: ' . htmlspecialchars($item['nama']);
    echo '</button><br/>';
}

echo '</div>';

echo '<script>console.log("Test page loaded. Check console for JSON data.");</script>';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Modal - Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f0f0f0; }
        pre { background: white; padding: 15px; border-radius: 5px; overflow-x: auto; }
        button { padding: 10px 20px; margin: 5px; }
    </style>
</head>
<body>
    <h1>🧪 Test Modal & JSON Encoding</h1>
    <p>File ini untuk debug JSON data produk yang dikirim ke modal.</p>
    <hr/>
    <!-- Output di atas -->
</body>
</html>
