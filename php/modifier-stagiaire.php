<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (!isset($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID manquant']);
            exit;
        }
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM stagiaires WHERE id = ?");
        $stmt->execute([$id]);
        $stagiaire = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($stagiaire) {
            echo json_encode(['success' => true, 'stagiaire' => $stagiaire]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Stagiaire introuvable']);
        }
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)$_POST['id'];

        // Récupérer ancien cv_url
        $stmt = $pdo->prepare("SELECT cv_url FROM stagiaires WHERE id = ?");
        $stmt->execute([$id]);
        $ancienCV = $stmt->fetchColumn();

        $cvPath = $ancienCV;

        if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/cv/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = uniqid() . '-' . basename($_FILES['cv']['name']);
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetPath)) {
                $cvPath = $targetPath;
                if ($ancienCV && file_exists($ancienCV)) {
                    unlink($ancienCV);
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE stagiaires SET nom = ?, email = ?, departement = ?, encadrant = ?, date_debut = ?, date_fin = ?, cv_url = ? WHERE id = ?");
        $stmt->execute([
            $_POST['nom'],
            $_POST['email'],
            $_POST['departement'],
            $_POST['encadrant'],
            $_POST['date_debut'],
            $_POST['date_fin'],
            $cvPath,
            $id
        ]);

        echo json_encode(['success' => true]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Méthode HTTP non supportée']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
