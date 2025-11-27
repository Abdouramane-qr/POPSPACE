# 🌐 POPSPACE — Documentation Fonctionnelle (v1)

PopSpace est une solution qui met en relation des entreprises ou des particuliers avec une grande communauté de **posteurs** afin de diffuser des visuels (images ou vidéos) sur les réseaux sociaux disposant de l’option **stories** :

- WhatsApp
- Snapchat
- Instagram
- Facebook

L’objectif principal : **diffuser massivement des visuels via des comptes personnels réels afin de générer de la visibilité authentique.**

---

## 🧠 Architecture Globale

PopSpace se compose de **trois plateformes interconnectées** :

1. **POPSTATION** — Centre de gestion des posteurs (administration)
2. **Popspace.com** — Tunnel de demande de campagnes
3. **POPP** — Plateforme utilisée par les posteurs

---

---

# I. 🚀 POPSTATION (plateforme administrateur)

POPSTATION est l’application destinée **aux administrateurs** chargés de gérer la communauté, contrôler les inscriptions, attribuer les droits de vues et gérer les profils spéciaux (PopStars).

---

## 🖥️ A. Interface & Modules

### 1. Accueil / Dashboard
Affiche :
- Nombre total de vues journalier (tous réseaux confondus)
- Nombre total de vues par réseau social

---

### 2. Gestion des Administrateurs
- Liste des administrateurs
- Bouton / action pour créer un nouvel administrateur

---

### 3. Gestion des Posteurs
> Interface principale où sont regroupées toutes les inscriptions utilisateurs.

#### 3.1. Liste générale
- Tous les posteurs enregistrés

#### 3.2. SousOnglets
- **Posteurs à jour**
- **Posteurs en attente**  
  > Validation obligatoire d’un posteur inscrit.  
  L’admin évalue les données et attribue :
  - **Nombre de vues par jour**
  - **Nombre de vues par réseau**
  Une **validation par email** est envoyée précisant :
  - Le quota attribué
  - L’estimation financière liée
- **Posteurs désactivés**

---

## B. Filtres contextuels

Filtres à multiples choix (multi-select) :
- Pays
- Villes
- Tranche d’âge
- Nombre de vues par utilisateur (intervalle)
- Sexe : H / F / H+F
- Profil professionnel (multi-catégories)
- Code POPP

---

## C. Actions sur les Posteurs

### 1. Transformer un posteur → **PopParrain**
- Changement de statut
- L’utilisateur quitte l’onglet posteurs
- Un **code POPP** est généré automatiquement

---

### 2. Création d’un compte **PopStar**
> Comptes spéciaux — gérés uniquement par l’administrateur.

Cas d’usage :
- Personnalités influentes
- Célébrités
- Artistes
- Leaders religieux

Catégorisation PopStars :
- Personnalité publique
- Personnalité religieuse
- Artiste musicien
- Artiste culturel
- Influenceur généraliste
- Influenceur mode

---

### Formulaire de création PopStar
- Nom
- Prénom(s)
- Pseudonyme (optionnel)
- Photo actuelle
- Email
- Pays de résidence
- Ville de résidence
- Numéro WhatsApp
- Compte de paiement
- Cachet par poste :
  - **Affiche / visuel**
  - **Vidéo à produire (message personnalisé)**

---

## D. Gestion des PopParrains

### Liste des parrains
- Affiche le **Code POPP** attribué
- Fonction de consultation des **filleuls référés**

> Objectif : Incentives et programme de parrainage interne.

---

---

# Glossaire

### Posteur
Utilisateur ayant un compte POPP qui publie des stories sur ses réseaux sociaux.

### PopParrain
Ancien posteur transformé, disposant d’un code pour recruter d’autres posteurs (filleuls).

### PopStar
Profil premium / VIP géré hors inscription classique. Payé par cachet.

---

# Objectifs Clés

- Approche scalable par communauté (réseau réel).
- Traçabilité des vues par réseau.
- Attribution de quotas par profil.
- Marketing audiovisuel organique et viral.

---

# État d’usage (IA / RAG)
Ce document décrit :
- Les rôles
- Les permissions
- Les états d’utilisateur
- Les formulaires et leurs champs
- Les workflows de validation

Il peut être indexé **agent IA / knowledge base** pour :
- Processus de campagne
- Workflow d’activation de posteur
- Support interne
- Automatisation PopStar onboarding

---

_Fin du document._
