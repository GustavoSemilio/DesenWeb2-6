<?php

session_start();

if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}

if (isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {

    if (!empty($_POST['nome_tarefa']) && !empty($_POST['data_tarefa'])) {
        
        $nova_tarefa = [
            'nome' => $_POST['nome_tarefa'],
            'data' => $_POST['data_tarefa']
        ];
    
        array_push($_SESSION['tarefas'], $nova_tarefa);
    }
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();

} elseif (isset($_GET['acao']) && $_GET['acao'] === 'apagar') {
    
    $indice_para_apagar = $_GET['id'];
    if (isset($_SESSION['tarefas'][$indice_para_apagar])) {
        unset($_SESSION['tarefas'][$indice_para_apagar]);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

$data_atual = date('Y-m-d');
$tarefas_hoje = [];

foreach ($_SESSION['tarefas'] as $tarefa) {
    if ($tarefa['data'] === $data_atual) {
        
        array_push($tarefas_hoje, $tarefa);
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="row">
 
        <div class="col-md-5">
            <h1 class="mb-4">Cadastrar Tarefa</h1>
            <div class="card">
                <div class="card-body">
                    <form method="post">
                      
                        <input type="hidden" name="acao" value="adicionar">
                        
                        <div class="mb-3">
                            <label for="nome_tarefa" class="form-label">Nome da Tarefa:</label>
                            <input type="text" class="form-control" id="nome_tarefa" name="nome_tarefa" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="data_tarefa" class="form-label">Data da Tarefa:</label>
                            <input type="date" class="form-control" id="data_tarefa" name="data_tarefa" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Adicionar Tarefa</button>
                    </form>
                </div>
            </div>

            
            <h2 class="mt-5">Tarefas para Hoje (<?= date('d/m/Y') ?>)</h2>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php if (count($tarefas_hoje) > 0): ?>
                        <?php foreach ($tarefas_hoje as $tarefa): ?>
                            <li class="list-group-item"><?= htmlspecialchars($tarefa['nome']) ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Nenhuma tarefa para hoje.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        

        <div class="col-md-7">
            <h1 class="mb-4">Todas as Tarefas</h1>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php if (count($_SESSION['tarefas']) > 0): ?>
                        
                        <?php foreach ($_SESSION['tarefas'] as $indice => $tarefa): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($tarefa['nome']) ?></strong>
                                    <br>
                                    <small class="text-muted">Data: <?= date('d/m/Y', strtotime($tarefa['data'])) ?></small>
                                </div>
                                
                                <a href="?acao=apagar&id=<?= $indice ?>" class="btn btn-danger btn-sm">Apagar</a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted">Nenhuma tarefa cadastrada.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>