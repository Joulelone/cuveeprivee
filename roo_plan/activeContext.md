# Active Context - Cuvée Privée

## Current Status

**Phase**: Validation API terminée → préparation tests en local
**Blockers**: Aucun critique (reste: créer user API dédié)
**Last Updated**: 2026-01-05

---

## 🎯 Contexte Actuel

### Validations Complétées
- ✅ **JSON:API activé** sur https://cuvee-privee.com/jsonapi
- ✅ **Endpoint commerce_order** accessible avec auth
- ✅ **Extrait réel obtenu** avec `include=order_items,order_items.purchased_entity`
- ✅ **Champ `state`** existe (completed, canceled, etc.)
- ✅ **Sécurité OK** - données protégées (auth requise)
- ✅ **CSV référence** fourni: `csv/export_all-order.csv` (55 colonnes, 33 lignes, date = 2026-01-01)
- ✅ **Accès BO admin** reçu

### Points Validés
- Clé primaire reporting: `order_uuid` (UUID) + stockage `order_number` + `order_id_internal`
- Timezone business pour la date `placed`: **Europe/Paris**
- Table `order_items`: **non requise en V1** (KPI core uniquement, ajout possible si Top produits demandé)
- Approche: **tests en local d'abord**, aucune écriture en prod

---

## Structure API Confirmée (JSON:API)

```json
{
  "type": "commerce_order--default",
  "id": "<uuid>",
  "attributes": {
    "drupal_internal__order_id": 1071,
    "order_number": "33",
    "state": "completed",
    "total_price": { "number": "100.000000", "currency_code": "EUR" },
    "total_paid": { "number": "100.000000", "currency_code": "EUR" },
    "mail": "client@example.com",
    "placed": "2021-11-08T22:47:13+00:00"
  },
  "relationships": {
    "order_items": { "data": [...] }
  }
}
```

---

## Plan Détaillé

### PHASE 0: Setup ✅ QUASI TERMINÉ

#### 0.1 Drupal
- [x] JSON:API activé sur site client ✅
- [x] Endpoint commerce_order accessible ✅
- [x] Sécurité validée (auth requise) ✅
- [ ] Créer user API dédié "api_n8n" (recommandé pour prod)
- [ ] Préparer environnement local (DDEV + Drupal 9 + Commerce)
- [ ] Créer produits/commandes fictives pour tests JSON:API

#### 0.2 n8n Cloud
- [ ] Créer compte n8n Cloud (Starter ~20€/mois)
- [ ] Configurer credentials Drupal (Basic Auth)
- [ ] Configurer credentials Google (Sheets, Analytics)

#### 0.3 Google Workspace
- [ ] Créer Google Sheet destination (structure KPIs)
- [ ] Créer projet Looker Studio

---

### PHASE 1: Brief 1 - Reporting Automatisé

#### 1.1 Architecture Sources de Données

```
┌─────────────────────────────────────────────────────────────┐
│                    SOURCES SÉPARÉES                         │
├─────────────────────┬───────────────────────────────────────┤
│  Drupal JSON:API    │        Amazon (à définir)             │
│  → orders_drupal    │        → orders_amazon                │
│  (VALIDÉ ✅)        │                                       │
└──────────┬──────────┴──────────────┬────────────────────────┘
           │                         │
           └────────────┬────────────┘
                        ▼
┌─────────────────────────────────────────────────────────────┐
│   daily_marketing   │   daily_sessions   │   daily_summary  │
│   (Meta + Google)   │   (GA4)            │   (fusion KPIs)  │
└─────────────────────┴────────────────────┴──────────────────┘
```

#### 1.2 Schéma de Données

**Table `orders_drupal`** (source: Drupal JSON:API - CONFIRMÉ)

| Colonne | Type | Source API | Notes |
|---------|------|------------|-------|
| order_uuid | STRING | `data.id` | Clé technique stable |
| order_id_internal | INT | `attributes.drupal_internal__order_id` | ID interne Drupal |
| order_number | STRING | `attributes.order_number` | ID lisible |
| date | DATE | dérivé de `attributes.placed` | UTC → timezone business |
| total_ttc | DECIMAL | `attributes.total_price.number` | TTC |
| total_paid | DECIMAL | `attributes.total_paid.number` | Montant payé |
| currency | STRING | `attributes.total_price.currency_code` | EUR |
| status | STRING | `attributes.state` | **completed**, canceled, etc. |
| items_count | INT | `relationships.order_items.data.length` | |
| customer_email | STRING | `attributes.mail` | PII (optionnel / à hasher) |

**Statuts CA**: `completed` uniquement

---

**Table `orders_amazon`** (source: À définir avec client)

| Colonne | Type | Notes |
|---------|------|-------|
| date | DATE | |
| order_id | STRING | PK |
| total_ttc | DECIMAL | |
| status | STRING | Shipped = CA |

---

**Table `daily_marketing`** (Meta + Google Ads)

| Colonne | Type |
|---------|------|
| date | DATE |
| platform | STRING |
| spend | DECIMAL |
| impressions | INT |
| clicks | INT |
| conversions | INT |

---

**Table `daily_sessions`** (GA4)

| Colonne | Type |
|---------|------|
| date | DATE |
| sessions | INT |
| users | INT |
| transactions | INT |
| revenue_ga | DECIMAL |

---

**Table `daily_summary`** (calculée)

| KPI | Formule |
|-----|---------|
| revenue_total | revenue_drupal + revenue_amazon |
| orders_total | orders_drupal + orders_amazon |
| aov | revenue_total / orders_total |
| cpa | total_spend / orders_total |
| roas | revenue_total / total_spend |
| cvr | orders_total / sessions |

---

#### 1.3 Workflows n8n

**Workflow 1: Sync Drupal Orders** (06:00)
```
Schedule (06:00 daily)
    ↓
HTTP Request (Drupal JSON:API)
    - GET /jsonapi/commerce_order/default
    - Filter: placed >= yesterday, state = completed
    - Auth: Basic Auth (user api_n8n)
    - Pagination: loop until no next link
    ↓
Code Node (Transform)
    ↓
Google Sheets (Append to orders_drupal)
```

**Workflow 2-5**: Marketing, GA4, Amazon, Summary (inchangés)

---

#### 1.4 Tâches Brief 1

- [ ] Créer compte n8n Cloud
- [ ] Créer user API Drupal "api_n8n"
- [ ] Créer Google Sheet structure
- [ ] Créer workflow sync orders_drupal
- [ ] Tester avec API réelle
- [ ] Clarifier source Amazon
- [ ] Créer workflows marketing + GA4
- [ ] Créer workflow daily_summary
- [ ] Créer dashboards Looker Studio

---

### PHASE 2: Brief 2 - Devis B2B

(Inchangé - en attente grille tarifaire client)

---

### PHASE 3: Brief 3 - Rétention

(Inchangé - après Brief 1 & 2)

---

## Questions Ouvertes

| # | Question | Status |
|---|----------|--------|
| 1 | ~~JSON:API activé?~~ | ✅ Oui |
| 2 | ~~Structure API commandes?~~ | ✅ Confirmée |
| 3 | Source données Amazon? | ⏳ À clarifier |
| 4 | Accès Meta/Google Ads API? | ⏳ À obtenir |
| 5 | Grille tarifaire B2B? | ⏳ À valider |
| 6 | Timezone business pour `placed`? | ✅ Europe/Paris |
| 7 | Table `order_items` nécessaire? | ✅ Non (V1) |

---

## Session Log

### 2026-01-05 (Session)
- ✅ Reçu CSV export commandes du client
- ✅ Reçu accès BO admin
- ✅ Testé JSON:API sur site client → FONCTIONNEL
- ✅ Confirmé structure API (state, total_price, placed, etc.)
- ✅ Extrait réel récupéré (include order_items + purchased_entity)
- ✅ Validé sécurité (auth requise)
- 🔄 Architecture simplifiée: API directe (pas de CSV intermédiaire)
- ✅ Timezone business: Europe/Paris
- ✅ Décision: pas de table `order_items` en V1 (KPI core uniquement)
- ✅ Décision: travailler en local avant toute action en prod
- ➡️ Prochaine étape: Créer compte n8n + premier workflow
