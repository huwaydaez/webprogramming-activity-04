<?php

require_once "../classes/book.php";
$bookObj = new Book ();

$book = ["title"->"", "author"->"", "genre"->"", "pubyear"->""];
$errors = ["title"->"", "author"->"", "genre"->"", "pubyear"->""];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["pubyear"] = trim(htmlspecialchars($_POST["pubyear"]));

    if(empty($book["title"])){
        $errors["title"] = "Title is required";
    }

    if(empty($book["author"])){
        $errors["title"] = "Author is required";
    }

    if(empty($book["genre"])){
        $errors["genre"] = "Genre is required";
    }

    if(empty($book["pubyear"])){
        $errors["pubyear"] = "Publication year is required";
    }elseif($book["pubyear"]>2025){
        $errors["pubyear"] = "Year of publication cannot be from the future";
    }  

    if(empty(array_filter($errors))){
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->pubyear = $book["pubyear"];

        if($bookObj->addbook()){
            header("Location: viewbook.php")
        }else{
            echo "Failed.";
        }   
    }
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Add Book</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            label { display: block;}
            span, .error {
                color: red; margin: 0;
            }
        </style>
    </head>
    <body>
        <h1>Add book</h1>
        <form action="" method="post">
            <label for="">Field with <span>*</span> is required</label>
            <label for="title">Title<span>*</span></label>
            <input type="text" title="title" id="title" value="<?= $book["title"] ?>">
            <p class="error"></p><?= $errors["title"] ?></p>
            <label for="author">Author<span>*</span></label>
            <input type="text" title="author" id="author" value="<?= $book["author"] ?>">
            <p class="error"><?= $errors["author"] ?></p>

            <label for="genre">Genre<span>*</span></label>
            <select title="genre" id="genre">
                <option value="">Select Genre</option>
                <option value="Fantasy" <?= $book["genre"] == "Fantasy" ? "selected" : "" ?>>Fantasy</option>
                <option value="Science Fiction" <?= $book["genre"] == "Science Fiction" ? "selected" : "" ?>>Science Fiction</option>
                <option value="Mystery" <?= $book["genre"] == "Mystery" ? "selected" : "" ?>>Mystery</option>
            </select>
            <p class="error"><?= $errors["genre"] ?></p>


            <label for="pubyear">Publication Year<span>*</span></label>
            <input type="text" title="pubyear" id="pubyear" value="<?= $book["pubyear"] ?>">
            <p class="error"><?= $errors["pubyear"] ?></p>

            <button type="submit">Add Book</button>
        </form>
    </body>
</html>