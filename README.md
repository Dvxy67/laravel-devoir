# Projet Laravel - Authentification et Gestion d'Articles

**Auteur :** Jean  
**Date :** 6 février 2026

## Validations mises en place et justifications

### Formulaire de connexion
```php
'username' => 'required|string'
'password' => 'required|string|min:6'
```
**Justification :**
- `username required` : Le nom d'utilisateur est obligatoire pour identifier l'utilisateur en base de données
- `password required|min:6` : Le mot de passe est obligatoire et doit faire minimum 6 caractères pour assurer un niveau de sécurité minimal

### Formulaire de création d'article
```php
'title' => 'required|string|max:255'
'content' => 'required|string|min:10'
```
**Justification :**
- `title required|max:255` : Le titre est obligatoire et limité à 255 caractères (standard pour les champs titre en base de données)
- `content required|min:10` : Le contenu doit faire au moins 10 caractères pour garantir un article substantiel et éviter les soumissions vides

## Vérifications effectuées

### Sessions
- ✅ Session créée après login réussi avec `session(['user_id' => $user->id, 'username' => $user->username])`
- ✅ Vérification de session avant accès aux pages protégées : `if (!session('user_id'))`
- ✅ Session supprimée lors de la déconnexion avec `session()->flush()`
- ✅ Configuration : `SESSION_DRIVER=file` dans `.env`

### Base de données
- ✅ Table `users` : Utilisateur créé avec mot de passe hashé via `Hash::make()`
- ✅ Table `articles` : Articles enregistrés avec `user_id` lié à l'utilisateur connecté
- ✅ Relation : `Article belongsTo User` et `User hasMany Articles`
- ✅ Clé étrangère : `foreignId('user_id')->constrained()->onDelete('cascade')`

### Redirections
- ✅ Login réussi → Redirect vers `/dashboard` avec message `'Bienvenue ' . $user->username`
- ✅ Login échoué → Redirect back avec erreur `'Identifiants incorrects'`
- ✅ Logout → Redirect vers `/` (home) avec message `'Vous êtes déconnecté'`
- ✅ Accès page protégée sans login → Redirect vers home avec erreur
- ✅ Article créé → Redirect vers dashboard avec message `'Article créé avec succès !'`

## Tests réalisés

### Authentification
1. **Login avec identifiants corrects**
   - Username : `jean`, Password : `password123`
   - ✅ Redirection vers dashboard
   - ✅ Message de succès affiché
   - ✅ Session créée (vérifiable dans `storage/framework/sessions/`)

2. **Login avec identifiants incorrects**
   - Username : `jean`, Password : `mauvais`
   - ✅ Reste sur la page de login
   - ✅ Message d'erreur : "Identifiants incorrects"

3. **Validation des champs vides**
   - Soumission du formulaire avec champs vides
   - ✅ Erreurs de validation affichées
   - ✅ Messages : "The username field is required", "The password field is required"

4. **Déconnexion**
   - ✅ Redirection vers page d'accueil
   - ✅ Session supprimée
   - ✅ Impossibilité d'accéder au dashboard après logout

### Création d'articles
1. **Création d'article valide**
   - Titre : "Mon premier article"
   - Contenu : "Ceci est le contenu de mon article..."
   - ✅ Article enregistré en base de données
   - ✅ `user_id` correctement lié à l'utilisateur connecté
   - ✅ Message de succès affiché

2. **Validation : contenu trop court**
   - Contenu : "Court" (5 caractères)
   - ✅ Erreur de validation : "The content field must be at least 10 characters"

3. **Vérification en base de données**
   - ✅ Table `articles` contient l'article avec le bon `user_id`
   - ✅ Timestamps `created_at` et `updated_at` renseignés

## Captures d'écran

Les captures d'écran se trouvent dans le dossier `/screenshots` :

1. **01-login-form.png** : Page d'accueil avec formulaire de connexion
2. **02-password-error.png** : Erreur mots de passe incorrects
3. **03-dashboard-success.png** : Dashboard après login réussi avec message de succès
4. **04-create-article-form.png** : Formulaire de création d'article 
5. **05-article-created.png** : Dashboard avec article créé et affiché
6. **06-database-users.png** : Table `users` dans phpMyAdmin
7. **07-database-articles.png** : Table `articles` dans phpMyAdmin avec `user_id`

## Structure du code

### Routes (`routes/web.php`)
- `GET /` : Page d'accueil
- `POST /login` : Authentification
- `POST /logout` : Déconnexion
- `GET /dashboard` : Page utilisateur connecté
- `GET /articles/create` : Formulaire création article
- `POST /articles` : Enregistrement article

### Contrôleurs
- `UserController` : Gestion login, logout, dashboard
- `ArticleController` : Gestion création articles

### Modèles
- `User` : Relation `hasMany(Article::class)`
- `Article` : Relation `belongsTo(User::class)`

---

**Lien GitHub :** https://github.com/Dvxy67/laravel-devoir