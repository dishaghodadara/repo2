<?php

$keyId = 'rzp_test_STSuhPp3iQBS6p';
$keySecret = 'nOi1zTKbigbqMxU8Seb72gbX';
  ob_start();

if(session_status()==PHP_SESSION_NONE){
    session_start();
}

define("DB_SERVER","localhost");
define("DB_USERNAME","root");
define("DB_PASSWORD","");
define("DB_NAME","major_project");

$link = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_NAME);

if(!$link){

    die("Error: in Database Connection : ".mysqli_connect_error());
}

?>