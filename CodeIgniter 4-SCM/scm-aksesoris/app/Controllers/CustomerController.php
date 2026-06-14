<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Customer',
            'customers' => $this->customerModel->findAll()
        ];
        return view('customer/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Customer'];
        return view('customer/create', $data);
    }

    public function store()
    {
        $this->customerModel->save([
            'nama'   => $this->request->getPost('nama'),
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ]);

        return redirect()->to('/customers')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Customer',
            'customer' => $this->customerModel->find($id)
        ];
        return view('customer/edit', $data);
    }

    public function update($id)
    {
        $this->customerModel->update($id, [
            'nama'   => $this->request->getPost('nama'),
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ]);

        return redirect()->to('/customers')->with('success', 'Customer berhasil diubah.');
    }

    public function delete($id)
    {
        $this->customerModel->delete($id);
        return redirect()->to('/customers')->with('success', 'Customer berhasil dihapus.');
    }
}