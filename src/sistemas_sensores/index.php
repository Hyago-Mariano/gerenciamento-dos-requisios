<?php
/**
 * SISTEMA: Sistema de Gerenciamento de Sensores
 * ARQUIVO: index.php
 * DESCRIÇÃO: Página principal do CRUD - Create, Read, Update, Delete
 * AUTOR: Junior Developer
 * VERSÃO: 1.0
 */

// Incluir dependências
require_once 'config/database.php';
require_once 'models/Sensor.php';

// Inicializar modelo
$sensorModel = new Sensor();

// Variáveis para mensagens
$mensagem = '';
$tipoMensagem = '';

// =============================================
// PROCESSAMENTO DAS AÇÕES (CREATE, UPDATE, DELETE)
// =============================================

// CREATE - Cadastrar novo sensor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['criar_sensor'])) {
    $dados = [
        'nome_sensor' => $_POST['nome_sensor'] ?? '',
        'tipo_sensor' => $_POST['tipo_sensor'] ?? '',
        'localizacao' => $_POST['localizacao'] ?? '',
        'status' => $_POST['status'] ?? 'ativo',
        'data_instalacao' => $_POST['data_instalacao'] ?? null,
        'ultima_calibracao' => $_POST['ultima_calibracao'] ?? null,
        'valor_limite' => $_POST['valor_limite'] ?? null,
        'unidade_medida' => $_POST['unidade_medida'] ?? ''
    ];
    
    if ($sensorModel->criar($dados)) {
        $mensagem = 'Sensor cadastrado com sucesso!';
        $tipoMensagem = 'success';
    } else {
        $mensagem = 'Erro ao cadastrar sensor!';
        $tipoMensagem = 'danger';
    }
}

// UPDATE - Atualizar sensor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_sensor'])) {
    $id = $_POST['id_sensor'] ?? '';
    $dados = [
        'nome_sensor' => $_POST['nome_sensor'] ?? '',
        'tipo_sensor' => $_POST['tipo_sensor'] ?? '',
        'localizacao' => $_POST['localizacao'] ?? '',
        'status' => $_POST['status'] ?? 'ativo',
        'data_instalacao' => $_POST['data_instalacao'] ?? null,
        'ultima_calibracao' => $_POST['ultima_calibracao'] ?? null,
        'valor_limite' => $_POST['valor_limite'] ?? null,
        'unidade_medida' => $_POST['unidade_medida'] ?? ''
    ];
    
    if (!empty($id) && $sensorModel->atualizar($id, $dados)) {
        $mensagem = 'Sensor atualizado com sucesso!';
        $tipoMensagem = 'success';
    } else {
        $mensagem = 'Erro ao atualizar sensor!';
        $tipoMensagem = 'danger';
    }
}

// DELETE - Excluir sensor
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    
    if ($sensorModel->excluir($id)) {
        $mensagem = 'Sensor excluído com sucesso!';
        $tipoMensagem = 'success';
    } else {
        $mensagem = 'Erro ao excluir sensor!';
        $tipoMensagem = 'danger';
    }
}

// READ - Buscar dados
$sensores = $sensorModel->listarTodos();
$sensorEdicao = null;

// Preparar dados para edição
if (isset($_GET['editar'])) {
    $sensorEdicao = $sensorModel->buscarPorId($_GET['editar']);
}

// Incluir cabeçalho
include 'includes/header.php';
?>

<!-- Conteúdo Principal -->
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-4">
            <i class="fas fa-satellite-dish me-2"></i>
            Gerenciamento de Sensores
        </h1>
        
        <!-- Alertas -->
        <?php if ($mensagem): ?>
        <div class="alert alert-<?php echo $tipoMensagem; ?> alert-dismissible fade show" role="alert">
            <?php echo $mensagem; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- Formulário -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-<?php echo $sensorEdicao ? 'edit' : 'plus'; ?> me-1"></i>
                    <?php echo $sensorEdicao ? 'Editar Sensor' : 'Cadastrar Sensor'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if ($sensorEdicao): ?>
                    <input type="hidden" name="id_sensor" value="<?php echo $sensorEdicao['id_sensor']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nome_sensor" class="form-label">Nome do Sensor *</label>
                        <input type="text" class="form-control" id="nome_sensor" name="nome_sensor" 
                               value="<?php echo $sensorEdicao['nome_sensor'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_sensor" class="form-label">Tipo de Sensor *</label>
                        <select class="form-select" id="tipo_sensor" name="tipo_sensor" required>
                            <option value="">Selecione o tipo</option>
                            <option value="Temperatura" <?php echo ($sensorEdicao['tipo_sensor'] ?? '') == 'Temperatura' ? 'selected' : ''; ?>>Temperatura</option>
                            <option value="Vibração" <?php echo ($sensorEdicao['tipo_sensor'] ?? '') == 'Vibração' ? 'selected' : ''; ?>>Vibração</option>
                            <option value="Pressão" <?php echo ($sensorEdicao['tipo_sensor'] ?? '') == 'Pressão' ? 'selected' : ''; ?>>Pressão</option>
                            <option value="Proximidade" <?php echo ($sensorEdicao['tipo_sensor'] ?? '') == 'Proximidade' ? 'selected' : ''; ?>>Proximidade</option>
                            <option value="Umidade" <?php echo ($sensorEdicao['tipo_sensor'] ?? '') == 'Umidade' ? 'selected' : ''; ?>>Umidade</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="localizacao" class="form-label">Localização *</label>
                        <input type="text" class="form-control" id="localizacao" name="localizacao" 
                               value="<?php echo $sensorEdicao['localizacao'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="ativo" <?php echo ($sensorEdicao['status'] ?? 'ativo') == 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                            <option value="inativo" <?php echo ($sensorEdicao['status'] ?? '') == 'inativo' ? 'selected' : ''; ?>>Inativo</option>
                            <option value="manutencao" <?php echo ($sensorEdicao['status'] ?? '') == 'manutencao' ? 'selected' : ''; ?>>Manutenção</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="data_instalacao" class="form-label">Data de Instalação</label>
                                <input type="date" class="form-control" id="data_instalacao" name="data_instalacao" 
                                       value="<?php echo $sensorEdicao['data_instalacao'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ultima_calibracao" class="form-label">Última Calibração</label>
                                <input type="date" class="form-control" id="ultima_calibracao" name="ultima_calibracao" 
                                       value="<?php echo $sensorEdicao['ultima_calibracao'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="valor_limite" class="form-label">Valor Limite</label>
                                <input type="number" step="0.01" class="form-control" id="valor_limite" name="valor_limite" 
                                       value="<?php echo $sensorEdicao['valor_limite'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unidade_medida" class="form-label">Unidade de Medida</label>
                                <input type="text" class="form-control" id="unidade_medida" name="unidade_medida" 
                                       value="<?php echo $sensorEdicao['unidade_medida'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <?php if ($sensorEdicao): ?>
                            <button type="submit" name="atualizar_sensor" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i> Atualizar Sensor
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                        <?php else: ?>
                            <button type="submit" name="criar_sensor" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Cadastrar Sensor
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Lista de Sensores -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-1"></i>
                    Sensores Cadastrados (<?php echo count($sensores); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($sensores)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        Nenhum sensor cadastrado.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Tipo</th>
                                    <th>Localização</th>
                                    <th>Status</th>
                                    <th>Instalação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sensores as $sensor): ?>
                                <tr>
                                    <td><?php echo $sensor['id_sensor']; ?></td>
                                    <td><?php echo htmlspecialchars($sensor['nome_sensor']); ?></td>
                                    <td>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($sensor['tipo_sensor']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($sensor['localizacao']); ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'ativo' => 'success',
                                            'inativo' => 'secondary', 
                                            'manutencao' => 'warning'
                                        ];
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass[$sensor['status']]; ?>">
                                            <?php echo ucfirst($sensor['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $sensor['data_instalacao'] ? date('d/m/Y', strtotime($sensor['data_instalacao'])) : 'N/A'; ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?editar=<?php echo $sensor['id_sensor']; ?>" 
                                               class="btn btn-outline-primary" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="index.php?excluir=<?php echo $sensor['id_sensor']; ?>" 
                                               class="btn btn-outline-danger" 
                                               onclick="return confirm('Tem certeza que deseja excluir este sensor?')"
                                               title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// Incluir rodapé
include 'includes/footer.php';
?>