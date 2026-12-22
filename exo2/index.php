<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Monitoring de serveurs</title>
</head>
<body>

<?php
// Déclaration d'un tableau associatif (Slide 64)
$serveurs = array(
    "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02"   => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod"  => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01"   => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02"   => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Initialisation des variables pour le résumé  (Slide 60)
$totalOnline = 0;     
$sommeScores = 0;      
$nbServeurs = 0;       
$meilleurScore = -1;   
$meilleurServeur = ""; 
?>

<!-- Tableau HTML l'id="table1" et border="1" -->
<table id="table1" border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php
    // Parcours du tableau avec foreach (Slide 69)
    foreach ($serveurs as $nomServeur => $infos) {
        
        // Récupération des valeurs depuis le sous-tableau associatif (Slide 64)
        $cpu = $infos["cpu"];
        $ram = $infos["ram"];
        $statusCode = $infos["status"];

        // Calcul du score avec les opérateurs arithmétiques - , + et / (Slide 66)
        $score = 100 - ($cpu + $ram) / 2;

        // Mise à jour des variables globales de statistiques (Slide 66 : incrémentation ++)
        $nbServeurs++;
        $sommeScores = $sommeScores + $score;

        // Vérification si ce serveur a le meilleur score jusqu'ici (Slide 67 : condition if)
        if ($score > $meilleurScore) {
            $meilleurScore = $score;
            $meilleurServeur = $nomServeur;
        }

        // Détermination du texte du statut et comptage des serveurs online (Slides 66 et 67)
        if ($statusCode == "1") {
            $statusTexte = "online";
            $totalOnline++; // Incrémente le nombre de serveurs en ligne
        } else {
            $statusTexte = "offline";
        }

        // Détermination de l'état avec les opérateurs logiques OU (||) et relationnels > et >= (Slides 66 et 67)
        if ($cpu > 85 || $ram > 90) {
            $etat = "CRITIQUE";
        } elseif ($score >= 50) {
            $etat = "OK";
        } else {
            $etat = "ATTENTION";
        }

        // Détermination de la couleur de fond de la ligne selon l'ordre de priorité (Slide 67)
        if ($statusTexte == "offline") {
            $couleurFond = "RGB(200,200,200)"; // Gris si offline
        } elseif ($etat == "CRITIQUE") {
            $couleurFond = "RGB(255,180,180)"; // Rouge si critique
        } elseif ($score >= 50) {
            $couleurFond = "RGB(180,255,180)"; // Vert si score >= 50
        } else {
            $couleurFond = "RGB(255,220,150)"; // Orange sinon
        }

        // Génération dynamique de la ligne HTML avec les classes exactes demandées (Slides 27 et 61)
        echo "<tr class='row' style='background-color: $couleurFond;'>";
            echo "<td class='serveur'>$nomServeur</td>";
            echo "<td class='cpu'>$cpu</td>";
            echo "<td class='ram'>$ram</td>";
            echo "<td class='status'>$statusTexte</td>";
            echo "<td class='score'>$score</td>";
            echo "<td class='etat'>$etat</td>";
        echo "</tr>";
    }

    // Calcul de la moyenne des scores après la boucle (Slide 66 : opérateur de division /)
    $moyenneScores = $sommeScores / $nbServeurs;
    ?>
</table>

<!-- Section Résumé avec les balises et id demandés -->
<h3>Résumé</h3>
<p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
<p>Score moyen: <span id="moy_scores"><?php echo $moyenneScores; ?></span></p>
<p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?></span></p>
<!-- Utilisation de la concaténation avec le point (.) ci-dessus (Slide 60) -->

</body>
</html>
