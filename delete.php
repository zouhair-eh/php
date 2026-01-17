<?php

require_once "conn.php";


if (isset($_GET["id"])) {
  $id=$_GET["id"];
  $stm = $conn->prepare("delete from etudiants where id_etudiant=:id") ;
    if($stm->execute([":id"=>$id])==true){
        header("location:acceuill.php");
    }
    

               
}