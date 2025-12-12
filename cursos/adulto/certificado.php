<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/adulto/login.php");
    exit();
}

require_once '../../config/database.php';

class CertificadoManager {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function buscarCertificado($usuario_id, $curso_id) {
        $query = "SELECT 
                    cert.*, 
                    c.titulo as curso_titulo,
                    c.carga_horaria,
                    c.nivel as curso_nivel,
                    u.nome as usuario_nome,
                    u.email as usuario_email,
                    av.pontuacao,
                    av.total_questoes,
                    av.data_avaliacao,
                    i.data_inscricao,
                    DATE(av.data_avaliacao) as data_conclusao
                 FROM certificados cert
                 JOIN inscricoes i ON cert.inscricao_id = i.id
                 JOIN cursos c ON i.curso_id = c.id
                 JOIN usuarios u ON i.usuario_id = u.id
                 LEFT JOIN avaliacoes av ON cert.avaliacao_id = av.id
                 WHERE i.usuario_id = :usuario_id AND i.curso_id = :curso_id
                 ORDER BY cert.data_emissao DESC
                 LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':curso_id', $curso_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function verificarCertificado($codigo) {
        $query = "SELECT 
                    cert.*, 
                    c.titulo as curso_titulo,
                    c.carga_horaria,
                    c.nivel as curso_nivel,
                    u.nome as usuario_nome,
                    u.email as usuario_email,
                    av.pontuacao,
                    av.total_questoes,
                    av.data_avaliacao
                 FROM certificados cert
                 JOIN inscricoes i ON cert.inscricao_id = i.id
                 JOIN cursos c ON i.curso_id = c.id
                 JOIN usuarios u ON i.usuario_id = u.id
                 LEFT JOIN avaliacoes av ON cert.avaliacao_id = av.id
                 WHERE cert.codigo_validacao = :codigo";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function gerarHashValidacao($certificado) {
        $data = $certificado['id'] . $certificado['usuario_nome'] . $certificado['curso_titulo'] . $certificado['data_emissao'];
        return hash('sha256', $data);
    }
}

$database = new Database();
$db = $database->getConnection();
$cert_manager = new CertificadoManager($db);

$curso_id = isset($_GET['curso']) ? (int) $_GET['curso'] : 0;

if (!$curso_id) {
    header("Location: index.php");
    exit();
}

$certificado = $cert_manager->buscarCertificado($_SESSION['usuario_id'], $curso_id);

if (!$certificado) {
    header("Location: index.php");
    exit();
}

$hash_validacao = $cert_manager->gerarHashValidacao($certificado);

function formatarData($data) {
    $meses = [
        1 => 'janeiro', 2 => 'fevereiro', 3 => 'março', 4 => 'abril',
        5 => 'maio', 6 => 'junho', 7 => 'julho', 8 => 'agosto',
        9 => 'setembro', 10 => 'outubro', 11 => 'novembro', 12 => 'dezembro'
    ];
    
    $timestamp = strtotime($data);
    $dia = date('d', $timestamp);
    $mes = $meses[(int)date('m', $timestamp)];
    $ano = date('Y', $timestamp);
    
    return "$dia de $mes de $ano";
}


if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
    header("Location: ?curso={$curso_id}");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Certificado - <?php echo htmlspecialchars($certificado['curso_titulo']); ?> - Librali</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/certificado.css">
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
                    <li><a href="index.php" class="active">Meus Cursos</a></li>
                    <li><a href="../perfil/perfil.php">Perfil</a></li>
                </ul>

                <div class="nav-actions">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                    <a href="../../auth/adulto/logout.php" class="btn-signin">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair
                    </a>
                </div>
            </nav>
        </div>
    </header>
    
    <div class="main-container">
        <nav class="breadcrumb">
            <a href="index.php">
                <i class="fas fa-graduation-cap"></i>
                Meus Cursos
            </a>
            <span class="breadcrumb-separator">›</span>
            <a href="assistir.php?curso=<?php echo $curso_id; ?>">
                <?php echo htmlspecialchars($certificado['curso_titulo']); ?>
            </a>
            <span class="breadcrumb-separator">›</span>
            <span>
                <i class="fas fa-certificate"></i>
                Certificado
            </span>
        </nav>
        
        <div class="certificate-actions">
            <div class="actions-left">
                <a href="index.php" class="action-btn secondary">
                    <i class="fas fa-arrow-left"></i>
                    Voltar aos Cursos
                </a>
            </div>
            <div class="actions-right">
                <button onclick="window.print()" class="action-btn">
                    <i class="fas fa-print"></i>
                    Imprimir
                </button>

            </div>
        </div>

        <div class="certificate-wrapper">
            <div class="certificate">
                <div class="corner-ornament corner-top-left"></div>
                <div class="corner-ornament corner-top-right"></div>
                <div class="corner-ornament corner-bottom-left"></div>
                <div class="corner-ornament corner-bottom-right"></div>
                
                <div class="authenticity-seal">
                    <div class="seal-year"><?php echo date('Y', strtotime($certificado['data_conclusao'])); ?></div>
                    <div class="seal-text">Certificado<br>Oficial</div>
                </div>
                
                <div class="certificate-content">
                    <div class="certificate-header">
                        <div class="certificate-title">Certificado</div>
                        <div class="certificate-subtitle">de Conclusão de Curso</div>
                    </div>
                    
                    <div class="certificate-body">
                        <div class="certificate-text">
                            Certificamos que
                        </div>
                        
                        <div class="user-name">
                            <?php echo htmlspecialchars($certificado['usuario_nome']); ?>
                        </div>
                        
                        <div class="certificate-text">
                            concluiu com êxito o curso
                        </div>
                        
                        <div class="course-title">
                            <?php echo htmlspecialchars($certificado['curso_titulo']); ?>
                        </div>
                        
                        <div class="course-description">
                            Curso de capacitação em Língua Brasileira de Sinais (Libras), 
                            ministrado pela plataforma Librali, com foco no desenvolvimento 
                            de competências comunicativas e inclusão social.
                        </div>
                        
                        <div class="certificate-details">
                            <div class="detail-item">
                                <div class="detail-label">Nível do Curso</div>
                                <div class="detail-value">
                                    <?php 
                                    $niveis = ['basico' => 'Básico', 'intermediario' => 'Intermediário', 'avancado' => 'Avançado'];
                                    echo isset($niveis[$certificado['curso_nivel']]) ? $niveis[$certificado['curso_nivel']] : 'Básico';
                                    ?>
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Carga Horária</div>
                                <div class="detail-value">
                                   <?php echo $certificado['carga_horaria'] ?: '0'; ?> Horas
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Data de Conclusão</div>
                                <div class="detail-value">
                                    <?php echo formatarData($certificado['data_conclusao']); ?>
                                </div>
                            </div>
                            
                            <?php if ($certificado['pontuacao']): ?>
                            <div class="detail-item">
                                <div class="detail-label">Aproveitamento</div>
                                <div class="detail-value">
                                    <?php echo round(($certificado['pontuacao'] / $certificado['total_questoes']) * 100); ?>%
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="certificate-footer">
                        <div class="signature-section">
    <div class="signature-handwritten">João Silva</div>
    
    <div class="signature-line"></div>
    
    <div class="signature-name">Prof. Dr. João Silva</div>
    <div class="signature-title">Coordenador Acadêmico</div>
    
</div>
                        
                        <div class="signature-section">
                            <div class="certificate-logo">
                                <img src="../../assets/images/logo.png" alt="Librali">
                            </div>
                            <div class="signature-title">Plataforma de Ensino de Libras</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="info-section validation-container">
            <h2 class="info-section-title">
                <i class="fas fa-shield-check"></i>
                Validação do Certificado
            </h2>
            <div class="validation-text">
                Este certificado é válido e foi emitido pela plataforma Librali. 
                Para verificar sua autenticidade, utilize o código de validação abaixo 
                em nosso sistema oficial de verificação.
            </div>
            
            <div class="validation-code">
                <?php echo htmlspecialchars($certificado['codigo_validacao']); ?>
            </div>
            
            <div class="validation-actions">
                <a href="validar.php?codigo=<?php echo urlencode($certificado['codigo_validacao']); ?>" 
                   target="_blank" class="validation-link">
                    <i class="fas fa-external-link-alt"></i>
                    Verificar Online
                </a>
            </div>
        </div>
        
        <div class="info-section">
            <h2 class="info-section-title">
                <i class="fas fa-chart-line"></i>
                Desempenho Acadêmico
            </h2>
            <div class="stats-grid">
                <?php if ($certificado['pontuacao']): ?>
                <div class="stat-item">
                    <div class="stat-value"><?php echo round(($certificado['pontuacao'] / $certificado['total_questoes']) * 100); ?>%</div>
                    <div class="stat-label">Aproveitamento</div>
                </div>
                <?php endif; ?>
                
                <div class="stat-item">
                    <div class="stat-value"><?php echo $certificado['carga_horaria'] ?: '0'; ?> Horas</div>
                    <div class="stat-label">Carga Horária</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-value"><?php echo date('m/Y', strtotime($certificado['data_conclusao'])); ?></div>
                    <div class="stat-label">Período</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-value">VÁLIDO</div>
                    <div class="stat-label">Status</div>
                </div>
            </div>
        </div>
        

        <div class="info-section timeline-container">
            <h2 class="info-section-title">
                <i class="fas fa-route"></i>
                Jornada de Aprendizado
            </h2>
            <div class="timeline-content">
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="timeline-label">Inscrição</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="timeline-label">Aprendizado</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="timeline-label">Avaliação</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="timeline-label">Certificação</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function compartilharCertificado() {
            const url = window.location.href;
            const titulo = `Certificado - <?php echo htmlspecialchars($certificado['curso_titulo']); ?>`;
            const texto = `Concluí o curso "${<?php echo json_encode($certificado['curso_titulo']); ?>}" na plataforma Librali! 🎓`;
            
            if (navigator.share) {
                navigator.share({
                    title: titulo,
                    text: texto,
                    url: url
                }).catch(console.error);
            } else {
                navigator.clipboard.writeText(`${texto}\n\nValidar certificado: ${url}`).then(() => {
                    mostrarNotificacao('Link copiado para a área de transferência! 📋');
                }).catch(() => {
                    mostrarNotificacao('Erro ao copiar link', 'error');
                });
            }
        }
        
        function mostrarNotificacao(mensagem, tipo = 'success') {
            const existente = document.querySelector('.notification');
            if (existente) {
                existente.remove();
            }
            
            const notificacao = document.createElement('div');
            const icone = tipo === 'success' ? '✅' : '⚠️';
            
            notificacao.innerHTML = `
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="font-size: 1.2rem;">${icone}</div>
                    <div>
                        <div style="font-weight: 600; font-size: 14px; color: var(--text);">
                            ${tipo === 'success' ? 'Sucesso!' : 'Atenção!'}
                        </div>
                        <div style="font-size: 13px; color: var(--text-muted);">${mensagem}</div>
                    </div>
                </div>
            `;
            notificacao.className = 'notification';
            
            document.body.appendChild(notificacao);
            
            setTimeout(() => notificacao.classList.add('show'), 100);
            
            setTimeout(() => {
                notificacao.classList.remove('show');
                setTimeout(() => {
                    if (document.body.contains(notificacao)) {
                        document.body.removeChild(notificacao);
                    }
                }, 300);
            }, 4000);
        }
        
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.boxShadow = 'var(--shadow-md)';
                header.style.background = 'rgba(253, 252, 248, 0.98)';
            } else {
                header.style.boxShadow = 'none';
                header.style.background = 'rgba(253, 252, 248, 0.95)';
            }
        });
        
        
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'p':
                        e.preventDefault();
                        window.print();
                        mostrarNotificacao('Documento enviado para impressão 🖨️');
                        break;
                    case 's':
                        e.preventDefault();
                        compartilharCertificado();
                        break;
                }
            }
        });
        
        
        window.addEventListener('beforeprint', () => {
            mostrarNotificacao('Preparando certificado para impressão... 🖨️');
        });


        document.addEventListener('DOMContentLoaded', function() {
            const elementos = document.querySelectorAll('.certificate, .info-section');
            
            elementos.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
                
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * 100);
            });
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
    </script>
</body>
</html>