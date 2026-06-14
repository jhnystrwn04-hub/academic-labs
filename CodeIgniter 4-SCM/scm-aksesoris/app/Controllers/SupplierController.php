<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Supplier',
            'suppliers' => $this->supplierModel->findAll()
        ];
        return view('supplier/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Supplier'];
        return view('supplier/create', $data);
    }

    public function store()
    {
        $this->supplierModel->save([
            'nama'   => $this->request->getPost('nama'),
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ]);

        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Supplier',
            'supplier' => $this->supplierModel->find($id)
        ];
        return view('supplier/edit', $data);
    }

    public function update($id)
    {
        $this->supplierModel->update($id, [
            'nama'   => $this->request->getPost('nama'),
            'no_hp'  => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ]);

        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil diubah.');
    }

    public function delete($id)
    {
        $this->supplierModel->delete($id);
        return redirect()->to('/suppliers')->with('success', 'Supplier berhasil dihapus.');
    }
}