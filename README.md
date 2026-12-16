# Cinéma — TP Laravel, ESGI 3e année

Cette application permet de consulter un catalogue de films et de programmer des séances. Depuis un film, on peut explorer son genre et son distributeur. Depuis une séance, on peut retrouver la fiche du film et consulter l’équipe affectée à la projection.

## Fonctionnalités

- Accès réservé aux utilisateurs connectés, avec authentification par session et déconnexion depuis la barre de navigation.
- Catalogue alphabétique paginé à 10 films par page, fiches avec synopsis, durée et date de sortie.
- Fiches des genres et des distributeurs avec leurs films associés.
- Séances triées par date et heure, avec salle et identité des trois employés.
- Formulaire de création avec listes filtrées par fonction, validation côté serveur, erreurs en français et confirmation après enregistrement.

## Environnement et prérequis

Le projet utilise Laravel 13.46.0, PHP 8.6, Laravel Sail, MySQL 8.4, Eloquent, Blade et du CSS natif. Les tests utilisent PHPUnit 12 et SQLite en mémoire.

Les commandes ci-dessous s’exécutent dans Bash, depuis la racine du projet. Sous Windows, utiliser Ubuntu sous WSL2 avec l’intégration Docker Desktop activée pour cette distribution. Placer le projet dans le système de fichiers Linux, par exemple dans `~/projects/tp-laravel-cinema`.

Prévoir Docker avec Compose v2, OpenSSL, un accès réseau pour la première installation et les ports 80, 3306 et 5173 disponibles. PHP et Composer sont exécutés dans Docker. La feuille de style est servie directement depuis `public/css/cinema.css`. Aucun lancement de Vite ou de npm n’est nécessaire.

```bash
docker info
docker compose version
openssl version
```

## Première installation sur une copie neuve

### 1. Configurer Laravel et MySQL

Utiliser cette procédure uniquement si le projet ne possède pas encore de fichier `.env`. Conserver le fichier `composer.lock` fourni.

```bash
cp .env.example .env
sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=$(openssl rand -hex 24)/" .env
```

Le fichier d’exemple définit les paramètres suivants.

| Variable | Valeur ou rôle |
|---|---|
| `APP_URL` | `http://localhost` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `mysql`, nom du service Docker |
| `DB_PORT` | `3306`, port interne du conteneur |
| `DB_DATABASE` | `cinema` |
| `DB_USERNAME` | `sail` |
| `DB_PASSWORD` | Généré localement avant le premier démarrage |
| `APP_KEY` | Générée à l’étape 3 |

Au premier démarrage sur un volume vide, le service MySQL crée la base et l’utilisateur. Conserver ensuite le même mot de passe pour ce volume. Ne jamais distribuer le fichier `.env`.

Si les ports sont occupés, ajouter par exemple `APP_PORT=8080`, `FORWARD_DB_PORT=3307` et `VITE_PORT=5174` dans `.env` et adapter `APP_URL=http://localhost:8080`. Garder `DB_PORT=3306` dans le réseau Docker.

### 2. Installer les dépendances avant de lancer Sail

L’exécutable Sail et le Dockerfile PHP 8.6 font partie des dépendances Composer. Si `vendor/` est absent, utiliser le conteneur Composer suivant.

```bash
docker run --rm -u "$(id -u):$(id -g)" \
  -v "$PWD:/var/www/html" -w /var/www/html \
  laravelsail/php84-composer:latest \
  composer install --ignore-platform-reqs --no-scripts --no-interaction --no-progress
```

L’option `--ignore-platform-reqs` sert uniquement à cette installation initiale sous PHP 8.4. Vérifier les dépendances dans le conteneur PHP 8.6 à l’étape suivante.

### 3. Démarrer et initialiser l’application

```bash
./vendor/bin/sail up -d
./vendor/bin/sail composer check-platform-reqs
./vendor/bin/sail artisan key:generate --no-interaction
./vendor/bin/sail ps
```

Attendre que MySQL indique `healthy` dans la sortie de `sail ps`. Initialiser ensuite la base neuve.

```bash
./vendor/bin/sail artisan migrate --seed --no-interaction
./vendor/bin/sail artisan migrate:status --no-interaction
```

`DatabaseSeeder` appelle `CinemaSeeder`. Une installation neuve contient 15 films, 5 genres, 3 distributeurs, 6 employés, 3 fonctions et 3 séances. Créer ensuite le premier compte comme indiqué ci-dessous.

Pour exécuter ces opérations séparément, utiliser `./vendor/bin/sail artisan migrate --no-interaction` puis `./vendor/bin/sail artisan db:seed --no-interaction`. Le seeding peut mettre à jour des données d’exemple. Il est inutile de le relancer à chaque démarrage.

### 4. Créer un compte et se connecter

Depuis la racine du projet, avec Sail démarré et les migrations appliquées, lancer cette commande dans un terminal interactif.

```bash
./vendor/bin/sail artisan user:create
```

Saisir le nom, une adresse e-mail unique, puis un mot de passe de 8 caractères minimum et sa confirmation. Les deux saisies du mot de passe sont masquées. Le modèle Laravel enregistre uniquement son empreinte. La commande crée un compte dans la base configurée et peut être relancée pour un autre utilisateur. Aucun compte de démonstration prédéfini ni formulaire d’inscription publique n’est fourni.

Ouvrir la [page de connexion](http://localhost/login). Après connexion, l’application revient à la page demandée ou ouvre le [catalogue](http://localhost/films). Après cinq échecs pour la même adresse e-mail et la même adresse IP, patienter jusqu’à la fin de la fenêtre de 60 secondes. Le bouton **Déconnexion** ferme la session.

## Utilisation quotidienne

```bash
./vendor/bin/sail up -d
./vendor/bin/sail ps
```

L’application est accessible sur [localhost](http://localhost). Pour arrêter les services en conservant le volume MySQL, utiliser la commande suivante.

```bash
./vendor/bin/sail down
```

## Tests avec une base isolée

Une fois Sail démarré, exécuter la suite complète dans le conteneur. Les variables de connexion s’appliquent uniquement au processus de test.

```bash
./vendor/bin/sail exec -T laravel.test bash -c 'DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --compact'
```

Les tests fonctionnels couvrent la création de comptes, la connexion, la protection des routes, la déconnexion, la pagination, les fiches et les erreurs 404, le tri des séances, les relations chargées, le formulaire, la validation des affectations et l’enregistrement. La base SQLite disparaît à la fin du processus.

## Routes de l’application

Les deux routes de connexion sont réservées aux visiteurs. Toutes les autres routes du tableau exigent une session authentifiée.

| Méthode | URL | Nom | Fonction |
|---|---|---|---|
| GET | `/login` | `login` | Formulaire de connexion |
| POST | `/login` | `login.store` | Vérification des identifiants |
| POST | `/logout` | `logout` | Déconnexion |
| GET | `/` | — | Redirection vers `/films` |
| GET | `/films` | `films.index` | Catalogue, page suivante avec `?page=2` |
| GET | `/film/{id}` | `films.show` | Fiche du film |
| GET | `/genre/{id}` | `genres.show` | Genre et films associés |
| GET | `/distributeur/{id}` | `distributeurs.show` | Distributeur et films associés |
| GET | `/seances` | `seances.index` | Liste chronologique |
| GET | `/seances/create` | `seances.create` | Formulaire |
| POST | `/seances` | `seances.store` | Validation et enregistrement |

Les fiches renvoient une réponse 404 pour un identifiant absent de la base ou non numérique. La commande `./vendor/bin/sail artisan route:list --no-interaction` affiche aussi les routes techniques de Laravel et de Boost, dont `GET /up` pour le contrôle de santé.

## Modèle de données et relations Eloquent

Un film appartient à un genre et à un distributeur (`belongsTo`). Chacun expose ses films avec `films()` (`hasMany`). Un film possède plusieurs séances et chaque séance référence un seul film.

`Personne` porte le nom et le prénom. `Employe` relie une personne à une fonction. La contrainte unique sur `employes.personne_id` limite chaque personne à une seule fiche employé. Une même fonction peut être occupée par plusieurs employés.

Les trois postes d’une séance utilisent des relations `belongsTo` distinctes vers `Employe`.

| Relation de `Seance` | Clé étrangère | Relation inverse de `Employe` |
|---|---|---|
| `projectionniste()` | `projectionniste_id` | `seancesProjectionniste()` |
| `caissier()` | `caissier_id` | `seancesCaissier()` |
| `controleur()` | `controleur_id` | `seancesControleur()` |

Les contrôleurs chargent les relations nécessaires avec `with()` avant le rendu Blade. Par exemple, `projectionniste.personne` donne accès à l’identité du projectionniste sans lancer une requête par séance.

`StoreSeanceRequest` vérifie les champs obligatoires, le film, la date, l’heure, la salle et les trois affectations. Les employés doivent être distincts et avoir la fonction attendue. Le contrôleur assemble la date et l’heure dans `date_heure`, enregistre la séance et redirige vers la liste.
