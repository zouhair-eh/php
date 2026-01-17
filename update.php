<?php
require "conn.php";
if (isset($_POST["id_etudiant"]) && isset($_POST["cin_etudiant"])  && isset($_POST["nom_etudiant"]) && isset($_POST["prenom_etudiant"]) && isset($_POST["filiere"]) ){
        
        $cin_etudiant=$_POST["cin_etudiant"];
        $nom_etudiant=$_POST["nom_etudiant"];
        $prenom_etudiant=$_POST["prenom_etudiant"];
        $filiere=$_POST["filiere"];
        $id = $_POST["id_etudiant"];
        $stm = $conn->prepare("update etudiants set cin_etudiant=:cin , nom_etudiant=:nom ,prenom_etudiant=:prenom , filiere=:filiere where id_etudiant=:id");
        if (

           $stm->execute([
               ":cin"=> $cin_etudiant,
               ":nom"=> $nom_etudiant,
               ":prenom"=> $prenom_etudiant,
               ":filiere"=> $filiere,
               ":id"=> $id,


           ]) == true
        ) {
            header("location:acceuill.php");
        }

}