<?php
session_start();
include 'db.php'; 

// États de connexion et rôles
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : "Mon Profil";
$is_recruiter = (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 1);

try {
    // On récupère uniquement les offres NON ARCHIVÉES
    $stmt = $pdo->query("SELECT * FROM offre_emploi WHERE archive = 0 ORDER BY created_at DESC");
    $offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $offres = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMPLOI-PUBLIC.pro | Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .hero-section { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; padding: 60px 0; border-bottom: 5px solid #ffc107; }
        .job-card { transition: all 0.3s ease; border: none; border-radius: 16px; background: white; }
        .job-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
        .description-text { font-size: 0.95rem; line-height: 1.6; color: #475569; }
        .badge-date { font-size: 0.75rem; background-color: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .navbar { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .rounded-4 { border-radius: 1rem !important; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-briefcase-fill text-warning me-2"></i>EMPLOI-PUBLIC.pro
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link active" href="index.php">Accueil</a></li>
                
                <?php if ($is_recruiter): ?>
                <li class="nav-item ms-lg-2">
                    <a class="nav-link text-warning fw-bold border border-warning rounded-pill px-3 py-1 mt-2 mt-lg-0" href="recruteur.php">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard Recruteur
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <?php if ($is_logged_in): ?>
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm rounded-pill dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($user_name); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li><a class="dropdown-item" href="profil-candidat.php"><i class="bi bi-person me-2"></i>Mon Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="btn btn-warning btn-sm rounded-pill px-4 fw-bold" href="login-candidat.php">Connexion</a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">Trouvez votre prochain défi dans le secteur public</h1>
        <p class="lead opacity-75 mb-0">La plateforme officielle pour postuler aux avis de concours au Maroc.</p>
    </div>
</section>

<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
    <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Félicitations !</strong> Votre candidature a été transmise au recruteur.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<main class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-warning rounded-pill me-3" style="width: 8px; height: 35px;"></div>
                <h2 class="h4 fw-bold mb-0">DERNIERS CONCOURS</h2>
            </div>
            
            <div class="row g-4">
                <?php if (empty($offres)): ?>
                    <div class="col-12 text-center p-5 bg-white rounded-4 shadow-sm border">
                        <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted">Aucun concours n'est ouvert aux inscriptions pour le moment.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($offres as $offre): ?>
                        <div class="col-12">
                            <div class="card job-card shadow-sm border-start border-4 border-warning">
                                <div class="card-body p-4">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start mb-3">
                                        <div class="mb-3 mb-md-0">
                                            <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($offre['Titre']); ?></h5>
                                            <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                                                <span class="badge badge-date rounded-pill">
                                                    <i class="bi bi-calendar-event me-1"></i> 
                                                    Publié le : <?php echo !empty($offre['created_at']) ? date('d/m/Y', strtotime($offre['created_at'])) : "Récemment"; ?>
                                                </span>
                                                <span class="small text-muted"><i class="bi bi-geo-alt text-danger me-1"></i> Partout au Maroc</span>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-outline-dark btn-sm rounded-pill px-3" 
                                                    type="button" 
                                                    data-bs-toggle="collapse" 
                                                    data-bs-target="#details-<?php echo $offre['id_offre']; ?>">
                                                Détails
                                            </button>
                                            <button class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-bold" 
                                                    onclick="openApplyModal(<?php echo $offre['id_offre']; ?>, '<?php echo addslashes($offre['Titre']); ?>')">
                                                Postuler
                                            </button>
                                        </div>
                                    </div>

                                    <div class="collapse" id="details-<?php echo $offre['id_offre']; ?>">
                                        <div class="mt-3 p-3 rounded-3 bg-light">
                                            <h6 class="fw-bold text-dark mb-2 small text-uppercase">Description / Profil recherché :</h6>
                                            <p class="description-text mb-0">
                                                <?php echo nl2br(htmlspecialchars($offre['Description'] ?? $offre['description'] ?? 'Aucun détail supplémentaire.')); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4 mt-5 mt-lg-0">
            <div class="card border-0 shadow-sm sticky-top rounded-4" style="top: 100px;">
                <div class="card-body p-4 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                        <i class="bi bi-lightning-charge text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Mon Espace de Candidature</h5>
                    <p class="text-muted small">Connectez-vous pour postuler aux offres et suivre vos dossiers.</p>
                    <a href="profil-candidat.php" class="btn btn-dark w-100 fw-bold py-2 rounded-pill shadow-sm mt-2">
                        <i class="bi bi-person-lines-fill me-2"></i>Voir mes candidatures
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="postuler.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h5 class="modal-title fw-bold">Dépôt de candidature</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 mb-4">
                        <span class="text-muted small">Poste ciblé :</span><br>
                        <strong id="modalJobTitle" class="text-primary"></strong>
                    </div>
                    
                    <input type="hidden" name="id_offre" id="modalJobId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Motivation (Optionnel)</label>
                        <textarea class="form-control rounded-3" name="cv_motivation" rows="3" placeholder="Présentez brièvement votre profil..."></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold small text-danger">CV obligatoirement en format PDF</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-file-earmark-pdf text-danger"></i></span>
                            <input type="file" name="cv_file" class="form-control" accept=".pdf" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3 rounded-pill" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill fw-bold">Envoyer mon dossier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openApplyModal(id, titre) {
    <?php if (!$is_logged_in): ?>
        // Redirige vers login-candidat.php si non connecté
        window.location.href = 'login-candidat.php';
    <?php else: ?>
        document.getElementById('modalJobId').value = id;
        document.getElementById('modalJobTitle').innerText = titre;
        new bootstrap.Modal(document.getElementById('applyModal')).show();
    <?php endif; ?>
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>