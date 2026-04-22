<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        h2 {
            background-color: #f3f4f6;
            padding: 8px;
            border-left: 4px solid #2563eb;
            margin-top: 25px;
        }
        h3 {
            color: #374151;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
        }
        .info {
            background-color: #e0f2fe;
            padding: 10px;
            border-left: 4px solid #0284c7;
            margin: 15px 0;
        }
        .warning {
            background-color: #fed7aa;
            padding: 10px;
            border-left: 4px solid #ea580c;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-before: always;
        }
        .code {
            background-color: #f3f4f6;
            padding: 5px;
            font-family: monospace;
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>📋 Guide d'utilisation</h1>
    <p>Bar Management - Système de gestion de bar</p>
    <p>Version {{ $version }} - {{ $date }}</p>
</div>

<!-- SOMMAIRE -->
<h2>📖 Sommaire</h2>
<ul>
    <li><a href="#connexion">1. Connexion</a></li>
    <li><a href="#dashboard">2. Tableau de bord</a></li>
    <li><a href="#produits">3. Gestion des produits</a></li>
    <li><a href="#fournisseurs">4. Gestion des fournisseurs</a></li>
    <li><a href="#ventes">5. Gestion des ventes</a></li>
    <li><a href="#stock">6. Entrées de stock</a></li>
    <li><a href="#inventaire">7. Inventaire</a></li>
    <li><a href="#rapports">8. Rapports</a></li>
    <li><a href="#utilisateurs">9. Gestion des utilisateurs</a></li>
    <li><a href="#notifications">10. Notifications</a></li>
    <li><a href="#conditionnements">11. Conditionnements</a></li>
    <li><a href="#depannage">12. Dépannage</a></li>
</ul>

<!-- 1. CONNEXION -->
<h2 id="connexion">1. 🔐 Connexion</h2>
<p>Pour accéder à l'application, ouvrez votre navigateur et allez à l'adresse :</p>
<div class="code">http://localhost:8000/login</div>

<p><strong>Comptes par défaut :</strong></p>
<p>Les identifiants de connexion sont fournis par l'administrateur du système. Veuillez contacter votre administrateur pour obtenir vos accès.</p>

<div class="info">
    <strong>💡 Info :</strong> L'administrateur peut modifier, créer ou supprimer des utilisateurs. Le gérant et le caissier ont des droits limités.
</div>

<!-- 2. TABLEAU DE BORD -->
<h2 id="dashboard">2. 📊 Tableau de bord</h2>
<p>Le tableau de bord affiche les informations clés en temps réel :</p>
<ul>
    <li><strong>Stock total</strong> : nombre total de bouteilles en stock</li>
    <li><strong>Valeur du stock</strong> : valeur totale du stock</li>
    <li><strong>Ventes aujourd'hui</strong> : chiffre d'affaires du jour</li>
    <li><strong>Alertes stock</strong> : nombre de produits en stock bas</li>
    <li><strong>Graphiques</strong> : ventes des 7 derniers jours et top 5 produits</li>
</ul>

<!-- 3. PRODUITS -->
<h2 id="produits">3. 🍹 Gestion des produits</h2>
<p>Permet d'ajouter, modifier, désactiver ou supprimer des produits.</p>

<h3>Ajouter un produit</h3>
<ol>
    <li>Aller dans <strong>Produits</strong> → <strong>Nouveau produit</strong></li>
    <li>Remplir le formulaire (nom, prix, fournisseur, seuil d'alerte)</li>
    <li>Cliquer sur <strong>Enregistrer</strong></li>
</ol>

<h3>Modifier un produit</h3>
<ol>
    <li>Cliquer sur l'icône <strong>✏️ (crayon)</strong> à côté du produit</li>
    <li>Modifier les informations</li>
    <li>Cliquer sur <strong>Mettre à jour</strong></li>
</ol>

<h3>Désactiver un produit</h3>
<ol>
    <li>Cliquer sur l'icône <strong>🚫 (cercle barré)</strong></li>
    <li>Le produit devient inactif et n'apparaît plus dans les ventes</li>
</ol>

<div class="warning">
    <strong>⚠️ Attention :</strong> La suppression d'un produit n'est possible que s'il n'a jamais été utilisé dans une vente.
</div>

<!-- 4. FOURNISSEURS -->
<h2 id="fournisseurs">4. 🚚 Gestion des fournisseurs</h2>
<p>Permet d'ajouter, modifier ou supprimer des fournisseurs.</p>
<ul>
    <li><strong>Ajouter</strong> : Nouveau fournisseur → Remplir les informations → Enregistrer</li>
    <li><strong>Modifier</strong> : Cliquer sur ✏️</li>
    <li><strong>Supprimer</strong> : Cliquer sur 🗑️</li>
</ul>

<!-- 5. VENTES -->
<h2 id="ventes">5. 🛒 Gestion des ventes</h2>

<h3>Enregistrer une vente</h3>
<ol>
    <li>Aller dans <strong>Ventes</strong> → <strong>Nouvelle vente</strong></li>
    <li>Sélectionner un produit et sa quantité</li>
    <li>Cliquer sur <strong>Ajouter un produit</strong> pour ajouter plusieurs articles</li>
    <li>Choisir le mode de paiement (Espèces, Carte, Virement)</li>
    <li>Appliquer une remise si nécessaire</li>
    <li>Cliquer sur <strong>Valider la vente</strong></li>
</ol>

<h3>Générer une facture</h3>
<ol>
    <li>Après la vente, aller dans le détail</li>
    <li>Cliquer sur <strong>Télécharger PDF</strong> ou <strong>Ticket de caisse</strong></li>
</ol>

<!-- 6. ENTRÉES DE STOCK -->
<h2 id="stock">6. 📦 Entrées de stock</h2>
<p>Permet d'enregistrer les livraisons des fournisseurs.</p>
<ol>
    <li>Aller dans <strong>Entrées de stock</strong> → <strong>Nouvelle entrée</strong></li>
    <li>Sélectionner le produit et le fournisseur</li>
    <li>Saisir la quantité (bouteilles) et/ou le nombre de casiers</li>
    <li>Saisir le prix d'achat unitaire</li>
    <li>Valider → Le stock augmente automatiquement</li>
</ol>

<!-- 7. INVENTAIRE -->
<h2 id="inventaire">7. 📋 Inventaire</h2>
<p>Permet de comparer le stock théorique avec le stock réel.</p>
<ol>
    <li>Aller dans <strong>Inventaire</strong> → <strong>Nouvel inventaire</strong></li>
    <li>Saisir les quantités réelles comptées</li>
    <li>Les écarts sont calculés automatiquement</li>
    <li>Valider → Le stock est mis à jour</li>
</ol>

<!-- 8. RAPPORTS -->
<h2 id="rapports">8. 📈 Rapports</h2>
<p>Accéder à <strong>Rapports</strong> pour :</p>
<ul>
    <li>Voir les graphiques des ventes (mensuelles et quotidiennes)</li>
    <li>Consulter le top 10 des produits les plus vendus</li>
    <li>Exporter les ventes en Excel</li>
    <li>Exporter le stock en Excel</li>
    <li>Voir les bénéfices par produit</li>
</ul>

<!-- 9. UTILISATEURS -->
<h2 id="utilisateurs">9. 👥 Gestion des utilisateurs</h2>
<p><strong>Réservé à l'administrateur.</strong></p>
<ul>
    <li>Aller dans <strong>Utilisateurs</strong></li>
    <li>Ajouter, modifier ou supprimer un utilisateur</li>
    <li>Assigner un rôle (Admin, Gérant, Caissier)</li>
</ul>

<!-- 10. NOTIFICATIONS -->
<h2 id="notifications">10. 🔔 Notifications</h2>
<p>Les notifications apparaissent quand un produit est en stock bas.</p>
<ul>
    <li>Une icône cloche avec un badge rouge indique le nombre de notifications non lues</li>
    <li>Cliquer sur la cloche pour voir les détails</li>
    <li>Cliquer sur le bouton "Tout marquer comme lu" pour les supprimer</li>
</ul>

<!-- 11. CONDITIONNEMENTS -->
<h2 id="conditionnements">11. 📦 Conditionnements</h2>
<p>Permet de gérer les types d'emballage :</p>
<ul>
    <li><strong>Bouteille</strong> = 1 unité</li>
    <li><strong>Canette</strong> = 1 unité</li>
    <li><strong>Pack de 6</strong> = 6 unités</li>
    <li><strong>Carton</strong> = 12 unités</li>
    <li><strong>Casier</strong> = 24 unités</li>
</ul>

<!-- 12. DÉPANNAGE -->
<h2 id="depannage">12. 🔧 Dépannage</h2>

<h3>Problème de connexion</h3>
<ul>
    <li>Vérifier que le serveur est démarré (<span class="code">php artisan serve</span>)</li>
    <li>Vérifier les identifiants (email et mot de passe)</li>
</ul>

<h3>Le stock ne diminue pas après une vente</h3>
<ul>
    <li>Vérifier que le produit est actif</li>
    <li>Contacter l'administrateur</li>
</ul>

<h3>Erreur 419 - Page expirée</h3>
<ul>
    <li>Rafraîchir la page et réessayer</li>
    <li>Vider le cache du navigateur</li>
</ul>

<h3>Contacter le support</h3>
<p>En cas de problème technique : <strong>support@barmanagement.com</strong></p>

<!-- FOOTER -->
<div class="footer">
    <p>Bar Management - Logiciel de gestion de bar</p>
    <p>Document généré automatiquement - {{ $date }}</p>
</div>

</body>
</html>