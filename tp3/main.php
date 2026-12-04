<?php

declare(strict_types=1);

/**
 * Autoloader PSR-4 simple (sans Composer).
 * Mappe App\ -> tp3/
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\DTO\ScanRequestDTO;
use App\Entity\Pass;
use App\Presenter\CliScanPresenter;
use App\Repository\DatabasePassRepository;
use App\Repository\InMemoryPassRepository;
use App\Repository\PassRepositoryInterface;
use App\UseCase\ValidatePassUseCase;
use App\View\CliScanView;

// ─────────────────────────────────────────────────────────────────────
//  Scénario de démo
// ─────────────────────────────────────────────────────────────────────
//  t   = 1 000 000  (timestamp de base, abstrait)
//  Δ1  = 600 s     (10 min)   → correspondance (dans 1h30)
//  Δ2  = 5400 s    (1h30)
//  Δ3  = 1800 s    (30 min)   → extension de validité
// ─────────────────────────────────────────────────────────────────────

$t  = 1_000_000;

/**
 * Affiche un titre de section.
 */
function section(string $title): void
{
    echo "\n" . str_repeat('=', 64) . "\n";
    echo "  {$title}\n";
    echo str_repeat('=', 64) . "\n";
}

// ═══════════════════════════════════════════════════════════════════════
//  1. Démonstration avec InMemoryPassRepository
// ═══════════════════════════════════════════════════════════════════════
section('1. InMemoryPassRepository');

$memoryRepo = new InMemoryPassRepository([
    new Pass(1, 3),    // Pass #1 : 3 tickets
    new Pass(2, 0),    // Pass #2 : 0 ticket
]);

$view       = new CliScanView();
$presenter  = new CliScanPresenter($view);
$useCase    = new ValidatePassUseCase($memoryRepo);

echo "\n-- Pass #1 (3 tickets) : passages successifs --\n";

// Passage 1 : décompte d'un ticket, fenêtre ouverte
echo "\n[1] Scan à t = {$t} (premier passage)\n";
$useCase->execute(new ScanRequestDTO(1, $t), $presenter);

// Passage 2 : dans la fenêtre 1h30 → correspondance, pas de décompte
$t2 = $t + 600;
echo "\n[2] Scan à t = {$t2} (10 min plus tard, correspondance)\n";
$useCase->execute(new ScanRequestDTO(1, $t2), $presenter);

// Passage 3 : fenêtre expirée → nouveau décompte
$t3 = $t + 600 + 5400 + 1800 + 600;  // au-delà de t2 + 5400 + 1800
echo "\n[3] Scan à t = {$t3} (fenêtre expirée, nouveau ticket)\n";
$useCase->execute(new ScanRequestDTO(1, $t3), $presenter);

echo "\n-- Pass #2 (0 ticket) : accès refusé --\n";
echo "\n[4] Scan à t = {$t}\n";
$useCase->execute(new ScanRequestDTO(2, $t), $presenter);

// ═══════════════════════════════════════════════════════════════════════
//  2. Démonstration avec DatabasePassRepository (SQLite)
// ═══════════════════════════════════════════════════════════════════════
section('2. DatabasePassRepository (SQLite in-memory)');

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Seed : on insère les mêmes Pass en BD
$seed = function (PDO $pdo) use ($t): void {
    $pdo->exec('DELETE FROM passes');
    $pdo->prepare(
        'INSERT INTO passes (id, ticket_count, last_used_at, valid_until)
         VALUES (1, 3, NULL, NULL),
                (2, 0, NULL, NULL)'
    )->execute();
};

$dbRepo     = new DatabasePassRepository($pdo, $seed);
$useCaseDb  = new ValidatePassUseCase($dbRepo);

echo "\n-- Pass #1 (3 tickets, depuis SQLite) --\n";

echo "\n[1] Scan à t = {$t} (premier passage)\n";
$useCaseDb->execute(new ScanRequestDTO(1, $t), $presenter);

$t2 = $t + 600;
echo "\n[2] Scan à t = {$t2} (correspondance, pas de décompte)\n";
$useCaseDb->execute(new ScanRequestDTO(1, $t2), $presenter);

echo "\n-- Pass #2 (0 ticket, depuis SQLite) --\n";
echo "\n[3] Scan à t = {$t}\n";
$useCaseDb->execute(new ScanRequestDTO(2, $t), $presenter);

// ═══════════════════════════════════════════════════════════════════════
//  3. Tests canAccess() sur l'entité
// ═══════════════════════════════════════════════════════════════════════
section('3. Tests canAccess() (entité Pass)');

$testPass = new Pass(99, 1, $t);
// On simule un passage pour ouvrir la fenêtre
$testPass->scan($t);  // ticketCount: 1 → 0, validUntil: t + 5400

echo "\nPass #99 (1 ticket, scan à t={$t})\n";
echo "  - canAccess(t)       = " . ($testPass->canAccess($t) ? 'true' : 'false') . "  (attendu: true, fenêtre ouverte)\n";
echo "  - canAccess(t+5400)  = " . ($testPass->canAccess($t + 5400) ? 'true' : 'false') . "  (attendu: true, bord de fenêtre)\n";
echo "  - canAccess(t+5401)  = " . ($testPass->canAccess($t + 5401) ? 'true' : 'false') . "  (attendu: false, fenêtre expirée, 0 ticket)\n";
echo "  - Tickets restants  = {$testPass->getTicketCount()}  (attendu: 0)\n";

echo "\n";