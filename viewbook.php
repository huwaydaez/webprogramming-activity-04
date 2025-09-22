<?php

require_once "../classes/book.php";
$bookObj = new Book();

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>View books</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
    <body>
        <h1>Books in the library</h1>
        <a href="addbook.php">Add New Book</a>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Publication Year</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $books = $bookObj->viewBook();
                    if(!empty($books)){
                        foreach($books as $book){
                            echo "<tr>";
                            echo "<td>".$book["id"]."</td>";
                            echo "<td>".$book["title"]."</td>";
                            echo "<td>".$book["author"]."</td>";
                            echo "<td>".$book["genre"]."</td>";
                            echo "<td>".$book["pubyear"]."</td>";
                            echo "</tr>";
                        }
                    }else{
                        echo "<tr><td colspan='5'>No books found.</td></tr>";
                    }
                ?>
            </tbody>
        </table>
    </body>
</html>