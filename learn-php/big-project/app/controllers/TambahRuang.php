<?php

class TambahRuang extends Controller
{
    public function index()
    {
        $this->view('includes/header-admin');
        $this->view('includes/admin-navbar');
        $this->view('admin/tambah-ruang');
        $this->view('includes/footer-admin');
    }

    public function tambah()
    {
        if ($this->model('TambahRuangModel')->tambahRuang($_POST) > 0) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }
}
