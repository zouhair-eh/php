<?php
// inscription.php
session_start();
require "conn.php";

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";

    if ($email === "" || $pass === "") {
        $err = "Veuillez remplir tous les champs.";
    } else {
        // واش email كاين من قبل؟
        $chk = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $chk->execute([":email" => $email]);
        $exists = $chk->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            $err = "Cet email existe déjà.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $ins = $conn->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
            $ok = $ins->execute([
                ":email" => $email,
                ":password" => $hash
            ]);

            if ($ok) {
                header("Location: login.php");
                exit;
            } else {
                $err = "Erreur d'inscription.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Inscription</h1>

                    <?php if ($err !== ""): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Créer un compte</button>

                        <div class="mt-3 text-center">
                            <a href="login.php">J’ai déjà un compte</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
