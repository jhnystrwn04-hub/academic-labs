<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KriteriaModel;

class AboutController extends BaseController
{
    public function index()
    {
        $kriteriaModel = new KriteriaModel();
        $kriteria = $kriteriaModel->orderBy('urutan', 'ASC')->findAll();

        $data = [
            'title'    => 'Tentang Metode Weighted Product (WP)',
            'kriteria' => $kriteria,
        ];

        return view('about/index', $data);
    }
}

