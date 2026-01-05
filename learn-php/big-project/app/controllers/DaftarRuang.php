<?php


class DaftarRuang extends Controller
{
    public function index()
    {

        $data['getAllRooms'] = $this->model('RoomsListModel')->getAllRooms();

        $this->view('includes/header-admin');
        $this->view('includes/admin-navbar');
        $this->view('admin/daftar-ruang', $data);
        $this->view('includes/footer-admin');
    }
}
