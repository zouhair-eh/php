<?php
$serv="mysql:host=localhost:3307;dbname=vpi";
$user="root";
$pass="";

try{
    $conn=new PDO($serv,$user,$pass);
}catch(PDOException $e){
    echo "Erreur";
}

?>