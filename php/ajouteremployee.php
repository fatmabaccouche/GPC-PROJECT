<?php
// Spécifie que la réponse sera au format JSON
header('Content-Type: application/json');

// Informations de connexion à la base de données
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'rhgpc';

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    
    // Définir le mode d’erreur sur Exception pour gérer les erreurs proprement
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (Exception $e) {
    // Si la connexion échoue, renvoyer un code HTTP 500 (erreur serveur) avec un message JSON
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Erreur de connexion"]);
    exit;
}

// Récupération des données envoyées en JSON dans le corps de la requête HTTP
$data = json_decode(file_get_contents('php://input'), true);

// Vérification que tous les champs requis sont bien fournis
if (
    empty($data['name']) || empty($data['position']) || empty($data['department']) ||
    empty($data['email']) || empty($data['phone'])
) {
    // Si des champs sont manquants, renvoyer un code HTTP 400 (erreur client) avec un message
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Champs requis manquants"]);
    exit;
}

// Utiliser une photo par défaut si aucune photo n'est fournie
$photo = !empty($data['photo']) ? $data['photo'] : 'https://via.placeholder.com/100';

// Récupération des champs depuis les données JSON
$name = $data['name'];
$position = $data['position'];
$department = $data['department'];
$email = $data['email'];
$phone = $data['phone'];

try {
    // Préparation de la requête d'insertion avec des paramètres pour éviter les injections SQL
    $stmt = $pdo->prepare("INSERT INTO employees (photo, nom, poste, departement, email, telephone) VALUES (?, ?, ?, ?, ?, ?)");

    // Exécution de la requête avec les données fournies
    $stmt->execute([$photo, $name, $position, $department, $email, $phone]);

    // Si tout s'est bien passé, renvoyer un succès en JSON
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    // En cas d'erreur lors de l'insertion (ex. : violation de contrainte), renvoyer une erreur serveur
    // Pour le debug : tu peux décommenter la ligne suivante temporairement
    // print_r($e); die;

   http_response_code(500);
echo json_encode(["success" => false, "message" => "Erreur d'insertion : " . $e->getMessage()]);

}
?>
