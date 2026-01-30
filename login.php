<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Recruteur - JobPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: #f4f7f6; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Inter', sans-serif;
        }
        .login-card { 
            width: 100%; 
            max-width: 400px; 
            border: none; 
            border-radius: 15px; 
            transition: all 0.3s ease;
        }
        .login-card:hover { transform: translateY(-5px); }
        .form-control:focus { box-shadow: none; border-color: #0d6efd; }
        .btn-primary { border-radius: 8px; }
    </style>
</head>
<body>

<div class="card login-card shadow-lg p-4">
    <div class="text-center mb-4">
        <div class="bg-primary text-white d-inline-block p-3 rounded-circle mb-3">
            <i class="bi bi-shield-lock-fill fs-3"></i>
        </div>
        <h3 class="fw-bold">Espace Recruteur</h3>
        <p class="text-muted small">Accès réservé aux administrateurs</p>
    </div>
    
    <form id="loginForm">
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                <input type="email" id="username" class="form-control bg-light border-start-0" placeholder="ex: user2@beta.com" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                <input type="password" id="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
            </div>
        </div>
        
        <div id="errorMessage" class="alert alert-danger d-flex align-items-center small py-2" style="display:none !important;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>Identifiants incorrects. Réessayez.</div>
        </div>

        <button type="submit" id="loginBtn" class="btn btn-primary w-100 py-2 fw-bold mt-2">
            <span id="btnText">Se connecter</span>
            <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
        </button>
    </form>
    
    <div class="text-center mt-4">
        <a href="index.php" class="text-decoration-none small text-muted hover-primary">
            <i class="bi bi-arrow-left me-1"></i> Retour au site
        </a>
    </div>
</div>

<script src="login.js"></script>
</body>
</html>