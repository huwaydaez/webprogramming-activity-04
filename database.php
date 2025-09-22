<?php

class Database{
    private $host = "localhost";
    private $username = "user";
    private $password = " ";
    private $dbname = "librarydb";
    
    protected $conn;

    public function connect(){
        $this->conn = new PDO("mysql:host=$this->host;dbname=$this->librarydb",$this->username,$this->password);

        return $this->conn;
    }
}

$obj = new Database();

var_dump($obj->connect());