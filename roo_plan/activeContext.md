# Active Context - Cuvée Privée

## Current Status

**Phase**: Préparation / Setup environnement local
**Blockers**: En attente accès Drupal client
**Workaround**: Setup Drupal 9 local avec données fictives

---

## Plan Détaillé

### PHASE 0: Setup Environnement (En cours)

#### 0.1 Drupal Local
- [ ] Installer DDEV (Docker)
- [ ] Créer projet Drupal 9
- [ ] Installer Drupal Commerce
- [ ] Activer JSON:API + Basic Auth
- [ ] Générer données fictives (commandes, produits)

#### 0.2 n8n Cloud
- [ ] Créer compte n8n Cloud (Starter ~20€/mois)
- [ ] Configurer credentials Google (Sheets, Analytics)
- [ ] Configurer connection HTTP pour Drupal local

#### 0.3 Google Workspace
- [ ] Créer Google Sheet destination (structure KPIs)
- [ ] Créer projet Looker Studio vide

**Durée estimée Phase 0**: 2-3h

---

### PHASE 1: Brief 1 - Reporting Automatisé

#### 1.1 Schéma de Données

**Table `daily_orders`** (source: Drupal)
| Colonne | Type | Source |
|---------|------|--------|
| date | DATE | commerce_order.placed |
| order_id | STRING | commerce_order.order_number |
| revenue_ht | DECIMAL | commerce_order.total_price |
| revenue_ttc | DECIMAL | calculé |
| channel | STRING | site / amazon |
| product_type | STRING | commerce_product.type |
| quantity | INT | commerce_order_item.quantity |
| coupon | STRING | commerce_order.coupons |
| status | STRING | commerce_order.state |

**Table `daily_marketing`** (source: Supermetrics ou APIs)
| Colonne | Type | Source |
|---------|------|--------|
| date | DATE | |
| platform | STRING | meta / google |
| spend | DECIMAL | |
| impressions | INT | |
| clicks | INT | |
| conversions | INT | |

**Table `daily_sessions`** (source: GA4)
| Colonne | Type | Source |
|---------|------|--------|
| date | DATE | |
| sessions | INT | |
| users | INT | |
| conversion_rate | DECIMAL | |

**Table `daily_summary`** (calculée)
| Colonne | Formule |
|---------|---------|
| date | |
| total_revenue | SUM(daily_orders.revenue_ttc) |
| total_orders | COUNT(daily_orders) |
| aov | total_revenue / total_orders |
| total_spend | SUM(daily_marketing.spend) |
| cpa | total_spend / total_orders |
| roas | total_revenue / total_spend |
| cos | total_spend / total_revenue |

#### 1.2 Workflows n8n

**Workflow 1: Sync Drupal Orders**
```
Schedule (06:00) → HTTP (Drupal API) → Transform → Google Sheets (daily_orders)
```

**Workflow 2: Sync Marketing Data**
```
Schedule (07:00) → HTTP (Meta API) → Transform → Sheets
                 → HTTP (Google Ads API) → Transform → Sheets
```

**Workflow 3: Sync GA4**
```
Schedule (07:30) → Google Analytics Node → Transform → Sheets
```

**Workflow 4: Daily Summary**
```
Schedule (08:00) → Read Sheets (all tables) → Calculate KPIs → Write Summary
```

#### 1.3 Dashboards Looker Studio

**Dashboard CEO**
- KPIs cards: CA jour, CA MTD, Commandes, AOV
- Graphique évolution CA (30 jours)
- Comparaison vs période précédente
- Top produits

**Dashboard Marketing**
- Spend par plateforme
- CPA par canal
- ROAS par plateforme
- Funnel: Sessions → Conversions
- Tableau détaillé campagnes

#### 1.4 Tâches Brief 1

- [ ] 1.1.1 Créer Google Sheet avec structure tables
- [ ] 1.1.2 Configurer credentials Drupal dans n8n
- [ ] 1.1.3 Créer workflow sync orders (Drupal local)
- [ ] 1.1.4 Tester avec données fictives
- [ ] 1.2.1 Définir source données marketing (APIs ou Supermetrics?)
- [ ] 1.2.2 Créer workflow sync marketing
- [ ] 1.2.3 Créer workflow sync GA4
- [ ] 1.2.4 Créer workflow calcul summary
- [ ] 1.3.1 Créer dashboard CEO Looker
- [ ] 1.3.2 Créer dashboard Marketing Looker
- [ ] 1.4.1 Documenter architecture
- [ ] 1.4.2 Tester end-to-end avec données fictives

---

### PHASE 2: Brief 2 - Devis B2B

#### 2.1 Grille Tarifaire (à valider avec client)

**Prix unitaire par type**
| Standing | Vin | Champagne | Sans alcool |
|----------|-----|-----------|-------------|
| Accessible | 25€ | 35€ | 20€ |
| Best Seller | 45€ | 60€ | 30€ |
| Premium | 75€ | 100€ | 50€ |

**Remises volume**
| Quantité | Remise |
|----------|--------|
| 10-49 | 5% |
| 50-99 | 10% |
| 100-249 | 15% |
| 250+ | 20% |

**Options**
| Option | Prix unitaire |
|--------|---------------|
| Personnalisation étiquette | +5€ |
| Carte message | +2€ |
| Coffret premium | +8€ |

**Livraison**
| Type | Prix |
|------|------|
| Groupée | Gratuit > 500€, sinon 15€ |
| Individuelle | 8€/unité |

#### 2.2 Workflow Devis

```
Typeform (soumission)
    ↓
n8n Webhook
    ↓
Calculate Price (Code node)
    ↓
┌───────────────────┬─────────────────────┐
↓                   ↓                     ↓
Generate PDF    Send Email           Save to HubSpot
(optionnel)     (Estimation)         (Deal + Contact)
```

#### 2.3 Tâches Brief 2

- [ ] 2.1.1 Valider grille tarifaire avec client
- [ ] 2.1.2 Créer formulaire Typeform
- [ ] 2.2.1 Créer workflow n8n calcul prix
- [ ] 2.2.2 Créer template email estimation
- [ ] 2.2.3 Intégrer HubSpot (création contact/deal)
- [ ] 2.3.1 Tester parcours complet
- [ ] 2.3.2 Documenter règles pricing

---

### PHASE 3: Brief 3 - Rétention

#### 3.1 Parcours Cross-sell

**Trigger**: J+30 après commande box
**Données nécessaires**:
- Email client
- Produits de la box reçue
- Historique achats

**Séquence**:
1. Email présentation vins reçus
2. CTA rachat unité avec code -10%
3. Si clic sans achat: relance J+3

#### 3.2 Parcours Prévention Churn

**Trigger**: J-10 fin abonnement
**Séquence**:
1. Email rappel valeur (J-10)
2. Email incentive -10€ (J-7) si pas de renouvellement
3. Email urgence (J-2) si toujours pas renouvelé

#### 3.3 Parcours Post-Churn

**Trigger**: Résiliation effective
**Séquence**:
1. Email questionnaire satisfaction (J+1)
2. Collecte réponses → tag dans Klaviyo
3. Segment "churned" pour réactivation future

#### 3.4 Intégration Klaviyo

**Option A**: n8n → Klaviyo API
- n8n détecte événements
- Déclenche flows Klaviyo

**Option B**: Klaviyo natif (si données synchro)
- Triggers basés sur propriétés profil
- Flows 100% dans Klaviyo

**Recommandation**: Option A (plus de contrôle, données Drupal)

#### 3.5 Tâches Brief 3

- [ ] 3.1.1 Définir structure données abonnés
- [ ] 3.1.2 Créer segment abonnés actifs Klaviyo
- [ ] 3.2.1 Créer template email cross-sell
- [ ] 3.2.2 Créer workflow n8n cross-sell
- [ ] 3.3.1 Créer template email prévention churn
- [ ] 3.3.2 Créer workflow n8n prévention
- [ ] 3.4.1 Créer template email questionnaire
- [ ] 3.4.2 Créer workflow n8n post-churn
- [ ] 3.5.1 Tester parcours complets
- [ ] 3.5.2 Documenter triggers et conditions

---

## Next Steps (Immediate)

1. **Setup DDEV + Drupal 9 local** → Tester API
2. **Créer compte n8n Cloud** → Configurer projet
3. **Créer Google Sheet structure** → Base pour tests
4. **Demander au client**: Grille tarifaire B2B + exemple export

---

## Questions Ouvertes pour Client

1. [ ] Grille tarifaire B2B exacte (prix, remises)
2. [ ] Accès APIs Meta Ads / Google Ads (ou Supermetrics ?)
3. [ ] Structure abonnements box (durées, prix)
4. [ ] Raisons churn connues actuellement ?
5. [ ] Templates emails existants à reprendre ?

---

## Session Log

### 2025-01-05
- Défini stack: n8n Cloud + Drupal REST API
- Choix API vs connexion BDD (portabilité Shopify)
- Confirmé Drupal 9 (JSON:API natif)
- Créé Memory Bank et plan détaillé
