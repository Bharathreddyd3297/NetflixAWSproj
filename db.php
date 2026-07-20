<?php

/*---------------------------------------------------------
 Mini Netflix
 Database Configuration
----------------------------------------------------------*/

$host     = "10.0.2.57";
$database = "netflix";
$username = "netflixuser";
$password = "Netflix@123";

/*---------------------------------------------------------
 Create Connection
----------------------------------------------------------*/

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_errno) {

    die("
        <h2>Database Connection Failed</h2>
        <p>
            Unable to connect to MySQL Server.
        </p>
        <p>
            Error :
            ".$conn->connect_error."
        </p>
    ");

}

$conn->set_charset("utf8");

?>