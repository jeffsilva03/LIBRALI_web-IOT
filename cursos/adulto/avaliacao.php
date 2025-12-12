<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/adulto/login.php");
    exit();
}

require_once '../../config/database.php';

class Avaliacao {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function verificarInscricao($usuario_id, $curso_id) {
        $query = "SELECT i.*, c.titulo, c.total_modulos 
                 FROM inscricoes i
                 JOIN cursos c ON i.curso_id = c.id  
                 WHERE i.usuario_id = :usuario_id AND i.curso_id = :curso_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function carregarQuestoes($curso_id) {
        // Buscar configuração da avaliação
        $query_config = "SELECT * FROM configuracoes_avaliacao WHERE curso_id = :curso_id LIMIT 1";
        $stmt_config = $this->conn->prepare($query_config);
        $stmt_config->bindParam(':curso_id', $curso_id);
        $stmt_config->execute();
        $config = $stmt_config->fetch(PDO::FETCH_ASSOC);
        
        if (!$config) {
            $config = [
                'total_questoes' => 10,
                'nota_minima' => 7.00,
                'tempo_limite' => 30,
                'mostrar_gabarito' => 1,
                'aleatorizar_questoes' => 1
            ];
        }
        
        $query = "SELECT * FROM questoes_avaliacao 
                 WHERE curso_id = :curso_id AND ativa = 1";
        
        if ($config['aleatorizar_questoes']) {
            $query .= " ORDER BY RAND()";
        } else {
            $query .= " ORDER BY ordem ASC";
        }
        
        $query .= " LIMIT " . intval($config['total_questoes']);
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        $questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        
        $questoes_formatadas = [];
        foreach ($questoes as $questao) {
            $alternativas = [];
            
            
            if (!empty($questao['opcao_a'])) $alternativas[0] = $questao['opcao_a'];
            if (!empty($questao['opcao_b'])) $alternativas[1] = $questao['opcao_b'];
            if (!empty($questao['opcao_c'])) $alternativas[2] = $questao['opcao_c'];
            if (!empty($questao['opcao_d'])) $alternativas[3] = $questao['opcao_d'];
            
            $questoes_formatadas[] = [
                'id' => $questao['id'],
                'enunciado' => $questao['pergunta'],
                'alternativas' => $alternativas,
                'resposta_correta' => (int)$questao['resposta_correta'], 
                'explicacao' => $questao['explicacao'] ?? ''
            ];
        }
        
        return [
            'curso_id' => $curso_id,
            'total_questoes' => count($questoes_formatadas),
            'nota_minima' => $config['nota_minima'],
            'tempo_limite' => $config['tempo_limite'],
            'mostrar_gabarito' => $config['mostrar_gabarito'],
            'questoes' => $questoes_formatadas
        ];
    }
    
    public function salvarAvaliacao($inscricao_id, $pontuacao, $total_questoes, $respostas, $tentativa = 1, $tempo_gasto = null) {
        $nota_minima_query = "SELECT ca.nota_minima 
                             FROM configuracoes_avaliacao ca
                             JOIN inscricoes i ON ca.curso_id = i.curso_id
                             WHERE i.id = :inscricao_id LIMIT 1";
        $stmt_config = $this->conn->prepare($nota_minima_query);
        $stmt_config->bindParam(':inscricao_id', $inscricao_id);
        $stmt_config->execute();
        $config = $stmt_config->fetch(PDO::FETCH_ASSOC);
        $nota_minima = $config ? $config['nota_minima'] : 7.00;
        
        $aprovado = $pontuacao >= $nota_minima ? 1 : 0;
        
        $query = "INSERT INTO avaliacoes (inscricao_id, pontuacao, total_questoes, aprovado, respostas, tentativa, tempo_gasto) 
                 VALUES (:inscricao_id, :pontuacao, :total_questoes, :aprovado, :respostas, :tentativa, :tempo_gasto)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscricao_id', $inscricao_id);
        $stmt->bindParam(':pontuacao', $pontuacao);
        $stmt->bindParam(':total_questoes', $total_questoes);
        $stmt->bindParam(':aprovado', $aprovado);
        $respostas_json = json_encode($respostas);
        $stmt->bindParam(':respostas', $respostas_json);
        $stmt->bindParam(':tentativa', $tentativa);
        $tempo_gasto_int = $tempo_gasto ? intval($tempo_gasto) : null;
        $stmt->bindParam(':tempo_gasto', $tempo_gasto_int);
        
        if ($stmt->execute()) {
            $avaliacao_id = $this->conn->lastInsertId();
            
            
            if ($aprovado) {
                $this->marcarCursoConcluido($inscricao_id);
                $this->gerarCertificado($inscricao_id, $avaliacao_id);
            }
            
            return $avaliacao_id;
        }
        return false;
    }
    
    public function marcarCursoConcluido($inscricao_id) {
        $query = "UPDATE inscricoes 
                 SET status = 'concluido', progresso_percentual = 100, data_conclusao = NOW() 
                 WHERE id = :inscricao_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscricao_id', $inscricao_id);
        return $stmt->execute();
    }
    
    public function gerarCertificado($inscricao_id, $avaliacao_id) {
        $codigo = 'CERT-' . date('Y') . '-' . str_pad($inscricao_id, 6, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(md5(time()), 0, 4));
        
        $query = "INSERT INTO certificados (inscricao_id, avaliacao_id, codigo_validacao) 
                 VALUES (:inscricao_id, :avaliacao_id, :codigo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscricao_id', $inscricao_id);
        $stmt->bindParam(':avaliacao_id', $avaliacao_id);
        $stmt->bindParam(':codigo', $codigo);
        return $stmt->execute();
    }
    
    public function verificarAvaliacaoAnterior($inscricao_id) {
        $query = "SELECT * FROM avaliacoes WHERE inscricao_id = :inscricao_id ORDER BY tentativa DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscricao_id', $inscricao_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function contarTentativas($inscricao_id) {
        $query = "SELECT COUNT(*) as total FROM avaliacoes WHERE inscricao_id = :inscricao_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':inscricao_id', $inscricao_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}

$database = new Database();
$db = $database->getConnection();
$avaliacao = new Avaliacao($db);

if (!isset($_GET['curso']) || !is_numeric($_GET['curso'])) {
    header("Location: index.php");
    exit();
}

$curso_id = (int)$_GET['curso'];
$usuario_id = $_SESSION['usuario_id'];


$inscricao = $avaliacao->verificarInscricao($usuario_id, $curso_id);
if (!$inscricao) {
    header("Location: index.php");
    exit();
}


$avaliacao_anterior = $avaliacao->verificarAvaliacaoAnterior($inscricao['id']);
$ja_aprovado = $avaliacao_anterior && $avaliacao_anterior['aprovado'] == 1;


$resultado_avaliacao = null;
$questoes_data = null;
$pontuacao = 0;
$acertos = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_avaliacao_hidden']) && $_POST['enviar_avaliacao_hidden'] == '1') {
    $questoes_data = $avaliacao->carregarQuestoes($curso_id);
    $respostas = [];
    $acertos = 0;
    
    foreach ($questoes_data['questoes'] as $index => $questao) {
        $resposta_user = isset($_POST["questao_$index"]) ? (int)$_POST["questao_$index"] : -1;
        $respostas[$index] = $resposta_user;
        
        
        if ($resposta_user === $questao['resposta_correta']) {
            $acertos++;
        }
        
        
        $respostas[$index] = [
            'questao_id' => $questao['id'],
            'resposta_usuario' => $resposta_user,
            'resposta_correta' => $questao['resposta_correta'],
            'correta' => ($resposta_user === $questao['resposta_correta']),
            'explicacao' => $questao['explicacao']
        ];
    }
    
    $pontuacao = ($acertos / $questoes_data['total_questoes']) * 10;
    $tempo_gasto = isset($_POST['tempo_gasto']) ? floatval($_POST['tempo_gasto']) : null;
    $tentativa = $avaliacao->contarTentativas($inscricao['id']) + 1;
    
    $avaliacao_id = $avaliacao->salvarAvaliacao($inscricao['id'], $acertos, $questoes_data['total_questoes'], $respostas, $tentativa, $tempo_gasto);
    
    $resultado_avaliacao = [
        'pontuacao' => $pontuacao,
        'acertos' => $acertos,
        'total_questoes' => $questoes_data['total_questoes'],
        'aprovado' => $acertos >= $questoes_data['nota_minima'],
        'tentativa' => $tentativa,
        'tempo_gasto' => $tempo_gasto,
        'respostas' => $respostas
    ];
}

if (!$resultado_avaliacao && !$ja_aprovado) {
    $questoes_data = $avaliacao->carregarQuestoes($curso_id);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliação: <?php echo htmlspecialchars($inscricao['titulo']); ?> - Librali</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/avaliacao.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="nav-wrapper">
                <a href="../../index.php">
                    <img src="../../assets/images/logo.png" alt="Librali" class="logo-icon">
                </a>
                
                <ul class="nav-menu">
                    <li><a href="../../index.php">Início</a></li>
                    <li><a href="index.php">Meus Cursos</a></li>
                    <li><a href="../perfil/perfil.php">Perfil</a></li>
                </ul>
                
                <div class="nav-actions">
                    <a href="../perfil/perfil.php" class="btn-perfil">
                        <i class="fas fa-user"></i>
                        Perfil
                    </a>
                </div>
            </nav>
        </div>
    </header>
    
    <?php if (isset($questoes_data['tempo_limite']) && $questoes_data['tempo_limite'] && !$resultado_avaliacao && !$ja_aprovado): ?>
    <div class="timer-container">
        <div class="timer-label">⏰ Tempo Restante</div>
        <div class="timer" id="timer">
            <?php 
            $minutos = $questoes_data['tempo_limite'];
            echo str_pad($minutos, 2, '0') . ':00';
            ?>
        </div>
    </div>
    <?php endif; ?>

    
    <main class="evaluation-wrapper">
        <div class="container">
            
            <div class="evaluation-header">
                <div class="eval-badge">
                    <i class="fas fa-graduation-cap"></i>
                    Avaliação Final
                </div>
                <h1><span class="highlight-navy">Avaliação</span>: <?php echo htmlspecialchars($inscricao['titulo']); ?></h1>
                <p>Demonstre seu conhecimento e conquiste sua certificação em Libras</p>
            </div>

            <?php if ($ja_aprovado): ?>
                <div class="results-container">
                    <div class="results-icon success">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h2 class="results-title success">🎉 Parabéns!</h2>
                    <div class="results-score success"><?php echo $avaliacao_anterior['pontuacao']; ?>/<?php echo $avaliacao_anterior['total_questoes']; ?></div>
                    <p class="results-message">
                        Você já foi aprovado nesta avaliação! Sua certificação foi emitida com sucesso.
                    </p>
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Voltar aos Cursos
                    </a>
                    <a href="certificado.php?curso=<?php echo $curso_id; ?>" class="btn-retry">
                        <i class="fas fa-certificate"></i>
                        Ver Certificado
                    </a>
                </div>
                
            <?php elseif ($resultado_avaliacao): ?>
                <div class="results-container">
                    <?php if ($resultado_avaliacao['aprovado']): ?>
                        <div class="results-icon success">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h2 class="results-title success">🎉 Parabéns! Você foi aprovado!</h2>
                        <div class="results-score success"><?php echo $resultado_avaliacao['acertos']; ?>/<?php echo $resultado_avaliacao['total_questoes']; ?></div>
                        <p class="results-message">
                            Excelente trabalho! Você demonstrou domínio do conteúdo e conquistou sua certificação.
                        </p>
                    <?php else: ?>
                        <div class="results-icon error">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h2 class="results-title error">😔 Não foi desta vez</h2>
                        <div class="results-score error"><?php echo $resultado_avaliacao['acertos']; ?>/<?php echo $resultado_avaliacao['total_questoes']; ?></div>
                        <p class="results-message">
                            Continue estudando! Você pode tentar novamente quando se sentir preparado.
                        </p>
                    <?php endif; ?>
                    
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Voltar aos Cursos
                    </a>
                    
                    <?php if (!$resultado_avaliacao['aprovado']): ?>
                    <a href="avaliacao.php?curso=<?php echo $curso_id; ?>" class="btn-retry">
                        <i class="fas fa-redo"></i>
                        Tentar Novamente
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Gabarito -->
                <?php if ($questoes_data['mostrar_gabarito']): ?>
                <section class="gabarito-section">
                    <h2 class="gabarito-title">📋 Gabarito Comentado</h2>
                    
                    <?php foreach ($questoes_data['questoes'] as $index => $questao): ?>
                    <?php 
                        $resposta_user = isset($resultado_avaliacao['respostas'][$index]) ? 
                                        $resultado_avaliacao['respostas'][$index]['resposta_usuario'] : -1;
                        $correta = ($resposta_user === $questao['resposta_correta']);
                    ?>
                    <div class="questao <?php echo $correta ? 'correta' : 'incorreta'; ?>">
                        <h3>Questão <?php echo $index + 1; ?>: <?php echo htmlspecialchars($questao['enunciado']); ?></h3>
                        
                        <?php foreach ($questao['alternativas'] as $alt_index => $alternativa): ?>
                        <div class="alternativa <?php 
                            if ($alt_index === $questao['resposta_correta']) echo 'correta ';
                            if ($alt_index === $resposta_user && $alt_index !== $questao['resposta_correta']) echo 'incorreta ';
                            if ($alt_index === $resposta_user) echo 'usuario-selecionada';
                        ?>">
                            <input type="radio" disabled <?php echo $alt_index === $resposta_user ? 'checked' : ''; ?>>
                            <label><?php echo chr(65 + $alt_index) . ') ' . htmlspecialchars($alternativa); ?></label>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="resposta-status <?php echo $correta ? 'correta' : 'incorreta'; ?>">
                            <i class="fas fa-<?php echo $correta ? 'check' : 'times'; ?>"></i>
                            <?php echo $correta ? 'Resposta Correta!' : 'Resposta Incorreta'; ?>
                            <br>
                            <small><strong>Resposta correta:</strong> <?php echo chr(65 + $questao['resposta_correta']); ?></small>
                        </div>
                        
                        <?php if (!empty($questao['explicacao'])): ?>
                        <div class="explicacao">
                            <strong>💡 Explicação:</strong> <?php echo htmlspecialchars($questao['explicacao']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </section>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="info-box">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-list-ol"></i>
                        </div>
                        <div class="info-content">
                            <strong>📋 Total de Questões</strong>
                            <span><?php echo $questoes_data['total_questoes']; ?> questões</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="info-content">
                            <strong>🎯 Nota Mínima</strong>
                            <span><?php echo $questoes_data['nota_minima']; ?> acertos</span>
                        </div>
                    </div>
                    
                    <?php if ($questoes_data['tempo_limite']): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <strong>⏰ Tempo Limite</strong>
                            <span><?php echo $questoes_data['tempo_limite']; ?> minutos</span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="info-content">
                            <strong>📖 Gabarito</strong>
                            <span><?php echo $questoes_data['mostrar_gabarito'] ? 'Disponível' : 'Não disponível'; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Barra de Progresso -->
                <div class="progress-container">
                    <div class="progress-header">
                        <span class="progress-label">🎯 Progresso da Avaliação</span>
                        <span class="progress-text" id="progressoTexto">0 / <?php echo $questoes_data['total_questoes']; ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressoBarra" style="width: 0%"></div>
                    </div>
                </div>

                <!-- Formulário -->
                <form id="formAvaliacao" method="POST" action="">
                    <input type="hidden" name="enviar_avaliacao_hidden" id="enviar_avaliacao_hidden" value="0">
                    <input type="hidden" name="tempo_gasto" id="tempoGasto" value="0">
                    
                    <?php foreach ($questoes_data['questoes'] as $index => $questao): ?>
                    <div class="questao">
                        <h3>Questão <?php echo $index + 1; ?>: <?php echo htmlspecialchars($questao['enunciado']); ?></h3>
                        
                        <?php foreach ($questao['alternativas'] as $alt_index => $alternativa): ?>
                        <div class="alternativa">
                            <input 
                                type="radio" 
                                name="questao_<?php echo $index; ?>" 
                                value="<?php echo $alt_index; ?>" 
                                id="q<?php echo $index; ?>_<?php echo $alt_index; ?>"
                                required
                            >
                            <label for="q<?php echo $index; ?>_<?php echo $alt_index; ?>">
                                <?php echo chr(65 + $alt_index) . ') ' . htmlspecialchars($alternativa); ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                    
                    <!-- Botão de Submit -->
                    <div class="submit-container">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane"></i>
                            Enviar Avaliação
                        </button>
                    </div>
                </form>
                
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal de Confirmação -->
    <div class="modal-overlay" id="modalConfirmacao">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <h3 class="modal-title">Confirmar Envio da Avaliação</h3>
            </div>

            <div class="modal-body">
                <p class="modal-message">
                    Tem certeza que deseja enviar sua avaliação? Esta ação não pode ser desfeita.
                </p>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <div class="modal-stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="modal-stat-label">Respondidas</div>
                        <div class="modal-stat-value" id="modalRespondidas">0</div>
                    </div>
                    <div class="modal-stat-item">
                        <div class="modal-stat-icon">
                            <i class="fas fa-list-ol"></i>
                        </div>
                        <div class="modal-stat-label">Total</div>
                        <div class="modal-stat-value"><?php echo isset($questoes_data['total_questoes']) ? $questoes_data['total_questoes'] : 0; ?></div>
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="button" class="modal-btn modal-btn-secondary" onclick="fecharModal()">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="button" class="modal-btn modal-btn-primary" onclick="confirmarEnvio()">
                        <i class="fas fa-paper-plane"></i>
                        Confirmar Envio
                    </button>
                </div>
            </div>

            <div class="modal-footer">
                <i class="fa-solid fa-shield-halved"></i>
                Suas respostas serão salvas automaticamente
            </div>
        </div>
    </div>

    <script>
        <?php if (isset($questoes_data['tempo_limite']) && $questoes_data['tempo_limite'] && !$resultado_avaliacao && !$ja_aprovado): ?>
        let tempoRestante = <?php echo $questoes_data['tempo_limite'] * 60; ?>; // em segundos
        const timerElement = document.getElementById('timer');
        const tempoGastoInput = document.getElementById('tempoGasto');
        const enviarHidden = document.getElementById('enviar_avaliacao_hidden');
        
        const timerInterval = setInterval(() => {
            tempoRestante--;
            const minutos = Math.floor(tempoRestante / 60);
            const segundos = tempoRestante % 60;
            timerElement.textContent = `${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;
            
            tempoGastoInput.value = <?php echo $questoes_data['tempo_limite']; ?> - (tempoRestante / 60);
            
            if (tempoRestante <= 60) {
                timerElement.classList.add('danger');
            } else if (tempoRestante <= 300) {
                timerElement.classList.add('warning');
            }
            
            if (tempoRestante <= 0) {
                clearInterval(timerInterval);
                enviandoFormulario = true;
                if (enviarHidden) enviarHidden.value = '1';

                mostrarModal('<i class="fa-solid fa-hourglass-end"></i> Tempo esgotado!', 'O tempo da avaliação acabou. Sua avaliação será enviada automaticamente.', true);
                setTimeout(() => {
                    document.getElementById('formAvaliacao').submit();
                }, 1200);
            }
            
            if (tempoRestante === 300) {
                mostrarModal('<i class="fa-solid fa-bell"></i> Atenção!', 'Restam apenas 5 minutos para completar a avaliação!', false, true);
            }
        }, 1000);
        <?php endif; ?>
        
        
        const form = document.getElementById('formAvaliacao');
        if (form) {
            const radios = form.querySelectorAll('input[type="radio"]');
            const totalQuestoes = <?php echo isset($questoes_data['total_questoes']) ? $questoes_data['total_questoes'] : 0; ?>;
            const progressoBarra = document.getElementById('progressoBarra');
            const progressoTexto = document.getElementById('progressoTexto');
            radios.forEach(radio => {
                radio.addEventListener('change', () => {
                    const parentAlternativa = radio.closest('.alternativa');
                    const questaoContainer = radio.closest('.questao');
                    
                    questaoContainer.querySelectorAll('.alternativa').forEach(alt => {
                        alt.classList.remove('selecionada');
                    });
                    
                    parentAlternativa.classList.add('selecionada');
                    
                    const questoesRespondidas = new Set();
                    form.querySelectorAll('input[type="radio"]:checked').forEach(r => {
                        questoesRespondidas.add(r.name);
                    });
                    const percentual = (questoesRespondidas.size / totalQuestoes) * 100;
                    progressoBarra.style.width = percentual + '%';
                    progressoTexto.textContent = `${questoesRespondidas.size} / ${totalQuestoes}`;
                });
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                abrirModal();
            });
        }

        function abrirModal() {
            const questoesRespondidas = new Set();
            document.querySelectorAll('input[type="radio"]:checked').forEach(r => {
                questoesRespondidas.add(r.name);
            });
            document.getElementById('modalRespondidas').textContent = questoesRespondidas.size;
            
            document.getElementById('modalConfirmacao').classList.add('active');
        }

        function fecharModal() {
            document.getElementById('modalConfirmacao').classList.remove('active');
        }

        function confirmarEnvio() {
            enviandoFormulario = true;
            const hidden = document.getElementById('enviar_avaliacao_hidden');
            if (hidden) hidden.value = '1';
            document.getElementById('formAvaliacao').submit();
        }

        function mostrarModal(titulo, mensagem, autoFechar = false, isWarning = false) {
            const modal = document.getElementById('modalConfirmacao');
            const modalContent = modal.querySelector('.modal-content');
            const header = modalContent.querySelector('.modal-header');
            const icon = header.querySelector('.modal-icon i');
            const title = header.querySelector('.modal-title');
            const body = modalContent.querySelector('.modal-body');
            const message = body.querySelector('.modal-message');
            const stats = body.querySelector('.modal-stats');
            const actions = body.querySelector('.modal-actions');
            const footer = modalContent.querySelector('.modal-footer');

            if (isWarning) {
                icon.className = 'fa-solid fa-clock';
                header.style.background = 'linear-gradient(135deg, #f89f30, #e6b000)';
            } else {
                icon.className = 'fa-solid fa-triangle-exclamation';
                header.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
            }
            
            title.innerHTML = titulo;
            message.textContent = mensagem;
            
            if (autoFechar || isWarning) {
                stats.style.display = 'none';
                actions.style.display = 'none';
                footer.style.display = 'none';
                modal.classList.add('active');
                
                setTimeout(() => {
                    modal.classList.remove('active');
                    stats.style.display = 'grid';
                    actions.style.display = 'flex';
                    footer.style.display = 'block';
                    header.style.background = 'linear-gradient(135deg, var(--navy), #2a3691)';
                    icon.className = 'fa-solid fa-circle-exclamation';
                }, isWarning ? 3000 : 2000);
            } else {
                stats.style.display = 'grid';
                actions.style.display = 'flex';
                footer.style.display = 'block';
                modal.classList.add('active');
            }
        }

        let enviandoFormulario = false;

        window.addEventListener('beforeunload', (e) => {
            <?php if (!$resultado_avaliacao && !$ja_aprovado): ?>
            if (!enviandoFormulario) {
                e.preventDefault();
                e.returnValue = '';
            }
            <?php endif; ?>
        });

        document.getElementById('modalConfirmacao').addEventListener('click', (e) => {
            if (e.target.id === 'modalConfirmacao') {
                fecharModal();
            }
        });

        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        
        const questoes = document.querySelectorAll('.questao');
        const questaoObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.animationPlayState = 'running';
                    }, index * 100);
                }
            });
        }, { threshold: 0.1 });

        questoes.forEach(questao => {
            questao.style.animationPlayState = 'paused';
            questaoObserver.observe(questao);
        });
    </script>
</body>
</html>