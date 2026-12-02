<?php

namespace App\Controllers;

use App\Models\BukuModel;

class BukuController extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    public function index()
    {
        $data['bukus'] = $this->bukuModel
            ->orderBy('id_buku', 'DESC')
            ->findAll();

        return view('buku/index', $data);
    }

    public function create()
    {
        return view('buku/create');
    }

    public function store()
    {
        $rules = [
            'judul' => 'required|max_length[255]',
            'penulis' => 'required|max_length[255]',
            'tahun_terbit' =>
                'required|integer|greater_than_equal_to[1000]|less_than_equal_to[9999]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->bukuModel->insert([
            'judul' => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ]);

        return redirect()->to(site_url('buku'))
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(site_url('buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        return view('buku/edit', ['buku' => $buku]);
    }

    public function update($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(site_url('buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $rules = [
            'judul' => 'required|max_length[255]',
            'penulis' => 'required|max_length[255]',
            'tahun_terbit' =>
                'required|integer|greater_than_equal_to[1000]|less_than_equal_to[9999]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->bukuModel->update($id, [
            'judul' => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ]);

        return redirect()->to(site_url('buku'))
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function delete($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to(site_url('buku'))
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $this->bukuModel->delete($id);

        return redirect()->to(site_url('buku'))
            ->with('success', 'Buku berhasil dihapus.');
    }
}