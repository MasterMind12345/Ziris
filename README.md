# Ziris

Application web de gestion des présences et de la paie. Les employés pointent depuis leur téléphone, avec contrôle de la position GPS ; le QR code affiché par l'administration ouvre la page de pointage. L'administration suit les présences, les absences, les salaires et génère les fiches de paie en PDF. L'application s'installe comme une PWA.

## Prérequis

- PHP 8.2 avec `pdo_mysql`
- MySQL ou MariaDB
- Une clé Google Maps JavaScript API, pour la carte du pointage

En local, XAMPP suffit : le projet tourne dans `/opt/lampp/htdocs/Ziris`.

## Installation

1. Cloner le dépôt dans le dossier servi par Apache.
2. Créer la base `systeme_presence`.
3. Renseigner l'hôte, l'utilisateur et le mot de passe MySQL dans `config/database.php`.
4. Importer `admin/sql.sql` pour les tables de paie (`config_paie_cameroun`, `entreprise_infos`).
5. Ouvrir `login.php` et se connecter une première fois : les tables `postes`, `users`, `parametres_systeme` et `presences` sont créées à ce moment-là, avec un compte administrateur.

Compte créé au premier lancement : `admin@entreprise.com` / `admin123`. À changer tout de suite depuis le profil admin.

La clé Google Maps se trouve dans `markpresence.php`. Restreignez-la à votre domaine dans Google Cloud Console.

`dompdf` est déjà dans `vendor/`. `composer install` n'est utile que pour le mettre à jour.

## Réinitialiser le mot de passe admin

```sh
php reset_admin.php
```

Le script remet `admin123` sur `admin@entreprise.com`, ou crée le compte s'il n'existe plus. Il ne répond pas depuis le navigateur.

## Organisation

| Dossier ou fichier | Rôle |
|---|---|
| `admin/` | Tableau de bord, employés, postes, présences, absences, salaires, fiches de paie, QR code, paramètres |
| `employee/` | Pointage, tableau de bord, historique des présences, préférences, aide |
| `config/` | Connexion à la base et gestion des thèmes |
| `index.php`, `login.php`, `register.php` | Connexion employé, connexion générale, inscription |
| `markpresence.php` | Pointage GPS, ouvert par le QR code |
| `manifest.json`, `sw.js`, `pwa-*.js` | Installation PWA, cache hors ligne et rappels de pointage |

## Limites connues

Les tables `user_preferences`, `user_devices`, `user_sessions`, `lieux_autorises`, `parametres_salaire`, `periodes_paie` et `fiches_paie_history` n'ont pas encore de script de création dans le dépôt : elles sont à reprendre depuis une base existante.
