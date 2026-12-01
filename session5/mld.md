
# Livrable : Modèle Logique de Données (MLD)

## 1. Présentation des tables

### AUTEUR
- `id_auteur` (PK)

### SERVICES
- `id_services` (PK)
- `nom_services`
- `image_services`
- `id_auteur` (FK)

### TAG
- `id_tag` (PK)
- `image_tag`
- `id_auteur` (FK)

## 2. Les relations

### Relation 1 : AUTEUR – SERVICES

**AUTEUR (0,N) ajoute SERVICES (1,1)**

- Un auteur peut ajouter zéro ou plusieurs services.
- Un service est ajouté par un seul auteur.

### Relation 2 : AUTEUR – TAG

**AUTEUR (0,N) crée TAG (1,1)**

- Un auteur peut créer zéro ou plusieurs tags.
- Un tag est créé par un seul auteur.

## 3. MLD final

```sql
AUTEUR (
    id_auteur PK
)

SERVICES (
    id_services PK,
    nom_services,
    image_services,
    id_auteur FK
)

TAG (
    id_tag PK,
    image_tag,
    id_auteur FK
)
```

## 4. Conclusion

Le modèle contient trois tables : AUTEUR, SERVICES et TAG.

Les deux relations sont de type **1:N (One-to-Many)**.

La clé étrangère `id_auteur` permet de relier les tables SERVICES et TAG à la table AUTEUR.
