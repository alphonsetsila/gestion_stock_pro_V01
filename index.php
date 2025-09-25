
<?php

include 'includes/config.php'; 

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     // Récupérer les données du formulaire
//     $username = $_POST['username'];
//     $password = $_POST['password'];
//     // Préparer et exécuter la requête
//     $stmt = $conn->prepare("SELECT * FROM admine WHERE username = ? ");
//     $stmt->bind_param('s', $username);
//     $stmt->execute();
//     $result = $stmt->get_result();
    
    
//     if ($result->num_rows > 0) {
//         // L'utilisateur existe
//         $enrg = $result->fetch_assoc();
        
//         if ( isset($password)){
//             $_SESSION['username'] = $username;
//             $_SESSION['PASSWORDS'] = $password;
//             header('Location: index.php');
//             exit();
//         }   
    
//     } else {
//         // L'utilisateur n'existe pas
//         $error = "Nom d'utilisateur ou mot de passe invalide";
//         echo "erreur";
//     }
// }
// // Vérifier la session pour un accès valide
// if (isset($_SESSION['username']) && isset($_SESSION['PASSWORDS'])) {
//     header('Location: index.php');
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - GestionStock Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e54c8;
            --primary-light: #6a6fd6;
            --secondary: #8f94fb;
            --success: #6cce7d;
            --light: #f8f9fe;
            --dark: #2c2f4c;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(78, 84, 200, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            border: none;
            color: white;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 84, 200, 0.4);
        }
        
        .login-logo {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">
                <i class="bi bi-box-seam"></i>
            </div>
            <h2>GestionStock Pro</h2>
            <p>Espace Administrateur</p>
        </div>
        
        <div class="login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <form id="login-form" class="login-form" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Nom d'utilisateur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-login mb-3">Se connecter</button>
            </form>
        </div>
    </div>

    <script>
            document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault(); // Empêche l'envoi du formulaire

            // Récupère les valeurs
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const errorMessage = document.getElementById('error-message');

            // Vérification des identifiants
            if(username === 'JwManjakarivo' && password === 'fity012') {
                // Redirection si correct
                window.location.href = 'accueil.php';
            } else {
                // Affiche l'erreur
                errorMessage.textContent = 'Identifiants incorrects !';
                errorMessage.style.display = 'block';
                
                // Réinitialise après 2 secondes
                setTimeout(() => {
                    errorMessage.style.display = 'none';
                }, 2000);
            }
        });
          </script> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>