<?php
$host = "localhost";
$user = "root";
$pass = "aluno";
$database = "login1";

$coon = new mysqli($host,$user,$pass,$database);
if($coon->connect_error){
    http_response_code(500);
    echo json_encode(["erro" => "falha na conexao"],
    JSON_UNESCAPED_UNICODE);
    exit();
}





