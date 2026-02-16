<?php
/**
 * DUANAFIS EDITOR - Penghasil Undangan
 * Editor Canvas untuk membuat undangan custom
 */

// Start session untuk menyimpan design
session_start();

// Inisialisasi design session jika belum ada
if (!isset($_SESSION['current_design'])) {
    $_SESSION['current_design'] = [
        'paperSize' => 'F4',
        'objects' => [],
        'name' => 'Undangan Baru',
        'price' => 0,
        'category' => 'Umum'
    ];
}

$design = $_SESSION['current_design'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DUANAFIS EDITOR - Penghasil Undangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/editor.css">
</head>
<body class="bg-gray-100">
    
    <!-- Header/Navigation Bar -->
    <header class="bg-white shadow-md border-b border-gray-200">
        <div class="flex justify-between items-center px-6 py-4">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold text-green-800">🎨 DUANAFIS EDITOR</h1>
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                    📡 Local Mode
                </span>
            </div>
            <div class="flex gap-3">
                <button id="saveBtn" class="px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition flex items-center gap-2">
                    💾 Simpan Desain
                </button>
                <button id="exitBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition flex items-center gap-2">
                    ✕ Keluar
                </button>
            </div>
        </div>
    </header>

    <!-- Main Layout: Left Panel | Canvas | Right Panel -->
    <div class="flex h-screen gap-0 overflow-hidden">

        <!-- LEFT PANEL - Control & Settings -->
        <aside class="w-80 bg-white border-r border-gray-200 overflow-y-auto">
            <div class="p-6 space-y-6">

                <!-- 1. Ukuran Kertas -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        📄 Ukuran Kertas
                    </h3>
                    <select id="paperSize" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="A4">A4 (210 x 297mm)</option>
                        <option value="F4" selected>F4 Standar (216 x 330mm)</option>
                        <option value="A5">A5 (148 x 210mm)</option>
                        <option value="Letter">Letter (8.5 x 11in)</option>
                        <option value="Custom">Custom Size</option>
                    </select>
                    <label class="flex items-center gap-2 mt-3 cursor-pointer">
                        <input type="checkbox" id="showGrid" class="w-4 h-4">
                        <span class="text-sm text-gray-700">Tampilkan Garis Kisi</span>
                    </label>
                </section>

                <!-- 2. Info Produk -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        ℹ️ Info Produk
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Undangan</label>
                            <input type="text" id="productName" placeholder="Contoh: Undangan Pernikahan" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" id="productPrice" placeholder="50000" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                            <select id="productCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option>Umum</option>
                                <option>Pernikahan</option>
                                <option>Ulang Tahun</option>
                                <option>Acara Bisnis</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- 3. Upload File -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        📤 Upload Gambar
                    </h3>
                    <div class="space-y-2">
                        <button id="uploadImageBtn" class="w-full px-4 py-2 border-2 border-dashed border-green-400 text-green-700 rounded-lg font-semibold hover:bg-green-50 transition">
                            🖼️ Pilih Gambar
                        </button>
                        <button id="uploadPdfBtn" class="w-full px-4 py-2 border-2 border-dashed border-blue-400 text-blue-700 rounded-lg font-semibold hover:bg-blue-50 transition">
                            📑 Pilih PDF
                        </button>
                        <input type="file" id="imageInput" accept="image/*" style="display:none;">
                        <input type="file" id="pdfInput" accept=".pdf" style="display:none;">
                    </div>
                </section>

                <!-- 4. Tambah Objek -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        ✏️ Tambah Objek
                    </h3>
                    <div class="space-y-2">
                        <button id="addTextBtn" class="w-full px-4 py-2 bg-indigo-500 text-white rounded-lg font-semibold hover:bg-indigo-600 transition flex items-center justify-center gap-2">
                            📝 Teks Biasa
                        </button>
                        <button id="addWordArtBtn" class="w-full px-4 py-2 bg-purple-500 text-white rounded-lg font-semibold hover:bg-purple-600 transition flex items-center justify-center gap-2">
                            🎨 WordArt
                        </button>
                    </div>
                </section>

                <!-- 5. Posisi/Layering -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        📚 Posisi Objek
                    </h3>
                    <div class="space-y-2">
                        <button id="layerDownBtn" class="w-full px-4 py-2 bg-amber-500 text-white rounded-lg font-semibold hover:bg-amber-600 transition">
                            ⬇️ Ke Bawah
                        </button>
                        <button id="layerUpBtn" class="w-full px-4 py-2 bg-amber-500 text-white rounded-lg font-semibold hover:bg-amber-600 transition">
                            ⬆️ Ke Atas
                        </button>
                    </div>
                </section>

                <!-- 6. Variabel Otomatis -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        🔄 Variabel Otomatis
                    </h3>
                    <div class="space-y-2 grid grid-cols-2 gap-2">
                        <button class="px-3 py-2 bg-cyan-100 text-cyan-800 rounded font-semibold text-xs hover:bg-cyan-200 transition" onclick="insertVariable('{{NAMA}}')">
                            {NAMA}
                        </button>
                        <button class="px-3 py-2 bg-cyan-100 text-cyan-800 rounded font-semibold text-xs hover:bg-cyan-200 transition" onclick="insertVariable('{{HARI}}')">
                            {HARI}
                        </button>
                        <button class="px-3 py-2 bg-cyan-100 text-cyan-800 rounded font-semibold text-xs hover:bg-cyan-200 transition" onclick="insertVariable('{{TANGGAL}}')">
                            {TANGGAL}
                        </button>
                        <button class="px-3 py-2 bg-cyan-100 text-cyan-800 rounded font-semibold text-xs hover:bg-cyan-200 transition" onclick="insertVariable('{{TEMPAT}}')">
                            {TEMPAT}
                        </button>
                    </div>
                </section>

                <!-- 7. Aksi Objek -->
                <section class="pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        ⚙️ Aksi Objek
                    </h3>
                    <div class="space-y-2">
                        <button id="saveGalleryBtn" class="w-full px-4 py-2 bg-emerald-500 text-white rounded-lg font-semibold hover:bg-emerald-600 transition">
                            💾 Simpan ke Galeri
                        </button>
                        <button id="deleteObjectBtn" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                            🗑️ Hapus Objek
                        </button>
                    </div>
                </section>

            </div>
        </aside>

        <!-- CENTER - Canvas Workspace -->
        <main class="flex-1 bg-gray-200 flex items-center justify-center p-4 overflow-auto">
            <div id="canvas" class="bg-white shadow-2xl relative" style="aspect-ratio: 210/297; width: 600px; max-width: 100%; position: relative;">
                <div id="gridOverlay" class="absolute inset-0 pointer-events-none" style="display:none;"></div>
                <div id="workspace" class="w-full h-full relative overflow-hidden">
                    <!-- Dinamis content akan ditambahkan di sini -->
                </div>
            </div>
        </main>

        <!-- RIGHT PANEL - Gallery & Settings -->
        <aside class="w-80 bg-white border-l border-gray-200 overflow-y-auto">
            <div class="p-6 space-y-6">

                <!-- Galeri -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        🎁 Galeri Elemen
                    </h3>
                    <div id="gallery" class="grid grid-cols-2 gap-3">
                        <!-- Elemen galeri akan ditampilkan di sini -->
                        <div class="p-3 bg-gray-100 rounded-lg text-center text-xs text-gray-600 col-span-2">
                            Belum ada elemen di galeri
                        </div>
                    </div>
                </section>

                <!-- Preset -->
                <section class="border-b pb-4">
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        ✨ Preset Template
                    </h3>
                    <select id="presetSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option>-- Pilih Template --</option>
                        <option value="premium">Premium Elegant</option>
                        <option value="modern">Modern Minimalist</option>
                        <option value="classic">Classic Traditional</option>
                        <option value="colorful">Colorful Fun</option>
                    </select>
                </section>

                <!-- Zoom Control -->
                <section>
                    <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                        🔍 Zoom
                    </h3>
                    <div class="flex items-center justify-center gap-2">
                        <button id="zoomOutBtn" class="px-3 py-2 border border-gray-300 rounded hover:bg-gray-100">
                            −
                        </button>
                        <span id="zoomLevel" class="min-w-20 text-center font-semibold">100%</span>
                        <button id="zoomInBtn" class="px-3 py-2 border border-gray-300 rounded hover:bg-gray-100">
                            +
                        </button>
                        <button id="zoomResetBtn" class="px-4 py-2 bg-gray-200 rounded font-semibold hover:bg-gray-300">
                            Reset
                        </button>
                    </div>
                </section>

            </div>
        </aside>

    </div>

    <!-- Modal untuk Edit Teks -->
    <div id="textModal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Teks</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <textarea id="textInput" placeholder="Masukkan teks..." class="w-full px-3 py-2 border border-gray-300 rounded-lg" rows="5"></textarea>
                <div class="mt-4 space-y-2">
                    <label class="block text-sm font-semibold">Ukuran Font (px)</label>
                    <input type="number" id="fontSize" value="16" class="w-full px-3 py-2 border border-gray-300 rounded-lg" min="8" max="120">
                    <label class="block text-sm font-semibold">Warna</label>
                    <input type="color" id="textColor" value="#000000" class="w-full px-3 py-2 border border-gray-300 rounded-lg h-10">
                </div>
            </div>
            <div class="modal-footer">
                <button id="cancelTextBtn" class="px-4 py-2 border border-gray-300 rounded">Batal</button>
                <button id="saveTextBtn" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
            </div>
        </div>
    </div>

    <!-- Hidden Inputs -->
    <input type="hidden" id="selectedObjectId">

    <script src="js/editor.js"></script>
</body>
</html>
