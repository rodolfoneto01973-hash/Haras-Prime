<?php

include 'cabecalho.php';

if (isset($_GET['txt_busca'])) {

if (empty($_GET['txt_busca'])) {
   
    header('Location: index.php');
    exit;
}


$busca = $_GET['txt_busca'];


echo "<h2>Resultado da Busca</h2>";
echo "<p>Você pesquisou por: <strong>" . $busca . "</strong></p>";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

$nome = $_POST['txt-nome'];
$idade = $_POST['txt_idade'];
$valorBase = $_POST['txt_valor'];
$parcelas = $_POST['txt_parcelas'];

$valorFinal = $valorBase;

if ($parcelas == 12) {
    $valorFinal = $valorBase *1.05;
}elseif ($parcelas == 24) {
    $valorFinal = $valorBase *1.12;
}
$valorParcela == $valorFinal / $parcelas;

echo "<h2>Resumo da Simulação de Financiamento</h2>";
echo "<p><strong>Proponente:</strong> " . $nome . "(" . $idade . " anos)</p>";
echo "<p><strong>Valor Base do Animal:</strong> R$ " . number_format($valorBase, 2, ',', '.') . "</p>";
echo "<p><strong>Opção de Pagamento:</strong> " . $parcelas . "x</p>";
echo "<p><strong>Valor Total Final;</strong> R$ " . number_format($valorFinal, 2, ',', '.') . "</p>";
echo "<p><strong>Valor de cada parcela:</strong> ". $parcelas . "x de R$ ". number_format($valorParcela, 2, ',', '.') . "</p>";

if ($idade >= 18 &&$valorBase > 3000) {
    echo "<div style= 'color: green; front-weight: bold; margin-top: 15px;'>";
        echo "<🎉 Parabéns! Você ganhou um Cumpom VIP de R$ 1.000,00 para a sua compra!";
            echo "</div>";
    }
}
?>

<br>
< a href="index.php">Voltar ao início</a>
</body>
</html>
