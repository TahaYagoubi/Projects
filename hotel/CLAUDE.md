
# Projet : Gestion d'un hôtel (Laravel)

## Contexte
- Projet universitaire EMSI, Ingénierie Informatique & Réseaux, S5.
- Présentation orale de 15 minutes, notée, avec questions individuelles à chaque membre du groupe.
- Chaque membre doit pouvoir expliquer chaque ligne du code.
- Réponses et commentaires en français. Ajouter des commentaires courts en français dans le code.

## Technique
- Laravel 13, PHP 8.5, MySQL via XAMPP (port 3307), base `hotel`, utilisateur `root` sans mot de passe (environnement local).
- Fichier `.env` : DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3307, DB_DATABASE=hotel.
- Architecture MVC : migrations (tables), modèles (app/Models), contrôleurs (app/Http/Controllers), vues Blade (resources/views), routes (routes/web.php).
- Bootstrap via CDN, JavaScript dans public/js.
- Requêtes préparées obligatoires (jamais de SQL par concaténation).
- Mots de passe hachés (Hash::make), vérifiés à la connexion.
- Formulaires avec @csrf.

## Acteurs
- Administrateur, Réceptionniste, Client.

## Fonctionnalités (Projet 9)
- Gestion des chambres et des catégories
- Gestion des tarifs
- Consultation des chambres disponibles
- Réservation d'une chambre
- Enregistrement des arrivées et des départs
- Gestion des clients
- Calcul du montant du séjour
- Gestion des factures
- Tableau de bord : taux d'occupation, réservations, chiffre d'affaires

## Tables
- Sujet : utilisateurs, clients, chambres, categories_chambre, reservations, factures, paiements.
- La table `users` de Laravel est conservée (renommage non obligatoire).

## Contraintes du prof
- Date de rendu : samedi 16 janvier 2027
- Présentation : 15 minutes

## Avancement
- [x] Laravel 13 installé, base `hotel` reliée à MySQL, migrations de base
- [ ] Tables métier
- [ ] Authentification
- [ ] Chambres et catégories
- [ ] Réservations
- [ ] Factures et paiements
- [ ] Tableau de bord

