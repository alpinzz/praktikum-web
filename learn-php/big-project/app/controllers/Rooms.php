<?php

class Rooms extends Controller
{

    public function index()
    {

        $this->view('includes/header');
        $this->view('rooms/listRooms');
        $this->view('includes/footer');
    }
}
