<?php
require_once "auth.php";
require_once "conn.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: acceuill.php");
    exit;
}

$cin_etudiant = trim($_POST["cin_etudiant"] ?? "");
$nom_etudiant = trim($_POST["nom_etudiant"] ?? "");
$prenom_etudiant = trim($_POST["prenom_etudiant"] ?? "");
$filiere = trim($_POST["filiere"] ?? "");

if ($cin_etudiant === "" || $nom_etudiant === "" || $prenom_etudiant === "" || $filiere === "") {
    header("Location: acceuill.php?etat=0");
    exit;
}

$stm = $conn->prepare("INSERT INTO etudiants (cin_etudiant, nom_etudiant, prenom_etudiant, filiere) VALUES (:cin_etudiant, :nom_etudiant, :prenom_etudiant, :filiere)");
$ok = $stm->execute([
    ":cin_etudiant" => $cin_etudiant,
    ":nom_etudiant" => $nom_etudiant,
    ":prenom_etudiant" => $prenom_etudiant,
    ":filiere" => $filiere
]);

if ($ok) {
    header("Location: acceuill.php?etat=1");
    exit;
}

header("Location: acceuill.php?etat=0");
exit;
?>