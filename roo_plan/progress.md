# Progress Tracker - Cuvée Privée

**Last Updated**: 2026-01-05

## Overall Status

| Phase | Status | Progress |
|-------|--------|----------|
| Phase 0: Setup | ✅ Quasi terminé | 80% |
| Phase 1: Reporting | 🟡 Prêt à démarrer | 25% |
| Phase 2: Devis B2B | ⚪ En attente | 0% |
| Phase 3: Rétention | ⚪ Not Started | 0% |

---

## Phase 0: Setup Environnement

### Drupal / API
| Tâche | Status | Notes |
|-------|--------|-------|
| Accès BO client | ✅ Done | Admin reçu |
| JSON:API activé | ✅ Done | https://cuvee-privee.com/jsonapi |
| Endpoint commerce_order | ✅ Done | Testé et fonctionnel |
| Extrait JSON:API réel | ✅ Done | include order_items + purchased_entity |
| Structure API confirmée | ✅ Done | state, total_price, placed, order_number |
| Sécurité validée | ✅ Done | Auth requise (data vide si anonyme) |
| Créer user API dédié | ⚪ Todo | Recommandé pour prod |

### Drupal Local (tests)
| Tâche | Status | Notes |
|-------|--------|-------|
| Préparer DDEV local | ✅ Done | DDEV up, docroot app/web |
| Installer Drupal 9 + Commerce | ✅ Done | Local uniquement |
| Activer JSON:API + basic_auth | ✅ Done | Reproduire prod |
| Config sync partagé | ✅ Done | drupal/app/config/sync |
| User API local (api_n8n) | ✅ Done | Rôle api_reader (lecture) |
| Créer produits fictifs | ⚪ Todo | Basés sur headers CSV |
| Générer commandes fictives | ⚪ Todo | Pour tests n8n |

### Données Référence
| Tâche | Status | Notes |
|-------|--------|-------|
| CSV export reçu | ✅ Done | csv/export_all-order.csv |
| Analyse structure CSV | ✅ Done | 55 colonnes, 33 lignes, granularité order item |

### n8n Cloud
| Tâche | Status | Notes |
|-------|--------|-------|
| Créer compte | ⚪ Todo | Starter ~20€/mois |
| Config credentials Drupal | ⚪ Todo | Basic Auth |
| Config credentials Google | ⚪ Todo | Sheets, Analytics |

### Google Workspace
| Tâche | Status | Notes |
|-------|--------|-------|
| Créer Sheet structure | ⚪ Todo | 5 tables |
| Créer projet Looker | ⚪ Todo | |

### Supermetrics
| Tâche | Status | Notes |
|-------|--------|-------|
| Accès Supermetrics | ✅ Done | Connexions client disponibles |
| Config reports GA4/Meta/Google Ads | ⚪ Todo | Export vers Google Sheets |
| Planifier refresh quotidien | ⚪ Todo | Après latence J-1 |
| Mapper sur onglets existants | ⚪ Todo | OBJS, DAILY, CAC & ROAS |
| Créer onglets RAW | ⚪ Todo | raw_marketing, raw_sessions, raw_orders |
| Relier formules vers onglets client | ⚪ Todo | Sans écraser formules existantes |
| Dupliquer Google Sheet client | ⚪ Todo | Tests sur copie avant prod |

---

## Phase 1: Brief 1 - Reporting

### Architecture
| Tâche | Status | Notes |
|-------|--------|-------|
| Schéma données Drupal | ✅ Done | Basé sur API réelle |
| Schéma données Amazon | ⏸️ Deferred | Hors scope V1 |
| Schéma daily_marketing | ✅ Documented | |
| Schéma daily_sessions | ✅ Documented | |
| Schéma daily_summary | ✅ Documented | |

### Workflows n8n
| Tâche | Status | Notes |
|-------|--------|-------|
| Workflow sync orders_drupal | ⚪ Todo | Priorité 1 |
| Workflow sync orders_amazon | ⏸️ Deferred | Hors scope V1 |
| Workflow sync marketing | ⚪ Todo | Meta + Google en parallèle |
| Workflow sync GA4 | ⚪ Todo | |
| Workflow daily_summary | ⚪ Todo | |

### Dashboards
| Tâche | Status | Notes |
|-------|--------|-------|
| Dashboard CEO | ⚪ Todo | |
| Dashboard Marketing | ⚪ Todo | |

---

## Phase 2: Brief 2 - Devis B2B

| Tâche | Status | Notes |
|-------|--------|-------|
| Grille tarifaire | 🔴 Blocked | En attente validation client |
| Formulaire Typeform | ⚪ Todo | |
| Workflow calcul prix | ⚪ Todo | |
| Template email | ⚪ Todo | |
| Intégration HubSpot | ⚪ Todo | |

---

## Phase 3: Brief 3 - Rétention

| Tâche | Status | Notes |
|-------|--------|-------|
| Parcours cross-sell | ⚪ Todo | |
| Parcours prévention churn | ⚪ Todo | |
| Parcours post-churn | ⚪ Todo | |
| Intégration Klaviyo | ⚪ Todo | |

---

## Blockers & Risks

| Item | Type | Impact | Status |
|------|------|--------|--------|
| ~~Pas d'accès Drupal~~ | ~~Blocker~~ | ~~Resolved~~ | ✅ Accès reçu |
| ~~JSON:API activé?~~ | ~~Risk~~ | ~~Resolved~~ | ✅ Confirmé |
| Grille tarifaire B2B | Blocker | Brief 2 bloqué | ⏳ En attente client |
| Accès Meta/Google Ads | Risk | Workflows marketing | ⏳ À obtenir |
| Timezone business | Risk | Découpage dates | ✅ Europe/Paris |
| Besoin `order_items` | Risk | Niveau de granularité | ✅ Non en V1 |

---

## Decisions Log

| Date | Decision | Rationale |
|------|----------|-----------|
| 2025-01-05 | n8n Cloud (vs Make) | Devs only, flexible |
| 2025-01-05 | API JSON:API directe | Pas de CSV intermédiaire, temps réel |
| 2025-01-05 | Tables séparées Drupal/Amazon | Éviter double comptage (si Amazon réactivé) |

---

## Session Log

### 2025-01-05 - Session 1
- Défini stack: n8n Cloud + Drupal REST API
- Créé Memory Bank et plan initial

### 2026-01-05 - Session
- ✅ Reçu CSV export + accès BO
- ✅ Analysé structure CSV (55 colonnes, 33 lignes)
- ✅ Testé JSON:API → FONCTIONNEL
- ✅ Confirmé structure API réelle
- ✅ Extrait JSON:API réel (include order_items)
- ✅ Validé sécurité (auth requise)
- 🔄 Simplifié architecture (API directe)
- ➡️ Next: Créer compte n8n + workflow Drupal

---

## Next Actions

1. [ ] **Créer compte n8n Cloud** (Starter)
2. [ ] **Créer user API Drupal** "api_n8n" avec permissions minimales
3. [ ] **Créer produits/commandes fictives** (alignés CSV)
4. [ ] **Créer Google Sheet** avec structure 5 tables
5. [ ] **Créer premier workflow** sync orders_drupal (sur local)
6. [ ] **Tester end-to-end** local avant prod
