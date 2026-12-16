function formatRupiah(value) {
    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
}

function createEl(tag, className, textContent = null) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (textContent !== null) el.textContent = textContent;
    return el;
}

export function initDashboardApiWidget(container) {
    if (!container) return;

    const endpoint = container.dataset.apiEndpoint;
    const role = container.dataset.role;
    const refreshBtn = container.querySelector('[data-api-refresh]');
    const statusBox = container.querySelector('[data-api-status]');
    const productsGrid = container.querySelector('[data-api-products]');

    const metricEls = {
        totalProducts: document.querySelector('[data-metric="total_products"]'),
        totalOrders: document.querySelector('[data-metric="total_orders"]'),
        totalRevenue: document.querySelector('[data-metric="total_revenue"]'),
        activeOrders: document.querySelector('[data-metric="active_orders"]'),
        totalSpent: document.querySelector('[data-metric="total_spent"]'),
    };

    function setLoading(isLoading) {
        container.setAttribute('aria-busy', isLoading ? 'true' : 'false');
        if (refreshBtn) {
            refreshBtn.disabled = isLoading;
            refreshBtn.textContent = isLoading ? 'Memuat...' : 'Segarkan Data API';
        }
        if (isLoading && statusBox) {
            statusBox.innerHTML = '';
            const wrap = createEl('div', 'd-flex align-items-center gap-2 small bn-muted py-2');
            const spinner = createEl('span', 'spinner-border spinner-border-sm');
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');
            const label = createEl('span', '', 'Memuat ringkasan terbaru dari REST API v1...');
            wrap.append(spinner, label);
            statusBox.appendChild(wrap);
        }
    }

    function showError(message) {
        if (!statusBox) return;
        statusBox.innerHTML = '';
        const alert = createEl('div', 'alert alert-danger d-flex flex-wrap justify-content-between align-items-center gap-2 mb-0');
        alert.setAttribute('role', 'alert');
        const msg = createEl('span', 'small', message);
        const retry = createEl('button', 'btn btn-sm btn-outline-danger', 'Coba Lagi');
        retry.type = 'button';
        retry.addEventListener('click', loadSummary);
        alert.append(msg, retry);
        statusBox.appendChild(alert);
    }

    function renderProducts(items) {
        if (!productsGrid) return;
        productsGrid.innerHTML = '';

        if (!items || items.length === 0) {
            const empty = createEl('div', 'col-12');
            const box = createEl('div', 'p-4 text-center rounded-3 border bn-muted small', 'Belum ada produk aktif yang tersedia melalui API.');
            empty.appendChild(box);
            productsGrid.appendChild(empty);
            return;
        }

        items.forEach((product) => {
            const col = createEl('div', 'col-sm-6 col-xl-3');
            const card = createEl('div', 'p-3 rounded-3 border h-100 d-flex flex-column bg-white');
            card.style.borderColor = 'var(--bn-border)';

            const img = document.createElement('img');
            img.src = product.image_url || '/images/hero-batik.jpg';
            img.alt = product.name || 'Produk Batik';
            img.className = 'w-100 rounded-2 mb-2';
            img.style.aspectRatio = '4 / 5';
            img.style.objectFit = 'cover';
            img.style.objectPosition = 'center top';
            img.width = 240;
            img.height = 300;

            const cat = createEl('div', 'small bn-muted', product.category ? product.category.name : 'Koleksi Batik');
            const title = createEl('a', 'fw-semibold text-decoration-none text-dark mb-1 d-block', product.name);
            title.href = role === 'admin' ? `/admin/products/${product.id}` : `/produk/${product.slug}`;

            const footer = createEl('div', 'mt-auto pt-2 d-flex justify-content-between align-items-center');
            const price = createEl('span', 'fw-bold small', product.price_formatted || formatRupiah(product.price));
            price.style.color = 'var(--bn-brown)';
            const stock = createEl('span', 'badge text-bg-light border text-dark', `Stok ${product.stock}`);

            footer.append(price, stock);
            card.append(img, cat, title, footer);
            col.appendChild(card);
            productsGrid.appendChild(col);
        });
    }

    async function loadSummary() {
        if (!endpoint) return;
        setLoading(true);

        try {
            const response = await fetch(endpoint, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            const payload = await response.json().catch(() => null);

            if (!response.ok || !payload || payload.success !== true) {
                throw new Error((payload && payload.message) || `Gagal mengambil data API (HTTP ${response.status}).`);
            }

            const data = payload.data || {};
            const metrics = data.metrics || {};

            if (metricEls.totalProducts && metrics.total_products !== undefined) {
                metricEls.totalProducts.textContent = String(metrics.total_products);
            }
            if (metricEls.totalOrders && metrics.total_orders !== undefined) {
                metricEls.totalOrders.textContent = String(metrics.total_orders);
            }
            if (metricEls.totalRevenue && metrics.total_revenue !== undefined) {
                metricEls.totalRevenue.textContent = formatRupiah(metrics.total_revenue);
            }
            if (metricEls.activeOrders && metrics.active_orders !== undefined) {
                metricEls.activeOrders.textContent = String(metrics.active_orders);
            }
            if (metricEls.totalSpent && metrics.total_spent !== undefined) {
                metricEls.totalSpent.textContent = formatRupiah(metrics.total_spent);
            }

            renderProducts(data.latest_products || []);

            if (statusBox) {
                statusBox.innerHTML = '';
                const okText = createEl(
                    'div',
                    'small bn-muted',
                    `Sinkronisasi API berhasil pada ${new Date().toLocaleTimeString('id-ID')}.`
                );
                statusBox.appendChild(okText);
            }
        } catch (err) {
            showError(err.message || 'Terjadi kesalahan saat menghubungi server API.');
        } finally {
            if (refreshBtn) {
                refreshBtn.disabled = false;
                refreshBtn.textContent = 'Segarkan Data API';
            }
            container.setAttribute('aria-busy', 'false');
        }
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', loadSummary);
    }

    loadSummary();
}
