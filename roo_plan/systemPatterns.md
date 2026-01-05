# System Patterns - Cuvée Privée

## Architecture Globale

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                              SOURCES DE DONNÉES                              │
├─────────────────┬─────────────────┬─────────────────┬──────────────────────┤
│   Drupal 9      │   Amazon        │   Marketing     │      Analytics       │
│   Commerce      │   Seller        │   (Meta/Google) │      (GA4)           │
│   (JSON:API)    │   (API/Export)  │   (APIs)        │      (API)           │
└────────┬────────┴────────┬────────┴────────┬────────┴──────────┬───────────┘
         │                 │                 │                   │
         └─────────────────┴─────────────────┴───────────────────┘
                                    │
                                    ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                              n8n CLOUD                                       │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐    │
│  │   Workflow   │  │   Workflow   │  │   Workflow   │  │   Workflow   │    │
│  │   Orders     │  │   Marketing  │  │   B2B Quote  │  │   Retention  │    │
│  └──────────────┘  └──────────────┘  └──────────────┘  └──────────────┘    │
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

## Pattern: Drupal REST API

### Endpoints JSON:API

```
Base URL: https://[domain]/jsonapi

# Commandes
GET /jsonapi/commerce_order/default
GET /jsonapi/commerce_order/default/{uuid}
GET /jsonapi/commerce_order/default?filter[state]=completed

# Produits
GET /jsonapi/commerce_product/default
GET /jsonapi/commerce_product_variation/default

# Utilisateurs
GET /jsonapi/user/user
```

### Filtres JSON:API

```
# Par date (commandes des dernières 24h)
?filter[created][condition][path]=created
&filter[created][condition][operator]=%3E
&filter[created][condition][value]={timestamp}

# Par état
?filter[state]=completed

# Pagination
?page[limit]=50
&page[offset]=0

# Include relations
?include=order_items,order_items.purchased_entity
```

### Authentification

```http
# Basic Auth
Authorization: Basic base64(username:password)

# Headers requis
Accept: application/vnd.api+json
Content-Type: application/vnd.api+json
```

### Exemple Réponse

```json
{
  "data": [
    {
      "type": "commerce_order--default",
      "id": "a1b2c3d4-uuid",
      "attributes": {
        "order_number": "1001",
        "state": "completed",
        "total_price": {
          "number": "89.00",
          "currency_code": "EUR"
        },
        "created": "2025-01-05T10:30:00+00:00",
        "placed": "2025-01-05T10:35:00+00:00"
      },
      "relationships": {
        "order_items": {
          "data": [
            { "type": "commerce_order_item--default", "id": "..." }
          ]
        }
      }
    }
  ],
  "links": {
    "next": { "href": "...?page[offset]=50" }
  }
}
```

---

## Pattern: n8n Workflows

### Structure Standard Workflow

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Trigger   │ ──► │    Fetch    │ ──► │  Transform  │ ──► │   Output    │
│  (Schedule/ │     │   (HTTP/    │     │   (Code/    │     │  (Sheets/   │
│   Webhook)  │     │    API)     │     │   Set)      │     │   Email)    │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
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
└─────────────┘     └─────────────┘
```

### Pagination Pattern (Drupal)

```javascript
// Code node pour gérer pagination JSON:API
let allOrders = [];
let nextUrl = $input.first().json.url;

while (nextUrl) {
  const response = await $http.request({
    method: 'GET',
    url: nextUrl,
    headers: {
      'Accept': 'application/vnd.api+json',
      'Authorization': 'Basic ' + btoa('user:pass')
    }
  });

  allOrders = allOrders.concat(response.data);
  nextUrl = response.links?.next?.href || null;
}

return allOrders.map(order => ({ json: order }));
```

---

## Pattern: Google Sheets Structure

### Naming Convention

```
[Project]_[Environment]_[Type]

Exemples:
- CuveePrivee_Prod_DailyOrders
- CuveePrivee_Prod_DailyMarketing
- CuveePrivee_Dev_TestData
```

### Sheet Tabs Structure

```
Workbook: CuveePrivee_Reporting
├── Tab: daily_orders (raw data)
├── Tab: daily_marketing (raw data)
├── Tab: daily_sessions (raw data)
├── Tab: daily_summary (calculated)
├── Tab: config (lookup tables, settings)
└── Tab: logs (workflow execution logs)
```

### Data Validation

```
# Chaque table a une ligne header (row 1)
# Données commencent row 2
# Format dates: YYYY-MM-DD
# Format montants: nombre décimal (pas de symbole €)
# IDs: toujours string
```

---

## Pattern: Calcul KPIs

### Formules Clés

```javascript
// CPA (Cost Per Acquisition)
const cpa = total_spend / total_orders;

// ROAS (Return On Ad Spend)
const roas = total_revenue / total_spend;

// COS (Cost Of Sale) - inverse du ROAS
const cos = total_spend / total_revenue;

// AOV (Average Order Value)
const aov = total_revenue / total_orders;

// Conversion Rate
const cvr = total_orders / total_sessions;
```

### Agrégation Temporelle

```javascript
// Daily → groupBy date
// Weekly → groupBy ISO week
// Monthly → groupBy YYYY-MM

const dailySummary = orders.reduce((acc, order) => {
  const date = order.placed.split('T')[0];
  if (!acc[date]) {
    acc[date] = { revenue: 0, count: 0 };
  }
  acc[date].revenue += parseFloat(order.total_price.number);
  acc[date].count += 1;
  return acc;
}, {});
```

---

## Pattern: Email Templates

### Structure Recommandée

```html
<!-- Header -->
<table>
  <tr><td>Logo</td></tr>
</table>

<!-- Hero -->
<table>
  <tr><td>Titre principal</td></tr>
  <tr><td>Sous-titre / Contexte</td></tr>
</table>

<!-- Content -->
<table>
  <tr><td>Corps du message</td></tr>
</table>

<!-- CTA -->
<table>
  <tr><td><a href="{{cta_url}}">Bouton Action</a></td></tr>
</table>

<!-- Footer -->
<table>
  <tr><td>Mentions légales + Unsubscribe</td></tr>
</table>
```

### Variables Dynamiques

```
{{first_name}} - Prénom client
{{order_number}} - Numéro commande
{{products}} - Liste produits
{{promo_code}} - Code promo
{{cta_url}} - URL action
{{expiry_date}} - Date expiration offre
```

---

## Pattern: Sécurité

### Credentials Storage

```
# n8n Cloud credentials
- Drupal API: HTTP Header Auth (Basic)
- Google: OAuth2 (managed by n8n)
- HubSpot: API Key ou OAuth2
- Klaviyo: Private API Key

# JAMAIS dans le code:
- Mots de passe en clair
- API keys hardcodées
- Tokens dans les URLs
```

### Rate Limiting

```javascript
// Drupal: pas de limite stricte, mais respecter
// ~100 requêtes/minute recommandé

// Meta API: 200 calls/hour/user
// Google Ads API: 10,000 operations/day

// Pattern: exponential backoff
const delay = Math.pow(2, retryCount) * 1000;
await sleep(delay);
```

---

## Pattern: Logging & Monitoring

### Log Structure

```json
{
  "timestamp": "2025-01-05T08:00:00Z",
  "workflow": "sync_orders",
  "status": "success|error",
  "records_processed": 45,
  "duration_ms": 3200,
  "error_message": null
}
```

### Alerting Rules

```
# Critical (immédiat)
- Workflow failed
- API authentication error

# Warning (batch quotidien)
- 0 orders synced (anormal en période normale)
- Duration > 5min

# Info (log seulement)
- Workflow completed successfully
```
