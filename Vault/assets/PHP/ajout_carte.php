<?php
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=cartes_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $input = file_get_contents('php://input');
    if (!$input) {
        throw new Exception("Aucune donnée reçue ou JSON invalide : (input vide)");
    }
    $data = json_decode($input, true);

    if ($data === null) {
        throw new Exception("Aucune donnée reçue ou JSON invalide : " . $input);
    }

    // Insert carte
    $stmt = $pdo->prepare("INSERT INTO cards (titre, description, lien, detail, image, alt) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['titre'],
        $data['desc'],
        $data['lien'],
        $data['detail'],
        $data['image'],
        $data['alt']
    ]);
    $cardId = $pdo->lastInsertId();

    // Insert tags - MODIFIÉ ICI
    if(!empty($data['tags'])) {
        $stmtTag = $pdo->prepare("INSERT INTO card_tags (card_id, tag_id) VALUES (?, ?)");
        $stmtGetTag = $pdo->prepare("SELECT id FROM tags WHERE label = ? LIMIT 1");
        $stmtCreateTag = $pdo->prepare("INSERT INTO tags (label, color) VALUES (?, ?)");

        foreach($data['tags'] as $tag) {
            // Vérifie si le tag existe déjà
            $stmtGetTag->execute([$tag['label']]);
            $tagId = $stmtGetTag->fetchColumn();
            
            // Si le tag n'existe pas, le créer
            if(!$tagId) {
                $stmtCreateTag->execute([$tag['label'], $tag['color']]);
                $tagId = $pdo->lastInsertId();
            }
            
            // Créer la relation card_tags
            $stmtTag->execute([$cardId, $tagId]);
        }
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}