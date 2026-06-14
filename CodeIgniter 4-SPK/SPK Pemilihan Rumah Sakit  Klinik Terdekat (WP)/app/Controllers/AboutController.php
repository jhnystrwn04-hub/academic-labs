<?php

namespace App\Controllers;

class AboutController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tentang Metode Weighted Product'
        ];
        return view('about/index', $data);
    }
}
