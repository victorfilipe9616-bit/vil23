<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel       = new BukuModel();
        helper('form');
    }

    public function index()
    {
        // Join supaya tampil judul buku di list peminjaman
        $dataPeminjaman = $this->peminjamanModel
            ->select('peminjaman.*, buku.judul')
            ->join('buku', 'buku.id = peminjaman.buku_id', 'left')
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();

        return view('peminjaman/index', [
            'dataPeminjaman' => $dataPeminjaman
        ]);
    }

    public function create()
    {
        $data = [
            'validation' => session('validation') ?? \Config\Services::validation(),
            'databuku'   => $this->bukuModel->findAll()
        ];

        return view('peminjaman/create', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'buku_id'       => 'required|is_not_unique[buku.id]',
            'nama_peminjam' => 'required|min_length[3]',
            'tgl_pinjam'    => 'required|valid_date',
        ])) {
            return redirect()->to('/peminjaman/create')
                ->withInput()
                ->with('validation', $this->validator);
        }

        $this->peminjamanModel->insert([
            'buku_id'       => $this->request->getPost('buku_id'),
            'nama_peminjam' => $this->request->getPost('nama_peminjam'),
            'tgl_pinjam'    => $this->request->getPost('tgl_pinjam'),
            'status'        => 'dipinjam'
        ]);

        session()->setFlashdata('pesan', 'Buku berhasil dipinjam');
        return redirect()->to('/peminjaman');
    }

    public function returnBook()
    {
        $id = $this->request->getPost('id');

        if (!$id) return redirect()->to('/peminjaman');

        $this->peminjamanModel->update($id, [
            'status'      => 'kembali',
            'tgl_kembali' => date('Y-m-d')
        ]);

        session()->setFlashdata('pesan', 'Buku berhasil dikembalikan');
        return redirect()->to('/peminjaman');
    }
}