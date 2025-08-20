<?php
session_start();
include "database.php";
session_destroy();
header('LOCATION:web.php');
?>