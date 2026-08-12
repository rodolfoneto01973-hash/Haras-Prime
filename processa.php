<?php

include 'cabecalho.php';

if (empty($_GET['txt_busca'])) {
   
    header('Location: index.php');
    exit;
}


$busca = $_GET['txt_busca'];


echo "<h2>Resultado da Busca</h2>";
echo "<p>Você pesquisou por: <strong>" . $busca . "</strong></p>";
?>
</body>
</html>