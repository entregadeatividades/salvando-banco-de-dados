<?php
    include_once("database.php");

    $product = $_POST['product'];
    $newProduct = "INSERT INTO products(name) VALUES('$product')";

    if (!mysqli_query($connection, $newProduct)) {
        die("Erro ao criar produto: " . mysqli_error($database));
    }
    echo "Produto criado com sucesso";

?>