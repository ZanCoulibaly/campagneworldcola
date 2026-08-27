<?php

require_once "db.php";

$stmt = $pdo->query("
    SELECT
        id,
        nom,
        telephone,
        temps,
        coups,
        date_gain
    FROM winners
    ORDER BY temps ASC, coups ASC, id ASC
");

$winners = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nom du fichier
$filename = "gagnants_world_cola_" . date("Y-m-d_H-i-s") . ".xls";

// Headers pour téléchargement Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// BOM UTF-8 pour les accents
echo "\xEF\xBB\xBF";
?>

<table border="1">
    <tr>
        <th>#</th>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Temps (sec)</th>
        <th>Coups</th>
        <th>Date</th>
    </tr>

    <?php foreach ($winners as $winner): ?>

    <tr>
        <td><?= htmlspecialchars($winner["id"]) ?></td>

        <td><?= htmlspecialchars($winner["nom"]) ?></td>

        <td><?= htmlspecialchars($winner["telephone"]) ?></td>

        <td><?= htmlspecialchars($winner["temps"]) ?></td>

        <td><?= htmlspecialchars($winner["coups"]) ?></td>

        <td>
            <?= date(
                "d/m/Y H:i",
                strtotime($winner["date_gain"])
            ) ?>
        </td>
    </tr>

    <?php endforeach; ?>

</table>