# Project Brief - Cuvée Privée Automation

## Client Overview

**Entreprise**: Cuvée Privée
**Activité**: Premier concept store dédié aux amateurs de vin (e-commerce)
**Produits**: Adoptions de vignes, bouteilles personnalisées, coffrets dégustation, box mensuelles, B2B
**CA**: 15M€+ depuis 2018
**Marché**: Amateurs de vin en Europe
**Plateforme**: Drupal 9 + Drupal Commerce

## Contexte Technique

| Élément | Détail |
|---------|--------|
| CMS | Drupal 9 |
| E-commerce | Drupal Commerce (probable) |
| CRM | HubSpot |
| Emailing | Klaviyo |
| Canaux vente | Site web, Amazon |
| Ads | Meta Ads, Google Ads |
| Analytics | Google Analytics (GA4) |

## Les 3 Briefs

### Brief 1: Reporting Automatisé

**Problème**: Reporting quotidien manuel, chronophage, source d'erreurs
- Export manuel commandes Drupal
- Récupération ventes Amazon
- Consolidation dépenses Meta/Google
- Calculs manuels KPIs

**Objectif**: Dashboard automatisé CEO + Marketing

**KPIs à suivre**:
- CA consolidé (site + Amazon)
- Nombre de commandes
- CPA (Cost Per Acquisition)
- ROAS (Return On Ad Spend)
- COS (Cost Of Sale)
- Taux de conversion
- Sessions GA4

**Livrables**:
1. Architecture d'automatisation documentée
2. Scénario n8n fonctionnel
3. Modèle de données reporting
4. Dashboards Looker Studio (CEO + Marketing)

---

### Brief 2: Devis B2B Automatisé

**Problème**: Cycle de vente long, charge commerciale, friction prospects

**Objectif**: Estimation instantanée pour prospects B2B

**Paramètres du formulaire**:
- Nombre de coffrets
- Type de produit (vin/champagne/sans alcool)
- Standing de la cuvée (accessible/best seller/premium)
- Type de livraison (groupée/individuelle)
- Options (personnalisation, carte, etc.)
- Commentaires libres

**Automatisations**:
- Calcul prix automatique avec remises volume
- Génération estimation/devis
- Envoi email automatique
- Enregistrement lead (HubSpot)

**Livrables**:
1. Formulaire interactif (Typeform ou custom)
2. Logique de calcul automatisée
3. Scénario n8n
4. Template email personnalisé

---

### Brief 3: Rétention Box Mensuelle

**Problème**: Churn abonnements, interactions transactionnelles uniquement

**Objectif**: Automatiser parcours de rétention et cross-sell

**Parcours à créer**:

1. **Cross-sell post-réception** (J+30 après commande)
   - Email présentation bouteilles reçues
   - Proposition rachat à l'unité
   - Code promo exclusif abonnés

2. **Prévention churn** (J-10 fin abonnement)
   - Email rappel valeur
   - Incentive -10€
   - Relance si non-action

3. **Post-churn** (après résiliation)
   - Questionnaire satisfaction
   - Collecte raisons départ
   - Tagging automatique motifs

**Livrables**:
1. Parcours cross-sell automatisé
2. Parcours prévention churn
3. Parcours post-churn
4. Scénarios n8n intégrés Klaviyo

---

## Décisions Techniques Prises

| Décision | Choix | Justification |
|----------|-------|---------------|
| Outil automation | **n8n Cloud** | Devs only, volume illimité, flexible |
| Source données Drupal | **API REST (JSON:API)** | Portable Shopify, natif D9 |
| Stockage intermédiaire | Google Sheets | Simple, accessible client |
| Dashboards | Looker Studio | Gratuit, intégré Google |
| CRM | HubSpot (existant) | |
| Emailing | Klaviyo (existant) | |

## Contraintes

- Pas d'accès Drupal pour l'instant (à venir)
- Client non-technique (devs gèrent automations)
- Migration possible vers Shopify à terme
- Volume important (plusieurs centaines commandes/jour en pic)

## Équipe

- **Client**: Cuvée Privée (non-technique)
- **Dev**: [À compléter]
- **Maintenance**: Devs (pas le client)
