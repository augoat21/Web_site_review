## Web_site_ReviewFilm
- Le divertissement audiovisuel prend une place de plus en plus importante, le besoin 
d’une plateforme pour découvrir des séries télévisées devient essentiel. L’explosion des 
services de streaming ont rendu le choix des séries plus complexe pour les spectateurs. 
Face à cette ce hausse de contenus, il est souvent difficile de savoir quelle série regarder 
en fonction de ses préférences, des tendances actuelles et des avis d’autres passionnés. 
- C’est dans ce contexte que notre projet AVIWO a vu le jour. AVIWO est une plateforme 
interactive dédiée aux amateurs de séries, leur permettant de découvrir, rechercher et 
évaluer des séries. Conçu comme un véritable guide, le site offre une base de données 
où chaque utilisateur peut consulter des fiches détaillées sur les séries, donner son avis 
et voir les notes attribuées par la communauté. À travers notre site, notre objectif est de 
fournir une expérience utilisateur fluide et agréable 

## Base de donnée 
Dans mon fichier je ne vous partage pas ma base de donnée. Mais vous avez la capacité de réutiliser le code et mettre votre propre bdd a l'aide de quelque ajustement dans les pages php.
J'ai utilisé dans mon cas xampp afin d'heberger mon site en local et utilser MySql et Apache 
Ma base de donnée est composé de plusieurs table presenté ensuite.
![Base de donnée](images/Capture.png)

## Fonction site
La navigation sur le site est accessible à tout le monde.
Vous pouvez voir toute les series/film avec son genre,les plus/mieux notés, celle de cette année/venir ou encore meme avec le nom directement.
En contre partie pour mettre un avis il est obligé de se connecter ou de crée un compte.
L'admin peut supprimer une serie ou en ajouter une.
L'utilisateur peut mettre un avis, supprimer/modifier le siens.


## Fichiers php
- `action.php` — Affiche les séries du genre action avec pagination et détails complets
- `ajout_serietrait.php` — Traite l'ajout d'une nouvelle série en base de données (réservé admin)
- `ajouter_serie.php` — Formulaire pour ajouter une nouvelle série (réservé admin)
- `avenir.php` — Affiche les séries à venir avec une date de sortie actuelle ou ultérieure
- `aventure.php` — Affiche les séries du genre aventure avec pagination et détails complets
- `avis_form.php` — Formulaire pour rédiger un avis sur une série
- `avisdonner.php` — Traite l'insertion d'un nouvel avis en base de données
- `cetteannee.php` — Affiche les séries sorties lors de l'année courante
- `changermdp.php` — Formulaire pour changer le mot de passe d'un utilisateur connecté
- `check_session.php` — Vérifie si l'utilisateur est connecté et retourne un JSON avec le statut
- `comedie.php` — Affiche les séries du genre comédie avec pagination et détails complets
- `connectBdd.example.php` — Exemple de fichier de configuration pour la connexion à la base de données
- `connectBdd.php` — Fichier de connexion à la base de données MySQL
- `Connexion.php` — Page de connexion avec authentification par email et mot de passe
- `deconnexion.php` — Détruit la session et déconnecte l'utilisateur
- `drame.php` — Affiche les séries du genre drame avec pagination et détails complets
- `entete.php` — Composant en-tête/navigation réutilisable sur toutes les pages
- `fantastique.php` — Affiche les séries du genre fantastique avec pagination et détails complets
- `get_avis.php` — Récupère les avis d'une série en format JSON
- `horreur.php` — Affiche les séries du genre horreur avec pagination et détails complets
- `index.php` — Page d'accueil affichant la liste paginée de toutes les séries
- `Inscription.php` — Page d'inscription pour les nouveaux utilisateurs avec validation des données
- `judiciaire.php` — Affiche les séries du genre judiciaire avec pagination et détails complets
- `merci.php` — Page de remerciement après la soumission d'un avis
- `mes_avis.php` — Affiche la liste de tous les avis postés par l'utilisateur connecté
- `mieuxnotés.php` — Affiche les séries classées par note moyenne décroissante
- `modifier_avis.php` — Formulaire et traitement pour modifier un avis existant
- `monprofil.php` — Affiche les informations de profil de l'utilisateur connecté
- `piedDePage.php` — Composant pied de page réutilisable avec informations et liens de contact
- `plusvues.php` — Affiche les séries les plus populaires en fonction du nombre d'avis
- `recherche.php` — API JSON pour la recherche de séries par titre
- `repchangermdp.php` — Traite la modification du mot de passe après validation
- `romance.php` — Affiche les séries du genre romance avec pagination et détails complets
- `science-fiction.php` — Affiche les séries du genre science-fiction avec pagination et détails complets
- `serie.php` — Page de détails complète pour une série spécifique avec tous ses avis
- `supprimer_avis.php` — Supprime un avis après vérification d'appartenance
- `supprimerserie.php` — Formulaire pour sélectionner et supprimer une série (réservé admin)
- `supprimerserietrait.php` — Traite la suppression d'une série et de ses dépendances en base (réservé admin)
- `thriller.php` — Affiche les séries du genre thriller avec pagination et détails complets

## Photo site
![Premiere page](images/premierepage.png)
![Footer](images/piedpage.png)
![Formulaire inscription](images/inscription.png)
![Formulaire avis](images/avis.png)
![Mes avis](images/mesavis.png)
![detail avis](images/detail.png)


