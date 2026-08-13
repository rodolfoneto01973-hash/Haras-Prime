<?php

ob_start();

include 'cabecalho.php';


if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (empty($_GET['txt_busca'])) {
        header('Location: index.php');
        exit;
    }

    $busca = $_GET['txt_busca'];

    echo "Resultado da Busca: </br>";
    echo "Você pesquisou por: " . $busca . " ";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['txt_nome'];
    $idade = $_POST['num_idade'];
    $valor = $_POST['num_valor'];
    $parcelas = $_POST['sel_parcelas'];

    // Valor inicial
    $valorTotal = $valor;

    // Aplicação dos juros
    if ($parcelas == 12) {

        $valorTotal = $valor * 1.05;

    } elseif ($parcelas == 24) {

        $valorTotal = $valor * 1.12;
    }

    // Cálculo do valor de cada parcela
    $valorParcela = $valorTotal / $parcelas;


    echo "<h2>Simulação de Financiamento</h2>";

    echo "<p><strong>Proponente:</strong> " . $nome . "</p>";
    echo "<p><strong>Idade:</strong> " . $idade . " anos</p>";
    echo "<p><strong>Valor do cavalo:</strong> R$ " . number_format($valor, 2, ',', '.') . "</p>";
    echo "<p><strong>Quantidade de parcelas:</strong> " . $parcelas . "x</p>";
    echo "<p><strong>Valor total:</strong> R$ " . number_format($valorTotal, 2, ',', '.') . "</p>";
    echo "<p><strong>Valor de cada parcela:</strong> R$ " . number_format($valorParcela, 2, ',', '.') . "</p>";


    if ($idade >= 18 && $valor > 30000) {

        echo "<h3>Cupom VIP</h3>";
        echo "<p>Parabéns! Você recebeu um <strong>Cupom VIP de R$ 1.000,00</strong>.</p>";

    } else {

        echo "<p>O cliente não possui os requisitos para receber o Cupom VIP.</p>";
    }
}

?>

</div>

</body>
</html>
