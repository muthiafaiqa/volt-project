<div class="modal fade" id="addSpotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: white !important;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle me-2"></i> Tambah Spot Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAddSpot" method="POST" action="index.php?page=place_store" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Tempat</label>
                        <input type="text" id="newSpotName" name="nama_tempat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Alamat</label>
                        <input type="text" id="newSpotLoc" name="alamat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Foto Lokasi 📸</label>
                        <input type="file" id="newSpotImg" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">WiFi</label>
                            <select id="newSpotWifi" name="wifi" class="form-select">
                                <option value="50 Mbps">Cepat 🚀</option>
                                <option value="20 Mbps">Sedang 👍</option>
                                <option value="5 Mbps">Lemot 🐌</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Colokan</label>
                            <select id="newSpotPlug" name="colokan" class="form-select">
                                <option value="Banyak">Banyak ⚡</option>
                                <option value="Sedikit">Sedikit ⚠️</option>
                                <option value="Gak Ada">Gak Ada ❌</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Komentar</label>
                        <textarea id="newSpotDesc" name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-4 form-check bg-light p-2 rounded border">
                        <input type="checkbox" class="form-check-input ms-1" id="addSpotAnonim" name="anonim">
                        <label class="form-check-label small fw-bold text-secondary ms-2" for="addSpotAnonim">Posting Anonim 🕵️</label>
                    </div>
                    <button type="submit" class="btn btn-volt w-100 shadow">Simpan Spot</button>
                </form>
            </div>
        </div>
    </div>
</div>