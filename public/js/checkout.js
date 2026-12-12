/* Checkout: alamat, kurir, poin, voucher, total langsung */

(() => {
    const form = document.getElementById('checkout-form');

    if (!form) {
        return;
    }

    const $     = (id) => document.getElementById(id);
    const money = (n) => 'Rp' + n.toLocaleString('id-ID');

    const subtotal  = Number(form.dataset.subtotal);
    const balance   = Number(form.dataset.points);
    const hasCustom = form.dataset.custom === '1';
    const token     = { name: form.dataset.tokenName, hash: form.dataset.tokenHash };
    const voucher   = { code: '', discount: 0 };

    let city = form.dataset.city;

    const usePoints = $('use-points');
    const terms     = form.querySelector('[name="terms"]');
    const slot      = form.querySelector('[name="delivery_slot"]');
    const payBtn    = $('pay-btn');

    // 1. Hitung ulang ongkir, diskon, total, dan poin yang didapat
    function recalc() {
        const picked       = form.querySelector('[name="shipping"]:checked');
        const shipping     = picked ? Number(picked.dataset.cost) : 0;
        const beforePoints = Math.max(0, subtotal - voucher.discount + shipping);

        let points = 0;

        if (usePoints && usePoints.checked && balance >= 100) {
            points = Math.min(Math.floor(balance / 100) * 100, Math.floor(beforePoints / 10000) * 100);
        }

        const pointDiscount = points / 100 * 10000;
        const total         = beforePoints - pointDiscount;

        $('sum-ship').textContent  = picked ? money(shipping) : '-';
        $('sum-total').textContent = money(total);
        $('sum-earn').textContent  = Math.floor(total / 10000);

        $('row-voucher').hidden      = voucher.discount === 0;
        $('sum-voucher').textContent = '-' + money(voucher.discount);

        $('row-points').hidden      = pointDiscount === 0;
        $('sum-points').textContent = '-' + money(pointDiscount);

        $('points-note').textContent = points > 0
            ? ' • Gunakan ' + points + ' poin, potongan ' + money(pointDiscount)
            : '';
    }

    // 2. Kurir Instan hanya untuk produk harian dengan alamat di Medan
    function syncShipping() {
        const instan  = form.querySelector('[name="shipping"][value="instan"]');
        const reguler = form.querySelector('[name="shipping"][value="reguler"]');
        const allowed = !hasCustom && (!city || /medan/i.test(city));

        instan.disabled = !allowed;
        instan.closest('.opt-card').classList.toggle('off', !allowed);
        $('instan-note').hidden = allowed;

        if (!allowed && instan.checked) {
            reguler.checked = true;
        }
    }

    // 3. Tombol bayar aktif kalau semua syarat terpenuhi
    function syncButton() {
        const ready = $('address-id').value !== ''
            && terms.checked
            && form.querySelector('[name="payment"]:checked')
            && (!slot || slot.value !== '');

        payBtn.disabled = !ready;
    }

    form.addEventListener('change', () => {
        recalc();
        syncButton();
    });

    form.addEventListener('submit', () => {
        setTimeout(() => {
            payBtn.disabled = true;
            payBtn.textContent = 'Memproses…';
        }, 0);
    });

    // 4. Pilih alamat dari daftar
    $('pick-confirm').addEventListener('click', () => {
        const choice = document.querySelector('#address-picker [name="pick"]:checked');

        if (!choice) {
            return;
        }

        const data = choice.closest('.addr-opt').dataset;

        $('address-id').value        = data.id;
        $('ac-title').textContent    = data.title;
        $('ac-phone').textContent    = data.phone;
        $('ac-line').textContent     = data.line;
        $('ac-default').hidden       = data.default !== '1';
        $('address-card').hidden     = false;
        $('address-empty').hidden    = true;
        $('address-picker').hidden   = true;

        city = data.city;

        syncShipping();
        recalc();
        syncButton();
    });

   

    // 6. Voucher: cek ke server, tombol berubah jadi "Lepas" setelah dipakai
    const input   = $('voucher-input');
    const button  = $('voucher-btn');
    const message = $('voucher-msg');

    function say(text, kind) {
        message.textContent = text;
        message.className   = 'voucher-msg ' + kind;
        message.hidden      = text === '';
    }

    function clearVoucher() {
        voucher.code     = '';
        voucher.discount = 0;
        input.value      = '';
        input.readOnly   = false;
        button.textContent = 'Pakai';
        $('voucher-code').value = '';

        say('', '');
        recalc();
    }

    button.addEventListener('click', async () => {
        if (voucher.code) {
            clearVoucher();

            return;
        }

        if (input.value.trim() === '') {
            say('Masukkan kode voucher', 'err');

            return;
        }

        button.disabled = true;

        try {
            const response = await fetch(form.dataset.voucherUrl, {
                method: 'POST',
                body: new URLSearchParams({ code: input.value, [token.name]: token.hash }),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();

            token.hash = data.token || token.hash;

            const field = form.querySelector('input[name="' + token.name + '"]');

            if (field) {
                field.value = token.hash;
            }

            if (data.ok) {
                voucher.code     = data.code;
                voucher.discount = data.discount;
                input.readOnly   = true;
                button.textContent = 'Lepas';
                $('voucher-code').value = data.code;
            }

            say(data.message, data.ok ? 'ok' : 'err');
            recalc();
        } catch (error) {
            say('Gagal memeriksa voucher, coba lagi', 'err');
        } finally {
            button.disabled = false;
        }
    });

    syncShipping();
    recalc();
    syncButton();
     
})();
