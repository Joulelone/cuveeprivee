# System Patterns - Cuvée Privée

**Last Updated**: 2026-01-05
**API Status**: ✅ JSON:API CONFIRMÉ FONCTIONNEL

## Local Dev (DDEV)

```
URL: https://cuveeprivee.ddev.site
Docroot: drupal/app/web
Config sync: drupal/app/config/sync
```

## Pattern: Supermetrics → Google Sheets

**Use case**: Sessions GA4 + dépenses Meta/Google Ads (Amazon hors scope V1).

**Principe**:
- Supermetrics alimente des onglets Google Sheets (refresh quotidien).
- n8n lit ces onglets et calcule les KPIs consolidés.
- Timezone du fichier Google Sheets = **Europe/Paris** (aligné métier).

**Onglets recommandés**:
```
daily_sessions   (GA4)
daily_marketing  (Meta + Google Ads)
```

**Note client**:
- Google Sheet existant avec onglets `OBJS`, `DAILY`, `CAC & ROAS`.
- **Décision**: alimenter des onglets RAW, puis relier via formules (ne pas écrire directement dans les onglets client).

**RAW tabs recommandés**:
```
raw_marketing   (Meta + Google Ads)
raw_sessions    (GA4)
raw_orders      (Drupal)
```

**Environnements**:
- Tests sur **copie du Google Sheet client**
- Production: application des mêmes configs après validation

**Headers observés (BILAN_2026.xlsx)**:
- `OBJS` (ligne 2): M, D, Date, Day/Month/Year (targets N-1/N-2), vs target, MoM, YoY
- `CAC & ROAS` (ligne 4): Date, Google €, Facebook €, Bing €, Affiliation €, Total €, Agence Fees, New clients, CPA, Online orders, CPO, Online CA, ROAS, Online PM, ROI, COS
- `DAILY` (ligne 5): Date + multiples segments (Acquis/Return/Recurr) par typologie produit, puis Total/Perf Site (PM, Sessions, CVR)

**Colonnes formulées (ex. ligne 6)**:
- `OBJS`: F, G, Q, R, S, U, V, W
- `CAC & ROAS`: E, F, I, K, L, M, N, O, P, Q, R, S, U
- `DAILY`: BF, BG, BN, BO, BP, BQ, BR, BS, BT, BU, BV, BW

**Champs minimaux**:
- `daily_sessions`: date, sessions, users, transactions, purchaseRevenue
- `daily_marketing`: date, platform, spend, impressions, clicks, conversions

**Schedule**:
- Refresh Supermetrics: 10:00 (J-1 stable)
- n8n daily_summary: 10:30–11:00

## Architecture Globale

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                         SOURCES DE DONNÉES (SÉPARÉES)                        │
├───────────────────┬───────────────────┬─────────────────┬───────────────────┤
│    Drupal 9       │      Amazon       │    Marketing    │     Analytics     │
│    Commerce       │      Seller       │   (Meta/Google) │       (GA4)       │
│    (JSON:API)     │    (SP-API/CSV)   │      (APIs)     │       (API)       │
├───────────────────┼───────────────────┼─────────────────┼───────────────────┤
│  orders_drupal    │   orders_amazon   │ daily_marketing │  daily_sessions   │
└─────────┬─────────┴─────────┬─────────┴────────┬────────┴─────────┬─────────┘
          │                   │                  │                  │
          └───────────────────┴──────────────────┴──────────────────┘
                                       │
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                              n8n CLOUD                                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐    │
│  │  Workflow 1  │  │  Workflow 2  │  │  Workflow 3  │  │  Workflow 4  │    │
│  │ Drupal Orders│  │Amazon Orders │  │  Marketing   │  │     GA4      │    │
│  └──────────────┘  └──────────────┘  │  (PARALLEL)  │  └──────────────┘    │
│                                      └──────────────┘                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐                      │
│  │  Workflow 5  │  │  Workflow 6  │  │  Workflow 7  │                      │
│  │Daily Summary │  │  B2B Quote   │  │  Retention   │                      │
│  └──────────────┘  └──────────────┘  └──────────────┘                      │
└────────────────────────────────┬────────────────────────────────────────────┘
                                 │
         ┌───────────────────────┼───────────────────────┐
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  Google Sheets  │    │     HubSpot     │    │     Klaviyo     │
│  (Data Store)   │    │     (CRM)       │    │    (Emailing)   │
└────────┬────────┘    └─────────────────┘    └─────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                           LOOKER STUDIO                                      │
│  ┌──────────────────────────┐  ┌──────────────────────────────────────┐    │
│  │    Dashboard CEO         │  │       Dashboard Marketing            │    │
│  │    - CA quotidien        │  │       - Spend par plateforme         │    │
│  │    - Commandes           │  │       - CPA / ROAS                   │    │
│  │    - AOV                 │  │       - Funnel conversion            │    │
│  └──────────────────────────┘  └──────────────────────────────────────┘    │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## Pattern: Drupal JSON:API (CONFIRMÉ ✅)

### Status Production

```
✅ URL: https://cuvee-privee.com/jsonapi
✅ Endpoint commerce_order: ACCESSIBLE
✅ Authentification: REQUISE (données vides si anonyme)
✅ Structure: CONFIRMÉE (voir ci-dessous)
```

### Endpoints Commerce (Testés)

```
Base URL: https://cuvee-privee.com/jsonapi

# Commandes (TESTÉ ✅)
GET /jsonapi/commerce_order/default
GET /jsonapi/commerce_order/default/{uuid}

# Produits
GET /jsonapi/commerce_product/default
GET /jsonapi/commerce_product_variation/default

# Order Items (lignes de commande)
GET /jsonapi/commerce_order_item/default
```

### Structure Réponse Confirmée

```json
{
  "jsonapi": { "version": "1.0" },
  "data": [
    {
      "type": "commerce_order--default",
      "id": "8a7ad8ef-e694-4c8f-b31a-c7e9f58e2ee1",
      "attributes": {
        "drupal_internal__order_id": 1071,
        "order_number": "33",
        "state": "completed",
        "mail": "client@example.com",
        "total_price": {
          "number": "100.000000",
          "currency_code": "EUR",
          "formatted": "100,00 €"
        },
        "total_paid": {
          "number": "100.000000",
          "currency_code": "EUR"
        },
        "placed": "2021-11-08T22:47:13+00:00",
        "created": "2021-11-04T17:51:05+00:00",
        "completed": "2021-11-08T22:47:13+00:00",
        "checkout_step": "complete"
      },
      "relationships": {
        "order_items": {
          "data": [
            {
              "type": "commerce_order_item--carte_cadeau",
              "id": "439bd9ee-a01c-4865-834d-aca3708f3e1f"
            }
          ]
        },
        "store_id": { "data": {...} },
        "uid": { "data": {...} },
        "billing_profile": { "data": {...} }
      }
    }
  ],
  "links": {
    "self": { "href": "..." },
    "next": { "href": "...?page[offset]=50" }
  }
}
```

### Champs Utiles pour Reporting (Confirmés)

| Champ | Path | Notes |
|-------|------|-------|
| order_uuid | `data.id` | Clé technique stable |
| order_id_internal | `attributes.drupal_internal__order_id` | ID interne Drupal |
| order_number | `attributes.order_number` | ID lisible |
| date | `attributes.placed` | Convertir UTC → timezone business |
| status | `attributes.state` | `completed` pour CA |
| total_ttc | `attributes.total_price.number` | TTC |
| total_paid | `attributes.total_paid.number` | Optionnel |
| currency | `attributes.total_price.currency_code` | EUR |
| items_count | `relationships.order_items.data.length` | |
| customer_email | `attributes.mail` | PII (éviter ou hasher) |

**Décisions validées**:
- Timezone business pour `placed`: **Europe/Paris**
- Table `order_items`: **non requise en V1** (KPI core uniquement)
- Approche: **tests en local avant toute action en prod**

### Syntaxe Filtres JSON:API (Complète)

```bash
# ATTENTION: La syntaxe JSON:API est stricte

# ❌ INCORRECT (simplifié, ne fonctionne pas toujours)
?filter[state]=completed

# ✅ CORRECT (syntaxe complète)
?filter[state-filter][condition][path]=state
&filter[state-filter][condition][value]=completed

# Filtre par date (commandes après une date)
?filter[date-filter][condition][path]=placed
&filter[date-filter][condition][operator]=%3E
&filter[date-filter][condition][value]=2025-01-04T00:00:00

# Combiner plusieurs filtres (AND)
?filter[state-filter][condition][path]=state
&filter[state-filter][condition][value]=completed
&filter[date-filter][condition][path]=placed
&filter[date-filter][condition][operator]=%3E%3D
&filter[date-filter][condition][value]=2025-01-04

# Opérateurs disponibles
# = (égal, défaut)
# <> (différent)
# > %3E (supérieur)
# >= %3E%3D (supérieur ou égal)
# < %3C (inférieur)
# <= %3C%3D (inférieur ou égal)
# IN (dans une liste)
# NOT IN
# CONTAINS
# STARTS_WITH
# ENDS_WITH

# Pagination
?page[limit]=50
&page[offset]=0

# Include relations (order_items avec leurs produits)
?include=order_items,order_items.purchased_entity

# Champs spécifiques (réduire payload)
?fields[commerce_order--default]=order_number,state,total_price,placed,mail
```

### Exemple Requête Complète

```bash
# Commandes completed depuis hier avec order_items
curl -X GET \
  'https://cuveeprivee.com/jsonapi/commerce_order/default?filter[state-filter][condition][path]=state&filter[state-filter][condition][value]=completed&filter[date-filter][condition][path]=placed&filter[date-filter][condition][operator]=%3E%3D&filter[date-filter][condition][value]=2025-01-04T00:00:00&include=order_items&page[limit]=50' \
  -H 'Accept: application/vnd.api+json' \
  -H 'Authorization: Basic base64_encoded_credentials'
```

### Exemple Réponse

```json
{
  "jsonapi": { "version": "1.0", "meta": { "links": { "self": { "href": "http://jsonapi.org/format/1.0/" } } } },
  "data": [
    {
      "type": "commerce_order--default",
      "id": "a1b2c3d4-uuid",
      "attributes": {
        "order_number": "1001",
        "state": "completed",
        "total_price": {
          "number": "89.00",
          "currency_code": "EUR",
          "formatted": "89,00 €"
        },
        "created": "2025-01-05T10:30:00+00:00",
        "placed": "2025-01-05T10:35:00+00:00",
        "mail": "client@example.com"
      },
      "relationships": {
        "order_items": {
          "data": [
            { "type": "commerce_order_item--default", "id": "item-uuid-1" }
          ]
        }
      }
    }
  ],
  "included": [
    {
      "type": "commerce_order_item--default",
      "id": "item-uuid-1",
      "attributes": {
        "quantity": "2",
        "unit_price": { "number": "44.50", "currency_code": "EUR" },
        "total_price": { "number": "89.00", "currency_code": "EUR" }
      }
    }
  ],
  "links": {
    "self": { "href": "..." },
    "next": { "href": "...?page[offset]=50" }
  },
  "meta": {
    "count": 127
  }
}
```

---

## Pattern: Sécurité API Drupal

### Authentification

```
┌─────────────────────────────────────────────────────────────────┐
│                    SÉCURITÉ OBLIGATOIRE                         │
├─────────────────────────────────────────────────────────────────┤
│ 1. HTTPS obligatoire (TLS 1.2+)                                 │
│ 2. Basic Auth OU OAuth2 (jamais en clair)                       │
│ 3. User dédié avec permissions minimales (lecture seule)        │
│ 4. IP Whitelist si possible (n8n Cloud IPs)                     │
│ 5. Rate limiting côté Drupal                                    │
└─────────────────────────────────────────────────────────────────┘
```

### Configuration Drupal Recommandée

```yaml
# /admin/config/services/jsonapi
# Activer "Read-only mode" si possible

# Permissions user API (/admin/people/permissions)
# - View published content
# - View any commerce_order
# - Access JSON:API

# NE PAS donner:
# - Administer content
# - Create/Edit/Delete orders
# - Access administration pages
```

### Headers Authentification

```http
# Basic Auth (simple mais moins sécurisé)
Authorization: Basic dXNlcm5hbWU6cGFzc3dvcmQ=

# Headers requis
Accept: application/vnd.api+json
Content-Type: application/vnd.api+json

# Optionnel mais recommandé
X-Request-ID: unique-request-id
```

### IP Whitelist n8n Cloud

```
# n8n Cloud utilise des IPs dynamiques
# Option 1: Pas de whitelist (moins sécurisé)
# Option 2: Utiliser n8n self-hosted avec IP fixe
# Option 3: VPN/Tunnel entre n8n et Drupal

# À confirmer avec n8n support pour IPs actuelles
```

---

## Pattern: n8n Workflows

### Structure Standard

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Trigger   │ ──► │    Fetch    │ ──► │  Transform  │ ──► │   Output    │
│  (Schedule/ │     │   (HTTP/    │     │   (Code/    │     │  (Sheets/   │
│   Webhook)  │     │    API)     │     │   Set)      │     │   Email)    │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
```

### Pattern: Branches Parallèles (Marketing)

```
                    ┌─────────────┐
                    │  Schedule   │
                    │   Trigger   │
                    └──────┬──────┘
                           │
              ┌────────────┴────────────┐
              ▼                         ▼
       ┌─────────────┐           ┌─────────────┐
       │  Meta Ads   │           │ Google Ads  │
       │    API      │           │    API      │
       └──────┬──────┘           └──────┬──────┘
              │                         │
              └────────────┬────────────┘
                           ▼
                    ┌─────────────┐
                    │    Merge    │
                    │    Node     │
                    └──────┬──────┘
                           ▼
                    ┌─────────────┐
                    │   Sheets    │
                    └─────────────┘
```

### Error Handling Pattern

```
┌─────────────┐
│   Workflow  │
└──────┬──────┘
       │
       ▼
┌─────────────┐     ┌─────────────┐
│    Try      │────►│   Success   │
└──────┬──────┘     └─────────────┘
       │ Error
       ▼
┌─────────────┐     ┌─────────────┐
│    Catch    │────►│   Notify    │ (Slack/Email)
└─────────────┘     │   + Log     │
                    └─────────────┘
```

### Pagination Pattern (Drupal JSON:API)

```javascript
// Code node pour gérer pagination JSON:API
const baseUrl = 'https://cuveeprivee.com/jsonapi/commerce_order/default';
const auth = 'Basic ' + Buffer.from('user:pass').toString('base64');

let allOrders = [];
let nextUrl = baseUrl + '?filter[state-filter][condition][path]=state&filter[state-filter][condition][value]=completed&page[limit]=50';

while (nextUrl) {
  const response = await $http.request({
    method: 'GET',
    url: nextUrl,
    headers: {
      'Accept': 'application/vnd.api+json',
      'Authorization': auth
    }
  });

  allOrders = allOrders.concat(response.data.data);

  // JSON:API pagination
  nextUrl = response.data.links?.next?.href || null;
}

// Transform pour Google Sheets
return allOrders.map(order => ({
  json: {
    date: order.attributes.placed.split('T')[0],
    order_id: order.attributes.order_number,
    total_ttc: parseFloat(order.attributes.total_price.number),
    total_ht: parseFloat(order.attributes.total_price.number) / 1.20,
    status: order.attributes.state,
    customer_email: order.attributes.mail
  }
}));
```

---

## Pattern: Google Sheets Structure

### Naming Convention

```
[Project]_[Environment]_[Type]

Exemples:
- CuveePrivee_Prod_Reporting  (workbook principal)
- CuveePrivee_Dev_TestData    (tests)
```

### Sheet Tabs Structure (Corrigé)

```
Workbook: CuveePrivee_Reporting
├── Tab: orders_drupal    (commandes site)
├── Tab: orders_amazon    (commandes marketplace)
├── Tab: daily_marketing  (spend Meta + Google)
├── Tab: daily_sessions   (GA4)
├── Tab: daily_summary    (KPIs calculés)
├── Tab: config           (lookup tables, TVA, etc.)
└── Tab: logs             (workflow execution logs)
```

### Data Validation

```
# Chaque table a une ligne header (row 1)
# Données commencent row 2
# Format dates: YYYY-MM-DD (ISO 8601)
# Format montants: nombre décimal (pas de symbole €)
# IDs: toujours string (pour préserver les zeros)
# Pas de formules dans les tabs raw data
```

---

## Pattern: Calcul KPIs

### Formules Clés (Corrigées)

```javascript
// ⚠️ IMPORTANT: Séparer sources avant calcul

// Revenue par source
const revenue_drupal = orders_drupal
  .filter(o => o.status === 'completed')
  .reduce((sum, o) => sum + o.total_ttc, 0);

const revenue_amazon = orders_amazon
  .filter(o => o.status === 'Shipped')
  .reduce((sum, o) => sum + o.total_ttc, 0);

// Revenue total
const revenue_total = revenue_drupal + revenue_amazon;

// Orders par source
const orders_drupal_count = orders_drupal.filter(o => o.status === 'completed').length;
const orders_amazon_count = orders_amazon.filter(o => o.status === 'Shipped').length;
const orders_total = orders_drupal_count + orders_amazon_count;

// KPIs
const aov = orders_total > 0 ? revenue_total / orders_total : 0;
const cpa = orders_total > 0 ? total_spend / orders_total : 0;
const roas = total_spend > 0 ? revenue_total / total_spend : 0;
const cos = revenue_total > 0 ? total_spend / revenue_total : 0;
const cvr = sessions > 0 ? orders_total / sessions : 0;
```

### Agrégation Temporelle

```javascript
// Daily → groupBy YYYY-MM-DD
// Weekly → groupBy ISO week (YYYY-Www)
// Monthly → groupBy YYYY-MM

const groupByDate = (orders) => {
  return orders.reduce((acc, order) => {
    const date = order.date; // Already YYYY-MM-DD
    if (!acc[date]) {
      acc[date] = { revenue: 0, count: 0 };
    }
    acc[date].revenue += order.total_ttc;
    acc[date].count += 1;
    return acc;
  }, {});
};
```

---

## Pattern: Rate Limiting

```javascript
// ⚠️ À CONFIRMER avec documentation officielle

// Drupal: pas de limite native, mais recommandé
// ~100 requêtes/minute pour éviter surcharge serveur

// Meta Marketing API (à confirmer)
// Environ 200 calls/hour/user

// Google Ads API (à confirmer)
// ~10,000 operations/day/account

// Amazon SP-API (à confirmer)
// Rate limits varient par endpoint

// Pattern: exponential backoff
const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

async function fetchWithRetry(url, options, maxRetries = 3) {
  for (let i = 0; i < maxRetries; i++) {
    try {
      return await fetch(url, options);
    } catch (error) {
      if (i === maxRetries - 1) throw error;
      const delay = Math.pow(2, i) * 1000; // 1s, 2s, 4s
      await sleep(delay);
    }
  }
}
```

---

## Pattern: Logging & Monitoring

### Log Structure

```json
{
  "timestamp": "2025-01-05T11:00:00Z",
  "workflow": "sync_orders_drupal",
  "status": "success",
  "source": "drupal",
  "records_fetched": 45,
  "records_written": 45,
  "duration_ms": 3200,
  "date_range": "2025-01-04",
  "error_message": null
}
```

### Alerting Rules

```
# Critical (notification immédiate)
- Workflow failed
- API authentication error (401/403)
- 0 records when expected (weekday)

# Warning (batch quotidien)
- Duration > 5min
- Fewer records than usual (< 50% de la moyenne)

# Info (log seulement)
- Workflow completed successfully
- Pagination used (multiple pages)
```

---

## Checklist: JSON:API Enablement Drupal 9

```markdown
## Prérequis Drupal

- [ ] Drupal 9.x installé
- [ ] Drupal Commerce installé et configuré
- [ ] HTTPS activé (certificat valide)

## Configuration Modules

- [ ] Activer module `jsonapi` (core)
- [ ] Activer module `serialization` (core)
- [ ] Activer module `basic_auth` (core)

## Configuration Sécurité

- [ ] Créer user dédié "api_reporting"
- [ ] Créer rôle "API Reader" avec permissions:
  - [ ] View any commerce_order
  - [ ] View published content
  - [ ] Access JSON:API
- [ ] Assigner rôle à user api_reporting
- [ ] Tester accès: `curl -u api_reporting:password https://site/jsonapi`

## Configuration Réseau

- [ ] Vérifier que /jsonapi est accessible
- [ ] Configurer CORS si nécessaire
- [ ] Whitelist IPs n8n si firewall

## Tests

- [ ] GET /jsonapi → retourne index des ressources
- [ ] GET /jsonapi/commerce_order/default → retourne commandes
- [ ] Filtrage par date fonctionne
- [ ] Pagination fonctionne (>50 commandes)
- [ ] Include order_items fonctionne

## Documentation

- [ ] Noter URL base API
- [ ] Noter credentials (stockés en sécurité)
- [ ] Documenter structure réponse spécifique au site
```
