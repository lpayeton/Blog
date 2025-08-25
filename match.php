<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$id = $_GET["id"];
$data = file_get_contents("https://www.balldontlie.io/api/v1/games/$id");
$match = json_decode($data, true);

echo "<h2>".$match["home_team"]["full_name"]." VS ".$match["visitor_team"]["full_name"]."</h2>";

$date = date("d/m/Y", strtotime($match["date"]));
echo "<p>Date : $date</p>";
echo "<p>Score : ".$match["home_team_score"]." - ".$match["visitor_team_score"]."</p>";
echo "<p>Saison : ".$match["season"]."</p>";
echo "<p>Période : ".$match["period"]."</p>";

echo "<a href='equipe.php?id=".$match["home_team"]["id"]."'>
        <div>Équipe à domicile : ".$match["home_team"]["full_name"]."</div>
      </a>";

echo "<a href='equipe.php?id=".$match["visitor_team"]["id"]."'>
        <div>Équipe visiteuse : ".$match["visitor_team"]["full_name"]."</div>
      </a>";

require "inc/footer.php";
?>
