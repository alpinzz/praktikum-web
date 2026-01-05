<?php


class RoomsListModel
{


    private $table = 'rooms';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllRooms()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }
}
