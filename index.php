<?php
require_once 'includes/db.php';

// Ambil semua produk aktif dari database
$produk = getAllProducts($pdo, 'all');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dua Nafis - Solusi Desain Kreatif</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="antialiased text-gray-800">
    <!-- Admin Button -->
    <a href="admin/index.php" class="fixed top-4 right-4 z-50 bg-yellow-400 text-green-900 px-6 py-2 rounded-full shadow-lg font-semibold hover:opacity-90 transition">Admin</a>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <!-- Left Content -->
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                    <div class="shrink-0">
                        <div class="logo-glow-container">
                            <img src="assets/images/logo.png" alt="Dua Nafis Logo" class="w-40 lg:w-52">
                        </div>
                    </div>
                    <div class="text-center md:text-left">
                        <h1 class="text-4xl lg:text-5xl font-bold text-white leading-snug monotype-headline mb-4">
                            Solusi <span class="text-yellow-300">Desain Kreatif & Modern</span> <span class="no-wrap">Untuk Segala Kebutuhan Anda!</span>
                        </h1>
                        <div class="w-20 h-1 bg-yellow-300 my-6 mx-auto md:mx-0"></div>
                        <p class="text-white text-base opacity-95 leading-relaxed mb-8">
                            Dapatkan File Undangan Digital,<br>
                            Desain Banner, dan Web Hosting Berkualitas!
                        </p>
                        <div class="flex gap-4 flex-wrap justify-center md:justify-start">
                            <a href="#produk" class="btn-green text-white px-8 py-3 rounded-full font-semibold shadow-lg transition">Lihat Produk</a>
                            <a href="https://wa.me/" target="_blank" class="btn-yellow text-gray-900 px-8 py-3 rounded-full font-semibold shadow-lg transition">Chat WhatsApp</a>
                        </div>
                    </div>
                </div>
                
                <!-- Right Image -->
                <div class="hidden lg:flex justify-end">
                    <img src="assets/images/awal.png" alt="Mockup" class="max-w-xs">
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="py-20 bg-gradient-to-b from-green-50/30 via-transparent to-transparent" id="produk">
        <div class="container">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php 
                // Mapping gambar default berdasarkan tipe
                $imageMap = [
                    'file-undangan' => 'undangan-fc.png',
                    'undangan-digital' => 'undangan_digital.png',
                    'desain-banner' => 'desain_baner.png',
                    'web-hosting' => 'web_hosting.png'
                ];
                
                foreach ($produk as $item): 
                    $img = $imageMap[$item['type']] ?? 'undangan-fc.png';
                ?>
                <div class="product-card" tabindex="0">
                    <h3 class="product-title"><?= htmlspecialchars($item['nama']) ?></h3>
                    <div class="product-card-icon">
                        <img src="assets/images/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                    </div>
                    <div class="product-card-content">
                        <p class="product-sub"><?= htmlspecialchars($item['deskripsi']) ?></p>
                        <ul class="space-y-2 mb-6">
                            <li class="text-sm">Harga: <?= htmlspecialchars($item['harga']) ?></li>
                        </ul>
                        <button type="button" onclick='openProductModal(<?= json_encode($item) ?>)' class="product-cta" aria-label="Lihat Produk">→</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Section -->
    <section class="py-20 bg-gradient-to-b from-transparent via-yellow-50/20 to-transparent">
        <div class="container">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-green-800 mb-2">Apa Kata Pelanggan?</h2>
                <p class="text-gray-600 italic text-base">Review Puas dari Para Klien Kami</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Review Card 1 -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100/50 p-8 rounded-2xl border border-yellow-200 shadow-md hover:shadow-lg transition text-center">
                    <img src="assets/images/rina.jpg" alt="Rina" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover">
                    <h4 class="font-bold text-xl text-green-800 mb-2">Rina</h4>
                    <p class="text-gray-700 italic leading-relaxed">"Template keren banget, desain rapi dan menarik."</p>
                </div>

                <!-- Review Card 2 -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100/50 p-8 rounded-2xl border border-yellow-200 shadow-md hover:shadow-lg transition text-center">
                    <img src="assets/images/sandy.jpg" alt="Sandy" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover">
                    <h4 class="font-bold text-xl text-green-800 mb-2">Sandy</h4>
                    <p class="text-gray-700 italic leading-relaxed">"Jasa desain bannernya mantap, diletakkan sangat mengesankan."</p>
                </div>

                <!-- Review Card 3 -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100/50 p-8 rounded-2xl border border-yellow-200 shadow-md hover:shadow-lg transition text-center">
                    <img src="assets/images/andi.jpg" alt="Andi" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white shadow-md object-cover">
                    <h4 class="font-bold text-xl text-green-800 mb-2">Andi</h4>
                    <p class="text-gray-700 italic leading-relaxed">"Toko yang ramah dengan pelayanan yang baik, hasil desain kartu undangan digital yang berkualitas."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Detail Modal -->
    <div id="productModal" class="modal-overlay hidden">
        <div class="modal-container">
            <div class="modal-header">
                <h2 id="modalTitle" class="text-2xl font-bold text-green-800">Detail Produk</h2>
                <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div class="modal-body">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Product Image -->
                    <div class="flex items-center justify-center">
                        <img id="modalImage" src="" alt="Produk" class="max-w-sm rounded-lg shadow-lg">
                    </div>
                    <!-- Product Details -->
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 text-sm">Harga</p>
                            <p id="modalPrice" class="text-3xl font-bold text-green-800 mt-1">-</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Stok Tersedia</p>
                            <p id="modalStok" class="text-xl font-semibold text-blue-800 mt-1">-</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Deskripsi</p>
                            <p id="modalDesc" class="text-gray-800 mt-2 leading-relaxed">-</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Tipe Produk</p>
                            <p id="modalType" class="text-gray-800 font-medium mt-1">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button onclick="closeProductModal()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition">Tutup</button>
                <a id="orderBtn" href="#" target="_blank" class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                    Order via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>