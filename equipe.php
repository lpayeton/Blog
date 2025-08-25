<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$id = $_GET["id"];
$data = file_get_contents("https://www.balldontlie.io/api/v1/teams/$id");
$team = json_decode($data, true);

echo "<h2>".$team["full_name"]."</h2>";
echo "<p>Ville: ".$team["city"]."</p>";
echo "<p>Conférence: ".$team["conference"]."</p>";
echo "<p>Division: ".$team["division"]."</p>";

echo "<h3>Joueurs de l'équipe :</h3>";

$dataPlayers = file_get_contents("https://www.balldontlie.io/api/v1/players?per_page=50&team_ids[]=$id");
$players = json_decode($dataPlayers, true)["data"];

foreach ($players as $p) {
    echo "<a href='joueur.php?id=".$p["id"]."'>
            <div>".$p["first_name"]." ".$p["last_name"]."</div>
          </a>";
}

require "inc/footer.php";
?>
