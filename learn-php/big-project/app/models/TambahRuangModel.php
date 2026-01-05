<?php

class TambahRuangModel
{

    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }


    public function TambahRuang($data)
    {
        $query = "INSERT INTO rooms (nama_ruangan, gedung) VALUES (':nama', ':gedung')";

        $this->db->query($query);

        $this->db->bind('nama_ruangan', $data['name']);
        $this->db->bind('gedung', $data['place']);

        $this->db->execute();

        $this->db->count();
    }
}
