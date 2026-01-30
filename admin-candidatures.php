<?php
session_start();
include 'db.php';

// Protection : Accès réservé aux recruteurs (type 1)
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    header("Location: index.php");
    exit();
}

try {
    // Récupération des candidatures avec les titres des offres
    $sql = "SELECT c.*, o.Titre as titre_offre 
            FROM candidatures c 
            JOIN offre_emploi o ON c.job_id = o.id_offre 
            ORDER BY c.id DESC";
    $stmt = $pdo->query($sql);
    $candidatures = $stmt->fetchAll();
} catch (PDOException $e) {
    $candidatures = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Candidatures | Recruteur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8fafc; }
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .status-badge { font-size: 0.8rem; padding: 0.4em 0.8em; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Candidatures Reçues</h2>
            <p class="text-muted">Gérez et exportez les postulants au format CSV.</p>
        </div>
        <a href="export_csv.php" class="btn btn-success shadow-sm">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i>Exporter en CSV
        </a>
    </div>

    <div class="table-container p-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Candidat</th>
                    <th>Offre</th>
                    <th>Motivation</th>
                    <th>CV (PDF)</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($candidatures)): ?>
                    <tr><td colspan="5" class="text-center py-4">Aucune candidature reçue.</td></tr>
                <?php else: ?>
                    <?php foreach ($candidatures as $c): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($c['nom_complet']); ?></div>
                            <small class="text-muted"><?php echo htmlspecialchars($c['email']); ?></small>
                        </td>
                        <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($c['titre_offre']); ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="popover" title="Motivation" data-bs-content="<?php echo htmlspecialchars($c['cv_motivation']); ?>">
                                <i class="bi bi-eye"></i> Lire
                            </button>
                        </td>
                        <td>
                            <a href="uploads/<?php echo $c['cv']; ?>" target="_blank" class="btn btn-sm btn-danger">
                                <i class="bi bi-file-pdf"></i> Voir le CV
                            </a>
                        </td>
                        <td>
                            <span class="badge rounded-pill status-badge bg-warning text-dark">
                                <?php echo $c['statut']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialisation des popovers Bootstrap pour lire la motivation
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
</script>
</body>
</html>