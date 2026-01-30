<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login-candidat.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? 'Utilisateur'; 
$user_email = $_SESSION['user_email'] ?? ''; 

// Requête : On exclut les candidatures masquées par le candidat
$sql = "SELECT c.*, o.Titre 
        FROM candidatures c 
        JOIN offre_emploi o ON c.job_id = o.id_offre 
        WHERE c.email = :email AND c.masquer_candidat = 0 
        ORDER BY c.date_postulation DESC";

$notifications = 0; 
$mes_candidatures = [];

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $user_email]); 
    $mes_candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($mes_candidatures as $c) {
        if ($c['statut'] !== 'En attente') {
            $notifications++;
        }
    }
} catch (PDOException $e) {
    $mes_candidatures = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | <?= htmlspecialchars($user_name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .rounded-4 { border-radius: 1rem !important; }
        .card-job { transition: all 0.3s ease; border-left: 5px solid transparent; }
        .card-job:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.1)!important; }
        .status-acceptee { border-left-color: #198754; }
        .status-refusee { border-left-color: #dc3545; }
        .status-attente { border-left-color: #ffc107; }
        .progress { height: 8px; background-color: #e9ecef; border-radius: 10px; }
        .step-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; color: #adb5bd; }
        .step-active { color: #0d6efd; }
        .comment-box { background-color: #f8f9fa; border-radius: 10px; border-left: 3px solid #dee2e6; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <i class="bi bi-briefcase-fill me-2"></i>RECRUT'PORTAL
        </a>
        <div class="d-flex align-items-center">
            <?php if($notifications > 0): ?>
                <span class="badge rounded-pill bg-danger me-3" title="Nouvelles mises à jour">
                    <i class="bi bi-bell-fill"></i> <?= $notifications ?>
                </span>
            <?php endif; ?>
            <a href="index.php" class="btn btn-sm btn-outline-primary me-2">Offres</a>
            <a href="logout.php" class="btn btn-danger btn-sm rounded-pill">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (isset($_GET['pwd'])): ?>
        <?php if ($_GET['pwd'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Mot de passe mis à jour ! Un e-mail de confirmation vous a été envoyé.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['pwd'] == 'error'): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> L'ancien mot de passe est incorrect.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['pwd'] == 'too_short'): ?>
            <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i> Le mot de passe doit contenir au moins 8 caractères.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['hidden'])): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i> La notification a été masquée.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card p-4 text-center border-0 shadow-sm rounded-4 mb-4">
                <div class="mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 5rem;"></i>
                </div>
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($user_name); ?></h4>
                <p class="text-muted small"><?= htmlspecialchars($user_email); ?></p>
                <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">Candidat Actif</div>
            </div>

            <div class="card p-4 border-0 shadow-sm rounded-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2"></i>Sécurité du compte</h6>
                <form action="change_pwd_query.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Ancien mot de passe</label>
                        <input type="password" name="old_pwd" class="form-control form-control-sm rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nouveau mot de passe</label>
                        <input type="password" name="new_pwd" class="form-control form-control-sm rounded-3" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">Mettre à jour</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <h5 class="fw-bold mb-4">Suivi de mes postulations</h5>
            
            <?php if (empty($mes_candidatures)): ?>
                <div class="card border-0 shadow-sm p-5 text-center rounded-4">
                    <i class="bi bi-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                    <p class="text-muted">Aucune candidature active à afficher.</p>
                </div>
            <?php else: ?>
                <?php foreach ($mes_candidatures as $can): ?>
                    <?php 
                        $progression = 33; 
                        $statusClass = 'bg-warning text-dark';
                        $borderClass = 'status-attente';

                        if ($can['statut'] == 'Acceptée') { 
                            $progression = 100; 
                            $statusClass = 'bg-success text-white'; 
                            $borderClass = 'status-acceptee'; 
                        } elseif ($can['statut'] == 'Refusée') { 
                            $progression = 100; 
                            $statusClass = 'bg-danger text-white'; 
                            $borderClass = 'status-refusee'; 
                        }
                    ?>
                    <div class="card mb-4 border-0 shadow-sm rounded-4 card-job <?= $borderClass; ?>">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($can['Titre']); ?></h5>
                                    <span class="text-muted small">Postulé le <?= date('d/m/Y', strtotime($can['date_postulation'])); ?></span>
                                </div>
                                <span class="badge <?= $statusClass; ?> px-3 py-2 rounded-pill shadow-sm">
                                    <?= htmlspecialchars($can['statut']); ?>
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="step-label step-active">Envoyé</span>
                                <span class="step-label <?= ($progression >= 66) ? 'step-active' : '' ?>">Examen</span>
                                <span class="step-label <?= ($progression == 100) ? 'step-active' : '' ?>">Décision</span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar progress-bar-striped progress-bar-animated <?= ($can['statut'] == 'Refusée') ? 'bg-secondary' : ($can['statut'] == 'Acceptée' ? 'bg-success' : 'bg-primary') ?>" 
                                     style="width: <?= $progression ?>%"></div>
                            </div>

                            <?php if (!empty($can['commentaire'])): ?>
                                <div class="comment-box p-3 mb-3 small italic text-muted">
                                    <i class="bi bi-chat-left-dots me-2 text-primary"></i>
                                    <strong>Note du recruteur :</strong> "<?= htmlspecialchars($can['commentaire']) ?>"
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="badge bg-light text-secondary border fw-normal">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> <?= htmlspecialchars($can['cv']); ?>
                                </span>
                                
                                <div class="btn-group">
                                    <?php if ($can['statut'] == 'En attente'): ?>
                                        <a href="supprimer_candidature.php?id=<?= $can['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger border-0" 
                                           onclick="return confirm('Annuler cette postulation ?');">
                                            <i class="bi bi-trash3 me-1"></i> Retirer
                                        </a>
                                    <?php else: ?>
                                        <a href="masquer_notification.php?id=<?= $can['id']; ?>" 
                                           class="btn btn-sm btn-outline-secondary border-0">
                                            <i class="bi bi-eye-slash me-1"></i> Masquer
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>