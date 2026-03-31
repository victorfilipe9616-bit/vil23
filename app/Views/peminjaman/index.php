<?= $this->extend('layouts/matrix') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('pesan')) : ?>
  <div class="alert alert-primary" role="alert">
    <?= session()->getFlashdata('pesan'); ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Data Peminjaman</h4>
      <a href="<?= base_url('peminjaman/create') ?>" class="btn btn-primary btn-sm">+ Pinjam Buku</a>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul Buku</th>
          <th>Peminjam</th>
          <th>Tgl Pinjam</th>
          <th>Status</th>
          <th>Opsi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($dataPeminjaman as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($row['judul'] ?? '-') ?></td>
            <td><?= esc($row['nama_peminjam']) ?></td>
            <td><?= esc($row['tgl_pinjam']) ?></td>
            <td>
              <?php if($row['status'] == 'dipinjam'): ?>
                <span class="badge bg-warning">Dipinjam</span>
              <?php else: ?>
                <span class="badge bg-success">Kembali</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($row['status'] == 'dipinjam'): ?>
                <form action="<?= base_url('peminjaman/return') ?>" method="post" class="d-inline">
                  <?= csrf_field(); ?>
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn btn-success btn-sm"
                    onclick="return confirm('Yakin buku sudah dikembalikan?')">
                    Return
                  </button>
                </form>
              <?php else: ?>
                <small class="text-muted">Tgl kembali: <?= esc($row['tgl_kembali'] ?? '-') ?></small>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>

<?= $this->endSection() ?>