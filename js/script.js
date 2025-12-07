document.addEventListener('DOMContentLoaded', () => {
    const voteButtons = document.querySelectorAll('.vote-btn');
    const voteMessage = document.getElementById('vote-message');

    if (!voteMessage || voteButtons.length === 0) return;

    voteButtons.forEach(button => {
        button.addEventListener('click', () => {
            const candidateId = button.getAttribute('data-candidate');
            const category = button.getAttribute('data-category');

            // Bloquer le bouton pour éviter double clic
            button.disabled = true;

            fetch('api/vote.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ candidate_id: candidateId, category: category })
            })
            .then(response => response.json())
            .then(data => {
                voteMessage.classList.remove('d-none');

                if (data.success) {
                    voteMessage.classList.remove('alert-danger');
                    voteMessage.classList.add('alert-success');
                    voteMessage.textContent = data.message;

                    // Désactiver tous les boutons de cette catégorie
                    voteButtons.forEach(btn => {
                        if(btn.getAttribute('data-category') === category){
                            btn.disabled = true;
                        }
                    });
                } else {
                    voteMessage.classList.remove('alert-success');
                    voteMessage.classList.add('alert-danger');
                    voteMessage.textContent = data.error;

                    // Réactiver le bouton si erreur
                    button.disabled = false;
                }
            })
            .catch(err => {
                voteMessage.classList.remove('d-none');
                voteMessage.classList.remove('alert-success');
                voteMessage.classList.add('alert-danger');
                voteMessage.textContent = 'Erreur réseau : ' + err.message;
                button.disabled = false;
            });
        });
    });
});
