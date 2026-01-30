<?php
session_start();
// Si l'utilisateur est déjà connecté, on l'envoie direct sur son profil
if (isset($_SESSION['user_id'])) {
    header('Location: profil-candidat.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Candidat | JobPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">Connexion</h3>
                    <p class="text-muted small">Accédez à votre espace candidat</p>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger small">Email ou mot de passe incorrect.</div>
                <?php endif; ?>

                <form action="login_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Se connecter</button>
                </form>

                <div class="text-center mt-4">
                    <p class="small mb-0">Pas encore de compte ?</p>
                    <a href="register-candidat.php" class="fw-bold text-decoration-none">Créer un compte candidat</a>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="index.php" class="text-muted small text-decoration-none">← Retour à l'accueil</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>