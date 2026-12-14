<?php
$nome = "Beatriz Brito dos Santos";
$data = date("d/m/Y");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu primeiro projeto Git</title>
</head>
<body>
    <h1>Meu primeiro projeto PHP</h1>

    <p>Nome: <?php echo $nome; ?></p>
    <p>Data: <?php echo $data; ?></p>
	<?php include 'rodape.php'; ?>
</body>
</html>