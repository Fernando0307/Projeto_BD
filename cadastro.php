<?php
session_start();
require "conexao.php";

$estilos = ["Solo", "Netrunner", "Tech", "Medtech", "Media", "Rockerboy", "Fixer", "Nomade", "Lawman", "Exec"];
$afiliacoes = ["Valentinos", "Garotos Voodus", "Arasaka", "Netwatch", "Militech", "Mercenario da Afterlife", "Barghest", "Maelstrom", "Animais", "Rapinas"];
$cyberneticas = ["Olho", "Sistema Neural", "Pernas", "Braços", "Mãos"];

$personagem = [
    "id" => "", "nome" => "", "como_viveu" => "Solo", "afiliacao" => "Valentinos",
    "personalidade" => "", "historia" => "", "cybernetica" => "Olho", "objetivo" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";
    $id = (int)($_POST["id"] ?? 0);

    if ($acao === "salvar") {
        $nome = trim($_POST["nome"] ?? "");
        $como_viveu = $_POST["como_viveu"] ?? "";
        $afiliacao = $_POST["afiliacao"] ?? "";
        $personalidade = trim($_POST["personalidade"] ?? "");
        $historia = trim($_POST["historia"] ?? "");
        $cybernetica = $_POST["cybernetica"] ?? "";
        $objetivo = trim($_POST["objetivo"] ?? "");

        if ($nome === "" || !in_array($como_viveu, $estilos, true) ||
            !in_array($afiliacao, $afiliacoes, true) ||
            !in_array($cybernetica, $cyberneticas, true) ||
            $personalidade === "" || $historia === "" || $objetivo === "") {
        } elseif ($id > 0) {
            $stmt = $con->prepare("UPDATE personagens SET nome=?, como_viveu=?, afiliacao=?, personalidade=?, historia=?, cybernetica=?, objetivo=? WHERE id=?");
            $stmt->bind_param("sssssssi", $nome, $como_viveu, $afiliacao, $personalidade, $historia, $cybernetica, $objetivo, $id);
            $stmt->execute();
            $stmt->close();
        } else {
            $stmt = $con->prepare("INSERT INTO personagens (nome, como_viveu, afiliacao, personalidade, historia, cybernetica, objetivo) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $nome, $como_viveu, $afiliacao, $personalidade, $historia, $cybernetica, $objetivo);
            $stmt->execute();
            $stmt->close();
        }
        $con->close();
        header("Location: cadastro.php");
        exit;
    }

    if ($acao === "excluir" && $id > 0) {
        $stmt = $con->prepare("DELETE FROM personagens WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $con->close();
        header("Location: cadastro.php");
        exit;
    }
}

if (isset($_GET["editar"])) {
    $id_editar = (int)$_GET["editar"];
    $stmt = $con->prepare("SELECT * FROM personagens WHERE id=?");
    $stmt->bind_param("i", $id_editar);
    $stmt->execute();
    $resultado_editar = $stmt->get_result();
    if ($linha = $resultado_editar->fetch_assoc()) {
        $personagem = $linha;
    }
    $stmt->close();
}

$busca = trim($_GET["busca"] ?? "");
if ($busca !== "") {
    $termo = "%" . $busca . "%";
    $stmt = $con->prepare("SELECT id, nome, como_viveu, afiliacao FROM personagens WHERE nome LIKE ? ORDER BY nome");
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $lista = $stmt->get_result();
} else {
    $lista = $con->query("SELECT id, nome, como_viveu, afiliacao FROM personagens ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ficha</title>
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
    <h2><?= $personagem["id"] ? "Alterar personagem" : "Cadastro de personagem" ?></h2>

    <section class="cartao">


        <form method="post" action="cadastro.php">
            <input type="hidden" name="acao" value="salvar">
            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$personagem["id"]) ?>">

            <div class="grade-form">
                <label>Nome
                    <input type="text" name="nome" maxlength="100" required value="<?= htmlspecialchars($personagem["nome"]) ?>" placeholder="Nome do personagem">
                </label>

                <label>Como viveu
                    <select name="como_viveu" required>
                        <?php foreach ($estilos as $opcao): ?>
                            <option value="<?= htmlspecialchars($opcao) ?>" <?= $personagem["como_viveu"] === $opcao ? "selected" : "" ?>><?= htmlspecialchars($opcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Afiliação
                    <select name="afiliacao" required>
                        <?php foreach ($afiliacoes as $opcao): ?>
                            <option value="<?= htmlspecialchars($opcao) ?>" <?= $personagem["afiliacao"] === $opcao ? "selected" : "" ?>><?= htmlspecialchars($opcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Cybernética
                    <select name="cybernetica" required>
                        <?php foreach ($cyberneticas as $opcao): ?>
                            <option value="<?= htmlspecialchars($opcao) ?>" <?= $personagem["cybernetica"] === $opcao ? "selected" : "" ?>><?= htmlspecialchars($opcao) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="largura-total">Descrição da personalidade
                    <textarea name="personalidade" rows="3" required placeholder="Como o personagem costuma agir?"><?= htmlspecialchars($personagem["personalidade"]) ?></textarea>
                </label>

                <label class="largura-total">História de vida
                    <textarea name="historia" rows="5" required placeholder="Conte um pouco sobre o passado do personagem..."><?= htmlspecialchars($personagem["historia"]) ?></textarea>
                </label>

                <label class="largura-total">Objetivo
                    <textarea name="objetivo" rows="3" required placeholder="O que o personagem deseja alcançar?"><?= htmlspecialchars($personagem["objetivo"]) ?></textarea>
                </label>
            </div>

            <button class="botao" type="submit"><?= $personagem["id"] ? "Salvar alterações" : "Cadastrar personagem" ?></button>
            <?php if ($personagem["id"]): ?>
                <a class="botao secundario" href="cadastro.php">Cancelar edição</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="cartao">
        <h2>Buscar personagem</h2>
        <form class="busca" method="get" action="cadastro.php">
            <input type="text" name="busca" placeholder="Digite o nome do personagem" value="<?= htmlspecialchars($busca) ?>">
            <button class="botao" type="submit">Buscar</button>
        </form>

        <?php if ($lista && $lista->num_rows > 0): ?>
            <div class="tabela-responsiva">
                <table>
                    <tr><th>Nome</th><th>Como viveu</th><th>Afiliação</th><th>Ações</th></tr>
                    <?php while ($linha = $lista->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($linha["nome"]) ?></td>
                            <td><?= htmlspecialchars($linha["como_viveu"]) ?></td>
                            <td><?= htmlspecialchars($linha["afiliacao"]) ?></td>
                            <td class="acoes">
                                <a class="link-acao" href="cadastro.php?editar=<?= (int)$linha["id"] ?>">Editar</a>
                                <form method="post" action="cadastro.php">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= (int)$linha["id"] ?>">
                                    <button class="link-excluir" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php else: ?>
            <p>Nenhum personagem encontrado.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
<?php $con->close(); ?>
