<?php
    $serveurs = array(
        'api-01' => ['cpu' => 45, 'ram' => 60, 'status' => 1], 
        'api-02' => ['cpu' => 92, 'ram' => 78, 'status' => 1], 
        'db-prod' => ['cpu' => 70, 'ram' => 95, 'status' => 1], 
        'web-01' => ['cpu' => 30, 'ram' => 40 , 'status' => 1], 
        'web-02' => ['cpu' => 55, 'ram' => 65, 'status' => 0],
        'cache-01' => ['cpu' => 88, 'ram' => 92, 'status' => 1] 
    );


    function calcScore($cpu, $ram) {
        return 100 - (($cpu + $ram)/2);
    }

    function critiqueEtat($cpu, $ram, $score) {

        if ($cpu > 85 || $ram > 90) {
            return "CRITIQUE";
        }

        elseif ($score >= 50) {
            return "OK";
        } 
        
        else {
            return "ATTENTION";
        }
    }


    $total_online_servers = 0;
    $somme_scores = 0;
    $best_serv = "";
    $best_score = -1;
    
    //looping through the arrays to calculate the values for the variables declared above
    foreach ($serveurs as $nom => $infos) {
        $score = calcScore($infos['cpu'], $infos['ram']);
        $etat = critiqueEtat($infos['cpu'], $infos['ram'], $score);
        $status_text = ($infos['status'] == "1") ? "online" : "offline";

        //Updating the summary data
        if ($infos['status'] == "1") {
            $total_online_servers++;
        }

        $somme_scores += $score;

        if ($score > $best_score) {
            $best_score = $score;
            $best_serv = $nom;
        }
    }

    //calculating moyyen
    $moy_scores = $somme_scores / count($serveurs);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <table id="table1" border="1">
        <thead>
            <tr class="row">
                <th>Serveur</th>
                <th>CPU %</th>
                <th>RAM %</th>
                <th>Status</th>
                <th>Score</th>
                <th>Etat</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($serveurs as $serveur => $info) {

                    $score = calcScore($info['cpu'], $info['ram']);
                    $etat = critiqueEtat($info['cpu'], $info['ram'], $score);
                    $status_text = ($info['status'] == "1") ? "online" : "offline";

                    $bg_colour = "";

                    if ($status_text == "offline") {
                        $bg_colour = "rgb(200,200,200)"; //grey
                    }elseif ($info['cpu'] > 85 || $info['ram'] > 90) {
                        $bg_colour = "rgb(255,180,180)";
                    }elseif ($score >= 50) {
                        $bg_colour = "rgb(180,255,180)";
                    }else {
                        $bg_colour = "rgb(255,220,150)";
                    }

                    //displaying lines with class row and inline CSS
                    echo "<tr class='row' style='background-color: $bg_colour;'>"; 
                    
                    echo "<td class='serveur' style='background-color: $bg_colour;'>".htmlspecialchars($serveur) . "</td>";
                    echo "<td class='cpu' style='background-color: $bg_colour;'>".htmlspecialchars($info['cpu']) . "</td>";
                    echo "<td class='ram' style='background-color: $bg_colour;'>".htmlspecialchars($info['ram']) . "</td>";
                    echo "<td class='status'>". $status_text . "</td>";
                    echo "<td class='score'>" . htmlspecialchars($score) . "</td>";
                    echo "<td class='etat'>" . $etat . "</td>";
                    echo "</tr>";

                }
            ?>
        </tbody>
    </table>

    <br>

<!-- Displaying the summary with demanded IDs-->
 <div id="total_online_servers">
    Serveurs online: <?php echo $total_online_servers;?>
 </div>

 <div id="moy_scores">
    Score moyen: <?php echo $moy_scores;?>
 </div>

 <div id="best_serv">
    Meilleur serveur: <?php echo $best_serv . " (" . $best_score . ")";?>
 </div>
    
</body>
</html>