
<?php
$back = $back ?? 'checkout';
?>

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
>

<div id="address-modal" class="modal" hidden>
    <div class="modal-card wide"
         role="dialog"
         aria-modal="true"
         aria-labelledby="address-form-title">

        <div class="address-modal-header">
            <div>
                <h3 id="address-form-title">Tambah Alamat Baru</h3>
                <p>Lengkapi informasi penerima dan alamat pengiriman.</p>
            </div>

            <button type="button"
                    class="address-modal-close"
                    data-close
                    aria-label="Tutup">
                &times;
            </button>
        </div>

        <form id="address-form"
              method="post"
              data-new-url="<?= site_url('alamat/simpan') ?>"
              action="<?= site_url('alamat/simpan') ?>">

            <?= csrf_field() ?>

            <input type="hidden" name="back" value="<?= esc($back) ?>">
            <input type="hidden" name="latitude" id="address-latitude">
            <input type="hidden" name="longitude" id="address-longitude">

            <div class="address-form-body">

                <div class="address-form-section">
                    <h4>Informasi Penerima</h4>

                    <div class="form-grid">

                        <label class="field">
                            <span>Label alamat</span>
                            <select name="label" required>
                                <option value="Rumah">Rumah</option>
                                <option value="Kantor">Kantor</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Nama penerima</span>
                            <input name="recipient"
                                   value="<?= esc($user['name'] ?? '') ?>"
                                   maxlength="100"
                                   placeholder="Nama penerima"
                                   required>
                        </label>

                        <label class="field">
                            <span>Nomor HP</span>
                            <input name="phone"
                                   type="tel"
                                   inputmode="numeric"
                                   value="<?= esc($user['phone'] ?? '') ?>"
                                   placeholder="081234567890"
                                   required>
                        </label>

                    </div>
                </div>

                <div class="address-form-section">
                    <h4>Informasi Alamat</h4>

                    <div class="region-fields">

                        <label class="field">
                            <span>Provinsi</span>
                            <select name="province"
                                    id="address-province"
                                    required>
                                <option value="">Memuat provinsi...</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Kota / Kabupaten</span>
                            <select name="city"
                                    id="address-city"
                                    disabled
                                    required>
                                <option value="">Pilih provinsi dahulu</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Kecamatan</span>
                            <select name="district"
                                    id="address-district"
                                    disabled
                                    required>
                                <option value="">Pilih kota dahulu</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Kelurahan / Desa</span>
                            <select name="village"
                                    id="address-village"
                                    disabled
                                    required>
                                <option value="">Pilih kecamatan dahulu</option>
                            </select>
                        </label>

                        <label class="field">
                            <span>Kode pos</span>
                            <input name="postal_code"
                                   id="address-postal-code"
                                   inputmode="numeric"
                                   maxlength="5"
                                   pattern="[0-9]{5}"
                                   placeholder="Kode pos"
                                   required>
                        </label>

                    </div>

                    <label class="field">
                        <span>Alamat lengkap</span>
                        <textarea name="address"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Nama jalan, nomor rumah, RT/RW, dan detail lainnya"
                                  required></textarea>
                    </label>

                    <label class="field">
                        <span>Catatan pengiriman <small>(opsional)</small></span>
                        <input name="note"
                               maxlength="255"
                               placeholder="Contoh: Rumah pagar hitam, dekat gereja">
                    </label>
                </div>

                <div class="address-form-section">
                    <h4>Titik Lokasi Pengiriman</h4>

                    <p class="map-description">
                        Geser peta atau pindahkan pin untuk menentukan lokasi rumah kamu.
                    </p>

                    <div class="map-search">
                        <input type="text"
                               id="address-map-search"
                               placeholder="Cari nama jalan atau lokasi...">

                        <button type="button"
                                id="address-map-search-btn"
                                class="btn">
                            Cari
                        </button>
                    </div>

                    <div id="address-map"></div>

                    <div class="map-coordinate-info">
                        <span id="address-map-status">
                            Pilih titik lokasi pada peta.
                        </span>
                    </div>

                    <button type="button"
                            id="address-use-location"
                            class="btn ghost">
                        Gunakan Lokasi Saya
                    </button>
                </div>

                <label class="address-default-option">
                    <input type="checkbox"
                           name="is_default"
                           value="1">

                    <span>
                        <strong>Jadikan alamat utama</strong>
                        <small>Gunakan alamat ini sebagai alamat pengiriman utama.</small>
                    </span>
                </label>

            </div>

            <div class="modal-actions">
                <button type="button" class="btn ghost" data-close>
                    Batal
                </button>

                <button type="submit" class="btn">
                    Simpan Alamat
                </button>
            </div>

        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
