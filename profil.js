document.addEventListener('DOMContentLoaded', function() {
    // 1. On récupère les infos du candidat (on simule qu'il s'est connecté)
    // Dans une version complète, ces infos viendraient d'une page login-candidat
    const currentCandEmail = localStorage.getItem('loggedCandidateEmail') || "jean.dupont@email.com";
    const currentCandName = localStorage.getItem('loggedCandidateName') || "Jean Dupont";

    document.getElementById('candDisplayName').innerText = currentCandName;
    document.getElementById('candDisplayEmail').innerText = currentCandEmail;

    // 2. Récupération des candidatures globales
    const allApps = JSON.parse(localStorage.getItem('applications')) || [];

    // 3. Filtrage pour ne voir que SES candidatures
    const myApps = allApps.filter(app => app.email === currentCandEmail);

    const tbody = document.getElementById('myApplicationsBody');
    tbody.innerHTML = "";

    if (myApps.length === 0) {
        tbody.innerHTML = "<tr><td colspan='3' class='text-center py-4'>Vous n'avez pas encore postulé à une offre.</td></tr>";
        return;
    }

    myApps.forEach(app => {
        let badgeClass = "bg-warning"; // En attente
        if (app.statut === "Accepté") badgeClass = "bg-success";
        if (app.statut === "Rejeté") badgeClass = "bg-danger";

        tbody.innerHTML += `
            <tr>
                <td class="fw-bold">${app.jobTitle}</td>
                <td>${app.date}</td>
                <td><span class="badge ${badgeClass} status-badge">${app.statut}</span></td>
            </tr>`;
    });
});