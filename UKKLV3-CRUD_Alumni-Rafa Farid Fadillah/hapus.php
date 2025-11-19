<?php 
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval(value: $_GET['id']);

    mysqli_query(mysql: $conn, query: "DELETE FROM alumni WHERE Id_Alumni = $id");

    mysqli_query(mysql: $conn, query: "SET @num := 0");
    mysqli_query(mysql: $conn, query: "UPDATE alumni SET Id_Alumni = @num + 1 ORDER BY id_Alumni");
     mysqli_query(mysql: $conn, query: "ALTER TABLE alumni AUTO_INCREMENT = 1");
}
    header("Location: index.php");
    exit;
   