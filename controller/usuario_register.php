<?php

var_dump($_FILES);


$carpetaDestino='../img/perfil';

if(!file_exists($carpetaDestino)){
    mkdir($carpetaDestino, 0777, true);
}


$nombre=$_POST['nombre'];
$rutaImagen='../img/perfil/' . $nombre . '-' . basename($_FILES['foto']['name']);
$rutaImagenBD='./img/perfil/' . $nombre . '-' . basename($_FILES['foto']['name']);

if (move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaImagen)) {
    echo "Foto copiada correctamente";
    insertarUsuario($rutaImagenBD);
} else {
    echo "ERROR al copiar la foto.";
    insertarUsuario(null);
}


if (empty($_FILES['foto']['name'])){
    echo "No subiste foto";
}


