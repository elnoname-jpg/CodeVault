# CodeVault

CodeVault est une application web de gestion d’extraits de code. Elle permet de conserver ses snippets dans une bibliothèque, de les retrouver et de les modifier, puis de comparer visuellement deux versions.

## Fonctionnalités

- Créer, modifier et supprimer des extraits de code.
- Renseigner un nom et une description pour chaque extrait.
- Rechercher dans les extraits enregistrés.
- Comparer côte à côte deux sauvegardes et visualiser leurs différences.
- Copier le code depuis l’éditeur Monaco intégré.

## Technologies

- PHP avec PDO pour le serveur et l’accès aux données.
- MySQL pour stocker les extraits.
- Monaco Editor pour l’édition et la comparaison du code.
- HTML, CSS et JavaScript pour l’interface.

## Prérequis

- Un serveur PHP avec l’extension PDO MySQL activée.
- MySQL ou MariaDB.

## Installation

1. Clonez le dépôt et placez-vous dans son dossier :

   ```bash
   git clone https://github.com/elnoname-jpg/CodeVault.git
   cd CodeVault
   ```

2. Créez la base et la table nécessaires :

   ```sql
   CREATE DATABASE bibliotheque
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;

   USE bibliotheque;

   CREATE TABLE extraits (
     id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
     nom VARCHAR(255) NOT NULL,
     description TEXT NOT NULL,
     contenu LONGTEXT NOT NULL,
     date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
   );
   ```

3. Configurez les identifiants MySQL dans [`Vault/connection.php`](Vault/connection.php) (`host`, `dbname`, `username` et `password`). Par défaut, l’application utilise la base `bibliotheque` sur `localhost` avec l’utilisateur `root` sans mot de passe.

4. Démarrez le serveur PHP depuis la racine du dépôt :

   ```bash
   php -S localhost:8000 -t Vault
   ```

5. Ouvrez [http://localhost:8000](http://localhost:8000).

Le dossier `Vault/package` contient les fichiers de Monaco Editor utilisés localement par l’application.

## Utilisation

Depuis la page d’accueil, créez un extrait, entrez son nom, sa description et son code, puis enregistrez-le. Les extraits existants peuvent être recherchés, modifiés ou supprimés. Sélectionnez-en deux pour ouvrir la comparaison et consulter les différences.
