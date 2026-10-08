# SNDP AGIL — Gestion des réclamations (version corrigée)

Application PHP simple de gestion des réclamations avec trois rôles : **gérant**, **assistant** et **administrateur**.


## Prérequis

- PHP 8.1+ recommandé (PHP 8.2/8.3 fonctionne).
- Aucune base de données ni Composer nécessaire.

## Lancer le projet

Depuis le dossier du projet :

```bash
php -S localhost:8000
```

Puis ouvrir :

`http://localhost:8000/home.php`

Vous pouvez aussi ouvrir directement `login.php`.

> Sur Windows, si `php` n'est pas reconnu, utilisez le chemin vers `php.exe` de votre installation XAMPP/WAMP, par exemple :
>
> `C:\xampp\php\php.exe -S localhost:8000`

## Comptes de test

Tous les comptes utilisent le mot de passe : **`password`**

| Rôle | Email | ID |
|---|---|---|
| Gérant | `manager@agil.test` | `00G001` |
| Assistant | `assistant@agil.test` | `0AS001` |
| Administrateur | `admin@agil.test` | `00A001` |

## Scénario de test conseillé

1. Connectez-vous comme **gérant**.
2. Ouvrez `+ Nouvelle` et créez une nouvelle réclamation.
3. Vérifiez qu'elle apparaît dans la liste et que son historique contient sa création.
4. Déconnectez-vous.
5. Connectez-vous comme **assistant**.
6. Ajoutez une réponse, changez le statut en `En cours`, puis vérifiez l'historique.
7. Passez ensuite à `Transmis à l’administrateur` ou `Résolu`.
8. Déconnectez-vous et connectez-vous comme **administrateur**.
9. Vérifiez les statistiques, la priorité, les détails et la suppression individuelle.
10. Testez aussi la suppression globale depuis l'espace gérant si vous voulez repartir de zéro.

## Structure

```text
agil_reclamations_fixed/
├── home.php
├── login.php
├── logout.php
├── index.php
├── add.php
├── assistant.php
├── admin.php
├── complaint_details.php
├── config.php
├── functions.php
├── style.css
├── data/
│   ├── users.json
│   ├── stations.json
│   └── reclamations.json
└── uploads/
```

`uploads/` est conservé pour une future gestion d'images, mais la version corrigée ne dépend plus d'un upload de profil pour fonctionner.

## Important

Le JSON est adapté à un petit projet pédagogique/local. Pour une vraie application de production, il faudrait migrer les données vers PostgreSQL/MySQL, ajouter une vraie gestion des utilisateurs/stations et renforcer les permissions et la gestion des fichiers.
