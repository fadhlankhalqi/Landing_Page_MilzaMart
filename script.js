document.addEventListener('DOMContentLoaded', () => {
    // --- STATE & GLOBAL VARIABLES ---
    let promosData = [];
    const STORE_CONFIG = {
        name: 'Milza Mart',
        whatsappNumber: '6281371170087',
        whatsappDisplay: '0813-7117-0087',
        email: 'cs@milzamart.com',
        address: 'Jl. Bupati No.9/11, Tarai Bangun, Kec. Tambang, Kabupaten Kampar, Riau 28293',
        hours: 'Setiap Hari: 07.00 - 22.00 WIB',
        deliveryHours: '08.00 - 20.00 WIB',
        defaultMessage: 'Halo Admin Milza Mart, saya ingin tanya-tanya mengenai belanjaan.'
    };
    const fallbackPromos = [
        {
            id: 'fallback-1',
            name: 'Paket Sembako Hemat',
            category: 'sembako',
            normal_price: 98000,
            promo_price: 87500,
            discount: 'Paket Hemat',
            badge: 'Paket Hemat',
            image: 'assets/hero_groceries.png',
            description: 'Paket kebutuhan dapur harian pilihan untuk keluarga.'
        },
        {
            id: 'fallback-2',
            name: 'Snack & Minuman Keluarga',
            category: 'makanan',
            normal_price: 55000,
            promo_price: 48900,
            discount: 'Best Seller',
            badge: 'Best Seller',
            image: 'assets/hero_groceries.png',
            description: 'Pilihan camilan dan minuman praktis untuk stok rumah.'
        },
        {
            id: 'fallback-3',
            name: 'Kebutuhan Rumah Praktis',
            category: 'kebutuhan-rumah',
            normal_price: 62000,
            promo_price: 53500,
            discount: 'Stok Terbatas',
            badge: 'Stok Terbatas',
            image: 'assets/hero_groceries.png',
            description: 'Produk kebersihan rumah yang paling sering dibutuhkan.'
        }
    ];
    
    // --- DOM ELEMENTS ---
    const promoGrid = document.getElementById('promoGrid');
    const searchInput = document.getElementById('searchInput');
    const filterTabs = document.getElementById('filterTabs');
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const mainHeader = document.querySelector('.main-header');
    
    // Chatbot Elements
    const chatbotTrigger = document.getElementById('chatbotTrigger');
    const chatWindow = document.getElementById('chatWindow');
    const chatClose = document.getElementById('chatClose');
    const chatBody = document.getElementById('chatBody');
    const chatInput = document.getElementById('chatInput');
    const chatSend = document.getElementById('chatSend');
    const chatQuickReplies = document.getElementById('chatQuickReplies');

    // --- STORE CONFIG BINDINGS ---
    function buildWhatsappLink(message = STORE_CONFIG.defaultMessage) {
        return `https://wa.me/${STORE_CONFIG.whatsappNumber}?text=${encodeURIComponent(message)}`;
    }

    function hydrateStoreContent() {
        document.querySelectorAll('.js-whatsapp-link').forEach(link => {
            link.href = buildWhatsappLink();
            link.addEventListener('click', () => {
                trackInteraction('whatsapp_contact_click', { source: link.textContent.trim() || link.ariaLabel });
            });
        });
        document.querySelectorAll('[data-store-address]').forEach(el => {
            el.textContent = STORE_CONFIG.address;
        });
        document.querySelectorAll('[data-store-hours]').forEach(el => {
            el.textContent = STORE_CONFIG.hours;
        });
        document.querySelectorAll('[data-store-whatsapp]').forEach(el => {
            el.textContent = `WhatsApp: ${STORE_CONFIG.whatsappDisplay}`;
        });
        document.querySelectorAll('[data-store-email]').forEach(el => {
            el.textContent = `Email: ${STORE_CONFIG.email}`;
        });
    }

    function trackInteraction(eventName, payload = {}) {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: eventName,
            ...payload,
            timestamp: new Date().toISOString()
        });
    }

    // --- MOBILE MENU TOGGLE ---
    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');
        });
    }

    // Close mobile menu when clicking a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('open');
        });
    });

    // --- SCROLL EFFECT & ACTIVE NAVIGATION ---
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            mainHeader.classList.add('scrolled');
        } else {
            mainHeader.classList.remove('scrolled');
        }
        
        // Active Link Highlight on Scroll
        const sections = document.querySelectorAll('section');
        const scrollPosition = window.scrollY + 120; // offset

        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            
            if (scrollPosition >= top && scrollPosition < top + height) {
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    });

    // --- SCROLL REVEAL ANIMATION ---
    const revealElements = document.querySelectorAll('.scroll-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target); // trigger once
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    });

    revealElements.forEach(element => {
        revealObserver.observe(element);
    });

    // --- FETCH PROMO DATA ---
    async function loadPromos() {
        try {
            const response = await fetch('promos.json');
            if (!response.ok) throw new Error('Gagal memuat data promo');
            const rawPromos = await response.json();
            if (!Array.isArray(rawPromos)) throw new Error('Format data promo tidak valid');
            promosData = rawPromos
                .filter(product => product.aktif !== false && product.active !== false)
                .map(normalizeProduct);
            renderPromos(promosData);
        } catch (error) {
            console.error('Error fetching promos:', error);
            promosData = fallbackPromos.map(normalizeProduct);
            renderPromos(promosData, true);
        }
    }

    function normalizeProduct(product) {
        return {
            id: product.id || product.nama || product.name,
            name: product.name || product.nama || 'Produk Promo',
            category: product.category || product.kategori || 'sembako',
            normal_price: Number(product.normal_price || product.hargaLama || product.harga || 0),
            promo_price: Number(product.promo_price || product.harga || product.normal_price || 0),
            discount: product.discount || product.badge || 'Promo',
            badge: product.badge || product.discount || 'Promo',
            image: product.image || product.gambar || 'assets/hero_groceries.png',
            description: product.description || product.deskripsi || 'Promo kebutuhan harian pilihan Milza Mart.'
        };
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    // --- RENDER PROMO CARD ---
    function renderPromos(products, isFallback = false) {
        if (products.length === 0) {
            promoGrid.innerHTML = '<div class="catalog-state">Tidak ada produk promo yang cocok dengan pencarian Anda.</div>';
            return;
        }

        promoGrid.innerHTML = isFallback
            ? '<div class="catalog-state catalog-state-warning">Data promo utama belum bisa dimuat. Sementara ini kami tampilkan rekomendasi paket populer.</div>'
            : '';
        products.forEach(product => {
            const card = document.createElement('article');
            card.className = 'promo-card';
            
            // Format IDR Currency
            const formattedNormalPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.normal_price);
            const formattedPromoPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(product.promo_price);
            
            // Format WA Order Link
            const waText = `Halo Milza Mart, saya ingin memesan promo *${product.name}* (${formattedPromoPrice}). Apakah stoknya masih tersedia?`;
            const waLink = buildWhatsappLink(waText);
            const safeCategory = escapeHTML(product.category.replace('-', ' '));
            const safeName = escapeHTML(product.name);
            const safeDescription = escapeHTML(product.description);
            const safeImage = escapeHTML(product.image);
            const safeBadge = escapeHTML(product.badge || `Hemat ${product.discount}`);

            // Render card with real image URL
            card.innerHTML = `
                <span class="promo-tag">${safeBadge}</span>
                <div class="promo-image-wrapper">
                    <img src="${safeImage}" alt="${safeName}" class="product-img" loading="lazy" onerror="this.onerror=null;this.src='assets/hero_groceries.png';">
                </div>
                <div class="promo-details">
                    <span class="product-category">${safeCategory}</span>
                    <h3 class="product-name">${safeName}</h3>
                    <p class="product-desc">${safeDescription}</p>
                    <div class="price-wrapper">
                        <span class="normal-price">${formattedNormalPrice}</span>
                        <span class="promo-price">${formattedPromoPrice}</span>
                    </div>
                    <a href="${waLink}" target="_blank" class="btn-order" rel="noopener" data-product-name="${safeName}">
                        <svg class="btn-order-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        Pesan via WA
                    </a>
                </div>
            `;
            promoGrid.appendChild(card);
        });

        promoGrid.querySelectorAll('.btn-order').forEach(button => {
            button.addEventListener('click', () => {
                trackInteraction('whatsapp_product_click', {
                    product: button.dataset.productName
                });
            });
        });
    }

    // --- SEARCH & FILTER LOGIC ---
    function filterProducts() {
        const query = searchInput.value.toLowerCase();
        const activeTab = filterTabs.querySelector('.filter-btn.active').dataset.filter;

        const filtered = promosData.filter(product => {
            const matchesSearch = product.name.toLowerCase().includes(query) || product.description.toLowerCase().includes(query);
            const matchesCategory = activeTab === 'all' || product.category === activeTab;
            return matchesSearch && matchesCategory;
        });

        renderPromos(filtered);
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            trackInteraction('product_search', { query: searchInput.value.trim() });
            filterProducts();
        });
    }

    if (filterTabs) {
        filterTabs.addEventListener('click', (e) => {
            if (e.target.classList.contains('filter-btn')) {
                filterTabs.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
                e.target.classList.add('active');
                trackInteraction('category_filter_click', { category: e.target.dataset.filter });
                filterProducts();
            }
        });
    }

    // --- CHATBOT LOGIC ---
    // Toggle Chat Window
    if (chatbotTrigger) {
        chatbotTrigger.addEventListener('click', () => {
            chatWindow.classList.toggle('open');
            trackInteraction('chatbot_toggle', { open: chatWindow.classList.contains('open') });
            chatInput.focus();
        });
    }

    if (chatClose) {
        chatClose.addEventListener('click', () => {
            chatWindow.classList.remove('open');
        });
    }

    // Send Message on click/enter
    if (chatSend) {
        chatSend.addEventListener('click', handleUserSendMessage);
    }

    if (chatInput) {
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                handleUserSendMessage();
            }
        });
    }

    // Quick Replies
    if (chatQuickReplies) {
        chatQuickReplies.addEventListener('click', (e) => {
            if (e.target.classList.contains('quick-reply-btn')) {
                const replyType = e.target.dataset.reply;
                const replyText = e.target.textContent;
                trackInteraction('chatbot_quick_reply', { reply: replyType });
                
                // Add user message bubble
                appendMessage(replyText, 'user-msg');
                
                // Bot response delay
                setTimeout(() => {
                    handleBotResponse(replyType);
                }, 600);
            }
        });
    }

    function handleUserSendMessage() {
        const text = chatInput.value.trim();
        if (!text) return;

        appendMessage(text, 'user-msg');
        chatInput.value = '';

        // Bot response delay
        setTimeout(() => {
            const matchedKey = analyzeInput(text);
            handleBotResponse(matchedKey, text);
        }, 600);
    }

    function appendMessage(text, className, isHTML = false) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-message ${className}`;
        
        const date = new Date();
        const timeStr = `${date.getHours().toString().padStart(2, '0')}:${date.getMinutes().toString().padStart(2, '0')}`;
        
        const p = document.createElement('p');
        if (isHTML) {
            p.innerHTML = text;
        } else {
            p.textContent = text;
        }
        
        const timeSpan = document.createElement('span');
        timeSpan.className = 'message-time';
        timeSpan.textContent = timeStr;
        
        msgDiv.appendChild(p);
        msgDiv.appendChild(timeSpan);
        
        chatBody.appendChild(msgDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function analyzeInput(text) {
        const lower = text.toLowerCase();
        if (lower.includes('promo') || lower.includes('diskon') || lower.includes('harga') || lower.includes('katalog')) {
            return 'promo';
        }
        if (lower.includes('jam') || lower.includes('buka') || lower.includes('tutup') || lower.includes('operasional')) {
            return 'jam';
        }
        if (lower.includes('delivery') || lower.includes('antar') || lower.includes('kirim') || lower.includes('pesan')) {
            return 'delivery';
        }
        if (lower.includes('admin') || lower.includes('wa') || lower.includes('hubungi') || lower.includes('whatsapp') || lower.includes('kontak') || lower.includes('nomor')) {
            return 'admin';
        }
        if (lower.includes('lokasi') || lower.includes('alamat') || lower.includes('peta') || lower.includes('maps') || lower.includes('dimana')) {
            return 'lokasi';
        }
        return 'default';
    }

    function handleBotResponse(key, originalText = '') {
        let responseText = '';
        
        switch (key) {
            case 'promo':
                const promoCount = promosData.length;
                responseText = `Saat ini kami sedang mengadakan promo hemat spesial! Terdapat <strong>${promoCount} produk promo unggulan</strong> hari ini. Anda bisa langsung memesannya lewat website ini dengan menekan tombol <strong>"Pesan via WA"</strong> di bawah masing-masing produk.`;
                break;
            case 'jam':
                responseText = `Gerai fisik ${STORE_CONFIG.name} buka <strong>${STORE_CONFIG.hours}</strong>. Anda dapat melakukan pemesanan WhatsApp untuk layanan Pesan & Ambil (Pickup) selama jam operasional tersebut.`;
                break;
            case 'delivery':
                responseText = `Saat ini ${STORE_CONFIG.name} belum melayani pengiriman/antar barang ke rumah (delivery). Namun, Anda bisa menggunakan layanan <strong>Pesan & Ambil (Pickup)</strong>: pesan dulu kebutuhan Anda via WhatsApp, kami akan siapkan belanjaan Anda, dan Anda tinggal mengambil serta membayar di kasir toko kami.`;
                break;
            case 'lokasi':
                responseText = `${STORE_CONFIG.name} berlokasi di <strong>${STORE_CONFIG.address}</strong>. Peta lokasi Google Maps interaktif dapat Anda lihat di bagian bawah landing page ini untuk rute terbaik.`;
                break;
            case 'admin':
                const waLink = buildWhatsappLink();
                responseText = `Anda bisa langsung terhubung dengan admin kami via WhatsApp melalui nomor <strong>${STORE_CONFIG.whatsappDisplay}</strong> atau klik tautan langsung ini: <a href="${waLink}" target="_blank" rel="noopener" style="color: var(--color-primary-dark); font-weight: 700; text-decoration: underline;">Chat WhatsApp Sekarang</a>.`;
                break;
            default:
                responseText = `Maaf, saya belum memahami pertanyaan tersebut secara otomatis. Anda bisa mencoba klik tombol opsi cepat di bawah atau langsung menghubungi Customer Service kami via WhatsApp untuk jawaban langsung.`;
        }

        appendMessage(responseText, 'bot-msg', true);
    }

    function registerServiceWorker() {
        if (!('serviceWorker' in navigator)) return;

        navigator.serviceWorker.register('service-worker.js').catch(error => {
            console.info('Service worker belum aktif:', error);
        });
    }

    // --- DYNAMIC TESTIMONIALS ---
    async function loadTestimonials() {
        try {
            const response = await fetch('testimonials.json');
            if (!response.ok) throw new Error('Gagal memuat data testimoni');
            const data = await response.json();
            if (Array.isArray(data)) {
                const approvedTestimonials = data.filter(t => t.status === 'approved');
                renderTestimonials(approvedTestimonials);
            }
        } catch (error) {
            console.error('Error fetching testimonials:', error);
            const fallback = [
                { name: 'Ibu Indah', role: 'Ibu Rumah Tangga', rating: 5, text: 'Belanja di Milza Mart sangat menghemat waktu. Biasanya saya pesan lewat WhatsApp saat di kantor, sore pulang kerja barang belanjaan tinggal saya ambil. Barangnya lengkap dan segar-segar!' },
                { name: 'Bpk. Budi', role: 'Wirausaha', rating: 5, text: 'Harga promo di sini benar-benar murah meriah dibanding minimarket sebelah. Pelayanan kasirnya ramah, dan belanjaan disiapkan cepat sekali. Recommended banget buat belanja bulanan!' },
                { name: 'Riska Amelia', role: 'Mahasiswi', rating: 5, text: 'Sangat suka dengan fitur chatbot di landing page-nya, memudahkan saya tanya-tanya ketersediaan stok promo mingguan dengan cepat sebelum mampir ke toko fisiknya langsung.' }
            ];
            renderTestimonials(fallback);
        }
    }

    function renderTestimonials(list) {
        const grid = document.getElementById('testimonialsGrid');
        if (!grid) return;
        grid.innerHTML = '';
        list.forEach((item, index) => {
            const card = document.createElement('div');
            card.className = 'testimonial-card scroll-reveal';
            card.style.animationDelay = `${index * 0.15}s`;
            
            const stars = '⭐'.repeat(item.rating || 5);
            const initial = escapeHTML(item.name.charAt(0).toUpperCase());
            
            card.innerHTML = `
                <div class="stars">${stars}</div>
                <p class="testimonial-text">"${escapeHTML(item.text)}"</p>
                <div class="testimonial-user">
                    <div class="user-avatar">${initial}</div>
                    <div class="user-info">
                        <h4>${escapeHTML(item.name)}</h4>
                        <p>${escapeHTML(item.role || 'Pelanggan')}</p>
                    </div>
                </div>
            `;
            grid.appendChild(card);
            
            if (typeof revealObserver !== 'undefined' && revealObserver) {
                revealObserver.observe(card);
            }
        });
    }

    // --- TESTIMONIAL MODAL EVENT LISTENERS ---
    const reviewModal = document.getElementById('reviewModal');
    const btnTulisUlasan = document.getElementById('btnTulisUlasan');
    const closeReviewModal = document.getElementById('closeReviewModal');
    const reviewCsrfToken = document.getElementById('reviewCsrfToken');

    if (btnTulisUlasan && reviewModal) {
        btnTulisUlasan.addEventListener('click', async () => {
            try {
                const response = await fetch('get_token.php');
                const data = await response.json();
                if (reviewCsrfToken && data.csrf_token) {
                    reviewCsrfToken.value = data.csrf_token;
                }
            } catch (err) {
                console.error('Error fetching CSRF token:', err);
            }
            reviewModal.classList.add('show');
        });
    }

    if (closeReviewModal && reviewModal) {
        closeReviewModal.addEventListener('click', () => {
            reviewModal.classList.remove('show');
        });
    }

    window.addEventListener('click', (event) => {
        if (event.target === reviewModal) {
            reviewModal.classList.remove('show');
        }
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('testimonial')) {
        const status = urlParams.get('testimonial');
        if (status === 'success') {
            alert('Terima kasih! Ulasan Anda berhasil terkirim dan akan ditampilkan setelah disetujui oleh admin.');
            window.history.replaceState({}, document.title, window.location.pathname);
        } else if (status === 'error') {
            alert('Gagal mengirim ulasan. Harap isi form dengan benar.');
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }

    hydrateStoreContent();
    // registerServiceWorker(); // Dinonaktifkan selama pengembangan agar file tidak di-cache browser secara agresif

    // Inisialisasi awal saat dimuat
    loadPromos();
    loadTestimonials();
});
