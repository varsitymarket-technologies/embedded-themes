

<body class="bg-void text-bone font-body antialiased min-h-screen">

    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:bg-veil focus:text-void focus:px-4 focus:py-2 focus:rounded-full font-mono text-xs">Skip
        to content</a>


    <!-- Navbar -->
    # $app()->card(navbar);

    <main id="main" class="pt-20"># $app()->page(e);</main>

    <footer class="border-t border-white/8 mt-32">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-16 grid grid-cols-2 md:grid-cols-5 gap-10">
            <div class="col-span-2">
                <div class="text-xl tracking-[0.28em] uppercase mb-4 skyf-font"
                    style="font-size: 3rem; display: block ruby;"><img style="max-width:3rem; margin-right: 10px;"
                        src="https://hastings-ego.github.io/skyf/assets/SKYF.png">SKYF</div>
                <p class="text-sm text-mist max-w-xs leading-relaxed">Premium vape products for wholesale and retail.
                    1,700+ SKUs, competitive pricing, fast shipping worldwide.</p>
                <form id="newsletter-form"
                    class="mt-6 flex items-center gap-0 max-w-xs border-b border-white/15 focus-within:border-veil transition-colors">
                    <input type="email" required placeholder="Your email"
                        class="flex-1 bg-transparent border-0 outline-none text-sm py-2 placeholder:text-mist/60">
                    <button type="submit"
                        class="font-mono text-xs uppercase tracking-widest text-veil-bright hover:text-bone transition-colors py-2 pl-3">Join
                        →</button>
                </form>
            </div>
            <div>
                <div class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Shop</div>
                <ul class="space-y-2.5 text-sm text-bone/80">
                    <li><a href="#/shop/" class="hover:text-veil-bright transition-colors">All Products</a></li>
                    <li><a href="#/shop/" class="hover:text-veil-bright transition-colors">Disposables</a></li>
                    <li><a href="#/shop/" class="hover:text-veil-bright transition-colors">Pod Systems</a></li>
                    <li><a href="#/shop/" class="hover:text-veil-bright transition-colors">Box Mods</a></li>
                    <li><a href="#/shop/" class="hover:text-veil-bright transition-colors">E-Liquids</a></li>
                    <li><a href="#/shop/accessories" class="hover:text-veil-bright transition-colors">Accessories</a>
                    </li>
                </ul>
            </div>
            <div>
                <div class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Company</div>
                <ul class="space-y-2.5 text-sm text-bone/80">
                    <li><a href="#/shop" class="hover:text-veil-bright transition-colors">About Us</a></li>
                    <li><a href="#/shop" class="hover:text-veil-bright transition-colors">Wholesale</a></li>
                    <li><a href="#/shop" class="hover:text-veil-bright transition-colors">Store Locator</a></li>
                    <li><a href="#/shop" class="hover:text-veil-bright transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <div class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Legal</div>
                <ul class="space-y-2.5 text-sm text-bone/80">
                    <li><a href="#/" class="hover:text-veil-bright transition-colors">Privacy Policy</a></li>
                    <li><a href="#/" class="hover:text-veil-bright transition-colors">Terms of Service</a></li>
                    <li><a href="#/" class="hover:text-veil-bright transition-colors">Shipping Policy</a></li>
                    <li><a href="#/" class="hover:text-veil-bright transition-colors">Age Verification</a></li>
                </ul>
            </div>
        </div>
        <div class="hairline max-w-7xl mx-auto"></div>
        <div
            class="max-w-7xl mx-auto px-5 md:px-8 py-6 flex flex-col md:flex-row gap-3 items-center justify-between font-mono text-[11px] text-mist/70 uppercase tracking-wider">
            <span>© 2026 Skyf. All rights reserved.| <span classs="skyf-font">21+ Only</span></span>
            <span>Nicotine products. Must be 21 or older to purchase.</span>
            
        </div>
        <div style="text-align:center;"
            class="max-w-7xl mx-auto px-5 md:px-8 py-6 flex flex-col font-mono text-[11px] text-mist/70 uppercase tracking-wider">
            <span>Powered By Varsity Market</span>
            <br><br>
        </div>
    </footer>

    <div id="cart-scrim" class="scrim hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-40 opacity-0"></div>
    <aside id="cart-drawer"
        class="drawer fixed top-0 right-0 h-full w-full sm:w-[420px] bg-ink/95 backdrop-blur-2xl border-l border-white/10 z-50 translate-x-full flex flex-col">
        <div class="flex items-center justify-between px-6 py-6 border-b border-white/8">
            <h2 class="font-display text-lg uppercase tracking-[0.18em]">Your Bag</h2>
            <a href="#/" id="cart-close" aria-label="Close cart"
                class="p-1.5 text-mist hover:text-bone transition-colors">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M18 6L6 18M6 6l12 12" />
                </svg>
            </a>
        </div>
        <div id="cart-items" class="flex-1 overflow-y-auto px-6 py-5 space-y-5"></div>
        <div id="cart-footer" class="border-t border-white/8 px-6 py-6 space-y-4"></div>
    </aside>

    <div id="toast" class="fixed bottom-6 right-6 z-[60] translate-y-24 opacity-0 transition-all duration-500 ease-out">
    </div>

    <script>
        /* ============================== DATA ============================== */
        const CATEGORIES = [
            { slug: 'nasty', label: 'Nasty' },
            { slug: 'airsports', label: 'Airspoos' },
            { slug: 'upends', label: 'Upends' },
            { slug: 'ske', label: 'SKE' },
        ];

        const PRODUCTS = [
            {
                id: 1, name: 'Upends Switch Q 15000 Puff Disposable 50mg', category: 'upends', price: 250, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Ash'], sku: 'VL-NB-001',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/IMG_3471.png?v=1781278222&width=1000&height=1000&crop=center',
                desc: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariature.'
            },
            {
                id: 2, name: 'Upends Switch Battery System', category: 'upends', price: 160, tag: 'New', sizes: [], colors: ['Ash'], sku: 'VL-NB-002',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/IMG_3597.jpg?v=1781540102&width=400&height=400&crop=center',
                desc: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariature.'
            },
            {
                id: 3, name: 'NASTY BAR X9Ki', category: 'nasty', price: 350, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Ash'], sku: 'VL-NB-003',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/28337163730987.png?v=1774685989&width=800&height=800&crop=center',
                desc: 'HITS 30% HARDER THAN REGULAR NICOTINE. NASTY BAR X is created specifically for those looking for the ultimate in nicotine satisfaction.The secret lies in our latest creation: the X-NIC Nicotine Salt e-liquid formula.X-NIC delivers an intense nicotine hit with fast effect and strong throat hit.The X9Ki has been tuned with the X-NIC formula to optimise flavour and nicotine performance, delivering consistent flavour and satisfaction until the very last drop.'
            },
            {
                id: 4, name: 'AirSpops Mono X Starter Kit 500mAh', category: 'airsports', price: 350, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Obsidian'], sku: 'VL-NB-004',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/2-scaled.png?v=1780989994&width=1000&height=800&crop=center',
                desc: 'HITS 30% HARDER THAN REGULAR NICOTINE. NASTY BAR X is created specifically for those looking for the ultimate in nicotine satisfaction.The secret lies in our latest creation: the X-NIC Nicotine Salt e-liquid formula.X-NIC delivers an intense nicotine hit with fast effect and strong throat hit.The X9Ki has been tuned with the X-NIC formula to optimise flavour and nicotine performance, delivering consistent flavour and satisfaction until the very last drop.'
            },
            {
                id: 5, name: 'AirSpops PRO II', category: 'airsports', price: 449, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['White'], sku: 'VL-NB-005',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/matte-white-airspops-airscream-pro-ii-device-starter-kit-front-view-3404942.webp?v=1780991455&width=800&height=800&crop=center',
                desc: 'AirsPops Pro is the perfect device for every palate, blending simple, aesthetic design with peak practical performance. <br>AirsPops Pro delivers a velvety-smooth experience from start to finish, by capturing every detail of the authentic flavours and bringing them forth. Experience the true taste and nuance of every flavour with AirsPops Pro.'
            },
            {
                id: 6, name: 'AirSpops One Use XV 15ML 5% Nic Salt', category: 'airsports', price: 350, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Ash'], sku: 'VL-NB-006',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/IMG_3575.webp?v=1781527217&width=800&height=800&crop=center',
                desc: 'HITS 30% HARDER THAN REGULAR NICOTINE. NASTY BAR X is created specifically for those looking for the ultimate in nicotine satisfaction.The secret lies in our latest creation: the X-NIC Nicotine Salt e-liquid formula.X-NIC delivers an intense nicotine hit with fast effect and strong throat hit.The X9Ki has been tuned with the X-NIC formula to optimise flavour and nicotine performance, delivering consistent flavour and satisfaction until the very last drop.'
            },

            {
                id: 7, name: 'SKE Crystal DUO 6000 Reusable Vape', category: 'ske', price: 350, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Ash'], sku: 'VL-NB-007',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/9353_-Energy-Ice-800x800.jpg?v=1775308184&width=800&height=800&crop=center',
                desc: 'HITS 30% HARDER THAN REGULAR NICOTINE. NASTY BAR X is created specifically for those looking for the ultimate in nicotine satisfaction.The secret lies in our latest creation: the X-NIC Nicotine Salt e-liquid formula.X-NIC delivers an intense nicotine hit with fast effect and strong throat hit.The X9Ki has been tuned with the X-NIC formula to optimise flavour and nicotine performance, delivering consistent flavour and satisfaction until the very last drop.'
            },
            {
                id: 8, name: 'AirSpops ORKA Starter Kit 900mAh', category: 'airsports', price: 350, tag: 'New', sizes: ['Cherry Ice', 'Cherry Cola', 'Cherry Peach Lemonade', 'Cranberry Grape', 'Peach Ice'], colors: ['Ash'], sku: 'VL-NB-007',
                img: 'https://cdn.shopify.com/s/files/1/0670/5525/5595/files/AIRSPOPS-ORKA-STARTER-KIT-PEARL-WHITE.png?v=1780992305&width=1000&height=1000&crop=center',
                desc: 'HITS 30% HARDER THAN REGULAR NICOTINE. NASTY BAR X is created specifically for those looking for the ultimate in nicotine satisfaction.The secret lies in our latest creation: the X-NIC Nicotine Salt e-liquid formula.X-NIC delivers an intense nicotine hit with fast effect and strong throat hit.The X9Ki has been tuned with the X-NIC formula to optimise flavour and nicotine performance, delivering consistent flavour and satisfaction until the very last drop.'
            },
        ];

        const LOOKBOOK = [
            { title: '01 — Deliver After Hours', sub: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariature.', img: 'https://hastings-ego.github.io/skyf/assets/hero.webp' },
        ];

        /* ============================== STATE ============================== */
        let cart = [];
        try { cart = JSON.parse(localStorage.getItem('veil_cart') || '[]'); } catch (e) { cart = []; }

        function saveCart() { localStorage.setItem('veil_cart', JSON.stringify(cart)); }
        function formatPrice(n) { return 'R ' + n.toLocaleString('en-ZA'); }
        function findProduct(id) { return PRODUCTS.find(p => String(p.id) === String(id)); }
        function escapeHtml(s) { return String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

        /* ============================== IMAGE FALLBACK ============================== */
        function handleImgError(img) {
            img.style.display = 'none';
            const fallback = img.nextElementSibling;
            if (fallback && fallback.classList.contains('img-fallback')) fallback.classList.remove('hidden');
        }
        function imgWithFallback(src, name, classes) {
            return `<img src="${src}" alt="${escapeHtml(name)}" onerror="handleImgError(this)" class="${classes}">
    <div class="img-fallback hidden absolute inset-0 flex items-center justify-center bg-gradient-to-br from-ink2 to-void text-center px-4">
      <span class="font-mono text-[10px] uppercase tracking-[0.3em] text-mist">${escapeHtml(name)}</span>
    </div>`;
        }

        /* ============================== CART LOGIC ============================== */
        function addToCart(productId, size, color, qty) {
            const existing = cart.find(c => c.id === productId && c.size === size && c.color === color);
            if (existing) { existing.qty += qty; }
            else { cart.push({ id: productId, size, color, qty }); }
            saveCart();
            updateCartCount();
            const p = findProduct(productId);
            showToast(`Added ${p.name} to bag`);
        }
        function removeFromCart(index) { cart.splice(index, 1); saveCart(); updateCartCount(); renderCartDrawer(); }
        function updateCartQty(index, qty) {
            if (qty < 1) { removeFromCart(index); return; }
            cart[index].qty = qty; saveCart(); updateCartCount(); renderCartDrawer();
        }
        function cartCount() { return cart.reduce((sum, c) => sum + c.qty, 0); }
        function cartSubtotal() { return cart.reduce((sum, c) => { const p = findProduct(c.id); return sum + (p ? p.price * c.qty : 0); }, 0); }
        function updateCartCount() {
            const el = document.getElementById('cart-count');
            const n = cartCount();
            el.textContent = n;
            el.classList.toggle('hidden', n === 0);
            el.classList.toggle('flex', n > 0);
        }

        function renderCartDrawer() {
            const itemsEl = document.getElementById('cart-items');
            const footerEl = document.getElementById('cart-footer');

            if (cart.length === 0) {
                itemsEl.innerHTML = `
      <div class="h-full flex flex-col items-center justify-center text-center py-20 gap-3">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" class="text-mist/50"><path d="M6 7h15l-1.5 9.5a2 2 0 0 1-2 1.7H8.7a2 2 0 0 1-2-1.7L5 4H2"/></svg>
        <p class="font-display text-lg">Your bag is empty</p>
        <p class="text-sm text-mist max-w-[220px]">Nothing in here yet. Go find something worth wearing after dark.</p>
        <a href="#/shop" class="mt-2 font-mono text-xs uppercase tracking-widest text-veil-bright hover:text-bone transition-colors">Shop now →</a>
      </div>`;
                footerEl.innerHTML = '';
                return;
            }

            itemsEl.innerHTML = cart.map((c, i) => {
                const p = findProduct(c.id);
                if (!p) return '';
                return `
    <div class="flex gap-4">
      <div class="relative w-20 h-24 rounded-lg overflow-hidden bg-ink2 shrink-0">
        ${imgWithFallback(p.img, p.name, 'w-full h-full object-cover')}
      </div>
      <div class="flex-1 min-w-0">
        <div class="flex justify-between gap-2">
          <p class="font-display text-sm leading-tight">${escapeHtml(p.name)}</p>
          <button onclick="removeFromCart(${i})" aria-label="Remove ${escapeHtml(p.name)}" class="text-mist hover:text-bone shrink-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6L6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <p class="font-mono text-[11px] text-mist mt-1">${escapeHtml(c.size)} · ${escapeHtml(c.color)}</p>
        <div class="flex items-center justify-between mt-3">
          <div class="flex items-center gap-3 border border-white/10 rounded-full px-2 py-1">
            <button onclick="updateCartQty(${i}, ${c.qty - 1})" aria-label="Decrease quantity" class="w-4 h-4 flex items-center justify-center text-mist hover:text-bone">−</button>
            <span class="font-mono text-xs w-4 text-center">${c.qty}</span>
            <button onclick="updateCartQty(${i}, ${c.qty + 1})" aria-label="Increase quantity" class="w-4 h-4 flex items-center justify-center text-mist hover:text-bone">+</button>
          </div>
          <span class="font-mono text-sm">${formatPrice(p.price * c.qty)}</span>
        </div>
      </div>
    </div>`;
            }).join('');

            footerEl.innerHTML = `
    <div class="flex justify-between font-mono text-sm">
      <span class="text-mist uppercase tracking-widest text-xs">Subtotal</span>
      <span>${formatPrice(cartSubtotal())}</span>
    </div>
    <p class="text-xs text-mist">Shipping and taxes calculated at checkout.</p>
    <a href="#/checkout" class="block text-center bg-veil hover:bg-veil-bright text-void font-mono text-xs uppercase tracking-widest py-4 rounded-full transition-colors">Checkout</a>`;
        }

        function openCart() {
            document.getElementById('cart-drawer').classList.remove('translate-x-full');
            document.getElementById('cart-scrim').classList.remove('hidden');
            requestAnimationFrame(() => document.getElementById('cart-scrim').classList.remove('opacity-0'));
            document.body.classList.add('overflow-hidden');
            renderCartDrawer();
        }
        function closeCart() {
            document.getElementById('cart-drawer').classList.add('translate-x-full');
            document.getElementById('cart-scrim').classList.add('opacity-0');
            document.body.classList.remove('overflow-hidden');
            setTimeout(() => document.getElementById('cart-scrim').classList.add('hidden'), 400);
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.innerHTML = `
    <div class="glass relative bg-ink/95 backdrop-blur-xl border border-white/10 rounded-2xl px-5 py-4 flex items-center gap-3 shadow-glow">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#5EEAD4" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
      <span class="text-sm">${escapeHtml(msg)}</span>
    </div>`;
            t.classList.remove('translate-y-24', 'opacity-0');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => t.classList.add('translate-y-24', 'opacity-0'), 2600);
        }

        /* ============================== UI TEMPLATES ============================== */
        function productCard(p, delayIndex) {
            const soldOut = p.soldOut;
            return `
  <div class="reveal group">
    <a href="#/product/${p.id}" class="block relative glow rounded-2xl overflow-hidden bg-ink2 aspect-[3/4] mb-4">
      ${imgWithFallback(p.img, p.name, `w-full h-full object-cover transition-transform duration-700 ${soldOut ? 'opacity-50' : 'group-hover:scale-105'}`)}
      ${p.tag ? `<span class="absolute top-3 left-3 font-mono text-[10px] uppercase tracking-widest px-2.5 py-1 rounded-full backdrop-blur-md ${p.tag === 'Sold Out' ? 'bg-black/50 text-mist border border-white/15' : 'bg-veil/90 text-void'}">${p.tag}</span>` : ''}
      ${!soldOut ? `<button onclick="event.preventDefault(); quickAdd(${p.id})" class="absolute bottom-0 inset-x-0 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-bone/95 text-void font-mono text-xs uppercase tracking-widest py-3 text-center">Quick add</button>` : ''}
    </a>
    <a href="#/product/${p.id}" class="block">
      <p class="font-mono text-[10px] uppercase tracking-widest text-mist mb-1">${CATEGORIES.find(c => c.slug === p.category)?.label || ''}</p>
      <div class="flex justify-between items-baseline gap-2">
        <p class="font-display text-[15px]">${escapeHtml(p.name)}</p>
        <p class="font-mono text-sm text-mist">${formatPrice(p.price)}</p>
      </div>
    </a>
  </div>`;
        }

        function quickAdd(id) {
            const p = findProduct(id);
            if (!p) return;
            addToCart(id, p.sizes[0], p.colors[0], 1);
        }

        function categoryTile(cat) {
            const img = PRODUCTS.find(p => p.category === cat.slug)?.img || '';
            return `
  <a href="#/shop/${cat.slug}" class="reveal group relative rounded-2xl overflow-hidden aspect-[4/5] glow">
    ${imgWithFallback(img, cat.label, 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105')}
    <div class="absolute inset-0 bg-gradient-to-t from-void/90 via-void/10 to-transparent"></div>
    <div class="absolute inset-0 backdrop-blur-0 group-hover:backdrop-blur-[1px] transition-all"></div>
    <div class="absolute bottom-0 left-0 p-5">
      <p class="font-display text-xl uppercase tracking-wide">${cat.label}</p>
      <p class="font-mono text-[11px] text-mist mt-1 flex items-center gap-1">Shop now <span class="group-hover:translate-x-1 transition-transform inline-block">→</span></p>
    </div>
  </a>`;
        }

        /* ============================== ROUTER ============================== */
        const routes = [
            { pattern: /^\/?$/, handler: renderHome },
            { pattern: /^\/shop\/?$/, handler: () => renderShop({}) },
            { pattern: /^\/shop\/([^\/]+)\/?$/, handler: (m) => renderShop({ category: m[1] }) },
            { pattern: /^\/search\/(.+)$/, handler: (m) => renderShop({ search: decodeURIComponent(m[1]) }) },
            { pattern: /^\/product\/([^\/]+)\/?$/, handler: (m) => renderProduct(m[1]) },
            { pattern: /^\/lookbook\/?$/, handler: renderLookbook },
            { pattern: /^\/cart\/?$/, handler: renderCartRoute },
            { pattern: /^\/checkout\/?$/, handler: renderCheckout }
        ];

        function router() {
            const hash = location.hash.replace(/^#/, '') || '/';
            const main = document.getElementById('main');

            if (hash === '/cart') { openCart(); }
            else { closeCart(); }

            let matched = false;
            for (const r of routes) {
                const m = hash.match(r.pattern);
                if (m) { main.innerHTML = r.handler(m) || ''; matched = true; break; }
            }
            if (!matched) { main.innerHTML = renderNotFound(); }

            main.classList.remove('view-enter');
            void main.offsetWidth;
            main.classList.add('view-enter');

            window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });
            updateActiveNav(hash);
            closeMobileNav();
            initReveal();
            initAccordions();
            initProductPageState();
        }

        function updateActiveNav(hash) {
            document.querySelectorAll('.nav-link').forEach(a => {
                const r = a.dataset.route;
                a.classList.toggle('text-bone', hash.startsWith('/' + r));
                a.classList.toggle('text-mist', !hash.startsWith('/' + r));
            });
        }

        /* ============================== PAGE: HOME ============================== */
        function renderHome() {
            const newArrivals = PRODUCTS.filter(p => p.tag === 'New').slice(0, 4);
            return `
  <section class="relative min-h-[92vh] flex items-end overflow-hidden px-5 md:px-8 pb-20 pt-10">
    <div class="absolute top-[-10%] right-[-10%] w-[480px] h-[480px] rounded-full bg-veil/25 orb"></div>
    <div class="absolute bottom-[-15%] left-[-10%] w-[420px] h-[420px] rounded-full bg-veil-dim/20 orb orb-slow"></div>
    <div class="absolute inset-0 -z-10 opacity-40">
      ${imgWithFallback('https://hastings-ego.github.io/skyf/assets/mytessia.gif', 'Veil hero', 'w-full h-full object-cover')}
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-void via-void/70 to-void/20 -z-10"></div>

    <div class="relative max-w-7xl mx-auto w-full stagger">
      <p class="font-mono text-xs uppercase tracking-[0.3em] text-veil-bright mb-5">Skyf | Premium Vape Store</p>
      <h1 class="font-700 text-balance text-[13vw] leading-[0.9] md:text-[6.2vw] md:leading-[0.92] uppercase max-w-4xl skyf-font" style="display: block ruby;"><img class="skyf-logo" style="max-width:6rem; margin-right:15px; " src="https://hastings-ego.github.io/skyf/assets/SKYF.png">SKYF</h1>
      <p class="text-mist max-w-md mt-6 text-[15px] leading-relaxed">Premium vapes for retail and wholesale. 1,700+ products from top brands, fast shipping worldwide.</p>
      <div class="flex flex-wrap gap-4 mt-9">
        <a href="#/shop" class="bg-bone text-void font-mono text-xs uppercase tracking-widest px-7 py-4 rounded-full hover:bg-veil-bright transition-colors">Shop</a>
        <a href="#/lookbook" class="border border-white/20 font-mono text-xs uppercase tracking-widest px-7 py-4 rounded-full hover:border-white/50 hover:bg-white/5 transition-colors">Wholesale </a>
      </div>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 md:px-8 py-24">
    <div class="flex items-end justify-between mb-10 reveal">
      <div>
        <p class="font-mono text-xs uppercase tracking-widest text-mist mb-2">Just landed</p>
        <h2 class="font-display text-3xl md:text-4xl">New arrivals</h2>
      </div>
      <a href="#/shop" class="hidden md:block font-mono text-xs uppercase tracking-widest text-veil-bright hover:text-bone transition-colors">View all →</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-7">
      ${newArrivals.map(p => productCard(p)).join('')}
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 md:px-8 py-12">
    <p class="font-mono text-xs uppercase tracking-widest text-mist mb-2 reveal">Browse</p>
    <h2 class="font-display text-3xl md:text-4xl mb-10 reveal">Shop by category</h2>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-5">
      ${CATEGORIES.map(c => categoryTile(c)).join('')}
    </div>
  </section>

  <section class="max-w-5xl mx-auto px-5 md:px-8 py-28 text-center">
    <p class="font-mono text-xs uppercase tracking-widest text-veil-bright mb-6 reveal">User Disclaimer</p>
    <p class="font-display text-2xl md:text-4xl leading-snug text-balance reveal">You must be 21 years of age or older to view and purchase products on Skyf. We sell nicotine and vaping products.</p>
  </section>

  <section class="px-5 md:px-8 pb-24">
    <a href="#/lookbook" class="reveal relative block max-w-7xl mx-auto rounded-3xl overflow-hidden aspect-[16/7] group">
      ${imgWithFallback('https://hastings-ego.github.io/skyf/assets/hero.webp', LOOKBOOK[0].title, 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105')}
      <div class="absolute inset-0 bg-gradient-to-r from-void/80 via-void/20 to-transparent"></div>
      <div class="absolute left-8 md:left-14 top-1/2 -translate-y-1/2 max-w-sm">
        <p class="font-mono text-xs uppercase tracking-widest text-veil-bright mb-3">Lookbook</p>
        <p class="font-display text-2xl md:text-4xl mb-4">${LOOKBOOK[0].title}</p>
        <p class="font-mono text-xs uppercase tracking-widest text-bone flex items-center gap-2">Explore the story <span class="group-hover:translate-x-1 transition-transform">→</span></p>
      </div>
    </a>
  </section>`;
        }

        /* ============================== PAGE: SHOP ============================== */
        function renderShop({ category, search }) {
            let list = PRODUCTS;
            let heading = 'All products';
            if (category) { list = list.filter(p => p.category === category); heading = CATEGORIES.find(c => c.slug === category)?.label || 'Shop'; }
            if (search) { const q = search.toLowerCase(); list = PRODUCTS.filter(p => p.name.toLowerCase().includes(q) || p.category.includes(q)); heading = `Results for “${search}”`; }

            const sortVal = window.__sortVal || 'newest';
            list = [...list];
            if (sortVal === 'price-asc') list.sort((a, b) => a.price - b.price);
            if (sortVal === 'price-desc') list.sort((a, b) => b.price - a.price);
            if (sortVal === 'newest') list.sort((a, b) => (b.tag === 'New') - (a.tag === 'New'));

            return `
  <section class="max-w-7xl mx-auto px-5 md:px-8 pt-14 pb-6">
    <p class="font-mono text-xs uppercase tracking-widest text-mist mb-2">${list.length} item${list.length === 1 ? '' : 's'}</p>
    <h1 class="font-display text-4xl md:text-5xl mb-8">${heading}</h1>

    <div class="flex flex-wrap items-center gap-2 mb-2">
      <a href="#/shop" class="px-4 py-2 rounded-full text-xs font-mono uppercase tracking-widest border transition-colors ${!category ? 'bg-bone text-void border-bone' : 'border-white/15 text-mist hover:border-white/40'}">All</a>
      ${CATEGORIES.map(c => `<a href="#/shop/${c.slug}" class="px-4 py-2 rounded-full text-xs font-mono uppercase tracking-widest border transition-colors ${category === c.slug ? 'bg-bone text-void border-bone' : 'border-white/15 text-mist hover:border-white/40'}">${c.label}</a>`).join('')}
      <select id="sort-select" class="ml-auto bg-ink2 border border-white/15 rounded-full px-4 py-2 text-xs font-mono uppercase tracking-widest text-mist outline-none cursor-pointer">
        <option value="newest" ${sortVal === 'newest' ? 'selected' : ''}>Newest</option>
        <option value="price-asc" ${sortVal === 'price-asc' ? 'selected' : ''}>Price: Low to High</option>
        <option value="price-desc" ${sortVal === 'price-desc' ? 'selected' : ''}>Price: High to Low</option>
      </select>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 md:px-8 pb-28">
    ${list.length ? `<div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-7">${list.map(p => productCard(p)).join('')}</div>` : `
      <div class="py-24 text-center">
        <p class="font-display text-2xl mb-2">Nothing in the dark matches that</p>
        <p class="text-mist text-sm">Try another search, or browse a category instead.</p>
      </div>`}
  </section>`;
        }

        /* ============================== PAGE: PRODUCT ============================== */
        let __pdpState = {};
        function renderProduct(id) {
            const p = findProduct(id);
            if (!p) return renderNotFound();
            __pdpState = { id: p.id, size: p.soldOut ? null : p.sizes[0], color: p.colors[0], qty: 1 };
            const related = PRODUCTS.filter(r => r.category === p.category && r.id !== p.id).slice(0, 4);

            return `
  <section class="max-w-7xl mx-auto px-5 md:px-8 pt-10 pb-6">
    <a href="#/shop/${p.category}" class="font-mono text-xs uppercase tracking-widest text-mist hover:text-bone transition-colors">← Back to ${CATEGORIES.find(c => c.slug === p.category)?.label}</a>
  </section>

  <section class="max-w-7xl mx-auto px-5 md:px-8 pb-24 grid md:grid-cols-2 gap-10 md:gap-16 items-start">
    <div class="relative rounded-3xl overflow-hidden aspect-[3/4] bg-ink2 glow">
      ${imgWithFallback(p.img, p.name, `w-full h-full object-cover ${p.soldOut ? 'opacity-50' : ''}`)}
      ${p.tag ? `<span class="absolute top-4 left-4 font-mono text-[10px] uppercase tracking-widest px-3 py-1.5 rounded-full backdrop-blur-md ${p.tag === 'Sold Out' ? 'bg-black/50 text-mist border border-white/15' : 'bg-veil/90 text-void'}">${p.tag}</span>` : ''}
    </div>

    <div class="md:sticky md:top-28">
      <p class="font-mono text-xs uppercase tracking-widest text-mist mb-2">${CATEGORIES.find(c => c.slug === p.category)?.label} · ${p.sku}</p>
      <h1 class="font-display text-3xl md:text-4xl mb-3">${escapeHtml(p.name)}</h1>
      <p class="font-mono text-xl text-veil-bright mb-6">${formatPrice(p.price)}</p>
      <p class="text-mist text-[15px] leading-relaxed mb-8 max-w-md">${escapeHtml(p.desc)}</p>

      <div class="mb-7">
        <p class="font-mono text-[11px] uppercase tracking-widest text-mist mb-3">Color — <span id="pdp-color-label" class="text-bone">${p.colors[0]}</span></p>
        <div class="flex gap-3" id="pdp-colors">
          ${p.colors.map((c, i) => `<button data-color="${escapeHtml(c)}" onclick="pdpSetColor('${escapeHtml(c)}')" class="swatch ${i === 0 ? 'active' : ''} w-9 h-9 rounded-full border border-white/20" style="background:${colorToHex(c)}" aria-label="${escapeHtml(c)}"></button>`).join('')}
        </div>
      </div>

      <div class="mb-8">
        <p class="font-mono text-[11px] uppercase tracking-widest text-mist mb-3">Size</p>
        <div class="flex flex-wrap gap-2" id="pdp-sizes">
          ${p.sizes.map((s, i) => `<button data-size="${s}" onclick="pdpSetSize('${s}')" class="size-btn ${i === 0 && !p.soldOut ? 'bg-bone text-void border-bone' : 'border-white/20 text-mist hover:border-white/50'} border rounded-full px-4 py-2 text-xs font-mono uppercase tracking-widest transition-colors">${s}</button>`).join('')}
        </div>
      </div>

      <div class="flex items-center gap-4 mb-8">
        <div class="flex items-center gap-4 border border-white/15 rounded-full px-4 py-3">
          <button onclick="pdpSetQty(-1)" aria-label="Decrease quantity" class="text-mist hover:text-bone">−</button>
          <span id="pdp-qty" class="font-mono text-sm w-4 text-center">1</span>
          <button onclick="pdpSetQty(1)" aria-label="Increase quantity" class="text-mist hover:text-bone">+</button>
        </div>
        <button onclick="pdpAddToCart()" ${p.soldOut ? 'disabled' : ''} class="flex-1 font-mono text-xs uppercase tracking-widest py-4 rounded-full transition-colors ${p.soldOut ? 'bg-white/5 text-mist cursor-not-allowed' : 'bg-veil hover:bg-veil-bright text-void'}">${p.soldOut ? 'Sold out — notify me' : 'Add to bag'}</button>
      </div>

      <div class="border-t border-white/10">
        ${accordionItem('Shipping & returns', 'Dispatched within 2 business days. Free returns within 30 days on unworn items with tags attached.')}
       </div>
    </div>
  </section>

  ${related.length ? `
  <section class="max-w-7xl mx-auto px-5 md:px-8 pb-28">
    <h2 class="font-display text-2xl md:text-3xl mb-8 reveal">You might also wear</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-7">
      ${related.map(r => productCard(r)).join('')}
    </div>
  </section>` : ''}`;
        }

        function colorToHex(name) {
            const map = { 'Onyx': '#1A1724', 'Fog': '#9B97A8', 'Ash': '#4B4856', 'Bone': '#F3F1F8', 'Violet Haze': '#7C5CFF' };
            return map[name] || '#444';
        }
        function accordionItem(title, body) {
            return `
  <div class="accordion border-b border-white/10">
    <button class="accordion-trigger w-full flex items-center justify-between py-4 text-left">
      <span class="font-mono text-xs uppercase tracking-widest">${title}</span>
      <span class="accordion-icon text-mist transition-transform">+</span>
    </button>
    <div class="accordion-panel hidden pb-4 text-sm text-mist leading-relaxed">${body}</div>
  </div>`;
        }
        function initAccordions() {
            document.querySelectorAll('.accordion-trigger').forEach(btn => {
                btn.onclick = () => {
                    const panel = btn.nextElementSibling;
                    const icon = btn.querySelector('.accordion-icon');
                    panel.classList.toggle('hidden');
                    icon.textContent = panel.classList.contains('hidden') ? '+' : '−';
                };
            });
        }

        function pdpSetColor(c) {
            __pdpState.color = c;
            document.getElementById('pdp-color-label').textContent = c;
            document.querySelectorAll('#pdp-colors .swatch').forEach(el => el.classList.toggle('active', el.dataset.color === c));
        }
        function pdpSetSize(s) {
            __pdpState.size = s;
            document.querySelectorAll('#pdp-sizes .size-btn').forEach(el => {
                const active = el.dataset.size === s;
                el.classList.toggle('bg-bone', active); el.classList.toggle('text-void', active); el.classList.toggle('border-bone', active);
                el.classList.toggle('border-white/20', !active); el.classList.toggle('text-mist', !active);
            });
        }
        function pdpSetQty(delta) {
            __pdpState.qty = Math.max(1, (__pdpState.qty || 1) + delta);
            document.getElementById('pdp-qty').textContent = __pdpState.qty;
        }
        function pdpAddToCart() {
            if (!__pdpState.size) return;
            addToCart(__pdpState.id, __pdpState.size, __pdpState.color, __pdpState.qty || 1);
        }
        function initProductPageState() { /* state reset happens in renderProduct */ }

        /* ============================== PAGE: LOOKBOOK ============================== */
        function renderLookbook() {
            return `
  <section class="max-w-7xl mx-auto px-5 md:px-8 pt-14 pb-10">
    <p class="font-mono text-xs uppercase tracking-widest text-veil-bright mb-3 reveal">The lookbook</p>
    <h1 class="font-display text-4xl md:text-6xl max-w-2xl text-balance reveal">Stories shot after the smoke gives up</h1>
  </section>
  ${LOOKBOOK.map((l, i) => `
  <section class="max-w-7xl mx-auto px-5 md:px-8 pb-8">
    <div class="reveal relative rounded-3xl overflow-hidden aspect-[16/9] md:aspect-[21/9]">
      ${imgWithFallback(l.img, l.title, 'w-full h-full object-cover')}
      <div class="absolute inset-0 bg-gradient-to-t from-void/85 via-transparent to-transparent"></div>
      <div class="absolute bottom-0 left-0 p-6 md:p-10 max-w-md">
        <p class="font-mono text-xs uppercase tracking-widest text-veil-bright mb-2">${String(i + 1).padStart(2, '0')}</p>
        <p class="font-display text-2xl md:text-3xl mb-2">${l.title}</p>
        <p class="text-sm text-mist">${l.sub}</p>
      </div>
    </div>
  </section>`).join('')}
  <section class="max-w-7xl mx-auto px-5 md:px-8 py-16 text-center">
    <p class="font-display text-2xl md:text-3xl mb-7 reveal">Ready to smoke ?</p>
    <a href="#/shop" class="reveal inline-block bg-bone text-void font-mono text-xs uppercase tracking-widest px-8 py-4 rounded-full hover:bg-veil-bright transition-colors">Shop the collection</a>
  </section>`;
        }

        /* ============================== PAGE: CART (full route) ============================== */
        function renderCartRoute() {
            return `<section class="max-w-7xl mx-auto px-5 md:px-8 py-32 text-center">
    <p class="font-display text-2xl text-mist">Your bag is open →</p>
  </section>`;
        }

        /* ============================== PAGE: CHECKOUT ============================== */
        function renderCheckout() {
            if (cart.length === 0) {
                return `<section class="max-w-2xl mx-auto px-5 md:px-8 py-32 text-center">
      <p class="font-display text-2xl mb-3">Nothing to check out</p>
      <p class="text-mist text-sm mb-8">Your bag is empty. Add something first.</p>
      <a href="#/shop" class="inline-block bg-bone text-void font-mono text-xs uppercase tracking-widest px-7 py-4 rounded-full hover:bg-veil-bright transition-colors">Shop now</a>
    </section>`;
            }

            const subtotal = cartSubtotal();
            const shipping = subtotal > 0 ? 150 : 0;
            const total = subtotal + shipping;

            return `
  <section class="max-w-6xl mx-auto px-5 md:px-8 py-16 grid md:grid-cols-[1.2fr_1fr] gap-14">
    <div>
      <h1 class="font-display text-3xl md:text-4xl mb-10">Checkout</h1>
      <form id="checkout-form" class="space-y-8">
        <div>
          <p class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Contact</p>
          <input required type="email" placeholder="Email address" class="w-full border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
        </div>
        <div>
          <p class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Shipping address</p>
          <div class="grid grid-cols-2 gap-3 mb-3">
            <input required type="text" placeholder="First name" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
            <input required type="text" placeholder="Last name" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
          </div>
          <input required type="text" placeholder="Address" class="w-full border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors mb-3">
          <div class="grid grid-cols-2 gap-3">
            <input required type="text" placeholder="City" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
            <input required type="text" placeholder="Postal code" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
          </div>
        </div>
        <div>
          <p class="font-mono text-xs uppercase tracking-widest text-mist mb-4">Payment (mock — no real payment is processed)</p>
          <input required type="text" placeholder="Card number" class="w-full border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors mb-3">
          <div class="grid grid-cols-2 gap-3">
            <input required type="text" placeholder="MM / YY" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
            <input required type="text" placeholder="CVC" class="border border-white/15 rounded-xl px-4 py-3.5 text-sm outline-none focus:border-veil transition-colors">
          </div>
        </div>
        <button type="submit" class="w-full bg-veil hover:bg-veil-bright text-void font-mono text-xs uppercase tracking-widest py-4 rounded-full transition-colors">Place order — ${formatPrice(total)}</button>
      </form>
    </div>

    <div class="bg-ink/60 border border-white/8 rounded-3xl p-7 h-fit">
      <p class="font-mono text-xs uppercase tracking-widest text-mist mb-5">Order summary</p>
      <div class="space-y-4 mb-6 max-h-72 overflow-y-auto pr-1">
        ${cart.map(c => {
                const p = findProduct(c.id); if (!p) return ''; return `
        <div class="flex gap-3">
          <div class="relative w-14 h-16 rounded-lg overflow-hidden bg-ink2 shrink-0">${imgWithFallback(p.img, p.name, 'w-full h-full object-cover')}</div>
          <div class="flex-1 min-w-0">
            <p class="text-sm">${escapeHtml(p.name)}</p>
            <p class="font-mono text-[11px] text-mist">${c.size} · ${c.color} · ×${c.qty}</p>
          </div>
          <span class="font-mono text-sm">${formatPrice(p.price * c.qty)}</span>
        </div>`;
            }).join('')}
      </div>
      <div class="hairline mb-5"></div>
      <div class="space-y-2 font-mono text-sm">
        <div class="flex justify-between text-mist"><span>Subtotal</span><span>${formatPrice(subtotal)}</span></div>
        <div class="flex justify-between text-mist"><span>Shipping</span><span>${formatPrice(shipping)}</span></div>
        <div class="flex justify-between text-base text-bone pt-2"><span>Total</span><span>${formatPrice(total)}</span></div>
      </div>
    </div>
  </section>`;
        }

        function renderOrderConfirmation() {
            const orderNum = 'VL' + Math.floor(100000 + Math.random() * 899999);
            return `
  <section class="max-w-xl mx-auto px-5 md:px-8 py-32 text-center view-enter">
    <div class="w-16 h-16 rounded-full bg-veil/15 border border-veil/40 flex items-center justify-center mx-auto mb-7">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#B79CFF" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
    </div>
    <p class="font-mono text-xs uppercase tracking-widest text-veil-bright mb-3">Order ${orderNum}</p>
    <h1 class="font-display text-3xl md:text-4xl mb-4">See you after dark</h1>
    <p class="text-mist text-sm mb-9">This is a mock order — nothing was charged and nothing will ship. A confirmation email would normally land in your inbox.</p>
    <a href="#/shop" class="inline-block bg-bone text-void font-mono text-xs uppercase tracking-widest px-7 py-4 rounded-full hover:bg-veil-bright transition-colors">Continue shopping</a>
  </section>`;
        }

        /* ============================== PAGE: 404 ============================== */
        function renderNotFound() {
            return `<section class="max-w-xl mx-auto px-5 md:px-8 py-32 text-center">
    <p class="font-mono text-xs uppercase tracking-widest text-mist mb-3">404</p>
    <h1 class="font-display text-3xl md:text-4xl mb-4">Lost in the dark</h1>
    <p class="text-mist text-sm mb-8">There's nothing at this address. Let's get you back.</p>
    <a href="#/" class="inline-block bg-bone text-void font-mono text-xs uppercase tracking-widest px-7 py-4 rounded-full hover:bg-veil-bright transition-colors">Back home</a>
  </section>`;
        }

        /* ============================== EFFECTS ============================== */
        function initReveal() {
            const els = document.querySelectorAll('.reveal:not(.is-visible)');
            if (!('IntersectionObserver' in window)) { els.forEach(el => el.classList.add('is-visible')); return; }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); } });
            }, { threshold: 0.12 });
            els.forEach(el => io.observe(el));
        }

        if (window.matchMedia('(hover: hover)').matches) {
            document.addEventListener('mousemove', (e) => {
                const el = e.target.closest('.glow');
                if (!el) return;
                const r = el.getBoundingClientRect();
                el.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100) + '%');
                el.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100) + '%');
            });
        }

        window.addEventListener('scroll', () => {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 40);
        });

        /* ============================== NAV / SEARCH / MOBILE ============================== */
        document.getElementById('search-toggle').addEventListener('click', () => {
            const bar = document.getElementById('search-bar');
            bar.classList.toggle('hidden');
            if (!bar.classList.contains('hidden')) document.getElementById('search-input').focus();
        });
        document.getElementById('search-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const q = document.getElementById('search-input').value.trim();
            if (q) { location.hash = '#/search/' + encodeURIComponent(q); document.getElementById('search-bar').classList.add('hidden'); }
        });

        function closeMobileNav() { document.getElementById('mobile-nav').classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
        document.getElementById('mobile-menu-toggle').addEventListener('click', () => {
            document.getElementById('mobile-nav').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
        document.getElementById('mobile-nav-close').addEventListener('click', closeMobileNav);
        document.querySelectorAll('.mobile-nav-link').forEach(a => a.addEventListener('click', closeMobileNav));

        document.getElementById('cart-scrim').addEventListener('click', () => { if (location.hash === '#/cart') location.hash = '#/'; });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && location.hash === '#/cart') location.hash = '#/'; });

        document.getElementById('newsletter-form').addEventListener('submit', (e) => { e.preventDefault(); showToast('You’re on the list'); e.target.reset(); });

        document.addEventListener('change', (e) => {
            if (e.target.id === 'sort-select') {
                window.__sortVal = e.target.value;
                router();
            }
        });

        document.addEventListener('submit', (e) => {
            if (e.target.id === 'checkout-form') {
                e.preventDefault();
                cart = []; saveCart(); updateCartCount();
                document.getElementById('main').innerHTML = renderOrderConfirmation();
                window.scrollTo({ top: 0, behavior: 'auto' });
            }
        });

        /* ============================== INIT ============================== */
        window.addEventListener('hashchange', router);
        window.addEventListener('DOMContentLoaded', () => { updateCartCount(); router(); });
    </script>
</body>

</html>