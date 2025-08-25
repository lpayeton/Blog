<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: joueurs.php");
} else {
    header("Location: login.php");
}
exit;
?>
