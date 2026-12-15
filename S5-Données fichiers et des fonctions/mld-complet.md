# MLD complet du Blog

Ce document présente le Modèle Logique de Données (MLD) complet de l'application Blog, composé de 6 tables.

## Règles de transformation appliquées

1. **Entité → Table** : l'identifiant devient la clé primaire (PK).
2. **Relation 1–N → Clé étrangère (FK)** : le côté « 1 » reçoit la clé du côté « N ».
3. **Relation N–N → Table de liaison** : elle reçoit les deux clés, qui forment une clé primaire composée (PK, FK).

## Les 6 tables

```
Table : VILLE
-------------
id_ville (PK)
nom_ville
```

```
Table : AUTEUR
--------------
id_auteur (PK)
nom_auteur
prenom_auteur
email_auteur
id_ville (FK)
```

```
Table : CATEGORIE
-----------------
id_categorie (PK)
nom_categorie
```

```
Table : TAG
-----------
id_tag (PK)
nom_tag
```

```
Table : ARTICLE
---------------
id_article (PK)
titre_article
contenu_article
date_publication
statut_article
image_article
id_auteur (FK)
id_categorie (FK)
```

```
Table : ARTICLE_TAG
-------------------
id_article (PK, FK)
id_tag (PK, FK)
```

## Relations traduites

| Relation MCD | Type | Résultat dans le MLD |
|---|---|---|
| VILLE habite AUTEUR | 1–N | `id_ville (FK)` dans AUTEUR |
| AUTEUR rédige ARTICLE | 1–N | `id_auteur (FK)` dans ARTICLE |
| CATEGORIE regroupe ARTICLE | 1–N | `id_categorie (FK)` dans ARTICLE |
| ARTICLE possède TAG | N–N | Table de liaison `ARTICLE_TAG` |
