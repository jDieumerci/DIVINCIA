<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte | JobPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 card shadow p-4">
                <h4 class="text-center mb-4">Inscription Candidat</h4>
                <form action="register_process.php" method="POST">
                    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom complet" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
                    <button type="submit" class="btn btn-primary w-100">Créer mon compte</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login-candidat.php" class="small text-muted">Déjà inscrit ? Connexion</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>