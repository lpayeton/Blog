<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$id = $_GET["id"];
$data = file_get_contents("https://www.balldontlie.io/api/v1/players/$id");
$player = json_decode($data, true);

echo "<h2>".$player["first_name"]." ".$player["last_name"]."</h2>";
echo "<p>Position: ".$player["position"]."</p>";
echo "<p>Taille: ".$player["height_feet"]." ft ".$player["height_inches"]."</p>";

$team = $player["team"];
echo "<a href='equipe.php?id=".$team["id"]."'>
        <div>Équipe: ".$team["full_name"]."</div>
      </a>";

require "inc/footer.php";
?>
