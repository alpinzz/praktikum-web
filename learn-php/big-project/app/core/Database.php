<?php

class Database
{
    private $hostname = DB_HOST;
    private $username = DB_USER;
    private $password = DB_PASSOWORD;
    private $database = DB_DATABASE;

    private $db;
    private $sql;

    public function __construct()
    {
        $dsn = 'mysql:host=' . $this->hostname . ';dbname=' . $this->database;

        $option = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        try {
            $this->db = new PDO($dsn, $this->username, $this->password, $option);
        } catch (PDOException $error) {
            die($error->getMessage());
        }
    }


    public function query($query)
    {
        $this->sql = $this->db->prepare($query);
    }

    public function bind($param, $value, $type = null)
    {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
                    break;
            }
        }
        $this->sql->bindValue($param, $value, $type);
    }

    public function execute()
    {
        $this->sql->execute();
    }

    public function resultSet()
    {
        $this->execute();
        return $this->sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function single()
    {
        $this->execute();
        return $this->sql->fetch(PDO::FETCH_ASSOC);
    }

    public function count()
    {
        return $this->sql->rowCount();
    }
}
