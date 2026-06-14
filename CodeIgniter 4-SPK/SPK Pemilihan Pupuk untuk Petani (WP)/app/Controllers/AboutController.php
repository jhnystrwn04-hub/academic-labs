<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AboutController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tentang Metode SPK WP'
        ];

        return view('about/index', $data);
    }
}
