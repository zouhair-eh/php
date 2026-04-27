<?php
require_once "auth.php";
require_once "conn.php";

if (!isset($_GET["id"])) {
    header("Location: acceuill.php");
    exit;
}

$id = (int)$_GET["id"];
$stm = $conn->prepare("SELECT * FROM etudiants WHERE id_etudiant = :id");
$stm->execute([":id" => $id]);
$LigneEtu = $stm->fetch(PDO::FETCH_ASSOC);

if (!$LigneEtu) {
    header("Location: acceuill.php");
    exit;
}

$dev = "";
$des = "";
$res = "";
$manag = "";

if ($LigneEtu['filiere'] == "Développement Digital") {
    $dev = "selected";
} elseif ($LigneEtu['filiere'] == "Digital Design") {
    $des = "selected";
} elseif ($LigneEtu['filiere'] == "Réseaux & Sécurité") {
    $res = "selected";
} elseif ($LigneEtu['filiere'] == "Management Hôtelier") {
    $manag = "selected";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
        }

        .card {
            border: none;
            border-radius: 16px;
        }

        .shadow-soft {
            box-shadow: 0 12px 28px rgba(0, 0, 0, .08);
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <!-- Card -->
                <div class="card shadow-soft">
                    <div class="card-body p-4 p-md-5">

                        <h1 class="h4 mb-2">Modifier un étudiant</h1>
                        <p class="text-muted mb-4">
                            Mettre à jour les informations de l’étudiant
                        </p>
                       
                        <!-- action vers PHP -->
                        <form action="" method="POST" class="needs-validation" novalidate>

                            <!-- ID caché -->
                            <input type="hidden" name="id_etudiant" value="<?php echo (int)$LigneEtu['id_etudiant']; ?>">

                            <!-- CIN -->
                            <div class="mb-3">
                                <label for="cin_etudiant" class="form-label">CIN</label>
                                <input type="text" class="form-control" id="cin_etudiant" name="cin_etudiant"
                                    value="<?php echo htmlspecialchars($LigneEtu['cin_etudiant']); ?>" required readonly>
                                <div class="invalid-feedback">Veuillez saisir le CIN.</div>
                            </div>

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom_etudiant" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom_etudiant" name="nom_etudiant"
                                    value="<?php echo htmlspecialchars($LigneEtu['nom_etudiant']); ?>" required readonly>
                                <div class="invalid-feedback">Veuillez saisir le nom.</div>
                            </div>

                            <!-- Prénom -->
                            <div class="mb-3">
                                <label for="prenom_etudiant" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom_etudiant" name="prenom_etudiant"
                                    value="<?php echo htmlspecialchars($LigneEtu['prenom_etudiant']); ?>" required readonly>
                                <div class="invalid-feedback">Veuillez saisir le prénom.</div>
                            </div>

                            <!-- Filière -->
                            <div class="mb-4">

                            
                               
                                <label for="filiere" class="form-label">Filière</label>
                                <select class="form-select" id="filiere" name="filiere" required disabled>
                                    <option value="Développement Digital" <?php echo $dev; ?>>Développement Digital</option>
                                    <option value="Digital Design" <?php echo $des; ?>>Digital Design</option>
                                    <option value="Réseaux & Sécurité" <?php echo $res; ?>>Réseaux & Sécurité</option>
                                    <option value="Management Hôtelier" <?php echo $manag; ?>>Management Hôtelier</option>
                                </select>
                                <div class="invalid-feedback">Veuillez choisir une filière.</div>
                            </div>

                            <!-- Boutons -->
                            <div class="d-flex gap-2">
                                <a href="acceuill.php" class="btn btn-primary px-4">
                                    Retour
                                </a>
                                
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Validation Bootstrap
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

</body>

</html>