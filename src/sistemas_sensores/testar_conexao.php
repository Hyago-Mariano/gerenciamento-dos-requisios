<?php
/**
 * TESTE DE CONEXÃO COM BANCO DE DADOS
 * Arquivo: testar_conexao.php
 */

echo "<h2>🔧 Teste de Conexão com Banco de Dados</h2>";

try {
    // Tentar conexão direta
    $host = 'localhost';
    $dbname = 'sistemas_sensores';
    $username = 'root';
    $password = 'root';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='color: green; padding: 10px; border: 2px solid green;'>";
    echo "✅ <strong>CONEXÃO BEM-SUCEDIDA!</strong><br>";
    echo "📊 Banco: $dbname<br>";
    echo "🌐 Host: $host<br>";
    echo "👤 Usuário: $username";
    echo "</div>";
    
    // Testar se a tabela existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'sensores'");
    if ($stmt->rowCount() > 0) {
        echo "<div style='color: blue; padding: 10px; border: 2px solid blue; margin-top: 10px;'>";
        echo "✅ Tabela 'sensores' encontrada!";
        echo "</div>";
        
        // Contar registros
        $count = $pdo->query("SELECT COUNT(*) as total FROM sensores")->fetch();
        echo "<div style='padding: 10px; margin-top: 10px;'>";
        echo "📈 Total de sensores: " . $count['total'];
        echo "</div>";
    } else {
        echo "<div style='color: orange; padding: 10px; border: 2px solid orange; margin-top: 10px;'>";
        echo "⚠️ Tabela 'sensores' não encontrada. Execute o script SQL.";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='color: red; padding: 10px; border: 2px solid red;'>";
    echo "❌ <strong>ERRO DE CONEXÃO:</strong><br>";
    echo "Mensagem: " . $e->getMessage() . "<br>";
    echo "Código: " . $e->getCode();
    echo "</div>";
    
    // Sugestões de solução
    echo "<div style='background: #fff3cd; padding: 15px; margin-top: 10px; border: 1px solid #ffeaa7;'>";
    echo "<h3>🔍 Possíveis Soluções:</h3>";
    echo "<ol>";
    echo "<li>Verifique se o MySQL está rodando no XAMPP</li>";
    echo "<li>Confirme o nome do banco: 'sistemas_sensores'</li>";
    echo "<li>Verifique usuário/senha do MySQL</li>";
    echo "<li>Execute o script SQL no phpMyAdmin</li>";
    echo "</ol>";
    echo "</div>";
}
?>