<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    include("connect.php");
    $sql = "DELETE FROM books WHERE id = $id";
    if(mysqli_query($conn,$sql)){
        $result = mysqli_query($conn, "SELECT MAX(id) as max_id FROM books");
        $row = mysqli_fetch_assoc($result);
        $maxId = $row['max_id'];
        $nextId = $maxId + 1;
        
        mysqli_query($conn, "ALTER TABLE books AUTO_INCREMENT = $nextId");
        
        session_start();
        $_SESSION["delete"] = "Book Deleted Successfully";
        header("Location:index.php");
    }
}
?>