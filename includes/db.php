<?php
/**
 * Database Connection & Helper Functions
 * Menggunakan SQLite untuk kemudahan deployment
 */

// Path database file
$db_path = __DIR__ . '/../data/produk.db';

// Buat folder data jika belum ada
if (!is_dir(__DIR__ . '/../data')) {
    mkdir(__DIR__ . '/../data', 0755, true);
}

// Koneksi ke database SQLite
try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

/**
 * Initialize Database - buat tabel jika belum ada
 */
function initializeDatabase($pdo)
{
    $sql = "
    CREATE TABLE IF NOT EXISTS produk (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        deskripsi TEXT,
        harga TEXT NOT NULL,
        stok INTEGER DEFAULT 0,
        type TEXT NOT NULL,
        gambar TEXT,
        status TEXT DEFAULT 'aktif',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    ";
    
    try {
        $pdo->exec($sql);
        
        // Cek apakah sudah ada data, jika tidak insert dummy data
        $stmt = $pdo->query("SELECT COUNT(*) FROM produk");
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            insertDefaultProducts($pdo);
        }
    } catch (PDOException $e) {
        echo 'Database initialization error: ' . $e->getMessage();
    }
}

/**
 * Insert default products
 */
function insertDefaultProducts($pdo)
{
    $default_products = [
        [
            'nama' => 'File Undangan Fotocopy',
            'deskripsi' => 'Template Undangan Format & PSD',
            'harga' => 'Rp 50.000',
            'stok' => 25,
            'type' => 'file-undangan',
            'gambar' => 'undangan-fc.png'
        ],
        [
            'nama' => 'Undangan Digital',
            'deskripsi' => 'E-invitation & Video Undangan',
            'harga' => 'Rp 75.000',
            'stok' => 18,
            'type' => 'undangan-digital',
            'gambar' => 'undangan_digital.png'
        ],
        [
            'nama' => 'Desain Banner',
            'deskripsi' => 'Jasa Desain Banner Promosi',
            'harga' => 'Rp 100.000',
            'stok' => 12,
            'type' => 'desain-banner',
            'gambar' => 'desain_baner.png'
        ],
        [
            'nama' => 'File Desain Web & Hostingan',
            'deskripsi' => 'Desain Website & Layanan Hosting',
            'harga' => 'Rp 500.000',
            'stok' => 5,
            'type' => 'web-hosting',
            'gambar' => 'web_hosting.png'
        ]
    ];
    
    $sql = "INSERT INTO produk (nama, deskripsi, harga, stok, type, gambar, status) 
            VALUES (:nama, :deskripsi, :harga, :stok, :type, :gambar, 'aktif')";
    
    $stmt = $pdo->prepare($sql);
    
    foreach ($default_products as $product) {
        try {
            $stmt->execute([
                ':nama' => $product['nama'],
                ':deskripsi' => $product['deskripsi'],
                ':harga' => $product['harga'],
                ':stok' => $product['stok'],
                ':type' => $product['type'],
                ':gambar' => $product['gambar']
            ]);
        } catch (PDOException $e) {
            echo 'Error inserting product: ' . $e->getMessage();
        }
    }
}

/**
 * CRUD Functions
 */

// Get all products
function getAllProducts($pdo, $type = 'all')
{
    if ($type === 'all') {
        $sql = "SELECT * FROM produk WHERE status = 'aktif' ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
    } else {
        $sql = "SELECT * FROM produk WHERE type = :type AND status = 'aktif' ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':type' => $type]);
    }
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get product by ID
function getProductById($pdo, $id)
{
    $sql = "SELECT * FROM produk WHERE id = :id AND status = 'aktif'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get products by type with count
function getProductsByType($pdo)
{
    $sql = "SELECT type, COUNT(*) as count FROM produk WHERE status = 'aktif' GROUP BY type";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Add product
function addProduct($pdo, $data)
{
    $sql = "INSERT INTO produk (nama, deskripsi, harga, stok, type, gambar, status) 
            VALUES (:nama, :deskripsi, :harga, :stok, :type, :gambar, :status)";
    
    $stmt = $pdo->prepare($sql);
    
    try {
        $result = $stmt->execute([
            ':nama' => $data['nama'],
            ':deskripsi' => $data['deskripsi'] ?? '',
            ':harga' => $data['harga'],
            ':stok' => $data['stok'] ?? 0,
            ':type' => $data['type'],
            ':gambar' => $data['gambar'] ?? '',
            ':status' => 'aktif'
        ]);
        
        return $result ? $pdo->lastInsertId() : false;
    } catch (PDOException $e) {
        return false;
    }
}

// Update product
function updateProduct($pdo, $id, $data)
{
    $sql = "UPDATE produk SET 
            nama = :nama,
            deskripsi = :deskripsi,
            harga = :harga,
            stok = :stok,
            type = :type,
            gambar = :gambar,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = :id";
    
    $stmt = $pdo->prepare($sql);
    
    try {
        return $stmt->execute([
            ':id' => $id,
            ':nama' => $data['nama'],
            ':deskripsi' => $data['deskripsi'] ?? '',
            ':harga' => $data['harga'],
            ':stok' => $data['stok'] ?? 0,
            ':type' => $data['type'],
            ':gambar' => $data['gambar'] ?? ''
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

// Delete product (soft delete)
function deleteProduct($pdo, $id)
{
    $sql = "UPDATE produk SET status = 'deleted', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    try {
        return $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        return false;
    }
}

// Initialize database on first run
initializeDatabase($pdo);

?>
