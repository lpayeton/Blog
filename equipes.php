<?php
require "inc/config.php";
require "inc/auth.php";
require "inc/header.php";

$data = file_get_contents("https://www.balldontlie.io/api/v1/teams");
$teams = json_decode($data, true);

foreach ($teams["data"] as $t) {
    echo "<a href='equipe.php?id=".$t["id"]."'>
            <div>".$t["full_name"]."</div>
          </a>";
}

require "inc/footer.php";
?>
