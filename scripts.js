// Validation simple du formulaire
document.getElementById('reclamationForm').addEventListener('submit', function (e) {
    const nom = document.getElementById('nom').value.trim();
    const prenom = document.getElementById('prenom').value.trim();

    if (nom === '' || prenom === '') {
        e.preventDefault();
        alert('Veuillez remplir tous les champs obligatoires.');
    }
});
