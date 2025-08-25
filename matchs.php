<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$data = file_get_contents("https://www.balldontlie.io/api/v1/games?per_page=10");
$games = json_decode($data, true)["data"];

foreach ($games as $g) {
    $date = date("d/m/Y", strtotime($g["date"]));
    echo "<a href='match.php?id=".$g["id"]."'>
            <div>".$g["home_team"]["abbreviation"]." VS ".$g["visitor_team"]["abbreviation"]." – $date</div>
          </a>";
}

require "inc/footer.php";
?>
