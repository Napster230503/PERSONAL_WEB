<?php

namespace App\Controllers\admin_side\admin_experience;

use App\Controllers\BaseController;
use App\Models\admin_side\admin_experience\model_experience;
use CodeIgniter\Database\Exceptions\DatabaseException;

class controller_experience extends BaseController
{
    protected model_experience $experienceModel;

    public function __construct()
    {
        $this->experienceModel = new model_experience();
    }

    public function index()
    {
        $data = [
            'title'      => 'Manage Experience',
            'experience' => $this->experienceModel->findAll(),
        ];

        return view('admin_side/admin_experience/admin_experience', $data);
    }

    public function save()
    {
        return $this->persist();
    }

    public function update(string $id)
    {
        return $this->persist($id);
    }

    public function delete(string $id)
    {
        $redirect = redirect()->to(base_url('admin/experience'));

        try {
            if (! $this->experienceModel->delete($id)) {
                return $redirect->with('error', 'Pengalaman gagal dihapus. Silakan coba lagi.');
            }

            if ($this->experienceModel->affectedRows() === 0) {
                return $redirect->with('error', 'Pengalaman tidak ditemukan atau sudah dihapus.');
            }
        } catch (DatabaseException) {
            return $redirect->with('error', 'Pengalaman gagal dihapus. Silakan coba lagi.');
        }

        return $redirect->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function persist(?string $id = null)
    {
        $redirect = redirect()->to(base_url('admin/experience'));
        $data = [];

        foreach (['tgl_mulai', 'tgl_akhir', 'nama_instansi', 'jabatan', 'deskripsi'] as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null && ! is_string($value)) {
                return $redirect->with('error', 'Isian pengalaman tidak valid.');
            }

            $data[$field] = trim((string) $value);
        }

        if (implode('', $data) === '') {
            return $redirect->with('error', 'Isi setidaknya satu kolom pengalaman.');
        }

        try {
            $saved = $id === null
                ? $this->experienceModel->insert($data) !== false
                : $this->experienceModel->update($id, $data);

            if (! $saved) {
                return $redirect->with('error', 'Pengalaman gagal disimpan. Silakan coba lagi.');
            }

            if ($id !== null && $this->experienceModel->affectedRows() === 0 && $this->experienceModel->find($id) === null) {
                return $redirect->with('error', 'Pengalaman yang ingin diedit tidak ditemukan.');
            }
        } catch (DatabaseException) {
            return $redirect->with('error', 'Pengalaman gagal disimpan. Silakan coba lagi.');
        }

        return $redirect->with('success', $id === null ? 'Pengalaman berhasil ditambahkan.' : 'Pengalaman berhasil diperbarui.');
    }
}
