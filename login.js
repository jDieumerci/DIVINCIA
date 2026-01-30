document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    // 1. Récupération des valeurs saisies
    const user = document.getElementById('username').value.trim();
    const pass = document.getElementById('password').value.trim();
    const errorMsg = document.getElementById('errorMessage');

    console.log("Connexion BDD demandée pour :", user); 

    try {
        // 2. Envoi des données au serveur PHP
        const response = await fetch('login_process.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            // On envoie les variables que le PHP attend
            body: `username=${encodeURIComponent(user)}&password=${encodeURIComponent(pass)}`
        });

        // 3. Lecture de la réponse du PHP
        const result = await response.json();

        if (result.status === "success") {
            console.log("Connexion réussie !");
            // 4. Redirection vers l'espace recruteur (PHP)
            window.location.href = 'recruteur.php';
        } else {
            // 5. Affichage de l'erreur si les identifiants sont faux
            errorMsg.style.setProperty('display', 'block', 'important');
            console.error("Échec :", result.message);
        }

    } catch (error) {
        console.error("Erreur technique :", error);
        alert("Impossible de contacter le serveur. Vérifiez que XAMPP est lancé.");
    }
});