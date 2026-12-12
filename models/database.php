<?php
/*
 * Student name: Fares Alhazmy
 * Student ID:   2335994
 * Model: all communication with the database is in this file.
 */

// The default values are the ones of a fresh XAMPP installation.
function db_connection($host = "127.0.0.1", $port = 3306, $username = "root", $password = "")
{
    $dsn = "mysql:host=$host;port=$port";
    // Create a PDO connection object and connect to the database server
    $conn = new PDO($dsn, $username, $password);
    // Throw exceptions whenever a database error occurs
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $conn;
}

function select_all_databases($conn)
{
    $stmt = $conn->prepare("SHOW DATABASES;");
    $stmt->execute();
    // Each row has a single column, so fetch a flat list of names
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
