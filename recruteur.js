// Vérification de la session
if (sessionStorage.getItem('isLoggedIn') !== 'true') {
    window.location.href = 'login.php';
}

// Gestion de la déconnexion
function logout() {
    sessionStorage.removeItem('isLoggedIn');
    window.location.href = 'index.php';
}
// --- 1. GESTION DE LA NAVIGATION ---
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        // Retirer la classe 'active' de tous les liens
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        // Ajouter 'active' au lien cliqué
        this.classList.add('active');

        const text = this.innerText.trim();
        
        if (text.includes("Candidatures")) {
            showSection('section-candidatures');
            loadApplications();
        } else if (text.includes("Publier une offre")) {
            showSection('section-publier');
        }
    });
});

function showSection(id) {
    document.getElementById('section-publier').style.display = 'none';
    document.getElementById('section-candidatures').style.display = 'none';
    document.getElementById(id).style.display = 'block';
}

// --- 2. PUBLICATION D'UNE OFFRE ---
document.getElementById('jobPostForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const newJob = {
        id: Date.now(),
        titre: document.getElementById('title').value,
        type: document.getElementById('type').value,
        cloture: document.getElementById('deadline').value,
        description: document.getElementById('description').value,
        skills: document.getElementById('skills').value,
        entreprise: "Direction Régionale", // Valeur par défaut
        ville: "Rabat"
    };

    const jobs = JSON.parse(localStorage.getItem('jobs')) || [];
    jobs.push(newJob);
    localStorage.setItem('jobs', JSON.stringify(jobs));

    alert("✅ L'offre a été publiée avec succès !");
    this.reset();
});

// --- 3. GESTION DES CANDIDATURES ---
function loadApplications() {
    const apps = JSON.parse(localStorage.getItem('applications')) || [];
    const tbody = document.getElementById('candidatesTableBody');
    tbody.innerHTML = "";

    if (apps.length === 0) {
        tbody.innerHTML = "<tr><td colspan='5' class='text-center'>Aucune candidature reçue.</td></tr>";
        return;
    }

    apps.forEach((app, index) => {
        const badgeClass = app.statut === 'Accepté' ? 'bg-success' : (app.statut === 'Rejeté' ? 'bg-danger' : 'bg-warning');
        
        tbody.innerHTML += `
            <tr>
                <td><strong>${app.nom}</strong><br><small class="text-muted">${app.email}</small></td>
                <td>${app.jobTitle}</td>
                <td>${app.date}</td>
                <td><span class="badge ${badgeClass}">${app.statut}</span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-success" onclick="updateStatus(${index}, 'Accepté')">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="updateStatus(${index}, 'Rejeté')">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
    });
}

// --- 4. MISE À JOUR DU STATUT (Notification Simulée) ---
function updateStatus(index, newStatus) {
    const apps = JSON.parse(localStorage.getItem('applications')) || [];
    apps[index].statut = newStatus;
    localStorage.setItem('applications', JSON.stringify(apps));
    
    // Notification automatique (Cahier des charges 2.4)
    alert(`Notification envoyée à ${apps[index].email} : Votre candidature est désormais "${newStatus}".`);
    
    loadApplications(); // Recharger le tableau
}

// --- 5. EXPORT CSV (Cahier des charges 2.2) ---
function exportToCSV() {
    const apps = JSON.parse(localStorage.getItem('applications')) || [];
    if (apps.length === 0) return alert("Aucune donnée à exporter");

    // En-tête du fichier
    let csvContent = "\uFEFFNom;Email;Poste;Statut;Date\n"; 
    
    apps.forEach(app => {
        csvContent += `${app.nom};${app.email};${app.jobTitle};${app.statut};${app.date}\n`;
    });

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.setAttribute("href", url);
    link.setAttribute("download", "liste_candidatures.csv");
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}