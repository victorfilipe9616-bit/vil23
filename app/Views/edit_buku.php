<?= $this->extend('layouts/matrix') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col">

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Buku</h4>

                <!-- WAJIB: enctype untuk upload -->
                <form action="<?= base_url('buku/update/' . $buku['id']); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>

                    <!-- untuk validasi judul unique saat tidak berubah -->
                    <input type="hidden" name="judul_lama" value="<?= esc($buku['judul']); ?>">

                    <div class="row mb-3">
                        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                                id="judul" name="judul"
                                value="<?= old('judul', $buku['judul']); ?>">
                            <?php if (isset($validation) && $validation->hasError('judul')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('judul'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="pengarang" class="col-sm-2 col-form-label">Pengarang</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('pengarang')) ? 'is-invalid' : ''; ?>"
                                id="pengarang" name="pengarang"
                                value="<?= old('pengarang', $buku['pengarang']); ?>">
                            <?php if (isset($validation) && $validation->hasError('pengarang')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('pengarang'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="penerbit" class="col-sm-2 col-form-label">Penerbit</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('penerbit')) ? 'is-invalid' : ''; ?>"
                                id="penerbit" name="penerbit"
                                value="<?= old('penerbit', $buku['penerbit']); ?>">
                            <?php if (isset($validation) && $validation->hasError('penerbit')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('penerbit'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="jumlah_halaman" class="col-sm-2 col-form-label">Jumlah Halaman</label>
                        <div class="col-sm-10">
                            <input type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('jumlah_halaman')) ? 'is-invalid' : ''; ?>"
                                id="jumlah_halaman" name="jumlah_halaman"
                                value="<?= old('jumlah_halaman', $buku['jumlah_halaman']); ?>">
                            <?php if (isset($validation) && $validation->hasError('jumlah_halaman')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('jumlah_halaman'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- UPLOAD SAMPUL BARU -->
                    <div class="row mb-3">
                        <label for="sampul" class="col-sm-2 col-form-label">Sampul</label>
                        <div class="col-sm-10">
                            <input type="file"
                                class="form-control <?= (isset($validation) && $validation->hasError('sampul')) ? 'is-invalid' : ''; ?>"
                                id="sampul" name="sampul" accept="image/*">
                            <?php if (isset($validation) && $validation->hasError('sampul')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('sampul'); ?>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Kalau tidak pilih file, sistem akan pakai sampul lama.</small>
                        </div>
                    </div>

                    <!-- TAMPILKAN SAMPUL SAAT INI -->
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Sampul Saat Ini</label>
                        <div class="col-sm-10">
                            <?php if (!empty($buku['sampul']) && file_exists(FCPATH . 'images/' . $buku['sampul'])) : ?>
                                <img src="/images/<?= $buku['sampul']; ?>" alt="sampul" width="120" class="img-thumbnail">
                            <?php else : ?>
                                <small class="text-danger">Belum ada sampul / file tidak ditemukan. Silakan upload.</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="<?= base_url('buku'); ?>" class="btn btn-secondary">Kembali</a>

                </form>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
