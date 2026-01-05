<?php

class Dashboard extends Controller
{
    public function index()
    {

        $data['peminjamanTerbaru'] = $this->model('RoomsModel')->peminjamanTerbaru();

        $this->view('includes/header-admin');
        $this->view('includes/admin-navbar');
        $this->view('admin/index', $data);
        $this->view('includes/footer-admin');
    }
}
