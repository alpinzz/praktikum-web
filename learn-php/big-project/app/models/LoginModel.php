<?php

class LoginModel
{

    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getLogin($username, $password)
    {
        $query = 'SELECT username, password FROM users WHERE username = :username AND password = :password';

        $this->db->query($query);

        $this->db->bind('username', $username);
        $this->db->bind('password', $password);
        $this->db->execute();

        return $this->db->resultSet();

        // $this->db->count();
    }
}
