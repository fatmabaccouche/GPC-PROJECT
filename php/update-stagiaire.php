<?php
header('Content-Type: application/json');

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cvPath = $_POST['existing_cv'];

    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/cv/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Supprimer ancien fichier
        if ($cvPath && file_exists($cvPath)) {
            unlink($cvPath);
        }

        $filename = uniqid() . '-' . basename($_FILES['cv']['name']);
        $targetPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetPath)) {
            $cvPath = $targetPath;
        }
    }

    $stmt = $pdo->prepare("UPDATE stagiaires SET nom=?, email=?, departement=?, encadrant=?, date_debut=?, date_fin=?, cv_url=? WHERE id=?");
    $stmt->execute([
        $_POST['nom'],
        $_POST['email'],
        $_POST['departement'],
        $_POST['encadrant'],
        $_POST['date_debut'],
        $_POST['date_fin'],
        $cvPath,
        $_POST['id']
    ]);

    echo json_encode(["success" => true]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
