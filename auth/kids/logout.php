<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: ../../index_kids.php");
exit();
