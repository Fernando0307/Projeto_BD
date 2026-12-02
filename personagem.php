<?php
require "conexao.php";
$resultado = $con->query("SELECT * FROM personagens ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personagens</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<header class="topo">
    <h1>Cyberpunk RED</h1>
    <nav>
        <a href="index.php">Início</a>
        <a href="cadastro.php">Ficha</a>
        <a href="personagens.php">Personagens cadastrados</a>
    </nav>
</header>

<main class="container">
    <h2>Personagens cadastrados</h2>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <div class="cartoes-personagem">
            <?php while ($linha = $resultado->fetch_assoc()): ?>
                <article class="cartao ficha">
                    <p class="etiqueta">PERSONAGEM #<?= (int)$linha["id"] ?></p>
                    <h2><?= htmlspecialchars($linha["nome"]) ?></h2>
                    <p><strong>Como viveu:</strong> <?= htmlspecialchars($linha["como_viveu"]) ?></p>
                    <p><strong>Afiliação:</strong> <?= htmlspecialchars($linha["afiliacao"]) ?></p>
                    <p><strong>Personalidade:</strong><br><?= nl2br(htmlspecialchars($linha["personalidade"])) ?></p>
                    <p><strong>História de vida:</strong><br><?= nl2br(htmlspecialchars($linha["historia"])) ?></p>
                    <p><strong>Cybernética:</strong> <?= htmlspecialchars($linha["cybernetica"]) ?></p>
                    <p><strong>Objetivo:</strong><br><?= nl2br(htmlspecialchars($linha["objetivo"])) ?></p>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <section class="cartao">
            <p>Ainda não tem personagens cadastrados.</p>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
<?php $con->close(); ?>
