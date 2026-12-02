<?php

namespace App\Controllers;

use App\Models\PenjualanModel;

class Penjualan extends BaseController
{
    protected $penjualanModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
    }

    // READ: Menampilkan semua produk
    public function index()
    {
        $data = [
            'judul' => 'Manajemen Produk UMKM',
            'produk' => $this->penjualanModel
                ->orderBy('id_penjualan', 'DESC')
                ->findAll()
        ];

        return view('penjualan/index', $data);
    }

    // CREATE: Menampilkan form tambah
    public function tambah()
    {
        return view('penjualan/tambah', [
            'judul' => 'Tambah Produk UMKM'
        ]);
    }

    // CREATE: Menyimpan produk baru
    public function simpan()
    {
        $aturan = [
            'nama_produk' =>'max_length[100]',
            'kategori' => 'required|max_length[50]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->penjualanModel->insert([
            'nama_produk' => trim(
                $this->request->getPost('nama_produk')
            ),
            'kategori' => trim(
                $this->request->getPost('kategori')
            ),
            'stok' => (int) $this->request->getPost('stok')
        ]);

        return redirect()->to(site_url('/'))
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // UPDATE: Menampilkan form edit
    public function edit($id = null)
    {
        $produk = $this->penjualanModel->find($id);

        if (!$produk) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        return view('penjualan/edit', [
            'judul' => 'Edit Produk UMKM',
            'produk' => $produk
        ]);
    }

    // UPDATE: Menyimpan perubahan
    public function update($id = null)
    {
        $produk = $this->penjualanModel->find($id);

        if (!$produk) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $aturan = [
            'nama_produk' =>'max_length[100]',
            'kategori' => 'required|max_length[50]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->penjualanModel->update($id, [
            'nama_produk' => trim(
                $this->request->getPost('nama_produk')
            ),
            'kategori' => trim(
                $this->request->getPost('kategori')
            ),
            'stok' => (int) $this->request->getPost('stok')
        ]);

        return redirect()->to(site_url('/'))
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE: Menghapus produk
    public function hapus($id = null)
    {
        $produk = $this->penjualanModel->find($id);

        if (!$produk) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Produk tidak ditemukan.');
        }

        $this->penjualanModel->delete($id);

        return redirect()->to(site_url('/'))
            ->with('success', 'Produk berhasil dihapus.');
    }
}