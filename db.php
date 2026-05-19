<?php

$db = new PDO('mysql:host=localhost;dbname=u82641;charset=utf8', 'u82641', '7937378');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function db_command($sql, ...$params) {
    global $db;
    $stmt = $db->prepare($sql);
    return $stmt->execute($params);
}

function db_insert_id() {
    global $db;
    return $db->lastInsertId();
}

function db_query($sql, ...$params) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}