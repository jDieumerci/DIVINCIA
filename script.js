// --- 1. VARIABLES GLOBALES ET INITIALISATION ---
let allJobs = []; 

document.addEventListener('DOMContentLoaded', () => {
    loadJobs();
    initVoiceSearch();
});

// --- 2. RÉCUPÉRATION DES DONNÉES ---
async function loadJobs() {
    try {
        const response = await fetch('get_jobs.php');
        allJobs = await response.json();
        displayJobs(allJobs);
        updateCityDropdown();
    } catch (error) {
        console.error("Erreur lors du chargement:", error);
        document.getElementById('jobsContainer').innerHTML = "<p class='text-center'>Impossible de charger les offres.</p>";
    }
}

// --- 3. AFFICHAGE DES OFFRES ---
function displayJobs(jobs) {
    const container = document.getElementById('jobsContainer');
    const countBadge = document.getElementById('jobCount');
    if (!container) return;

    container.innerHTML = '';
    countBadge.innerText = `${jobs.length} Offre(s)`;

    if (jobs.length === 0) {
        container.innerHTML = '<div class="col-12 text-center mt-5"><i class="bi bi-search fs-1 text-muted"></i><p class="mt-2">Aucun concours ne correspond.</p></div>';
        return;
    }

    jobs.forEach(job => {
        // Adaptation aux noms de colonnes BDD (Titre, lieu, etc.)
        container.innerHTML += `
            <div class="col-12">
                <div class="card job-card shadow-sm p-3 mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold text-primary mb-1 text-uppercase">${job.titre || job.Titre}</h5>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-calendar-check me-1"></i>Publié le : ${job.date_publication || 'Récemment'}
                            </span>
                        </div>
                        <p class="text-muted mb-2 small">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>${job.lieu || job.ville} | 
                            <i class="bi bi-building me-1 ms-2"></i>Administration Publique
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="text-danger small fw-bold"><i class="bi bi-clock-history me-1"></i>Expire le : ${job.date_cloture || job.cloture}</span>
                            <button class="btn btn-primary btn-sm px-4 rounded-pill" onclick="openApplyModal(${job.id || job.id_offre}, '${(job.titre || job.Titre).replace(/'/g, "\\'")}')">
                                Détails & Postuler
                            </button>
                        </div>
                    </div>
                </div>
            </div>`;
    });
}

// --- 4. FILTRES DYNAMIQUES ---
function filterJobs() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const selectedCity = document.getElementById('cityFilter').value;

    const filtered = allJobs.filter(job => {
        const title = (job.titre || job.Titre || "").toLowerCase();
        const city = (job.lieu || job.ville || "");
        
        const matchesSearch = title.includes(searchTerm);
        const matchesCity = selectedCity === "" || city === selectedCity;
        
        return matchesSearch && matchesCity;
    });

    displayJobs(filtered);
}

document.getElementById('searchInput')?.addEventListener('input', filterJobs);
document.getElementById('cityFilter')?.addEventListener('change', filterJobs);

// --- 5. GESTION DE LA MODALE ET ENVOI ---
function openApplyModal(id, title) {
    document.getElementById('modalJobTitle').innerText = title;
    // On met l'ID dans le champ caché
    const hiddenIdInput = document.getElementById('modalJobId') || document.getElementById('jobId');
    if (hiddenIdInput) hiddenIdInput.value = id;

    const modalElement = document.getElementById('applyModal');
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }
}

document.getElementById('applyForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    // CRUCIAL : On s'assure que 'id_offre' est bien envoyé au PHP
    const idVal = document.getElementById('modalJobId')?.value || document.getElementById('jobId')?.value;
    formData.append('id_offre', idVal);

    try {
        const response = await fetch('postuler.php', {
            method: 'POST',
            body: formData
        });

        // Si postuler.php utilise header(Location), la réponse ne sera pas du JSON
        // On redirige donc manuellement vers le profil avec le tiret
        if (response.ok) {
            alert("✅ Candidature transmise avec succès !");
            window.location.href = 'profil-candidat.php?success=1';
        } else {
            alert("❌ Une erreur est survenue lors de l'envoi.");
        }
    } catch (error) {
        console.error("Erreur:", error);
    }
});

// --- 6. RECHERCHE VOCALE ---
function initVoiceSearch() {
    const voiceBtn = document.getElementById('voiceBtn');
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition && voiceBtn) {
        const recognition = new SpeechRecognition();
        recognition.lang = 'fr-FR';
        
        voiceBtn.addEventListener('click', () => { 
            recognition.start();
            document.getElementById('micIcon')?.classList.add('text-danger');
        });

        recognition.onresult = (event) => {
            document.getElementById('searchInput').value = event.results[0][0].transcript;
            filterJobs();
        };
        recognition.onend = () => document.getElementById('micIcon')?.classList.remove('text-danger');
    }
}

function updateCityDropdown() {
    const cityFilter = document.getElementById('cityFilter');
    if (!cityFilter) return;
    const cities = [...new Set(allJobs.map(job => job.lieu || job.ville))].filter(Boolean).sort();
    cityFilter.innerHTML = '<option value="">Toutes les villes</option>';
    cities.forEach(city => {
        cityFilter.innerHTML += `<option value="${city}">${city}</option>`;
    });
    // Gestion de la sauvegarde automatique des notes
document.querySelectorAll('.note-input').forEach(textarea => {
    textarea.addEventListener('blur', function() { // Sauvegarde quand on sort du champ
        const note = this.value;
        const jobId = this.dataset.job;
        const email = this.dataset.email;
        const indicator = this.nextElementSibling;

        fetch('update_note.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `job_id=${jobId}&email=${email}&note=${encodeURIComponent(note)}`
        })
        .then(response => response.text())
        .then(data => {
            if(data === 'success') {
                indicator.style.display = 'block';
                setTimeout(() => indicator.style.display = 'none', 2000);
            }
        });
    });
});
}