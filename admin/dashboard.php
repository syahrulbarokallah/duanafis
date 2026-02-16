<?php
session_start();

// Cek jika tidak login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

require_once '../includes/db.php';

$admin_name = $_SESSION['admin_name'] ?? 'Admin';

// Get produk dari database
$produk = getAllProducts($pdo, 'all');

// Buat daftar tipe produk (slug => label)
$types = [
    'file-undangan' => 'File Undangan Fotocopy',
    'undangan-digital' => 'Undangan Digital',
    'desain-banner' => 'Desain Banner',
    'web-hosting' => 'File Desain Web & Hostingan',
];

// Tipe yang dipilih untuk filter
$selectedType = $_GET['type'] ?? 'all';

// Hitung jumlah per tipe
$typeCounts = [];
foreach ($produk as $p) {
    $t = $p['type'] ?? 'other';
    if (!isset($typeCounts[$t])) $typeCounts[$t] = 0;
    $typeCounts[$t]++;
}

// Filter produk untuk tabel berdasarkan tipe yang dipilih
if ($selectedType === 'all') {
    $visibleProduk = $produk;
} else {
    $visibleProduk = getAllProducts($pdo, $selectedType);
}

// Hitung stats dari database
$stats = [
    'total_produk' => count($produk),
    'total_pesanan' => 45,
    'total_pelanggan' => 127,
    'revenue_bulan' => 'Rp 15.500.000'
];

// Handle tambah produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'tambah_produk') {
    $nama = trim($_POST['nama'] ?? '');
    $harga = trim($_POST['harga'] ?? '0');
    $stok = (int) ($_POST['stok'] ?? 0);
    $type = $_POST['type'] ?? 'file-undangan';
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if (!empty($nama) && !empty($harga)) {
        $newId = addProduct($pdo, [
            'nama' => $nama,
            'harga' => $harga,
            'stok' => $stok,
            'type' => $type,
            'deskripsi' => $deskripsi,
            'gambar' => ''
        ]);

        if ($newId) {
            header('Location: dashboard.php?type=' . urlencode($selectedType) . '&success=1');
            exit;
        }
    }
}

// Handle delete produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_produk') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        deleteProduct($pdo, $id);
        header('Location: dashboard.php?type=' . urlencode($selectedType) . '&deleted=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dua Nafis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-green-800">Admin Dashboard</h1>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">Halo, <strong><?= htmlspecialchars($admin_name) ?></strong></span>
                <a href="logout.php" class="px-4 py-2 bg-yellow-400 text-green-900 rounded-full font-semibold hover:opacity-90 transition text-sm">Logout</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Sidebar -->
            <aside class="lg:col-span-1 order-1 lg:order-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                    <h3 class="font-semibold text-green-800 mb-4">Kategori Produk</h3>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a href="dashboard.php?type=all" class="flex justify-between items-center px-3 py-2 rounded hover:bg-gray-50 <?= $selectedType==='all' ? 'bg-gray-100 font-semibold' : '' ?>">Semua Produk <span class="text-gray-500">(<?= count($produk) ?>)</span></a>
                        </li>
                        <?php foreach ($types as $slug => $label): ?>
                            <li>
                                <a href="dashboard.php?type=<?= $slug ?>" class="flex justify-between items-center px-3 py-2 rounded hover:bg-gray-50 <?= $selectedType===$slug ? 'bg-gray-100 font-semibold' : '' ?>">
                                    <?= htmlspecialchars($label) ?>
                                    <span class="text-gray-500">(<?= $typeCounts[$slug] ?? 0 ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-6">
                        <button type="button" onclick="openAddModal()" class="block w-full text-center px-3 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold">+ Tambah Produk</button>
                    </div>
                </div>
            </aside>

            <!-- Main area -->
            <main class="lg:col-span-3 order-2 lg:order-2">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: Total Produk -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Produk</p>
                        <p class="text-3xl font-bold text-green-800 mt-2"><?= $stats['total_produk'] ?></p>
                    </div>
                    <div class="text-4xl text-green-300">📦</div>
                </div>
            </div>

            <!-- Card 2: Total Pesanan -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Pesanan</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2"><?= $stats['total_pesanan'] ?></p>
                    </div>
                    <div class="text-4xl text-yellow-300">📋</div>
                </div>
            </div>

            <!-- Card 3: Total Pelanggan -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Pelanggan</p>
                        <p class="text-3xl font-bold text-blue-800 mt-2"><?= $stats['total_pelanggan'] ?></p>
                    </div>
                    <div class="text-4xl text-blue-300">👥</div>
                </div>
            </div>

            <!-- Card 4: Revenue -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Revenue Bulan Ini</p>
                        <p class="text-2xl font-bold text-purple-800 mt-2"><?= $stats['revenue_bulan'] ?></p>
                    </div>
                    <div class="text-4xl">💰</div>
                </div>
            </div>
        </div>

                <!-- Produk Table -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b flex justify-between items-center">
                <h2 class="text-xl font-bold text-green-800">Daftar Produk</h2>
                <button type="button" onclick="openAddModal()" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                    + Tambah Produk
                </button>
            </div>

                    <div class="overflow-x-auto">
                    <table class="w-full">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Harga</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Stok</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visibleProduk as $item): ?>
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-800">#<?= $item['id'] ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= htmlspecialchars($item['nama']) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><?= htmlspecialchars($item['harga']) ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                        <?= $item['stok'] ?> unit
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <button type="button" onclick="deleteProduct(<?= $item['id'] ?>)" class="text-red-600 hover:text-red-800 text-sm font-semibold">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
                <!-- Quick Links -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="font-semibold text-green-800 mb-2">📊 Lihat Laporan</h3>
                <p class="text-sm text-gray-600">Analisis penjualan dan statistik lengkap</p>
            </a>

            <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="font-semibold text-yellow-800 mb-2">📝 Kelola Pesanan</h3>
                <p class="text-sm text-gray-600">Lihat dan proses pesanan pelanggan</p>
            </a>

            <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                <h3 class="font-semibold text-blue-800 mb-2">⚙️ Pengaturan</h3>
                <p class="text-sm text-gray-600">Konfigurasi toko dan sistem</p>
            </a>
        </div>
            </main>
        </div>
    </div>

    <!-- Add Product Modal & Scripts -->
    <?php
    if ($selectedType !== 'all' && isset($types[$selectedType])) {
        $defaultType = $selectedType;
    } else {
        reset($types);
        $defaultType = key($types);
    }
    ?>
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-lg text-green-800">Tambah Produk</h3>
                <button type="button" onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700">Tutup</button>
            </div>
            <form method="POST" class="p-6 space-y-4">
                <input type="hidden" name="action" value="tambah_produk">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input name="nama" required class="w-full mt-1 px-3 py-2 border rounded" placeholder="Contoh: File Undangan Cantik" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" class="w-full mt-1 px-3 py-2 border rounded" placeholder="Deskripsi singkat produk"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga</label>
                        <input name="harga" required class="w-full mt-1 px-3 py-2 border rounded" placeholder="Rp 50.000" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stok</label>
                        <input name="stok" type="number" min="0" value="1" required class="w-full mt-1 px-3 py-2 border rounded" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipe Produk</label>
                    <select id="product_type" name="type" class="w-full mt-1 px-3 py-2 border rounded">
                        <?php foreach ($types as $slug => $label): ?>
                            <option value="<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 border rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function deleteProduct(id) {
            if (confirm('Yakin hapus produk ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete_produk"><input type="hidden" name="id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    <footer class="bg-white border-t mt-12 py-6 text-center text-gray-600 text-sm">
        <p>&copy; 2026 Dua Nafis. Admin Panel v1.0</p>
    </footer>
</body>
</html>
