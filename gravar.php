<?php
    // echo "hello world!";
    $texto = $_POST["texto"];
    // $texto = $_GET["texto"];


    echo "meu texto: $texto";

    header("Location: http://localhost/projects/php/formulario.php?status=success");
    die();