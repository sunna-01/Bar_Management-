# Guide d'utilisation - Bar Management

## Connexion
- URL : http://localhost:8000/login
- Comptes par défaut :
  - Admin : admin@bar.com / admin123
  - Gérant : gerant@bar.com / gerant123
  - Caissier : caissier@bar.com / caissier123

## Tableau de bord
Affiche les statistiques en temps réel :
- Stock total et valeur
- Ventes du jour
- Alertes stock bas
- Graphiques des ventes (7 jours)
- Top 5 produits vendus

## Gestion des produits
- **Ajouter** : Remplir le formulaire (nom, prix, fournisseur, seuil d'alerte)
- **Modifier** : Cliquer sur l'icône crayon
- **Désactiver** : Cliquer sur l'icône "interdit" (un produit désactivé n'apparaît plus dans les ventes)
- **Prix d'achat moyen** : Calculé automatiquement à partir des entrées de stock

## Gestion des fournisseurs
- Ajouter / Modifier / Supprimer des fournisseurs

## Ventes
- **Nouvelle vente** : Sélectionner les produits, quantités, appliquer remise
- **Facture PDF** : Télécharger la facture après la vente
- **Ticket de caisse** : Télécharger le ticket simplifié
- **Historique** : Liste de toutes les ventes

## Entrées de stock
- Enregistrer les livraisons des fournisseurs
- Le stock du produit augmente automatiquement

## Inventaire
- **Nouvel inventaire** : Saisir les quantités réelles comptées
- Les écarts sont calculés automatiquement
- Le stock est mis à jour après validation

## Rapports
- **Tableau de bord rapports** : Graphiques des ventes
- **Export Excel** : Ventes et stock
- **Rapport bénéfices** : Marge par produit

## Gestion des utilisateurs
- **Admin uniquement** : Créer, modifier, supprimer des utilisateurs
- Rôles disponibles : Admin, Gérant, Caissier

## Notifications
- Alertes automatiques quand un produit est en stock bas
- Icône cloche avec badge rouge
- Cliquer pour voir les notifications

## Déconnexion
- Cliquer sur "Déconnexion" dans le menu latéral