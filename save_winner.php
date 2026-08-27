<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Méthode non autorisée."
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Données invalides."
    ]);

    exit;
}

$nom = trim($data["nom"] ?? "");
$telephone = trim($data["telephone"] ?? "");
$temps = intval($data["temps"] ?? 0);
$coups = intval($data["coups"] ?? 0);

/*
 * Récupérer l'adresse IP du joueur
 */
$ip = $_SERVER["REMOTE_ADDR"] ?? "";


/*
 * Vérification nom + téléphone
 */
if ($nom === "" || $telephone === "") {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Le nom et le téléphone sont obligatoires."
    ]);

    exit;
}


/*
 * Vérification du téléphone
 *
 * Exactement 8 chiffres
 */
if (!preg_match('/^[0-9]{8}$/', $telephone)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Le numéro de téléphone doit contenir exactement 8 chiffres."
    ]);

    exit;
}


/*
 * Vérification du temps
 */
if ($temps <= 0) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Temps de jeu invalide."
    ]);

    exit;
}


try {

    /*
     * ==========================================
     * 1. Vérifier si le téléphone existe déjà
     * ==========================================
     */

    $check = $pdo->prepare("
        SELECT id
        FROM winners
        WHERE telephone = :telephone
        LIMIT 1
    ");

    $check->execute([
        ":telephone" => $telephone
    ]);

    if ($check->fetch()) {

        echo json_encode([
            "success" => false,
            "alreadyExists" => true,
            "message" => "Ce numéro a déjà participé au jeu."
        ]);

        exit;
    }


    /*
     * ==========================================
     * 2. Vérifier si l'adresse IP existe déjà
     * ==========================================
     */

    $checkIP = $pdo->prepare("
        SELECT id
        FROM winners
        WHERE ip_address = :ip
        LIMIT 1
    ");

    $checkIP->execute([
        ":ip" => $ip
    ]);

    if ($checkIP->fetch()) {

        echo json_encode([
            "success" => false,
            "alreadyExists" => true,
            "message" => "Cette connexion a déjà participé au jeu."
        ]);

        exit;
    }


    /*
     * ==========================================
     * 3. Enregistrer le gagnant
     * ==========================================
     */

    $sql = "INSERT INTO winners
            (nom, telephone, temps, coups, ip_address)
            VALUES
            (:nom, :telephone, :temps, :coups, :ip_address)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":nom" => $nom,
        ":telephone" => $telephone,
        ":temps" => $temps,
        ":coups" => $coups,
        ":ip_address" => $ip
    ]);


    /*
     * ==========================================
     * Réponse succès
     * ==========================================
     */

    echo json_encode([
        "success" => true,
        "alreadyExists" => false,
        "message" => "Gagnant enregistré avec succès.",
        "id" => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    /*
     * Protection supplémentaire
     * si le téléphone est UNIQUE
     */

    if ($e->getCode() == 23000) {

        echo json_encode([
            "success" => false,
            "alreadyExists" => true,
            "message" => "Ce numéro a déjà participé au jeu."
        ]);

        exit;
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Erreur lors de l'enregistrement."
    ]);
}