
<?php

require_once 'databaseconnect.php';

header('Content-Type: application/json; charset=utf-8');

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Méthode non autorisée.");
    }

    $donnees = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($donnees)) {
        throw new Exception("Données invalides.");
    }

    $id = filter_var($donnees['id'] ?? null, FILTER_VALIDATE_INT);
    $nom = trim($donnees['nom'] ?? '');
    $description = trim($donnees['description'] ?? '');
    $contenu = $donnees['contenu'] ?? '';

    if ($nom === '') {
        throw new Exception("Le nom est obligatoire.");
    }

    if (trim($contenu) === '') {
        throw new Exception("Le contenu est vide.");
    }

    if ($id) {
        $sql = "UPDATE extraits
                SET nom = :nom,
                    description = :description,
                    contenu = :contenu
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':contenu' => $contenu,
            ':id' => $id
        ]);

        if ($stmt->rowCount() === 0) {
            // Vérifie si l'ID existe même si les valeurs sont identiques.
            $check = $conn->prepare("SELECT id FROM extraits WHERE id = :id");
            $check->execute([':id' => $id]);

            if (!$check->fetch()) {
                throw new Exception("Sauvegarde introuvable.");
            }
        }

        $idSauvegarde = $id;
        $message = "Sauvegarde modifiée.";
    } else {
        $sql = "INSERT INTO extraits
                (nom, description, contenu)
                VALUES (:nom, :description, :contenu)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':contenu' => $contenu
        ]);

        $idSauvegarde = $conn->lastInsertId();
        $message = "Sauvegarde enregistrée.";
    }

    echo json_encode([
        'success' => true,
        'message' => $message,
        'id' => $idSauvegarde
    ]);

} catch (Throwable $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}

?>
