// Empêcher le rechargement de page lors de la soumission du formulaire de recherche
const searchForm = document.querySelector('.search-form');
if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
    });
}

// Fermer les résultats lors d'un clic en dehors de la barre de recherche
document.addEventListener('click', function(e) {
    const resultsContainer = document.getElementById('searchResults');
    const form = document.querySelector('.search-form');
    if (resultsContainer && form && !form.contains(e.target)) {
        resultsContainer.innerHTML = '';
    }
});

document.getElementById('searchInput').addEventListener('input', function() {
    const query = this.value;
    if (query.length > 2) { // Ne pas chercher si la requête est trop courte
        fetch('recherche.php?q=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                const resultsContainer = document.getElementById('searchResults');
                resultsContainer.innerHTML = '';
                data.forEach(serie => {
                    const div = document.createElement('div');
                    div.textContent = serie.titre;
                    div.addEventListener('click', () => {
                        window.location.href = 'serie.php?id=' + serie.id_serie;
                    });
                    resultsContainer.appendChild(div);
                });
            });
    } else {
        document.getElementById('searchResults').innerHTML = '';
    }
});