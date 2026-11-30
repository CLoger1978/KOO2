<?php
session_start();
unset($_SESSION['user']);
header("Location: KOO2.php");
exit();