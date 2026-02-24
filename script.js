function toggleDetails(button) {
    const serieCard = button.closest('.serie-card');
    const details = serieCard.querySelector('.serie-details');

    if (details.style.display === 'none' || details.style.display === '') {
        details.style.display = 'block';
        button.textContent = 'Masquer les détails';
    } else {
        details.style.display = 'none';
        button.textContent = 'En savoir plus';
    }
}

document.querySelectorAll('.rating input').forEach(input => {
    input.addEventListener('change', (event) => {
        const selectedRating = event.target.value;
        const serieId = event.target.id.split('-')[1];

        fetch('check_session.php', {
            method: 'GET',
            headers: {
                'Cache-Control': 'no-cache',
                'Pragma': 'no-cache',
                'Expires': '0'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.isLoggedIn) {
                window.location.href = `avis_form.php?id_serie=${serieId}&note=${selectedRating}`;
            } else {
                window.location.href = 'Connexion.php';
            }
        })
        .catch(error => {
            console.error('Erreur de vérification de session :', error);
            alert('Erreur lors de la vérification de la session.');
        });
    });
});

function toggleAvis(serieId) {
    const avisContainer = document.getElementById(`avis-${serieId}`);

    if (avisContainer.style.display === 'block') {
        avisContainer.style.display = 'none';
        return;
    }

    if (!avisContainer.hasChildNodes()) {
        fetch(`get_avis.php?id_serie=${serieId}`)
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    avisContainer.innerHTML = `<p class="avis-error">${data.error}</p>`;
                } else if (data.length === 0) {
                    avisContainer.innerHTML = '<p>Aucun avis pour cette série.</p>';
                } else {
                    let html = '<div class="avis-list">';
                    data.forEach(a => {
                        html += `
                        <div class="avis-item">
                            <div class="avis-header">
                                <span class="avis-note">${a.note}/5</span>
                                <span class="avis-user">${a.nom_utilisateur}</span>
                                <span class="avis-date">${a.date_formatee}</span>
                            </div>
                            <div class="avis-comment">${a.commentaire}</div>
                        </div>
                        `;
                    });
                    html += '</div>';
                    avisContainer.innerHTML = html;
                }
                avisContainer.style.display = 'block';
            })
            .catch(error => {
                console.error('Erreur:', error);
                avisContainer.innerHTML = '<p class="avis-error">Erreur lors du chargement des avis</p>';
                avisContainer.style.display = 'block';
            });
    } else {
        avisContainer.style.display = 'block';
    }
}
