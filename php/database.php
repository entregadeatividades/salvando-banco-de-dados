<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $database = "products";

    $connection = mysqli_connect($server, $user, $password, $database);
    if (!$connection) {
        die("Erro: ".mysqli_connect_error());
    }
?>