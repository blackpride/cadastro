<?php
include "conect.php";
$nome = $_POST ['nome'];
$email = $_POST ['email'];
$senha = $_POST ['senha'];

//verificar usuario//


$verify = "SELECT * FROM cadastro WHERE email = '$email' ";
$result = mysqli_query($con,$verify);
if(mysqli_num_rows($result) > 0){
    echo "email ja cadastrado";
}else{
    $sql = "INSERT INTO cadastro(nome,email,senha) values('$nome','$email','$senha')";
}

if(mysql_query($con,$sql)){
    echo "cadastrado com sucesso";
}else{
    echo "Erro: " . mysqli_error($con);
}

?>
