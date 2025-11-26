<?php

    session_start();

    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = '67chan_db';

    $conn = new mysqli($hostname, $username, $password, $database);

    if($conn->connect_error){
        die("Connection Failed : " . $conn->connect_error);
    }

?>