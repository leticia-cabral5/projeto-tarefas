
<?php
require __DIR__ . '/config/database.php';

$erros = [];
$titulo = '';
$descricao = '';
$status = 'pendente';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? 'pendente';

    if ($titulo === '') {
        $erros[] = 'Informe o título da tarefa.';
    }

    if (!in_array($status, ['pendente', 'em_andamento', 'concluida'], true)) {
        $erros[] = 'Selecione um status válido.';
    }

    if (count($erros) === 0) {
        $sql = 'INSERT INTO tarefas (titulo, descricao, status)
                VALUES (:titulo, :descricao, :status)';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':status' => $status,
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova tarefa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h1>Nova tarefa</h1>

        <?php foreach ($erros as $erro): ?>
            <p><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <form method="post" action="criar.php">
            <label for="titulo">Título</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                maxlength="100"
                required
                value="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($descricao, ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pendente" <?= $status === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                <option value="em_andamento" <?= $status === 'em_andamento' ? 'selected' : '' ?>>Em andamento</option>
                <option value="concluida" <?= $status === 'concluida' ? 'selected' : '' ?>>Concluída</option>
            </select>

            <button type="submit">Salvar</button>
            <a href="index.php">Cancelar</a>
        </form>
    </main>
</body>
</html>
