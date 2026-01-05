<?php


class DaftarPeminjaman extends Controller
{
    public function index()
    {
        $this->view('includes/header-admin');
        $this->view('includes/admin-navbar');
        $this->view('admin/daftar-peminjaman');
        $this->view('includes/footer-admin');
    }
}
