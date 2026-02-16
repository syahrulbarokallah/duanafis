// Product Card Interactivity & Modal Management
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');

    // Add click event to each product card (for active state)
    productCards.forEach((card, index) => {
        card.addEventListener('click', function(e) {
            // Jangan trigger active state jika click button
            if (e.target.tagName === 'BUTTON') return;
            
            // Remove active class from all cards
            productCards.forEach(c => c.classList.remove('active'));
            // Add active class to clicked card
            this.classList.add('active');
        });

        // Remove active class when focus moves away
        card.addEventListener('blur', function() {
            this.classList.remove('active');
        });
    });

    // Close modal when clicking outside
    const modal = document.getElementById('productModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeProductModal();
            }
        });
    }

    // Close modal on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeProductModal();
        }
    });
});

/**
 * Open Product Modal - Tampilkan detail produk di modal
 * @param {Object} product - Data produk dari database
 */
function openProductModal(product) {
    console.log('Opening modal for product:', product); // Debug
    
    if (!product || !product.id) {
        console.error('Invalid product data:', product);
        alert('Data produk tidak valid');
        return;
    }
    
    const modal = document.getElementById('productModal');
    if (!modal) {
        console.error('Modal element not found');
        return;
    }
    
    try {
        // Mapping gambar berdasarkan tipe
        const imageMap = {
            'file-undangan': 'undangan-fc.png',
            'undangan-digital': 'undangan_digital.png',
            'desain-banner': 'desain_baner.png',
            'web-hosting': 'web_hosting.png'
        };
        
        // Mapping tipe ke label lengkap
        const typeLabels = {
            'file-undangan': 'File Undangan Fotocopy',
            'undangan-digital': 'Undangan Digital',
            'desain-banner': 'Desain Banner',
            'web-hosting': 'File Desain Web & Hostingan'
        };
        
        // Isi modal header
        const titleEl = document.getElementById('modalTitle');
        if (titleEl) {
            titleEl.textContent = product.nama || 'Produk Tanpa Nama';
        }
        
        // Isi gambar modal
        const imageEl = document.getElementById('modalImage');
        if (imageEl) {
            const img = imageMap[product.type] || 'undangan-fc.png';
            imageEl.src = 'assets/images/' + img;
            imageEl.alt = product.nama || 'Produk';
        }
        
        // Isi harga
        const priceEl = document.getElementById('modalPrice');
        if (priceEl) {
            priceEl.textContent = product.harga || 'Hubungi Admin';
        }
        
        // Isi stok
        const stokEl = document.getElementById('modalStok');
        if (stokEl) {
            stokEl.textContent = (product.stok || 0) + ' unit';
        }
        
        // Isi deskripsi
        const descEl = document.getElementById('modalDesc');
        if (descEl) {
            descEl.textContent = product.deskripsi || 'Produk unggulan kami tanpa deskripsi';
        }
        
        // Isi tipe produk
        const typeEl = document.getElementById('modalType');
        if (typeEl) {
            typeEl.textContent = typeLabels[product.type] || product.type || 'Tipe Lainnya';
        }
        
        // Atur WhatsApp button dengan pesan personal
        const orderBtn = document.getElementById('orderBtn');
        if (orderBtn) {
            const message = `Saya tertarik dengan produk:\n\n*${product.nama}*\nHarga: ${product.harga}\nStok: ${product.stok} unit\n\nBerapa detail selengkapnya?`;
            const whatsappUrl = 'https://wa.me/?text=' + encodeURIComponent(message);
            orderBtn.href = whatsappUrl;
            orderBtn.onclick = function(e) {
                // Optional: track order attempt
                console.log('User ordering:', product.nama);
            };
        }
        
        // Tampilkan modal
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        console.log('Modal opened successfully for:', product.nama);
    } catch (error) {
        console.error('Error opening modal:', error);
        alert('Terjadi kesalahan saat membuka detail produk');
    }
}

/**
 * Close Product Modal
 */
function closeProductModal() {
    const modal = document.getElementById('productModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

