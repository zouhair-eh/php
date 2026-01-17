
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
                <?php 
                require_once("conn.php");
                if ( isset($_GET["id"])) {
                    $id = $_GET["id"];
                    $sel = $conn->prepare(query: " SELECT * FROM etudiants where id_etudiant=:id");
                    $sel->execute([":id" => $id]);
                    $ligneEtudiant = $sel->fetch(mode: PDO::FETCH_ASSOC);
                      }
                ?>

                <!-- Card -->
                <div class="card shadow-soft">
                    <div class="card-body p-4 p-md-5">

                        <h1 class="h4 mb-2">Modifier un étudiant</h1>
                        <p class="text-muted mb-4">
                            Mettre à jour les informations de l’étudiant
                        </p>


                       
                        <!-- action vers PHP -->
                        <form action="update.php" method="POST" class="needs-validation" novalidate>

                            <!-- ID caché -->
                           <input type="hidden" name="id_etudiant" value="<?php echo $ligneEtudiant['id_etudiant']; ?>">

                            <!-- CIN -->
                            <div class="mb-3">
                                <label for="cin_etudiant" class="form-label">CIN</label>
                
                                    <input type="text" class="form-control" id="cin_etudiant" name="cin_etudiant"
       value="<?php echo $ligneEtudiant['cin_etudiant']; ?>" required>


                                <div class="invalid-feedback">Veuillez saisir le CIN.</div>
                            </div>

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom_etudiant" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom_etudiant" name="nom_etudiant"
                                    value="<?php echo $ligneEtudiant['nom_etudiant'];?>" required>
                                <div class="invalid-feedback">Veuillez saisir le nom.</div>
                            </div>

                            <!-- Prénom -->
                            <div class="mb-3">
                                <label for="prenom_etudiant" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom_etudiant" name="prenom_etudiant"
                                    value="<?php echo $ligneEtudiant['prenom_etudiant'];?>" required>
                                <div class="invalid-feedback">Veuillez saisir le prénom.</div>
                            </div>

                            <!-- Filière -->
                            <div class="mb-4">
                               <?php 
                                $dev="";$des="";$res="";$manag="";
                                if ($ligneEtudiant['filiere']=="Développement Digital"){
                                    $dev="selected";
                                }else if($ligneEtudiant['filiere']=="Digital Design"){
                                    $des="selected";
                                }else if($ligneEtudiant['filiere']=="Réseaux & Sécurité"){
                                    $res="selected";
                                }else if($ligneEtudiant['filiere']=="Management Hôtelier"){
                                    $manag="selected";
                                }


                            
                            
                            ?>
                                <label for="filiere" class="form-label">Filière</label>
                                <select class="form-select" id="filiere" name="filiere" required>
                                    <option <?php echo $dev; ?>  value="Développement Digital">Développement
                                        Digital</option>
                                    <option <?php echo $des; ?>  value="Digital Design">Digital Design</option>
                                    <option <?php echo $res; ?>  value="Réseaux & Sécurité">Réseaux & Sécurité</option>
                                    <option <?php echo $manag; ?>  value="Management Hôtelier">Management
                                        Hôtelier</option>
                                </select>
                                <div class="invalid-feedback">Veuillez choisir une filière.</div>
                            </div>

                            <!-- Boutons -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    Mettre à jour
                                </button>
                                <a href="acceuill.php" class="btn btn-outline-secondary px-4">
                                    Annuler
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