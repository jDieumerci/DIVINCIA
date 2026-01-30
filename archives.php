<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    header('Location: login-candidat.php');
    exit();
}

try {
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
    <title>Archives | EMPLOI-PUBLIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-secondary mb-4">
    <div class="container">
        <span class="navbar-brand"><i class="bi bi-archive me-2"></i>Candidatures Archivées</span>
        <a href="recruteur.php" class="btn btn-outline-light btn-sm">Retour au Dashboard</a>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Candidat</th>
                        <th>Poste</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($archives)): ?>
                        <tr><td colspan="3" class="text-center py-5 text-muted">Aucune archive.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($archives as $arc): ?>
                        <tr>
                            <td class="ps-4">
                                <strong><?= htmlspecialchars($arc['nom_complet']) ?></strong><br>
                                <small class="text-muted"><?= $arc['email'] ?></small>
                            </td>
                            <td><?= htmlspecialchars($arc['Titre']) ?></td>
                            <td class="text-end pe-4">
                                <a href="restaurer_candidature.php?id=<?= $arc['id'] ?>" class="btn btn-sm btn-outline-success" title="Restaurer">
                                    <i class="bi bi-arrow-counterclockwise"></i> Restaurer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>