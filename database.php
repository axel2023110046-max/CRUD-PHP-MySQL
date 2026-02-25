<?php

$db = mysqli_connect('localhost', 'root', 'admin', 'crud'); 

if(!$db) {
    echo "Hubo un error de conexión: " . mysqli_connect_error();
    exit;
}