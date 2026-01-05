<?php

require 'connection/database.php';

function query($query) {
    global $db;
    $result = mysqli_query($db, $query);
    $products = [];
    while($data = mysqli_fetch_assoc($result)) {
        $products[] = $data;
    }
    return $products;
}