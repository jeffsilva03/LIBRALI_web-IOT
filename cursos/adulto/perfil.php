<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/adulto/login.php");
    exit();
}

require_once '../../config/database.php';
require_once '../../classes/Usuario.php';

class PerfilManager {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function obterEstatisticas($usuario_id) {
        $query1 = "SELECT COUNT(*) as total_inscricoes FROM inscricoes WHERE usuario_id = :usuario_id";
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bindParam(':usuario_id', $usuario_id);
        $stmt1->execute();
        $inscricoes = $stmt1->fetch(PDO::FETCH_ASSOC)['total_inscricoes'];
        
        
        $query2 = "SELECT COUNT(*) as total_concluidos FROM inscricoes WHERE usuario_id = :usuario_id AND status = 'concluido'";
        $stmt2 = $this->conn->prepare($query2);
        $stmt2->bindParam(':usuario_id', $usuario_id);
        $stmt2->execute();
        $concluidos = $stmt2->fetch(PDO::FETCH_ASSOC)['total_concluidos'];
        
        
        $query3 = "SELECT COUNT(*) as total_certificados 
                  FROM certificados c
                  JOIN inscricoes i ON c.inscricao_id = i.id
                  WHERE i.usuario_id = :usuario_id";
        $stmt3 = $this->conn->prepare($query3);
        $stmt3->bindParam(':usuario_id', $usuario_id);
        $stmt3->execute();
        $certificados = $stmt3->fetch(PDO::FETCH_ASSOC)['total_certificados'];
        
        
        $query4 = "SELECT SUM(c.carga_horaria) as total_horas
                  FROM inscricoes i
                  JOIN cursos c ON i.curso_id = c.id
                  WHERE i.usuario_id = :usuario_id AND i.status = 'concluido'";
        $stmt4 = $this->conn->prepare($query4);
        $stmt4->bindParam(':usuario_id', $usuario_id);
        $stmt4->execute();
        $horas = $stmt4->fetch(PDO::FETCH_ASSOC)['total_horas'] ?? 0;
        
        return [
            'inscricoes' => $inscricoes,
            'concluidos' => $concluidos,
            'certificados' => $certificados,
            'horas_estudo' => $horas
        ];
    }
    
    public function obterHistoricoCursos($usuario_id) {
       $query = "SELECT 
            i.*,
            c.titulo,
            c.descricao_curta,
            c.nivel,
            c.carga_horaria,
            av.pontuacao,
            av.total_questoes,
            cert.codigo_validacao AS codigo_certificado
         FROM inscricoes i
         JOIN cursos c ON i.curso_id = c.id
         LEFT JOIN avaliacoes av ON i.id = av.inscricao_id AND av.aprovado = 1
         LEFT JOIN certificados cert ON i.id = cert.inscricao_id
         WHERE i.usuario_id = :usuario_id
         ORDER BY i.data_inscricao DESC";

        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function atualizarPerfil($usuario_id, $dados) {
        $query = "UPDATE usuarios SET 
                 nome = :nome,
                 data_nascimento = :data_nascimento,
                 telefone = :telefone
                 WHERE id = :usuario_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':data_nascimento', $dados['data_nascimento']);
        $stmt->bindParam(':telefone', $dados['telefone']);
        $stmt->bindParam(':usuario_id', $usuario_id);
        
        return $stmt->execute();
    }
}

$database = new Database();
$db = $database->getConnection();
$usuario = new Usuario($db);
$perfil_manager = new PerfilManager($db);

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar_perfil'])) {
    $dados = [
        'nome' => trim($_POST['nome']),
        'data_nascimento' => !empty($_POST['data_nascimento']) ? $_POST['data_nascimento'] : null,
        'telefone' => !empty($_POST['telefone']) ? trim($_POST['telefone']) : null
    ];
    
    if (empty($dados['nome'])) {
        $mensagem = 'Nome é obrigatório.';
        $tipo_mensagem = 'erro';
    } else {
        if ($perfil_manager->atualizarPerfil($_SESSION['usuario_id'], $dados)) {
            $_SESSION['usuario_nome'] = $dados['nome'];
            $mensagem = 'Perfil atualizado com sucesso!';
            $tipo_mensagem = 'sucesso';
        } else {
            $mensagem = 'Erro ao atualizar perfil.';
            $tipo_mensagem = 'erro';
        }
    }
}

$usuario->buscarPorId($_SESSION['usuario_id']);
$estatisticas = $perfil_manager->obterEstatisticas($_SESSION['usuario_id']);
$historico = $perfil_manager->obterHistoricoCursos($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Librali</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <link href="../../assets/css/perfil.css" rel="stylesheet">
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
                    <li><a href="index.php" class="active">Perfil</a></li>
                </ul>
                
                <div class="nav-actions">
                    <a href="../../auth/adulto/logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="profile-page">
        <div class="container">
            <nav class="breadcrumb">
                <a href="../../index.php">
                    <i class="fas fa-home"></i>
                    Início
                </a>
                <span>›</span>
                <span>Meu Perfil</span>
            </nav>
            
            <div class="profile-header">
                <h1 class="profile-title">
                    Meu <span class="highlight-navy">Perfil</span>
                </h1>
            </div>
            
            <?php if ($mensagem): ?>
                <div class="feedback-message <?php echo $tipo_mensagem; ?>">
                    <i class="fas fa-<?php echo $tipo_mensagem === 'sucesso' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($mensagem); ?></span>
                </div>
            <?php endif; ?>
            
            <div class="profile-grid">
                
                <aside class="profile-sidebar">
                    <div class="profile-avatar">
                        <?php 
                        $iniciais = '';
                        $palavras = explode(' ', trim($usuario->nome));
                        foreach ($palavras as $palavra) {
                            if (!empty($palavra)) {
                                $iniciais .= mb_strtoupper(mb_substr($palavra, 0, 1));
                                if (strlen($iniciais) >= 2) break;
                            }
                        }
                        echo htmlspecialchars($iniciais);
                        ?>
                    </div>
                    
                    <h2 class="profile-name"><?php echo htmlspecialchars($usuario->nome); ?></h2>
                    <p class="profile-email"><?php echo htmlspecialchars($usuario->email); ?></p>
                    
                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $estatisticas['inscricoes']; ?></div>
                            <div class="stat-label"> Cursos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $estatisticas['concluidos']; ?></div>
                            <div class="stat-label"> Concluídos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $estatisticas['certificados']; ?></div>
                            <div class="stat-label"> Certificados</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $estatisticas['horas_estudo']; ?>h</div>
                            <div class="stat-label"> Estudadas</div>
                        </div>
                    </div>
                    
                </aside>
                
                <div class="profile-content">
                    
                    <div class="profile-tabs">
                        <button class="tab-button active" onclick="switchTab('profile')">
                            <i class="fas fa-user-edit"></i>
                            Editar Perfil
                        </button>
                        <button class="tab-button" onclick="switchTab('history')">
                            <i class="fas fa-history"></i>
                            Histórico de Cursos
                        </button>
                    </div>
                    
                    <div class="tab-content active" id="tab-profile">
                        <form method="POST" action="" class="profile-form">
                            
                            <div class="form-field">
                                <label for="nome" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Nome Completo
                                </label>
                                <input 
                                    type="text" 
                                    id="nome" 
                                    name="nome" 
                                    class="form-input" 
                                    value="<?php echo htmlspecialchars($usuario->nome); ?>"
                                    required
                                    placeholder="Seu nome completo"
                                >
                            </div>
                            
                            <div class="form-field">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    class="form-input" 
                                    value="<?php echo htmlspecialchars($usuario->email); ?>"
                                    disabled
                                >
                                <div class="form-hint">
                                    <i class="fas fa-info-circle"></i>
                                    O email não pode ser alterado
                                </div>
                            </div>
                            
                            <div class="form-field">
                                <label for="data_nascimento" class="form-label">
                                    <i class="fas fa-birthday-cake"></i>
                                    Data de Nascimento
                                </label>
                                <input 
                                    type="date" 
                                    id="data_nascimento" 
                                    name="data_nascimento" 
                                    class="form-input"
                                    value="<?php echo $usuario->data_nascimento ?? ''; ?>"
                                >
                            </div>
                            
                            <div class="form-field">
                                <label for="telefone" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Telefone
                                </label>
                                <input 
                                    type="tel" 
                                    id="telefone" 
                                    name="telefone" 
                                    class="form-input"
                                    value="<?php echo htmlspecialchars($usuario->telefone ?? ''); ?>"
                                    placeholder="(11) 99999-9999"
                                >
                            </div>
                            
                            <button type="submit" name="atualizar_perfil" class="form-submit">
                                <i class="fas fa-save"></i>
                                Atualizar Perfil
                            </button>
                            
                        </form>
                    </div>
                    
                    <div class="tab-content" id="tab-history">
                        <?php if (empty($historico)): ?>
                            
                            <div class="history-empty">
                                <div class="history-empty-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <h3>Nenhum curso encontrado</h3>
                                <p>Faça sua primeira inscrição para começar sua jornada de aprendizado em Libras!</p>
                                <a href="../cursos/index.php" class="action-btn primary">
                                    <i class="fas fa-graduation-cap"></i>
                                    Ver Cursos Disponíveis
                                </a>
                            </div>
                            
                        <?php else: ?>
                            
                            <div class="course-history">
                                <?php foreach ($historico as $curso): ?>
                                <div class="history-card">
                                    <div class="history-header">
                                        <h3 class="history-title"><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                                        <span class="status-badge <?php echo $curso['status'] === 'concluido' ? 'completed' : 'in-progress'; ?>">
                                            <?php echo $curso['status'] === 'concluido' ? '✓ Concluído' : '⏳ Em Andamento'; ?>
                                        </span>
                                    </div>
                                    
                                    <p class="history-description">
                                        <?php echo htmlspecialchars($curso['descricao_curta']); ?>
                                    </p>
                                    
                                    <div class="history-meta">
                                        <span class="meta-item">
                                            <i class="fas fa-signal"></i>
                                            <strong>Nível:</strong> <?php echo ucfirst($curso['nivel']); ?>
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-chart-line"></i>
                                           <strong>Progresso:</strong>
<?php
$progresso = max(0, min(100, (int) ($curso['progresso'] ?? 0)));
echo number_format($progresso, 0);
?>%

                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <strong>Carga:</strong> <?php echo $curso['carga_horaria']; ?>h
                                        </span>
                                        <span class="meta-item">
                                            <i class="fas fa-calendar-plus"></i>
                                            <strong>Inscrito em:</strong> <?php echo date('d/m/Y', strtotime($curso['data_inscricao'])); ?>
                                        </span>
                                        <?php if ($curso['status'] === 'concluido' && $curso['pontuacao']): ?>
                                        <span class="meta-item">
                                            <i class="fas fa-trophy"></i>
                                            <strong>Nota:</strong> <?php echo $curso['pontuacao']; ?>/<?php echo $curso['total_questoes']; ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="history-actions">
                                        <a href="../cursos/assistir.php?curso=<?php echo $curso['curso_id']; ?>" class="action-btn primary">
                                            <i class="fas fa-<?php echo $curso['status'] === 'concluido' ? 'redo' : 'play'; ?>"></i>
                                            <?php echo $curso['status'] === 'concluido' ? 'Revisar Curso' : 'Continuar Assistindo'; ?>
                                        </a>
                                        <?php if ($curso['codigo_certificado']): ?>
                                        <a href="certificado.php?curso=<?php echo $curso['curso_id']; ?>" class="action-btn certificate">
                                            
                                            Ver Certificado
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                        <?php endif; ?>
                    </div>
                    
                </div>
            </div>
        </div>
    </main>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            event.target.closest('.tab-button').classList.add('active');
            
            document.getElementById('tab-' + tabName).classList.add('active');
        }
        
        const mensagem = document.querySelector('.feedback-message');
        if (mensagem) {
            setTimeout(() => {
                mensagem.style.opacity = '0';
                mensagem.style.transform = 'translateY(-10px)';
                setTimeout(() => mensagem.remove(), 300);
            }, 5000);
        }
        
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        const telefoneInput = document.getElementById('telefone');
        if (telefoneInput) {
            telefoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);
                
                if (value.length > 6) {
                    value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
                } else if (value.length > 2) {
                    value = value.replace(/^(\d{2})(\d{0,5})/, '($1) $2');
                } else if (value.length > 0) {
                    value = value.replace(/^(\d*)/, '($1');
                }
                
                e.target.value = value;
            });
        }
        
        const historyCards = document.querySelectorAll('.history-card');
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.animation = 'slideUp 0.5s ease-out forwards';
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        historyCards.forEach(card => {
            card.style.opacity = '0';
            observer.observe(card);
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

        const statItems = document.querySelectorAll('.stat-item');
        statItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
            item.style.animation = 'slideUp 0.6s ease forwards';
        });

        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            const profilePage = document.querySelector('.profile-page');
            
            if (profilePage) {
                profilePage.style.setProperty('--scroll', scrollY * 0.5 + 'px');
            }
        });
    </script>
</body>
</html>