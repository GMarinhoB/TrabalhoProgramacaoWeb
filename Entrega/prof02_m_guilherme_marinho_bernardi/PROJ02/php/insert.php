<?php
include 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $data  = date('Y-m-d'); 

    try 
    {
        $stmt = $pdo->prepare("SELECT cadastrar(:email, :nome, :data) AS resultado");
        $stmt->execute([
            ':email' => $email,
            ':nome'  => $nome,
            ':data'  => $data
        ]);

        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $res['resultado']; 

    } 
    catch (PDOException $e) 
    {
        echo "0"; 
    }
}
