<?php
session_start();
if (!isset($_SESSION['idtorcedor'])) {
    header("Location: index.php");
    exit;
}
?>