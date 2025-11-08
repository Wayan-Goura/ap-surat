<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\SuratSkakModel;

class SuratSkakController extends BaseController
{
    protected $suratModel;

    public function __construct()
    {
        $this->suratModel = new SuratSkakModel();
    }

    public function index()
    {
        $data['surat'] = $this->suratModel->findAll();
        return view('user/surat_skak/index', $data);
    }

    public function create()
    {
        return view('user/surat_skak/create');
    }

    public function store()
    {
        $this->suratModel->save([
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'nim' => $this->request->getPost('nim'),
            'fakultas' => $this->request->getPost('fakultas'),
            'prodi' => $this->request->getPost('prodi'),
            'keperluan' => $this->request->getPost('keperluan'),
        ]);

        return redirect()->to('/user/surat_skak')->with('success', 'Surat berhasil dibuat');
    }

    public function edit($id)
    {
        $data['surat'] = $this->suratModel->find($id);
        return view('user/surat_skak/edit', $data);
    }

    public function update($id)
    {
        $this->suratModel->update($id, [
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'nim' => $this->request->getPost('nim'),
            'fakultas' => $this->request->getPost('fakultas'),
            'prodi' => $this->request->getPost('prodi'),
            'keperluan' => $this->request->getPost('keperluan'),
        ]);

        return redirect()->to('/user/surat_skak')->with('success', 'Surat berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->suratModel->delete($id);
        return redirect()->to('/user/surat_skak')->with('success', 'Surat berhasil dihapus');
    }
}
