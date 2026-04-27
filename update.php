<?php
require_once "auth.php";
require_once "conn.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: acceuill.php");
    exit;
}

if (isset($_POST["id_etudiant"], $_POST["cin_etudiant"], $_POST["nom_etudiant"], $_POST["prenom_etudiant"], $_POST["filiere"])) {
    $cin_etudiant = trim($_POST["cin_etudiant"]);
    $nom_etudiant = trim($_POST["nom_etudiant"]);
    $prenom_etudiant = trim($_POST["prenom_etudiant"]);
    $filiere = trim($_POST["filiere"]);
    $id = (int)$_POST["id_etudiant"];

    $stm = $conn->prepare("UPDATE etudiants SET cin_etudiant = :cin, nom_etudiant = :nom, prenom_etudiant = :prenom, filiere = :filiere WHERE id_etudiant = :id");
    $ok = $stm->execute([
        ":cin" => $cin_etudiant,
        ":nom" => $nom_etudiant,
        ":prenom" => $prenom_etudiant,
        ":filiere" => $filiere,
        ":id" => $id,
    ]);

    if ($ok) {
        header("Location: acceuill.php");
        exit;
    }
}

header("Location: acceuill.php");
exit;