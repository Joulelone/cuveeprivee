# Progress Tracker - Cuvée Privée

## Overall Status

| Phase | Status | Progress |
|-------|--------|----------|
| Phase 0: Setup | 🟡 In Progress | 10% |
| Phase 1: Reporting | ⚪ Not Started | 0% |
| Phase 2: Devis B2B | ⚪ Not Started | 0% |
| Phase 3: Rétention | ⚪ Not Started | 0% |

---

## Phase 0: Setup Environnement

### Drupal Local
| Tâche | Status | Notes |
|-------|--------|-------|
| Installer DDEV | ⚪ Todo | |
| Créer projet Drupal 9 | ⚪ Todo | |
| Installer Commerce | ⚪ Todo | |
| Activer JSON:API | ⚪ Todo | |
| Générer données test | ⚪ Todo | |

### n8n Cloud
| Tâche | Status | Notes |
|-------|--------|-------|
| Créer compte | ⚪ Todo | Starter ~20€/mois |
| Config credentials Google | ⚪ Todo | |
| Config connection Drupal | ⚪ Todo | |

### Google Workspace
| Tâche | Status | Notes |
|-------|--------|-------|
| Créer Sheet structure | ⚪ Todo | |
| Créer projet Looker | ⚪ Todo | |

---

## Phase 1: Brief 1 - Reporting

### 1.1 Data Model
| Tâche | Status | Notes |
|-------|--------|-------|
| Structure daily_orders | ⚪ Todo | |
| Structure daily_marketing | ⚪ Todo | |
| Structure daily_sessions | ⚪ Todo | |
| Structure daily_summary | ⚪ Todo | |

### 1.2 Workflows n8n
| Tâche | Status | Notes |
|-------|--------|-------|
| Workflow sync orders | ⚪ Todo | |
| Workflow sync marketing | ⚪ Todo | Dépend source (API/Supermetrics) |
| Workflow sync GA4 | ⚪ Todo | |
| Workflow daily summary | ⚪ Todo | |

### 1.3 Dashboards
| Tâche | Status | Notes |
|-------|--------|-------|
| Dashboard CEO | ⚪ Todo | |
| Dashboard Marketing | ⚪ Todo | |

### 1.4 Documentation
| Tâche | Status | Notes |
|-------|--------|-------|
| Architecture doc | ⚪ Todo | |
| Test end-to-end | ⚪ Todo | |

---

## Phase 2: Brief 2 - Devis B2B

### 2.1 Pricing
| Tâche | Status | Notes |
|-------|--------|-------|
| Valider grille tarifaire | ⚪ Blocked | En attente client |
| Documenter règles remises | ⚪ Todo | |

### 2.2 Formulaire
| Tâche | Status | Notes |
|-------|--------|-------|
| Créer Typeform | ⚪ Todo | |
| Logique conditionnelle | ⚪ Todo | |

### 2.3 Automatisation
| Tâche | Status | Notes |
|-------|--------|-------|
| Workflow calcul prix | ⚪ Todo | |
| Template email | ⚪ Todo | |
| Intégration HubSpot | ⚪ Todo | |

---

## Phase 3: Brief 3 - Rétention

### 3.1 Cross-sell
| Tâche | Status | Notes |
|-------|--------|-------|
| Template email | ⚪ Todo | |
| Workflow n8n | ⚪ Todo | |

### 3.2 Prévention Churn
| Tâche | Status | Notes |
|-------|--------|-------|
| Template emails (x3) | ⚪ Todo | J-10, J-7, J-2 |
| Workflow n8n | ⚪ Todo | |

### 3.3 Post-Churn
| Tâche | Status | Notes |
|-------|--------|-------|
| Questionnaire | ⚪ Todo | |
| Workflow collecte | ⚪ Todo | |
| Tagging Klaviyo | ⚪ Todo | |

---

## Blockers & Risks

| Item | Type | Impact | Mitigation |
|------|------|--------|------------|
| Pas d'accès Drupal | Blocker | Ne peut pas tester en prod | Setup local avec données fictives |
| Grille tarifaire B2B inconnue | Blocker | Brief 2 bloqué | Demander au client |
| Source données marketing ? | Risk | Workflow marketing dépend | Clarifier: APIs directes ou Supermetrics |

---

## Decisions Log

| Date | Decision | Rationale |
|------|----------|-----------|
| 2025-01-05 | n8n Cloud (vs Make) | Devs only, volume illimité, flexible |
| 2025-01-05 | API REST (vs BDD directe) | Portabilité Shopify future |
| 2025-01-05 | Drupal local pour tests | En attente accès client |

---

## Next Actions

1. [ ] **Installer DDEV** sur machine locale
2. [ ] **Setup Drupal 9 + Commerce** en local
3. [ ] **Créer compte n8n Cloud**
4. [ ] **Envoyer questionnaire technique** au client:
   - Grille tarifaire B2B
   - Source données marketing (APIs ou Supermetrics?)
   - Structure abonnements box
   - Templates emails existants?
