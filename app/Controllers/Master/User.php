<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\M_user;

class User extends BaseController
{
    protected $M_user;

    public function __construct()
    {
        $this->M_user = new M_user();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Data Pengguna',
            'users' => $this->M_user->findAll()
        ];

        return view('master/user/index', $data);
    }

    public function create()
    {
        // Only allow super_admin to access the create user page
        if (session()->get('role') !== 'super_admin') {
            session()->setFlashdata('error', 'Anda tidak memiliki izin untuk menambah pengguna.');
            return redirect()->to(base_url('master/user'));
        }

        $data = [
            'title' => 'Tambah Pengguna'
        ];

        return view('master/user/create', $data);
    }

    public function store()
    {
        // Prevent non-super_admin from creating users (defense-in-depth)
        if (session()->get('role') !== 'super_admin') {
            session()->setFlashdata('error', 'Anda tidak memiliki izin untuk menambah pengguna.');
            return redirect()->to(base_url('master/user'));
        }

        $this->M_user->insert([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to(base_url('master/user'))->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Pengguna',
            'user'  => $this->M_user->find($id)
        ];

        return view('master/user/edit', $data);
    }

    public function update($id)
    {
        $updateData = [
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('role')
        ];

        if ($this->request->getPost('password')) {
            $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->M_user->update($id, $updateData);

        return redirect()->to(base_url('master/user'))->with('success', 'User berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->M_user->delete($id);
        return redirect()->to(base_url('master/user'))->with('success', 'User berhasil dihapus!');
    }
}
