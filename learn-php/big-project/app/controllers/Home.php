<?php

class Home extends Controller
{
    public function index()
    {
        $this->view('includes/header');
        $this->view('home/index');
        $this->view('includes/footer');
    }
}
