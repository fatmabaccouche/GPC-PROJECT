<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'list') {
                listPriorites();
            } elseif ($action === 'stats') {
                getStats();
            } elseif ($action === 'sync') {
                syncPriorities();
            }
            break;
            
        case 'POST':
            if ($action === 'add') {
                addPriorite();
            }
            break;
            
        case 'PUT':
            if ($action === 'update') {
                updatePriorite();
            }
            break;
            
        case 'DELETE':
            if ($action === 'delete') {
                deletePriorite();
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function listPriorites() {
    global $pdo;
    
    $statut = $_GET['statut'] ?? 'all';
    $module = $_GET['module'] ?? 'all';
    
    $sql = "SELECT * FROM priorites_rh WHERE 1=1";
    $params = [];
    
    if ($statut !== 'all') {
        $sql .= " AND statut = ?";
        $params[] = $statut;
    }
    
    if ($module !== 'all') {
        $sql .= " AND source_module = ?";
        $params[] = $module;
    }
    
    $sql .= " ORDER BY date_ajout DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $priorites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'priorites' => $priorites]);
}

function getStats() {
    global $pdo;
    
    // Total des tâches
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM priorites_rh");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Tâches terminées
    $stmt = $pdo->query("SELECT COUNT(*) as completed FROM priorites_rh WHERE statut = 'terminee'");
    $completed = $stmt->fetch(PDO::FETCH_ASSOC)['completed'];
    
    // Tâches en attente
    $pending = $total - $completed;
    
    // Progression
    $progress = $total > 0 ? round(($completed / $total) * 100) : 0;
    
    // Répartition par module
    $stmt = $pdo->query("SELECT source_module, COUNT(*) as count FROM priorites_rh GROUP BY source_module");
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
            'progress' => $progress,
            'modules' => $modules
        ]
    ]);
}

function addPriorite() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $sql = "INSERT INTO priorites_rh (source_module, id_source, titre, description, statut) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $input['source_module'] ?? 'manuel',
        $input['id_source'] ?? null,
        $input['titre'],
        $input['description'] ?? '',
        $input['statut'] ?? 'en attente'
    ]);
    
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
}

function updatePriorite() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'];
    
    if (isset($input['statut'])) {
        // Mise à jour du statut seulement
        $sql = "UPDATE priorites_rh SET statut = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$input['statut'], $id]);
    } else {
        // Mise à jour complète
        $sql = "UPDATE priorites_rh SET titre = ?, description = ?, statut = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $input['titre'],
            $input['description'],
            $input['statut'],
            $id
        ]);
    }
    
    echo json_encode(['success' => true]);
}

function deletePriorite() {
    global $pdo;
    
    $id = $_GET['id'];
    
    $sql = "DELETE FROM priorites_rh WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true]);
}

function syncPriorities() {
    require_once 'sync_priorites.php';

    ob_start();
    syncAllPriorities();
    $output = ob_get_clean();

    echo json_encode([
        'success' => true,
        'message' => 'Synchronisation effectuée',
        'details' => $output
    ]);
}
?>
