<?php
require_once "auth.php";
require_once "conn.php";

if (isset($_GET["id"])) {
  $id = (int)$_GET["id"];
  $stm = $conn->prepare("DELETE FROM etudiants WHERE id_etudiant = :id");
  $stm->execute([":id" => $id]);
}

header("Location: acceuill.php");
exit;