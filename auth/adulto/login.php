<?php
session_start();

require_once '../../config/database.php';
require_once '../../classes/Usuario.php';

$mensagem = '';
$tipo_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['acao'])) {
        $database = new Database();
        $db = $database->getConnection();
        $usuario = new Usuario($db);

        if ($_POST['acao'] === 'login') {
            $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $senha = trim($_POST['senha']);

            if ($usuario->login($email, $senha)) {
                $_SESSION['usuario_id'] = $usuario->id;
                $_SESSION['usuario_nome'] = $usuario->nome;
                $_SESSION['usuario_email'] = $usuario->email;
                
                header("Location: ../../cursos/adulto/");
                exit();
            } else {
                $mensagem = 'Email ou senha incorretos.';
                $tipo_mensagem = 'erro';
            }
        }
        
        elseif ($_POST['acao'] === 'registro') {
            $usuario->nome = trim($_POST['nome']);
            $usuario->email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $usuario->senha = trim($_POST['senha']);
            $usuario->data_nascimento = !empty($_POST['data_nascimento']) ? $_POST['data_nascimento'] : null;
            $usuario->telefone = !empty($_POST['telefone']) ? trim($_POST['telefone']) : null;
            
            // Validações
            if (empty($usuario->nome) || empty($usuario->email) || empty($usuario->senha)) {
                $mensagem = 'Por favor, preencha todos os campos obrigatórios.';
                $tipo_mensagem = 'erro';
            } elseif (!filter_var($usuario->email, FILTER_VALIDATE_EMAIL)) {
                $mensagem = 'Por favor, insira um email válido.';
                $tipo_mensagem = 'erro';
            } elseif (strlen($usuario->senha) < 6) {
                $mensagem = 'A senha deve ter pelo menos 6 caracteres.';
                $tipo_mensagem = 'erro';
            } elseif ($usuario->emailExiste()) {
                $mensagem = 'Este email já está cadastrado.';
                $tipo_mensagem = 'erro';
            } else {
                if ($usuario->criar()) {
                    $_SESSION['usuario_id'] = $usuario->id;
                    $_SESSION['usuario_nome'] = $usuario->nome;
                    $_SESSION['usuario_email'] = $usuario->email;
                    
                    header("Location: ../../cursos/adulto/");
                    exit();
                } else {
                    $mensagem = 'Erro interno. Tente novamente mais tarde.';
                    $tipo_mensagem = 'erro';
                }
            }
        }
    }
}

if (isset($_SESSION['usuario_id'])) {
    header("Location: ../../cursos/adulto/");
    exit();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Librali</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
    <main class="secao-auth">
        <div class="container-auth">
            <div class="auth-header">
                <h1 class="auth-titulo">Librali</h1>
                <p class="auth-subtitulo">Acesse sua conta ou crie uma nova</p>
            </div>
            
            <?php if ($mensagem): ?>
                <div class="mensagem-feedback mensagem-<?php echo $tipo_mensagem; ?>">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>
            
            <div class="auth-tabs">
                <button type="button" class="auth-tab ativo" onclick="trocarTab('login')">Entrar</button>
                <button type="button" class="auth-tab" onclick="trocarTab('registro')">Registrar</button>
            </div>
            
            <form class="auth-form ativo" id="form-login" method="POST">
                <input type="hidden" name="acao" value="login">
                
                <div class="campo-grupo">
                    <label class="campo-label" for="email-login">Email</label>
                    <input type="email" id="email-login" name="email" class="campo-input" 
                           placeholder="seu@email.com" required>
                </div>
                
                <div class="campo-grupo">
                    <label class="campo-label" for="senha-login">Senha</label>
                    <input type="password" id="senha-login" name="senha" class="campo-input" 
                           placeholder="Sua senha" required>
                </div>
                
                <button type="submit" class="auth-botao">Entrar</button>
                
                <div class="auth-link">
                    <a href="../">Voltar para início</a>
                </div>
            </form>
            
            <!-- Formulário de Registro -->
            <form class="auth-form" id="form-registro" method="POST">
                <input type="hidden" name="acao" value="registro">
                
                <div class="campo-grupo">
                    <label class="campo-label" for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" class="campo-input" 
                           placeholder="Seu nome completo" required>
                </div>
                
                <div class="campo-grupo">
                    <label class="campo-label" for="email-registro">Email *</label>
                    <input type="email" id="email-registro" name="email" class="campo-input" 
                           placeholder="seu@email.com" required>
                </div>
                
                <div class="campo-grupo">
                    <label class="campo-label" for="senha-registro">Senha *</label>
                    <input type="password" id="senha-registro" name="senha" class="campo-input" 
                           placeholder="Mínimo 6 caracteres" required minlength="6">
                </div>
                
                <div class="campo-grupo">
                    <label class="campo-label" for="data-nascimento">Data de Nascimento</label>
                    <input type="date" id="data-nascimento" name="data_nascimento" class="campo-input">
                </div>
                
                <div class="campo-grupo">
                    <label class="campo-label" for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" class="campo-input" 
                           placeholder="(11) 99999-9999">
                </div>
                
                <button type="submit" class="auth-botao">Criar Conta</button>
                
                <div class="auth-link">
                    <a href="../">Voltar para início</a>
                </div>
            </form>
        </div>
    </main>
    
    <script>
        function trocarTab(tipo) {
            document.querySelectorAll('.auth-tab').forEach(tab => {
                tab.classList.remove('ativo');
            });
            event.target.classList.add('ativo');
            
            document.querySelectorAll('.auth-form').forEach(form => {
                form.classList.remove('ativo');
            });
            document.getElementById('form-' + tipo).classList.add('ativo');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const mensagem = document.querySelector('.mensagem-feedback');
            if (mensagem) {
                setTimeout(() => {
                    mensagem.style.opacity = '0';
                    mensagem.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        mensagem.remove();
                    }, 300);
                }, 4000);
            }
            
            const inputs = document.querySelectorAll('.campo-input');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value && !this.checkValidity()) {
                        this.style.borderColor = '#dc2626';
                    } else if (this.value) {
                        this.style.borderColor = '#16a34a';
                    }
                });
                
                input.addEventListener('input', function() {
                    if (this.checkValidity()) {
                        this.style.borderColor = '';
                    }
                });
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
        });
    </script>
</body>
</html>