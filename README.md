# Mémoires Soutenus — UATM GASA Formation

Plateforme de dépôt, validation et consultation des mémoires soutenus à l'UATM GASA Formation.
Refonte propre du projet original : structure clarifiée, authentification simplifiée
(un seul formulaire d'inscription et un seul de connexion), interface modernisée avec
Tailwind CSS, et sidebar responsive.

## Pile technique

- **PHP 8+** (POO, PDO)
- **MySQL** (MariaDB compatible — XAMPP / WAMP)
- **HTML5 / CSS3 / JavaScript**
- **Tailwind CSS** (via CDN, aucune compilation requise)
- **Font Awesome 6** (icônes)

## Installation (XAMPP / WAMP)

1. Copiez le dossier `memoires_app/` dans `htdocs/`
2. Démarrez Apache et MySQL depuis le panneau XAMPP
3. Importez le fichier `Config/database.sql` dans phpMyAdmin
4. Ajustez si besoin les identifiants MySQL dans `Config/connexion.php`
5. Ouvrez votre navigateur sur : `http://localhost/memoires_app/`

## Comptes de démonstration

Tous les comptes ont pour mot de passe : **password**

| Rôle           | Identifiant    |
|----------------|----------------|
| Direction      | `admin_de`     |
| Bibliothécaire | `bibliothecaire` |
| Professeur     | `prof.martin`  |
| Étudiant       | `jean.dupont`  |

## Arborescence

```
memoires_app/
├── index.php                 → Page d'accueil publique
├── Config/                   → Connexion DB, constantes, schéma SQL
├── classes/                  → Modèles métier (POO)
├── Repository/               → Accès aux données (PDO)
├── Controller/               → Logique des actions HTTP
├── View/
│   ├── auth/                 → 2 formulaires : login.php + register.php
│   ├── etudiant/             → Espace étudiant
│   ├── professeur/           → Espace encadreur
│   ├── de/                   → Espace Direction des Études
│   ├── bibliothecaire/       → Espace bibliothèque
│   └── shared/               → Layout commun, sidebar, listes
├── assets/                   → CSS / JS
└── uploads/memoires/         → Fichiers PDF déposés
```

## Authentification

Le flux à 3 étapes (vérification → création → connexion) a été simplifié en
**un unique formulaire d'inscription**. L'utilisateur saisit en une seule fois :

- son matricule ou numéro d'employé (préalablement créé par la Direction)
- son nom d'utilisateur
- son mot de passe (+ confirmation)

La logique de vérification reste identique côté serveur (`AuthController::register`).


| Rôle           | Nom d'utilisateur | Mot de passe |
| -------------- | ----------------- | ------------ |
| DE             | admin_de          | password     |
| Bibliothécaire | bibliothecaire    | password     |
| Professeur     | prof.martin       | password     |
| Professeur     | prof.diallo       | password     |
| Professeur     | prof.tchibozo     | password     |
| Étudiant       | jean.dupont       | password     |
| Étudiant       | marie.kone        | password     |
| Étudiant       | pierre.nze        | password     |
| Étudiant       | franck.mboumba    | password     |
| Étudiant       | bertrand.leyama   | password     |
| Consultant     | grace.assoumou    | password     |
| Consultant     | aurelie.meye      | password     |
| Consultant     | felix.magnagna    | password     |

