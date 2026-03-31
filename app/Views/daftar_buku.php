<?= $this->extend('layouts/matrix') ?>

<?= $this->section('content') ?>

<!--Informasi pesan sukses-->
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-primary" role="alert">
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col">

        <?php
        $databuku = $databuku ?? [];
        ?>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Daftar Buku</h4>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Sampul</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Pengarang</th>
                            <th scope="col">Penerbit</th>
                            <th scope="col">Opsi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($databuku as $item) : ?>
                            <tr>
                                <th scope="row"><?= $no; ?></th>

                                <!-- SAMPUL (gambar) -->
                                <td>
                                    <?php if (!empty($item['sampul']) && file_exists(FCPATH . 'images/' . $item['sampul'])) : ?>
                                        <img src="/images/<?= $item['sampul']; ?>" alt="sampul" width="90" class="img-fluid rounded">
                                    <?php else : ?>
                                        <small class="text-muted">Tidak ada</small>
                                    <?php endif; ?>
                                </td>

                                <td><?= $item['judul']; ?></td>
                                <td><?= $item['pengarang']; ?></td>
                                <td><?= $item['penerbit']; ?></td>

                                <!-- OPSI: EDIT & DELETE (button seperti teman kamu) -->
                                <td>
                                    <a href="<?= base_url('buku/edit/' . $item['id']); ?>" class="btn btn-primary btn-sm">Edit</a>

                                    <form action="<?= base_url('buku/delete'); ?>" method="post" class="d-inline">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="id_delete" value="<?= $item['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin akan menghapus data ini?');">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php $no++; ?>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
