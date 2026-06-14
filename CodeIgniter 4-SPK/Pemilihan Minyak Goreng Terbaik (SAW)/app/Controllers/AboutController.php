<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KriteriaModel;

class AboutController extends BaseController
{
    protected $kriteriaModel;

    public function __construct()
    {
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Tentang Metode SAW',
            'kriteria' => $this->kriteriaModel->orderBy('urutan', 'ASC')->findAll()
        ];
        return view('about/index', $data);
    }
}
