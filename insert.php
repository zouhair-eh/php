<?php 
    require_once "conn.php";
    if(isset($_POST["cin_etudiant"]) && isset($_POST["nom_etudiant"]) && isset($_POST["prenom_etudiant"])  && isset($_POST["filiere"]) ){
       { $cin_etudiant=$_POST["cin_etudiant"];
        $nom_etudiant=$_POST["nom_etudiant"];
        $prenom_etudiant=$_POST["prenom_etudiant"];
        $filiere=$_POST["filiere"];}
        $stm=$conn->prepare("insert into etudiants(cin_etudiant,nom_etudiant,prenom_etudiant,filiere) values(:cin_etudiant,:nom_etudiant,:prenom_etudiant,:filiere)");
        $verif=$stm->execute([":cin_etudiant"=>$cin_etudiant,":nom_etudiant"=>$nom_etudiant,":prenom_etudiant"=>$prenom_etudiant,":filiere"=>$filiere]);
        if($verif==true){
            header("location:acceuill.php?etat=1");
        }
    }

?>