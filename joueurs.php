<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$data = file_get_contents("https://www.balldontlie.io/api/v1/players?per_page=10"); 
$players = json_decode($data, true)["data"];

foreach ($players as $p) {
    echo "<a href='joueur.php?id=".$p["id"]."'>
            <div>".$p["first_name"]." ".$p["last_name"]."</div>
          </a>";
}

require "inc/footer.php";
?>
