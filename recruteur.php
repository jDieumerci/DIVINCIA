<?php
session_start();
include 'db.php'; 

// 1. SÉCURITÉ
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    header('Location: login-candidat.php');
    exit();
}

// 2. PARAMÈTRES ET FILTRES
$filter_job = $_GET['filter_job'] ?? '';
$search_name = $_GET['search_name'] ?? '';
$parPage = 10;
$pageActuelle = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pageActuelle - 1) * $parPage;

try {
    // 3. RÉCUPÉRATION DES DONNÉES STATS & FILTRES
    $liste_offres = $pdo->query("SELECT id_offre, Titre FROM offre_emploi WHERE archive = 0 ORDER BY Titre ASC")->fetchAll(PDO::FETCH_ASSOC);

    $statsStatus = $pdo->query("SELECT statut, COUNT(*) as nb FROM candidatures WHERE archive_candidat = 0 GROUP BY statut")->fetchAll(PDO::FETCH_ASSOC);
    
    $statsDays = $pdo->query("SELECT DATE(date_postulation) as date, COUNT(*) as nb 
                              FROM candidatures 
                              WHERE date_postulation >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                              GROUP BY DATE(date_postulation) 
                              ORDER BY date ASC")->fetchAll(PDO::FETCH_ASSOC);

    // 4. REQUÊTE PRINCIPALE
    $sql = "SELECT c.*, o.Titre FROM candidatures c 
            INNER JOIN offre_emploi o ON c.job_id = o.id_offre 
            WHERE c.archive_candidat = 0"; 
    
    $params = [];
    if (!empty($filter_job)) { 
        $sql .= " AND c.job_id = :job_id"; 
        $params[':job_id'] = $filter_job;
    }
    if (!empty($search_name)) { 
        $sql .= " AND c.nom_complet LIKE :search"; 
        $params[':search'] = "%$search_name%";
    }
    
    $sql .= " ORDER BY c.date_postulation DESC LIMIT $parPage OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Recruteur | EMPLOI-PUBLIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #0d6efd; }
        body { background-color: #f4f7f9; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .navbar { background: #1a202c !important; }
        .badge-status { font-weight: 600; padding: 0.5em 1em; }
        .btn-action { transition: transform 0.2s; border: 1px solid #eee !important; margin-right: 2px; }
        .btn-action:hover { transform: scale(1.1); background: #f8f9fa; }
        /* Style pour la modale CV */
        #cvFrame { border-radius: 0 0 15px 15px; background: #525659; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="recruteur.php"><i class="bi bi-person-workspace me-2"></i>ESPACE RECRUTEUR</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-light me-3 small">Admin: <?= htmlspecialchars($_SESSION['user_name'] ?? 'Recruteur') ?></span>
            <a href="logout.php" class="btn btn-danger btn-sm px-3 rounded-pill">Quitter</a>
        </div>
    </div>
</nav>

<div class="container pb-5">

    <div class="row mb-4 g-3">
        <div class="col-md-4"><div class="card p-4 h-100"><h6 class="text-muted fw-bold mb-3 small">STATUTS</h6><canvas id="chartStatut"></canvas></div></div>
        <div class="col-md-8"><div class="card p-4 h-100"><h6 class="text-muted fw-bold mb-3 small">FLUX 7 JOURS</h6><canvas id="chartEvolution"></canvas></div></div>
    </div>

    <div class="card p-3 mb-4">
        <form class="row g-3 align-items-center" method="GET">
            <div class="col-md-3"><input type="text" name="search_name" class="form-control form-control-sm" placeholder="Candidat..." value="<?= htmlspecialchars($search_name) ?>"></div>
            <div class="col-md-3">
                <select name="filter_job" class="form-select form-select-sm">
                    <option value="">Toutes les offres</option>
                    <?php foreach ($liste_offres as $o): ?>
                        <option value="<?= $o['id_offre'] ?>" <?= $filter_job == $o['id_offre'] ? 'selected' : '' ?>><?= htmlspecialchars($o['Titre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">Filtrer</button></div>
            <div class="col-md-2"><a href="archives.php" class="btn btn-outline-secondary btn-sm w-100 fw-bold"><i class="bi bi-archive"></i> Archives</a></div>
            <div class="col-md-2"><a href="creer-offre.php" class="btn btn-success btn-sm w-100 fw-bold">+ Offre</a></div>
        </form>
    </div>

    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light small">
                    <tr>
                        <th class="ps-4 py-3">Candidat</th>
                        <th>Poste</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $can): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold"><?= htmlspecialchars($can['nom_complet']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($can['email']) ?></div>
                            </td>
                            <td><span class="text-primary small fw-bold"><?= htmlspecialchars($can['Titre']) ?></span></td>
                            <td>
                                <?php 
                                    $badge = ($can['statut'] == 'Acceptée') ? 'bg-success' : (($can['statut'] == 'Refusée') ? 'bg-danger' : 'bg-warning text-dark');
                                ?>
                                <span class="badge badge-status <?= $badge ?> rounded-pill small"><?= $can['statut'] ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group rounded shadow-sm">
                                    <form action="update_statut.php" method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $can['id'] ?>">
                                        <button name="nouveau_statut" value="Acceptée" class="btn btn-sm btn-white text-success btn-action"><i class="bi bi-check-lg"></i></button>
                                        <button name="nouveau_statut" value="Refusée" class="btn btn-sm btn-white text-danger btn-action"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                    
                                    <button type="button" class="btn btn-sm btn-white text-primary btn-action" 
                                            data-bs-toggle="modal" data-bs-target="#cvModal" 
                                            data-cv-url="view_cv.php?id=<?= $can['id'] ?>" title="Voir le CV">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>

                                    <a href="archive_candidature.php?id=<?= $can['id'] ?>" class="btn btn-sm btn-white text-muted btn-action" onclick="return confirm('Archiver ?')"><i class="bi bi-archive"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="cvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title small"><i class="bi bi-file-pdf me-2"></i>Aperçu du Curriculum Vitae</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <iframe id="cvFrame" src="" width="100%" height="700px" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Script de chargement dynamique de la modale
    const cvModal = document.getElementById('cvModal');
    cvModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-cv-url');
        document.getElementById('cvFrame').src = url;
    });

    // Vider l'iframe à la fermeture pour plus de légèreté
    cvModal.addEventListener('hidden.bs.modal', function () {
        document.getElementById('cvFrame').src = '';
    });

    // Graphiques (Chart.js)
    new Chart(document.getElementById('chartStatut'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($statsStatus, 'statut')) ?>,
            datasets: [{ data: <?= json_encode(array_column($statsStatus, 'nb')) ?>, backgroundColor: ['#ffc107', '#198754', '#dc3545', '#6c757d'] }]
        },
        options: { cutout: '75%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } } }
    });

    new Chart(document.getElementById('chartEvolution'), {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($statsDays, 'date')) ?>,
            datasets: [{ label: 'Inscriptions', data: <?= json_encode(array_column($statsDays, 'nb')) ?>, borderColor: '#0d6efd', tension: 0.4, fill: true, backgroundColor: 'rgba(13, 110, 253, 0.05)' }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>

</body>
</html>