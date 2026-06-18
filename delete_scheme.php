<?php
require_once('config.php');

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM tblschemes WHERE id='$id'");

header("Location: schemes_list.php");
?>