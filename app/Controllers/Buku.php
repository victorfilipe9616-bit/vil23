<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        helper('form');
    }

    public function index()
    {
        $databuku = $this->bukuModel->findAll();
        return view('daftar_buku', ['databuku' => $databuku]);
    }

    public function addbuku()
    {
        $data = [
            'validation' => session('validation') ?? \Config\Services::validation()
        ];

        return view('add_buku', $data);
    }

    // =========================
    // SAVE (CREATE) + UPLOAD IMAGE
    // =========================
    public function save()
    {
        if (!$this->validate([
            'judul'          => 'required|is_unique[buku.judul]',
            'pengarang'      => 'required',
            'penerbit'       => 'required',
            'jumlah_halaman' => 'required',
            'sampul'         => [
                'rules'  => 'uploaded[sampul]|max_size[sampul,2048]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'uploaded' => 'Sampul wajib diupload.',
                    'max_size' => 'Ukuran sampul maksimal 2MB.',
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus jpg/jpeg/png/webp.',
                ]
            ],
        ])) {
            return redirect()->to('/buku/addbuku')
                ->withInput()
                ->with('validation', $this->validator);
        }

        // ambil file upload
        $fileSampul = $this->request->getFile('sampul');
        $namaSampul = $fileSampul->getRandomName();

        // simpan ke folder public/images/
        $fileSampul->move(FCPATH . 'images', $namaSampul);

        $data = [
            'judul'          => $this->request->getPost('judul'),
            'pengarang'      => $this->request->getPost('pengarang'),
            'penerbit'       => $this->request->getPost('penerbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'sampul'         => $namaSampul,
        ];

        $this->bukuModel->insert($data);

        session()->setFlashdata('pesan', 'Data berhasil disimpan');
        return redirect()->to('/buku');
    }

    public function detail($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data buku tidak ditemukan');
        }

        return view('detail_buku', ['buku' => $buku]);
    }

    // =========================
    // EDIT (GET) : /buku/edit/{id}
    // =========================
    public function edit($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data buku tidak ditemukan');
        }

        return view('edit_buku', [
            'buku' => $buku,
            'validation' => session('validation') ?? \Config\Services::validation()
        ]);
    }

    // =========================
    // UPDATE + optional upload sampul baru
    // =========================
    public function update($id)
    {
        $bukuLama = $this->bukuModel->find($id);

        if (!$bukuLama) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data buku tidak ditemukan');
        }

        // rule judul unique (boleh sama jika tidak berubah)
        $judulLama = $this->request->getPost('judul_lama');
        $judulBaru = $this->request->getPost('judul');

        $ruleJudul = ($judulBaru === $judulLama)
            ? 'required'
            : 'required|is_unique[buku.judul]';

        // validasi file tidak wajib saat update
        if (!$this->validate([
            'judul'          => $ruleJudul,
            'pengarang'      => 'required',
            'penerbit'       => 'required',
            'jumlah_halaman' => 'required',
            'sampul'         => 'max_size[sampul,2048]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png,image/webp]',
        ])) {
            return redirect()->to('/buku/edit/' . $id)
                ->withInput()
                ->with('validation', $this->validator);
        }

        // default = pakai sampul lama
        $namaSampul = $bukuLama['sampul'];

        // kalau upload sampul baru
        $fileSampul = $this->request->getFile('sampul');
        if ($fileSampul && $fileSampul->isValid() && !$fileSampul->hasMoved()) {
            $namaSampul = $fileSampul->getRandomName();
            $fileSampul->move(FCPATH . 'images', $namaSampul);

            // hapus file lama (optional)
            if (!empty($bukuLama['sampul']) && file_exists(FCPATH . 'images/' . $bukuLama['sampul'])) {
                @unlink(FCPATH . 'images/' . $bukuLama['sampul']);
            }
        }

        $dataUpdate = [
            'judul'          => $this->request->getPost('judul'),
            'pengarang'      => $this->request->getPost('pengarang'),
            'penerbit'       => $this->request->getPost('penerbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'sampul'         => $namaSampul,
        ];

        $this->bukuModel->update($id, $dataUpdate);

        session()->setFlashdata('pesan', 'Data berhasil diedit');
        return redirect()->to('/buku');
    }

    // =========================
    // DELETE + hapus file sampul
    // =========================
    public function delete()
    {
        $id = $this->request->getPost('id_delete');

        if ($id) {
            $buku = $this->bukuModel->find($id);

            $this->bukuModel->delete($id);

            if ($buku && !empty($buku['sampul']) && file_exists(FCPATH . 'images/' . $buku['sampul'])) {
                @unlink(FCPATH . 'images/' . $buku['sampul']);
            }

            session()->setFlashdata('pesan', 'Data berhasil dihapus');
        }

        return redirect()->to('/buku');
    }
}
