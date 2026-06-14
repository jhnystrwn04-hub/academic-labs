<?php namespace App\Controllers;

class AboutController extends BaseController {
    public function index() {
        $kModel = new \App\Models\KriteriaModel();
        return view('about/index', ['kriteria' => $kModel->findAll()]);
    }
}
