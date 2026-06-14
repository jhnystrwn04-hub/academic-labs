<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Data Kategori',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('category/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Kategori'];
        return view('category/create', $data);
    }

    public function store()
    {
        $this->categoryModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->to('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Kategori',
            'category' => $this->categoryModel->find($id)
        ];
        return view('category/edit', $data);
    }

    public function update($id)
    {
        $this->categoryModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->to('/categories')->with('success', 'Kategori berhasil diubah.');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}