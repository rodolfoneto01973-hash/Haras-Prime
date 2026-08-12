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
    echo "Você pesquisou por: " . $busca . "";
}


?>

</div>

</body>
</html>