<?php

include '../connection/koneksi.php';

function index($query)
{
    global $db;
    $result = mysqli_query($db, $query);
    $rooms = [];
    while ($data = mysqli_fetch_assoc($result)) {
        $rooms[] = $data;
    }
    return $rooms;
}

function insert($query)
{
    global $db;

    mysqli_query($db, $query);
}

function edit($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    return mysqli_fetch_assoc($result);
}

function update($query)
{
    global $db;

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function delete($query)
{
    global $db;

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

function login($query)
{
    global $db;
    $result = mysqli_query($db, $query);
    $user = [];
    while ($data = mysqli_fetch_assoc($result)) {
        $user[] = $data;
    }
    return $user;
}
