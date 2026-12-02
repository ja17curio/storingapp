<?php require_once __DIR__ . '/../../../config/config.php'; ?>
<!doctype html>
<html lang="nl">

<head>
    <title>StoringApp / Meldingen</title>
    <?php require_once __DIR__ . '/../components/head.php'; ?>
</head>

<body>

    <?php require_once __DIR__ . '/../components/header.php'; ?>

    <div class="container">
        <h1>Meldingen</h1>
        <a href="create.php">Nieuwe melding &gt;</a>

        <?php if (isset($_GET['msg'])) {
            echo "<div class='msg'>" . $_GET['msg'] . "</div>";
        } ?>

        <div style="background: #ededed; display: flex; justify-content: center; align-items: center; color: #666666;">
            <?php

            //1. Verbinding
            require_once '../../../config/conn.php';

            //2. Query
            $query = "SELECT * FROM meldingen";

            //3. Prepare
            $statement = $conn->prepare($query);

            //4. Execute
            $statement->execute([]);

            //5. Fetchall
            $meldingen = $statement->fetchAll();

            // //geef het aantal meldingen weer
            // echo count($meldingen);

            // //toon attractienaam, eerste letter moet hoofdletter zijn
            // foreach ($meldingen as $melding) {
            //     echo ucfirst($melding['attractie']);
            //     echo "<br>";
            // }

            //gemeld op omzet naar nederlands datum formaat
            foreach ($meldingen as $melding) {
                $timestamp = strtotime($melding['gemeld_op']);
                echo date("d-m-Y",$timestamp);
                echo "<br>";
            }

            //getal afronden op 0 decimalen
            $getal = 6.7;
            echo round($getal,0);
            echo "<br>";

            //getal afronden op 1 decimaal
            $getal = 6.77;
            echo round($getal,1);
            echo "<br>";

            //getal afronden op 2 decimalen
            $getal = 6.767;
            echo round($getal,2);
            echo "<br>";


            // $capaciteiten = array_column($meldingen, 'capaciteit');
            
            // $totaal =  array_sum($capaciteiten);
            // $gemiddeld = $totaal / count($meldingen);

            echo array_sum(array_column($meldingen, 'capaciteit')) / count($meldingen);



           ?>

        </div>
    </div>

</body>

</html>