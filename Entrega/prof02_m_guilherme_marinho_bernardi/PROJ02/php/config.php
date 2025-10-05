<?php

$host = 'localhost';
$db = 'proj02';
$user = 'root';
$pass = 'SenhaGenerica123';


try 
{
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} 
catch (PDOException $e) 
{
    exit("Falha na conexão: " . $e->getMessage());
}

?>