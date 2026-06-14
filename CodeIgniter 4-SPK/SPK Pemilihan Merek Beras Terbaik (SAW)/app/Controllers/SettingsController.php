<?php

namespace App\Controllers;

class SettingsController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Pengaturan Aplikasi'
        ];

        return view('settings/index', $data);
    }
}
