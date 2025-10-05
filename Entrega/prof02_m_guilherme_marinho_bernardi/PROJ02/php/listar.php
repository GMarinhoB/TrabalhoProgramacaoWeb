<?php
include 'config.php';

try {
    $stmt = $pdo->query("SELECT nome, email, data FROM usuario ORDER BY nome ASC");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($clientes) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Nome</th><th>Email</th><th>Data</th></tr>";

        foreach ($clientes as $c) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($c['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($c['email']) . "</td>";
            echo "<td>" . htmlspecialchars($c['data']) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum cliente cadastrado.</p>";
    }

} catch (PDOException $e) {
    echo "<p>Erro ao buscar clientes: " . $e->getMessage() . "</p>";
}
?>