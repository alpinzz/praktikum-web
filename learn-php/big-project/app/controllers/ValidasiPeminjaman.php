<?php


class ValidasiPeminjaman extends Controller
{
    public function index()
    {
        $this->view('includes/header-admin');
        $this->view('includes/admin-navbar');
        $this->view('admin/validasi-peminjaman');
        $this->view('includes/footer-admin');
    }
}
