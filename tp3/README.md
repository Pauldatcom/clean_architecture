# TP3 — Clean Architecture : Carte de transport (Navigo)

Système de carte de transport permettant de simuler un accès à une borne.

## Règles métier

| Règle | Description |
|---|---|
| **Passage** | 1 ticket décompté à chaque passage |
| **Correspondance** | Après un passage, le ticket reste valable **1h30** (5400s) |
| **Extension** | Rescan dans la fenêtre → validité **+30 min** (1800s), pas de décompte |
| **Refus** | Plus de ticket → accès refusé |

## Architecture (Clean Architecture)

```
main.php  (wiring / composition root)
   │
   ├─ UseCase ◄── ValidatePassUseCase
   │    └─ execute(ScanRequestDTO, ScanPresenterInterface)
   │         ├─ Repository (DIP) ── getPassById()
   │         ├─ Entity.scan() / canAccess()  (métier pur)
   │         └─ Presenter.present(ScanResponseDTO)  (output port)
   │              └─ View.render()
   │
   ├─ Repository (DIP) ◄── PassRepositoryInterface
   │    ├─ InMemoryPassRepository
   │    └─ DatabasePassRepository (PDO/SQLite)
   │
   └─ Presenter ◄── CliScanPresenter ── CliScanView
```

### Mapping exercices → composants

| Exercice | Composant |
|---|---|
| **1 — Entité** | `Entity/Pass.php` : `scan()`, `canAccess()` |
| **2 — Use Case + DTO** | `UseCase/ValidatePassUseCase.php`, `DTO/ScanResponseDTO.php` |
| **3 — Repository** | `Repository/PassRepositoryInterface.php`, `InMemory`, `DatabasePassRepository.php` (DI) |
| **4 — Presenter + View** | `Presenter/ScanPresenterInterface.php`, `CliScanPresenter.php`, `View/CliScanView.php`, `DTO/ScanRequestDTO.php` |

## SOLID

| Principe | Respect |
|---|---|
| **SRP** | `Pass` = métier, `UseCase` = orchestration, `Repository` = persistance, `Presenter`/`View` = affichage |
| **OCP** | Nouveau stockage = nouvelle implémentation de l'interface, zéro modification du UseCase |
| **LSP** | `InMemory` et `Database` sont substituables (même interface) |
| **ISP** | `ScanPresenterInterface` ne contient que `present()` |
| **DIP** | UseCase dépend de `PassRepositoryInterface` (abstraction), pas de l'implémentation |

## Exécution

```bash
php tp3/main.php
```

## Design patterns utilisés

- **Repository** : abstraction de la persistance (`PassRepositoryInterface`)
- **Dependency Injection** : Repository injecté dans le UseCase, Presenter injecté dans execute()
- **DTO** : `ScanRequestDTO` (input), `ScanResponseDTO` (output) — découplage entre couches
- **Output Port / Presenter** : le UseCase ne retourne rien, il délègue au Presenter (inversion de contrôle)