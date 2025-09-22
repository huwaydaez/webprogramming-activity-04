<?php

require_once "database.php";

class Book{
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $pubyear ="";

    protected $db;

    public function _construct(){
        $this->db = new Database();
    }

    public function addBook(){
        $sql = "INSERT INTO book (title, author, genre, pubyear) VALUE (:title, :author, :genre, :pubyear)";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":pubyear", $this->pubyear);

        return $query->execute();
    }

    public function viewBook(){
        $sql = "SELECT * FROM book ORDER BY name ASC";
        $query = $this->db->connect()->prepare($sql);

        if($query->execute(){
            return $query->fetchAll();
        }else{
            return null;
        }
        }   
    }
}