<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    header('Location: login-candidat.php');
    exit();
}

try {
    // On récupère uniquement les candidatures ARCHIVÉES
    $sql = "SELECT c.*, o.Titre FROM candidatures c 
            INNER JOIN offre_emploi o ON c.job_id = o.id_offre 
            WHERE c.archive_candidat = 1 
            ORDER BY c.date_postulation DESC";
    $stmt = $pdo->query($sql);
    $archives = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Archives | Recrut'Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-secondary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="recruteur.php"><i class="bi bi-arrow-left me-2"></i>RETOUR AU DASHBOARD</a>
        <span class="navbar-text text-white">Dossiers Archivés</span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-archive-fill me-2"></i>Historique des candidatures</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Candidat</th>
                            <th>Poste</th>
                            <th>Statut Final</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($archives as $arch): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($arch['nom_complet']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($arch['email']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($arch['Titre']) ?></td>
                            <td>
                                <span class="badge <?= ($arch['statut'] == 'Acceptée') ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $arch['statut'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="desarchiver.php?id=<?= $arch['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-arrow-up-right-circle me-1"></i> Restaurer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($archives)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">Aucune archive pour le moment.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>