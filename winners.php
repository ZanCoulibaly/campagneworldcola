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

$winners = $stmt->fetchAll();

$total = count($winners);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0, viewport-fit=cover">

<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">

<title>Gagnants - World Cola Mali</title>

<link
href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap"
rel="stylesheet"
>

<style>

/* =====================================================
   RESET
===================================================== */

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100%;
}

body {
    font-family: Montserrat, Arial, sans-serif;

    background: linear-gradient(
        135deg,
        #540712 0%,
        #650303 50%,
        #3d0208 100%
    );

    min-height: 100vh;

    padding: 30px;

    overflow-x: hidden;
}


/* =====================================================
   CONTAINER
===================================================== */

.container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
}


/* =====================================================
   HEADER
===================================================== */

.header {
    width: 100%;

    background: #a20a20;

    color: white;

    padding: 25px;

    border-radius: 20px 20px 0 0;
}

.header h1 {
    margin: 0;

    color: #ffd200;

    font-size: clamp(24px, 4vw, 38px);

    font-weight: 900;

    line-height: 1.2;
}

.header p {
    margin: 10px 0 0;

    font-size: 14px;

    line-height: 1.5;
}


/* =====================================================
   HEADER BOTTOM
===================================================== */

.header-bottom {

    margin-top: 18px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    flex-wrap: wrap;
}


/* =====================================================
   TOTAL
===================================================== */

.total {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    background: #ffd200;

    color: #111;

    padding: 10px 18px;

    border-radius: 10px;

    font-weight: 800;

    font-size: 14px;

    white-space: nowrap;
}


/* =====================================================
   ACTIONS
===================================================== */

.actions {
    margin: 0;

    float: none;
}

.btn-excel {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    background: #168a45;

    color: white;

    padding: 12px 20px;

    border-radius: 10px;

    text-decoration: none;

    font-weight: 800;

    font-size: 14px;

    transition: 0.2s;

    white-space: nowrap;
}

.btn-excel:hover {

    background: #0f6d36;

    transform: translateY(-2px);
}


/* =====================================================
   TABLE CONTAINER
===================================================== */

.table-container {

    width: 100%;

    background: white;

    padding: 20px;

    border-radius: 0 0 20px 20px;
}


/* =====================================================
   TABLE
===================================================== */

.table-scroll {

    width: 100%;

    overflow-x: auto;

    -webkit-overflow-scrolling: touch;
}

table {

    width: 100%;

    border-collapse: collapse;

    min-width: 650px;
}

th {

    background: #a20a20;

    color: white;

    padding: 14px;

    text-align: left;

    font-size: 13px;

    white-space: nowrap;
}

td {

    padding: 13px;

    border-bottom: 1px solid #ddd;

    font-size: 14px;

    vertical-align: middle;
}

tbody tr:hover {

    background: #fff9dc;
}


/* =====================================================
   BADGE
===================================================== */

.badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 5px 10px;

    background: #a20a20;

    color: white;

    border-radius: 20px;

    font-size: 12px;

    font-weight: 700;

    white-space: nowrap;
}


/* =====================================================
   EMPTY
===================================================== */

.empty {

    text-align: center;

    padding: 50px 20px;

    color: #777;

    font-size: 14px;
}


/* =====================================================
   MOBILE CARDS
===================================================== */

.mobile-winners {

    display: none;
}


/* =====================================================
   CARTE
===================================================== */

.winner-card {

    width: 100%;

    background: #fff;

    border: 1px solid #e5e5e5;

    border-radius: 14px;

    padding: 15px;

    margin-bottom: 12px;

    box-shadow:
        0 4px 12px rgba(0,0,0,0.08);
}

.winner-card:last-child {
    margin-bottom: 0;
}


/* =====================================================
   CARD HEADER
===================================================== */

.winner-card-header {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 14px;
}

.rank {

    width: 35px;

    height: 35px;

    min-width: 35px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #ffd200;

    color: #111;

    border-radius: 50%;

    font-size: 12px;

    font-weight: 900;
}

.winner-name {

    flex: 1;

    min-width: 0;

    color: #a20a20;

    font-size: 15px;

    font-weight: 800;

    overflow-wrap: anywhere;
}


/* =====================================================
   MOBILE INFOS
===================================================== */

.winner-info {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 8px;
}

.info {

    background: #f7f7f7;

    border-radius: 9px;

    padding: 10px;

    min-width: 0;
}

.info-label {

    display: block;

    color: #777;

    font-size: 9px;

    font-weight: 700;

    text-transform: uppercase;

    margin-bottom: 4px;
}

.info-value {

    display: block;

    color: #222;

    font-size: 12px;

    font-weight: 700;

    overflow-wrap: anywhere;

    word-break: break-word;
}

.info-time {

    background: #a20a20;
}

.info-time .info-label {

    color: #f5b5bd;
}

.info-time .info-value {

    color: white;
}


/* =====================================================
   TABLETTE
===================================================== */

@media (max-width: 900px) {

    body {
        padding: 20px;
    }

    .header {
        padding: 22px;
    }

    .table-container {
        padding: 15px;
    }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 700px) {

    body {
        padding: 10px;
    }

    .header {

        padding: 20px 16px;

        border-radius: 16px 16px 0 0;
    }

    .header h1 {

        font-size: 22px;

        line-height: 1.25;
    }

    .header p {

        font-size: 12px;

        margin-top: 8px;
    }


    /* Header actions */

    .header-bottom {

        display: flex;

        flex-direction: column;

        align-items: stretch;

        gap: 10px;

        margin-top: 15px;
    }


    .total {

        width: 100%;

        padding: 10px;

        font-size: 12px;
    }


    .actions {

        width: 100%;
    }


    .btn-excel {

        width: 100%;

        padding: 12px;

        font-size: 13px;
    }


    /* Table */

    .desktop-table {

        display: none;
    }


    /* Cards */

    .mobile-winners {

        display: block;
    }


    .table-container {

        padding: 10px;

        border-radius: 0 0 16px 16px;
    }

}


/* =====================================================
   PETIT MOBILE
===================================================== */

@media (max-width: 480px) {

    body {
        padding: 7px;
    }

    .header {

        padding: 18px 14px;

        border-radius: 14px 14px 0 0;
    }

    .header h1 {

        font-size: 19px;
    }

    .header p {

        font-size: 11px;
    }

    .table-container {

        padding: 8px;

        border-radius: 0 0 14px 14px;
    }

    .winner-card {

        padding: 13px;

        border-radius: 12px;
    }

    .winner-card-header {

        gap: 8px;
    }

    .rank {

        width: 31px;

        height: 31px;

        min-width: 31px;

        font-size: 10px;
    }

    .winner-name {

        font-size: 13px;
    }

    .winner-info {

        grid-template-columns: 1fr;
    }

}


/* =====================================================
   TRÈS PETIT ÉCRAN
===================================================== */

@media (max-width: 350px) {

    body {
        padding: 4px;
    }

    .header {
        padding: 16px 12px;
    }

    .header h1 {
        font-size: 17px;
    }

    .table-container {
        padding: 7px;
    }

    .winner-card {
        padding: 11px;
    }

}


/* =====================================================
   PAYSAGE MOBILE
===================================================== */

@media (max-width: 700px) and (orientation: landscape) {

    .winner-info {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

}

</style>

</head>


<body>

<div class="container">


    <!-- =================================================
         HEADER
    ================================================== -->

    <div class="header">

        <h1>
            🏆 GAGNANTS WORLD COLA
        </h1>

        <p>
            Liste des participants ayant trouvé la paire gagnante.
        </p>


        <div class="header-bottom">

            <div class="total">

                <?= $total ?>

                gagnant<?= $total > 1 ? "s" : "" ?>

            </div>


            <div class="actions">

                <a
                    href="export_excel.php"
                    class="btn-excel"
                >
                    📊 Exporter en Excel
                </a>

            </div>

        </div>

    </div>


    <!-- =================================================
         CONTENU
    ================================================== -->

    <div class="table-container">


        <?php if (empty($winners)): ?>


            <div class="empty">

                Aucun gagnant enregistré pour le moment.

            </div>


        <?php else: ?>


            <!-- =============================================
                 VERSION DESKTOP
            ============================================== -->

            <div class="desktop-table">

                <div class="table-scroll">

                    <table>

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Nom</th>

                                <th>Téléphone</th>

                                <th>Temps</th>

                                <th>Coups</th>

                                <th>Date</th>

                            </tr>

                        </thead>


                        <tbody>

                        <?php foreach ($winners as $winner): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars(
                                        $winner["id"]
                                    ) ?>
                                </td>


                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $winner["nom"]
                                        ) ?>

                                    </strong>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $winner["telephone"]
                                    ) ?>

                                </td>


                                <td>

                                    <span class="badge">

                                        <?= htmlspecialchars(
                                            $winner["temps"]
                                        ) ?>

                                        sec

                                    </span>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $winner["coups"]
                                    ) ?>

                                </td>


                                <td>

                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime(
                                            $winner["date_gain"]
                                        )
                                    ) ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- =============================================
                 VERSION MOBILE
            ============================================== -->

            <div class="mobile-winners">

                <?php foreach ($winners as $index => $winner): ?>

                    <div class="winner-card">


                        <div class="winner-card-header">


                            <div class="rank">

                                #<?= $index + 1 ?>

                            </div>


                            <div class="winner-name">

                                <?= htmlspecialchars(
                                    $winner["nom"]
                                ) ?>

                            </div>


                            <span class="badge">

                                <?= htmlspecialchars(
                                    $winner["temps"]
                                ) ?>

                                sec

                            </span>


                        </div>


                        <div class="winner-info">


                            <div class="info">

                                <span class="info-label">
                                    Téléphone
                                </span>

                                <span class="info-value">

                                    <?= htmlspecialchars(
                                        $winner["telephone"]
                                    ) ?>

                                </span>

                            </div>


                            <div class="info">

                                <span class="info-label">
                                    Coups
                                </span>

                                <span class="info-value">

                                    <?= htmlspecialchars(
                                        $winner["coups"]
                                    ) ?>

                                </span>

                            </div>


                            <div class="info">

                                <span class="info-label">
                                    Date
                                </span>

                                <span class="info-value">

                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime(
                                            $winner["date_gain"]
                                        )
                                    ) ?>

                                </span>

                            </div>


                            <div class="info info-time">

                                <span class="info-label">
                                    Temps
                                </span>

                                <span class="info-value">

                                    <?= htmlspecialchars(
                                        $winner["temps"]
                                    ) ?>

                                    secondes

                                </span>

                            </div>


                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


        <?php endif; ?>


    </div>

</div>

</body>

</html>