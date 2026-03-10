# Gestion_Bibliotheque

Application web de gestion de bibliotheque developpee avec **Laravel**.  
Le projet permet de gerer les **utilisateurs**, **auteurs**, **livres**, **emprunts** et **notifications de rappel** dans une interface separee pour les **administrateurs** et les **lecteurs**.

## Demo visuelle

### Ecran principal

<p align="center">
  <img src="public/img/screenshot/ss2.png" alt="Capture d'ecran principale de l'application" width="900">
</p>

### Galerie

#### Connexion

<p align="center">
  <img src="Scren/pageConnexion.png" alt="Page de connexion" width="900">
</p>

#### Dashboard lecteur

<p align="center">
  <img src="Scren/dasbordLECTEUR.png" alt="Dashboard lecteur" width="900">
</p>

#### Interface admin

<p align="center">
  <img src="Scren/intefaceAdmin.png" alt="Interface administrateur" width="900">
</p>

#### Liste des utilisateurs

<p align="center">
  <img src="Scren/listeUtilisateurs.png" alt="Liste des utilisateurs" width="900">
</p>

#### Ajout de livre

<p align="center">
  <img src="Scren/ajoutlivre.png" alt="Ajout de livre" width="900">
</p>

#### Interface livres

<p align="center">
  <img src="Scren/intfacelivrre.png" alt="Interface de gestion des livres" width="900">
</p>

#### Liste de livres cote lecteur

<p align="center">
  <img src="Scren/listeLivrecoteLecteur.png" alt="Liste des livres cote lecteur" width="900">
</p>

#### Creation d'emprunt

<p align="center">
  <img src="Scren/creeremprunts%20.png" alt="Creation d'emprunt" width="900">
</p>

#### Notifications

<p align="center">
  <img src="Scren/Interfacenotifaction.png" alt="Interface des notifications" width="900">
</p>

## Apercu

L'application propose deux espaces principaux :

- **Espace admin** : gestion du catalogue, des utilisateurs, des auteurs, des emprunts et des notifications
- **Espace lecteur** : consultation des livres, emprunt, retour, notifications et mise a jour du profil

## Fonctionnalites principales

- inscription et connexion
- gestion des roles `admin` et `lecteur`
- gestion CRUD des livres
- gestion CRUD des auteurs
- gestion CRUD des utilisateurs
- recherche et filtrage des livres
- emprunt et retour de livres
- suivi des emprunts admin
- notifications de rappel pour les retours
- mise a jour du profil utilisateur

## Stack technique

- **Backend** : PHP, Laravel
- **Frontend** : Blade, Bootstrap, CSS personnalise
- **Base de donnees** : MySQL

## Arborescence utile

- `app/Http/Controllers` : logique metier et traitement des requetes
- `app/Models` : modeles Eloquent (`User`, `Book`, `Author`, `Loan`, `Notification`)
- `routes/web.php` : routes web principales
- `resources/views` : vues Blade
- `database/migrations` : structure de base de donnees
- `public/css/library-ui.css` : feuille de style principale
- `public/img/screenshot` : captures de demonstration pour le README

## Installation

### 1. Cloner le projet

```bash
git clone <url-du-repo>
cd gestion_Biliotheque
```

### 2. Installer les dependances

```bash
composer install
```

### 3. Configurer l'environnement

Si besoin :

```bash
cp .env.example .env
```

Sous PowerShell :

```powershell
Copy-Item .env.example .env
```

Configurer ensuite la base dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_Biliotheque
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generer la cle Laravel

```bash
php artisan key:generate
```

### 5. Creer la base de donnees

Creer une base nommee :

```text
gestion_Biliotheque
```

### 6. Lancer les migrations

```bash
php artisan migrate
```

Optionnel :

```bash
php artisan db:seed
```

## Lancement

### 1. Demarrer MySQL

La base doit etre accessible sur :

```text
127.0.0.1:3306
```

Si MySQL n'est pas lance, l'inscription, la connexion et toutes les pages dynamiques echoueront.

### 2. Demarrer Laravel

```bash
php artisan serve
```

Puis ouvrir :

```text
http://127.0.0.1:8000
```

## Roles utilisateurs

- `admin` : acces complet au back-office
- `lecteur` : acces au tableau de bord lecteur et aux fonctions d'emprunt

Lorsqu'un utilisateur s'inscrit via le formulaire public, il obtient par defaut le role :

```text
lecteur
```

## Parcours utilisateur

### Lecteur

Un lecteur peut :

- creer un compte
- se connecter
- consulter les livres disponibles
- emprunter un livre
- retourner un livre
- suivre ses emprunts
- lire ses notifications
- modifier son profil

### Administrateur

Un administrateur peut :

- acceder au dashboard admin
- gerer les utilisateurs
- gerer les auteurs
- gerer les livres
- gerer les emprunts
- enregistrer les retours
- envoyer des notifications de rappel

## Notifications

Le projet utilise une table `notifications` specifique a l'application.  
Les notifications servent a rappeler les retours de livres proches de l'echeance theorique.

Chaque notification peut contenir :

- un type
- un message
- le titre du livre
- la date de retour
- un statut lu / non lu

## Interface

L'interface a ete retravaillee avec :

- une page d'accueil publique
- une page de connexion modernisee
- une page d'inscription modernisee
- un layout admin / lecteur plus propre
- un dashboard admin plus lisible
- un dashboard lecteur plus interactif
- des pages CRUD harmonisees
- un README compatible GitHub avec capture integree

## Commandes utiles

```bash
php artisan serve
php artisan route:list
php artisan migrate
php artisan migrate:status
php artisan config:clear
php artisan route:clear
```

## Points d'attention

### Connexion a la base

Si vous voyez une erreur du type :

```text
SQLSTATE[HY000] [2002]
```

cela signifie generalement que :

- MySQL n'est pas demarre
- les parametres de `.env` sont incorrects

### Table notifications

Le projet contient plusieurs migrations liees aux notifications.  
Avant une installation propre, il est conseille de verifier qu'il n'y a pas de conflit autour de la table `notifications`.

## Evolutions possibles

- ajouter des tests feature Laravel
- ajouter un seeder admin par defaut
- ajouter plusieurs captures GitHub dans le README
- ajouter pagination et filtres avances sur toutes les listes
- ajouter des statistiques plus poussees dans le dashboard admin

## Auteur

Projet de gestion de bibliotheque personnalise et modernise pour une utilisation locale et une presentation claire sur GitHub.
