<?php
require_once '../../config/database.php';

class CertificadoManager {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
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
                    av.data_avaliacao,
                    DATE(cert.data_emissao) as data_emissao_formatada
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
}

$database = new Database();
$db = $database->getConnection();
$cert_manager = new CertificadoManager($db);

$codigo = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';
$certificado_validacao = null;
$erro_validacao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo_validacao'])) {
    $codigo = trim($_POST['codigo_validacao']);
}

if ($codigo) {
    $certificado_validacao = $cert_manager->verificarCertificado($codigo);
    if (!$certificado_validacao) {
        $erro_validacao = 'Certificado não encontrado. Verifique o código e tente novamente.';
    }
}


function formatarDataPt($data) {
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
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Certificado - Librali</title>
    <meta name="description" content="Valide a autenticidade de certificados emitidos pela plataforma Librali de forma rápida e segura">
    <meta name="robots" content="index, follow">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/validar.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <nav class="nav-wrapper">
                <a href="index.php">
                    <img src="../../assets/images/logo.png" alt="Librali" class="logo-icon">
                </a>
                
                
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="validation-page">
        <div class="container">
            
            <!-- Header da Validação -->
            <header class="validation-header">
                <div class="validation-badge">
                    <i class="fas fa-shield-check"></i>
                    Sistema de Validação
                </div>
                <h1 class="validation-title">Validar Certificado</h1>
                <p class="validation-subtitle">
                    Digite o código de verificação do certificado para validar sua autenticidade e confirmar os dados oficiais emitidos pela plataforma Librali
                </p>
            </header>
            
            <!-- Formulário de Validação -->
            <form method="POST" class="validation-form" id="validation-form">
                <div class="form-group">
                    <label for="codigo_validacao" class="form-label">
                        <i class="fas fa-barcode"></i>
                        Código de Verificação
                    </label>
                    <input 
                        type="text" 
                        id="codigo_validacao" 
                        name="codigo_validacao" 
                        class="form-input"
                        placeholder="Ex: CERT-2025-000001-ABCD"
                        value="<?php echo htmlspecialchars($codigo); ?>"
                        required
                        autocomplete="off"
                        maxlength="50"
                    >
                </div>
                <button type="submit" class="form-submit" id="submit-btn">
                    <i class="fas fa-search"></i>
                    Validar Certificado
                </button>
            </form>
            
            <!-- Resultado: Certificado Válido -->
            <?php if ($codigo && $certificado_validacao): ?>
            <div class="validation-result result-valid">
                <div class="result-header">
                    <div class="result-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="result-title">Certificado Válido ✓</h2>
                    <p class="result-description">
                        Este certificado é autêntico e foi emitido oficialmente pela plataforma Librali. 
                        Todos os dados foram verificados e confirmados em nosso sistema.
                    </p>
                </div>
                
                <div class="certificate-data">
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-user"></i>
                            Nome do Aluno
                        </div>
                        <div class="data-value"><?php echo htmlspecialchars($certificado_validacao['usuario_nome']); ?></div>
                    </div>
                    
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-graduation-cap"></i>
                            Curso Concluído
                        </div>
                        <div class="data-value"><?php echo htmlspecialchars($certificado_validacao['curso_titulo']); ?></div>
                    </div>
                    
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-clock"></i>
                            Carga Horária
                        </div>
                        <div class="data-value"><?php echo $certificado_validacao['carga_horaria']; ?> h</div>
                    </div>
                    
                    <?php if ($certificado_validacao['curso_nivel']): ?>
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-layer-group"></i>
                            Nível do Curso
                        </div>
                        <div class="data-value">
                            <?php 
                            $niveis = ['basico' => 'Básico', 'intermediario' => 'Intermediário', 'avancado' => 'Avançado'];
                            echo isset($niveis[$certificado_validacao['curso_nivel']]) ? $niveis[$certificado_validacao['curso_nivel']] : 'Básico';
                            ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($certificado_validacao['pontuacao'] && $certificado_validacao['total_questoes']): ?>
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-trophy"></i>
                            Aproveitamento
                        </div>
                        <div class="data-value"><?php echo round(($certificado_validacao['pontuacao'] / $certificado_validacao['total_questoes']) * 100); ?>%</div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-calendar-check"></i>
                            Data de Emissão
                        </div>
                        <div class="data-value"><?php echo formatarDataPt($certificado_validacao['data_emissao']); ?></div>
                    </div>
                    
                    <div class="data-row">
                        <div class="data-label">
                            <i class="fas fa-fingerprint"></i>
                            Código de Validação
                        </div>
                        <div class="data-value"><?php echo htmlspecialchars($certificado_validacao['codigo_validacao']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Resultado: Certificado Inválido -->
            <?php elseif ($codigo && $erro_validacao): ?>
            <div class="validation-result result-invalid">
                <div class="result-header">
                    <div class="result-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h2 class="result-title">Certificado Não Encontrado</h2>
                    <p class="result-description">
                        O código informado não corresponde a nenhum certificado válido em nosso sistema. 
                        Verifique se o código foi digitado corretamente.
                    </p>
                </div>
            </div>
            
            <div class="info-box">
                <h2 class="info-title">
                    <i class="fas fa-lightbulb"></i>
                    Possíveis Soluções
                </h2>
                <p class="info-text">
                    Se você está tendo problemas para validar seu certificado, tente as soluções abaixo:
                </p>
                
                <div class="info-steps">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-text">
                            <strong>Verifique a digitação:</strong> Confira se o código foi digitado corretamente, incluindo todas as letras, números e hífens.
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-text">
                            <strong>Copie e cole:</strong> Se possível, copie o código diretamente do certificado PDF para evitar erros de digitação.
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-text">
                            <strong>Entre em contato:</strong> Se o problema persistir, entre em contato com nosso suporte através do email suporte@librali.com.br
                        </div>
                    </div>
                </div>
            </div>
            
            
            <?php else: ?>
            <div class="info-box">
                <h2 class="info-title">
                    <i class="fas fa-info-circle"></i>
                    Como Validar seu Certificado
                </h2>
                <p class="info-text">
                    A validação de certificados garante a autenticidade e integridade dos documentos emitidos pela plataforma Librali. 
                    Siga as instruções abaixo para validar um certificado:
                </p>
                
                <div class="info-steps">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <div class="step-text">
                            <strong>Localize o código:</strong> Encontre o código de verificação impresso no certificado. 
                            Ele geralmente está na seção de validação do documento e segue o formato alfanumérico.
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-text">
                            <strong>Digite o código:</strong> Insira o código completo no campo acima, exatamente como aparece no certificado. 
                            O sistema não diferencia maiúsculas de minúsculas.
                        </div>
                    </div>
                    
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-text">
                            <strong>Valide:</strong> Clique no botão "Validar Certificado" e aguarde. 
                            O sistema verificará automaticamente a autenticidade do documento e exibirá todas as informações oficiais.
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="back-link-container">
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Voltar para o site
                </a>
            </div>
            
        </div>
    </main>

    <script>
        const codigoInput = document.getElementById('codigo_validacao');
        
        codigoInput.addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
            e.target.value = value;
        });
        
        
        document.addEventListener('DOMContentLoaded', function() {
            if (!codigoInput.value) {
                codigoInput.focus();
            }
            
            
            document.querySelectorAll('.step-item').forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
                
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
        
            document.querySelectorAll('.data-row').forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = `opacity 0.5s ease ${index * 0.1}s, transform 0.5s ease ${index * 0.1}s`;
                
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100 + 300);
            });
        });
        
        const form = document.getElementById('validation-form');
        const submitBtn = document.getElementById('submit-btn');
        
        form.addEventListener('submit', function(e) {
            if (codigoInput.value.trim()) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                
                setTimeout(() => {
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                }, 5000);
            }
        });
        
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        codigoInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const cleaned = paste.toUpperCase().replace(/[^A-Z0-9-]/g, '');
            e.target.value = cleaned;
        });
        
        codigoInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                form.submit();
            }
        });
        
        <?php if ($codigo && $erro_validacao): ?>
        const resultElement = document.querySelector('.result-invalid');
        if (resultElement) {
            resultElement.style.animation = 'slideInUp 0.6s ease-out, shake 0.5s ease-in-out 0.6s';
        }
        <?php endif; ?>

        <?php if ($codigo && $certificado_validacao): ?>
        const resultIcon = document.querySelector('.result-valid .result-icon');
        if (resultIcon) {
            resultIcon.style.animation = 'bounceIn 0.8s ease-out';
        }
        <?php endif; ?>
        
        if (navigator.clipboard) {
            codigoInput.addEventListener('focus', function() {
                if (!this.value) {
                    console.log('Dica: Use Ctrl+V para colar o código do certificado');
                }
            });
        }
        
        codigoInput.addEventListener('input', function() {
            const value = this.value.trim();
            const submitBtn = document.getElementById('submit-btn');
            
            if (value.length >= 5) {
                submitBtn.style.background = 'linear-gradient(135deg, var(--navy), #2d3f9f)';
                submitBtn.disabled = false;
            } else {
                submitBtn.style.background = '#9ca3af';
                submitBtn.disabled = true;
            }
        });
        
        codigoInput.dispatchEvent(new Event('input'));
    </script>
</body>
</html>