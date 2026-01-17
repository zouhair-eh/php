<?php


// login.php
session_start();

// If already logged in, redirect to acceuill.php
if (isset($_SESSION['user_id'])) {
    header('Location: acceuill.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'conn.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: acceuill.php');
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        } catch (PDOException $e) {
            $error = 'Une erreur est survenue. Veuillez réessayer.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            padding: 40px 35px;
        }
        
        h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 35px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
            outline: none;
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        input.error {
            border-color: #f44336;
        }
        
        input.error:focus {
            box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1);
        }
        
        .error-message {
            color: #f44336;
            font-size: 13px;
            margin-top: 6px;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 14px;
            padding: 5px;
            user-select: none;
        }
        
        .toggle-password:hover {
            color: #333;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            border-left: 4px solid #f44336;
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-login:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }
        
        .btn-login:disabled {
            background: #cccccc;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
            }
            
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Connexion</h1>
        <p class="subtitle">Connectez-vous à votre compte</p>
        
        <?php if ($error): ?>
            <div class="alert-error" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form id="loginForm" method="POST" action="" novalidate>
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    aria-describedby="emailError"
                    aria-required="true"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
                <div id="emailError" class="error-message" aria-live="polite"></div>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        aria-describedby="passwordError"
                        aria-required="true"
                    >
                    <button 
                        type="button" 
                        class="toggle-password" 
                        id="togglePassword"
                        aria-label="Afficher le mot de passe"
                    >
                        Afficher
                    </button>
                </div>
                <div id="passwordError" class="error-message" aria-live="polite"></div>
            </div>
            
            <button type="submit" class="btn-login" id="submitBtn" disabled>
                Se connecter
            </button>
        </form>
    </div>
    
    <script>
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const submitBtn = document.getElementById('submitBtn');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const togglePassword = document.getElementById('togglePassword');
        
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validatePassword(password) {
            return password.length >= 8;
        }
        
        function checkFormValidity() {
            const emailValid = validateEmail(emailInput.value.trim());
            const passwordValid = validatePassword(passwordInput.value);
            
            submitBtn.disabled = !(emailValid && passwordValid);
        }
        
        function showError(input, errorElement, message) {
            input.classList.add('error');
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
        
        function clearError(input, errorElement) {
            input.classList.remove('error');
            errorElement.textContent = '';
            errorElement.classList.remove('show');
        }
        
        emailInput.addEventListener('blur', function() {
            const email = this.value.trim();
            if (email === '') {
                showError(emailInput, emailError, 'L\'adresse email est requise.');
            } else if (!validateEmail(email)) {
                showError(emailInput, emailError, 'Veuillez entrer une adresse email valide.');
            } else {
                clearError(emailInput, emailError);
            }
            checkFormValidity();
        });
        
        emailInput.addEventListener('input', function() {
            if (emailError.classList.contains('show')) {
                const email = this.value.trim();
                if (email !== '' && validateEmail(email)) {
                    clearError(emailInput, emailError);
                }
            }
            checkFormValidity();
        });
        
        passwordInput.addEventListener('blur', function() {
            const password = this.value;
            if (password === '') {
                showError(passwordInput, passwordError, 'Le mot de passe est requis.');
            } else if (!validatePassword(password)) {
                showError(passwordInput, passwordError, 'Le mot de passe doit contenir au moins 8 caractères.');
            } else {
                clearError(passwordInput, passwordError);
            }
            checkFormValidity();
        });
        
        passwordInput.addEventListener('input', function() {
            if (passwordError.classList.contains('show')) {
                const password = this.value;
                if (password !== '' && validatePassword(password)) {
                    clearError(passwordInput, passwordError);
                }
            }
            checkFormValidity();
        });
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Afficher' : 'Masquer';
            this.setAttribute('aria-label', type === 'password' ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
        });
        
        form.addEventListener('submit', function(e) {
            const emailValid = validateEmail(emailInput.value.trim());
            const passwordValid = validatePassword(passwordInput.value);
            
            if (!emailValid) {
                e.preventDefault();
                showError(emailInput, emailError, 'Veuillez entrer une adresse email valide.');
            }
            
            if (!passwordValid) {
                e.preventDefault();
                showError(passwordInput, passwordError, 'Le mot de passe doit contenir au moins 8 caractères.');
            }
        });
        
        checkFormValidity();
    </script>
</body>
</html>