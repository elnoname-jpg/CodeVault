<?php
header('Content-Type: application/json');

$pdo = new PDO(
    "mysql:host=localhost;dbname=cartes_db;charset=utf8mb4",
    "root",
    "",
);

$sql = "
    SELECT
        c.id,
        c.titre,
        c.description AS `desc`,
        c.lien,
        c.detail,
        c.image,
        c.alt,
        GROUP_CONCAT(t.label) AS tag_labels,
        GROUP_CONCAT(t.color) AS tag_colors
    FROM cards c
    LEFT JOIN card_tags ct ON c.id = ct.card_id
    LEFT JOIN tags t ON t.id = ct.tag_id
    GROUP BY c.id
    ORDER BY c.id
";

$stmt = $pdo->query($sql);

$cards = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    
    $tags = [];
    if (!empty($row["tag_labels"])) {
        $labels = explode(",", $row["tag_labels"]);
        $colors = explode(",", $row["tag_colors"]);
        for ($i = 0; $i < count($labels); $i++) {
            $tags[] = [
                "label" => $labels[$i],
                "color" => $colors[$i]
            ];
        }
    }
    $cards[] = [
        "titre" => $row["titre"],
        "desc" => $row["desc"],
        "lien" => $row["lien"],
        "detail" => $row["detail"],
        "image" => $row["image"],
        "alt" => $row["alt"],
        "tags" => $tags
    ];
}

echo json_encode($cards);