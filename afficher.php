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

                        <?php 
                            require_once("conn.php");

                            if(isset($_GET["id"])){
                                $id = $_GET["id"];
                                $stm = $conn->prepare("SELECT * FROM etudiants WHERE id_etudiant = :id ");

                                $stm->execute([":id"=>$id]);
                                $LigneEtu = $stm->fetch(PDO::FETCH_ASSOC);
                            }
                        ?>
                       
                        <!-- action vers PHP -->
                        <form action="" method="POST" class="needs-validation" novalidate>

                            <!-- ID caché -->
                            <input type="hidden" name="id_etudiant" value="">

                            <!-- CIN -->
                            <div class="mb-3">
                                <label for="cin_etudiant" class="form-label">CIN</label>
                                <input type="text" class="form-control" id="cin_etudiant" name="cin_etudiant"
                                    value="<?= ($LigneEtu['cin_etudiant']) ?>" required>
                                <div class="invalid-feedback">Veuillez saisir le CIN.</div>
                            </div>

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom_etudiant" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom_etudiant" name="nom_etudiant"
                                    value="<?= ($LigneEtu['nom_etudiant']) ?>"  required>
                                <div class="invalid-feedback">Veuillez saisir le nom.</div>
                            </div>

                            <!-- Prénom -->
                            <div class="mb-3">
                                <label for="prenom_etudiant" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom_etudiant" name="prenom_etudiant"
                                    value="<?= ($LigneEtu['prenom_etudiant']) ?>" required>
                                <div class="invalid-feedback">Veuillez saisir le prénom.</div>
                            </div>

                            <!-- Filière -->
                            <div class="mb-4">

                            
                               
                                <label for="filiere" class="form-label">Filière</label>
                                <select class="form-select" id="filiere" name="filiere" required>
                                    <option   value="Développement Digital" selected disabled>Développement Digital</option>
                                    <option <?php echo $des; ?> value="Digital Design" selected disabled>Digital Design</option>
                                    <option <?php echo $res; ?> value="Réseaux & Sécurité" selected disabled>Réseaux & Sécurité</option>
                                    <option <?php echo $manag; ?> value="Management Hôtelier" selected disabled>Management Hôtelier</option>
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