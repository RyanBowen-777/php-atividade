<?php
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$mensagem = $_POST['mensagem'] ?? '';

echo "<h3>Dados Recebidos:</h3>";
echo "Nome: $nome <br>";
echo "Email: $email <br>";
echo "Mensagem: $mensagem <br>";
echo "<p>Mensagem enviada com sucesso!</p>";
?>
