<?= $this->extend('layouts/matrix') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col">

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tambah Buku</h4>

                <!-- WAJIB: enctype untuk upload file -->
                <form action="<?= site_url('buku/save') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row mb-3">
                        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                        <div class="col-sm-10">
                            <input
                                type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                                id="judul"
                                name="judul"
                                value="<?= old('judul'); ?>"
                                autofocus
                            >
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
                            <input
                                type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('pengarang')) ? 'is-invalid' : ''; ?>"
                                id="pengarang"
                                name="pengarang"
                                value="<?= old('pengarang'); ?>"
                            >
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
                            <input
                                type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('penerbit')) ? 'is-invalid' : ''; ?>"
                                id="penerbit"
                                name="penerbit"
                                value="<?= old('penerbit'); ?>"
                            >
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
                            <input
                                type="text"
                                class="form-control <?= (isset($validation) && $validation->hasError('jumlah_halaman')) ? 'is-invalid' : ''; ?>"
                                id="jumlah_halaman"
                                name="jumlah_halaman"
                                value="<?= old('jumlah_halaman'); ?>"
                            >
                            <?php if (isset($validation) && $validation->hasError('jumlah_halaman')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('jumlah_halaman'); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- SAMPUL: FILE UPLOAD (seperti teman kamu) -->
                    <div class="row mb-3">
                        <label for="sampul" class="col-sm-2 col-form-label">Sampul</label>
                        <div class="col-sm-10">
                            <input
                                type="file"
                                class="form-control <?= (isset($validation) && $validation->hasError('sampul')) ? 'is-invalid' : ''; ?>"
                                id="sampul"
                                name="sampul"
                                accept="image/*"
                            >
                            <?php if (isset($validation) && $validation->hasError('sampul')) : ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('sampul'); ?>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Format: jpg/png/jpeg. Maks 2MB (bisa kamu atur di controller).</small>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Data</button>

                </form>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>