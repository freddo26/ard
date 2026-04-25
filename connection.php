<?php

    $host = "localhost";
    $user = "root";
    $password = "";
    $db = "arduinocomponents";

    $conn = new mysqli($host, $user, $password, $db);

    $components = "SELECT * FROM components ORDER BY total_stock DESC";
    $cquery =  $conn->query($components);
?>