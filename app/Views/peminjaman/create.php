<?= $this->extend('layouts/matrix') ?>
<?= $this->section('content') ?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Pinjam Buku</h4>

    <form action="<?= base_url('peminjaman/store') ?>" method="post">
      <?= csrf_field(); ?>

      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Buku</label>
        <div class="col-sm-10">
          <select name="buku_id" class="form-control <?= ($validation->hasError('buku_id')) ? 'is-invalid' : '' ?>">
            <option value="">-- Pilih Buku --</option>
            <?php foreach($databuku as $b): ?>
              <option value="<?= $b['id'] ?>" <?= old('buku_id') == $b['id'] ? 'selected' : '' ?>>
                <?= esc($b['judul']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">
            <?= $validation->getError('buku_id'); ?>
          </div>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Nama Peminjam</label>
        <div class="col-sm-10">
          <input type="text"
            name="nama_peminjam"
            class="form-control <?= ($validation->hasError('nama_peminjam')) ? 'is-invalid' : '' ?>"
            value="<?= old('nama_peminjam') ?>">
          <div class="invalid-feedback">
            <?= $validation->getError('nama_peminjam'); ?>
          </div>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-2 col-form-label">Tanggal Pinjam</label>
        <div class="col-sm-10">
          <input type="date"
            name="tgl_pinjam"
            class="form-control <?= ($validation->hasError('tgl_pinjam')) ? 'is-invalid' : '' ?>"
            value="<?= old('tgl_pinjam') ?: date('Y-m-d') ?>">
          <div class="invalid-feedback">
            <?= $validation->getError('tgl_pinjam'); ?>
          </div>
        </div>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="<?= base_url('peminjaman') ?>" class="btn btn-secondary">Kembali</a>
    </form>

  </div>
</div>

<?= $this->endSection() ?>