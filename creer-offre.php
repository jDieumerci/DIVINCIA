<?php
session_start();
include 'db.php';
$message = ""; // Initialisation pour éviter le Warning (Image f6d5a2)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifie dans phpMyAdmin si c'est 'description' (minuscule) ou 'Description'
    // D'après l'erreur, 'Description' avec majuscule est faux.
    try {
        $stmt = $pdo->prepare("INSERT INTO offre_emploi (Titre, description, date_publication) VALUES (?, ?, NOW())");
        $stmt->execute([$_POST['titre'], $_POST['description']]);
        $message = "Offre publiée avec succès !";
    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier une offre | Recruteur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-form { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #444; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <a href="recruteur.php" class="btn btn-link text-decoration-none text-muted mb-3">
                <i class="bi bi-arrow-left"></i> Retour au Dashboard
            </a>

            <div class="card card-form p-4 p-md-5 bg-white">
                <h2 class="fw-bold mb-4 text-primary"><i class="bi bi-megaphone me-2"></i>Nouvelle Annonce</h2>
                
                <?php if($message): ?>
                    <div class="alert alert-danger"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Titre du poste</label>
                        <input type="text" name="titre" class="form-control form-control-lg" placeholder="ex: Développeur PHP Fullstack" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date de clôture (Optionnel)</label>
                        <input type="date" name="date_cloture" class="form-control">
                        <div class="form-text">L'offre restera visible jusqu'à cette date.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Description détaillée</label>
                        <textarea name="description" class="form-control" rows="8" placeholder="Missions, profil recherché, avantages..." required></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-check-circle me-2"></i> Publier l'offre
                        </button>
                        <a href="recruteur.php" class="btn btn-light btn-lg rounded-pill">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>