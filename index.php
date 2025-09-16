<?php
$datos = [
  ["id" => 1, "nombre" => "Ana"],
  ["id" => 2, "nombre" => "Pedro"]
];



header('Content-Type: application/json'); // importante: indicamos que es JSON
echo json_encode($datos);                 // convertimos el array a JSON
?>
