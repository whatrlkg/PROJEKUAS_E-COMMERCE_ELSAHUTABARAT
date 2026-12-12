
/* Halaman Keranjang: pilih item, ubah jumlah, total langsung */

(() => {
    const page = document.getElementById('cart-page');

    if (!page) {
        return;
    }

    const money     = (n) => 'Rp' + n.toLocaleString('id-ID');
    const rows      = Array.from(page.querySelectorAll('[data-row]'));
    const selectAll = document.getElementById('select-all');
    const checkout  = document.getElementById('go-checkout');

    const token = {
        name: page.dataset.tokenName,
        hash: page.dataset.tokenHash,
    };

    const isPicked = (row) => row.querySelector('.pick').checked;

    // 1. Hitung subtotal, total, dan jumlah item yang dipilih
    function refreshTotals() {
        let total = 0;
        let count = 0;

        rows.forEach((row) => {
            if (isPicked(row)) {
                total += Number(row.dataset.price) * Number(row.dataset.qty);
                count += 1;
            }
        });

        document.getElementById('sum-sub').textContent   = money(total);
        document.getElementById('sum-total').textContent = money(total);
        document.getElementById('sum-count').textContent = count;

        if (checkout) {
            checkout.disabled = count === 0;
        }

        if (selectAll) {
            selectAll.checked = count === rows.length;
            selectAll.indeterminate = count > 0 && count < rows.length;
        }
    }

    // 2. Perbarui jumlah Keranjang saja, bukan Wishlist
    function refreshCounts() {
    // Hitung jumlah jenis produk dalam keranjang
    const totalProduk = rows.length;

    // Ikon keranjang menampilkan jumlah jenis produk
    const badge = document.querySelector(
        '.cartlink[aria-label="Keranjang"] b'
    );

    if (badge) {
        badge.textContent = totalProduk;
    }

    // Tab keranjang juga menampilkan jumlah jenis produk
    const tab = document.getElementById('cart-count');

    if (tab) {
        tab.textContent = totalProduk;
    }
}

    // 3. Pilih semua dan pilih per item
    if (selectAll) {
        selectAll.addEventListener('change', () => {
            rows.forEach((row) => {
                row.querySelector('.pick').checked = selectAll.checked;
            });

            refreshTotals();
        });
    }

    rows.forEach((row) => {
        row.querySelector('.pick').addEventListener('change', refreshTotals);
    });

    // 4. Ubah jumlah dan simpan ke server
    async function saveQty(row, input) {
        row.classList.add('busy');

        const body = new URLSearchParams({
            qty: input.value,
            [token.name]: token.hash,
        });

        try {
            const response = await fetch(row.dataset.url, {
                method: 'POST',
                body,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const data = await response.json();

            token.hash = data.token || token.hash;

            if (!data.ok) {
                window.location.reload();
                return;
            }

            input.value = data.qty;
            row.dataset.qty = data.qty;

            row.querySelector('[data-line]').textContent = money(data.line);

            refreshTotals();
            refreshCounts();

        } catch (error) {
            window.location.reload();

        } finally {
            row.classList.remove('busy');
        }
    }

    rows.forEach((row) => {
        const input = row.querySelector('.qty-input');

        if (input) {
            input.addEventListener('change', () => saveQty(row, input));
        }
    });

    refreshTotals();
    refreshCounts();

})();
