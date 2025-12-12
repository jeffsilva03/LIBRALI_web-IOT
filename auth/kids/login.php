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
                
                header("Location: ../../cursos/kids");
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
                    
                    header("Location: ../../cursos/kids");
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
    header("Location: ../../cursos/kids");
    exit();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Librali</title>
    
    <style>
        @font-face {
            font-family: 'Brockmann';
            src: url('../../assets/fonts/brockmann.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Brockmann', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background-image: url('../../assets/images/capaLoginKids.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        .icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-right: 8px;
            position: relative;
        }

        .icon-google::before {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            background: conic-gradient(from 0deg, #4285f4, #34a853, #fbbc05, #ea4335, #4285f4);
            border-radius: 50%;
        }

        .icon-apple::before {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            background: #000;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 21.99 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.09997 21.99C7.78997 22.03 6.79997 20.68 5.95997 19.47C4.24997 17 2.93997 12.45 4.69997 9.39C5.56997 7.87 7.13997 6.91 8.85997 6.89C10.15 6.87 11.36 7.74 12.1 7.74C12.83 7.74 14.24 6.68 15.8 6.84C16.47 6.87 18.22 7.13 19.29 8.64C19.21 8.7 17.94 9.56 17.96 11.16C17.98 13.08 19.58 13.8 19.6 13.81C19.58 13.88 19.31 14.91 18.71 19.5Z'/%3E%3C/svg%3E") no-repeat center center;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M18.71 19.5C17.88 20.74 17 21.95 15.66 21.97C14.32 21.99 13.89 21.18 12.37 21.18C10.84 21.18 10.37 21.95 9.09997 21.99C7.78997 22.03 6.79997 20.68 5.95997 19.47C4.24997 17 2.93997 12.45 4.69997 9.39C5.56997 7.87 7.13997 6.91 8.85997 6.89C10.15 6.87 11.36 7.74 12.1 7.74C12.83 7.74 14.24 6.68 15.8 6.84C16.47 6.87 18.22 7.13 19.29 8.64C19.21 8.7 17.94 9.56 17.96 11.16C17.98 13.08 19.58 13.8 19.6 13.81C19.58 13.88 19.31 14.91 18.71 19.5Z'/%3E%3C/svg%3E") no-repeat center center;
        }

        .icon-facebook::before {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            background: #1877f2;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'/%3E%3C/svg%3E") no-repeat center center;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'/%3E%3C/svg%3E") no-repeat center center;
        }

        .icon-eye::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background: #666;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'/%3E%3Ccircle cx='12' cy='12' r='3'/%3E%3C/svg%3E") no-repeat center center;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Cpath d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'/%3E%3Ccircle cx='12' cy='12' r='3'/%3E%3C/svg%3E") no-repeat center center;
        }

        .icon-eye-off::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background: #666;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Cpath d='M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'/%3E%3Cpath d='M1 1l22 22'/%3E%3Cpath d='M3 3s3.6 7 9 7a9.26 9.26 0 0 1 5.49-1.31'/%3E%3C/svg%3E") no-repeat center center;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'%3E%3Cpath d='M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'/%3E%3Cpath d='M1 1l22 22'/%3E%3Cpath d='M3 3s3.6 7 9 7a9.26 9.26 0 0 1 5.49-1.31'/%3E%3C/svg%3E") no-repeat center center;
        }

        .login-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 50px 45px;
            box-shadow: 
                0 32px 80px rgba(0, 0, 0, 0.12),
                0 8px 32px rgba(0, 0, 0, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            width: 100%;
            max-width: 480px;
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }



        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-title {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-subtitle {
            font-size: 16px;
            color: #666;
            line-height: 1.6;
            font-weight: 400;
            max-width: 320px;
            margin: 0 auto;
        }

        .form-tabs {
            display: flex;
            margin-bottom: 35px;
            background: rgba(248, 250, 252, 0.8);
            border-radius: 16px;
            padding: 6px;
            backdrop-filter: blur(10px);
        }

        .tab-button {
            flex: 1;
            background: none;
            border: none;
            padding: 14px 20px;
            font-size: 15px;
            font-weight: 600;
            color: #666;
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .tab-button.active {
            background: white;
            color: #1a1a1a;
            box-shadow: 
                0 8px 25px rgba(0, 0, 0, 0.08),
                0 3px 10px rgba(0, 0, 0, 0.04);
            transform: translateY(-1px);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-input {
            width: 100%;
            padding: 18px 24px;
            border: 2px solid rgba(226, 232, 240, 0.8);
            border-radius: 16px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .form-input:focus {
            outline: none;
            border-color: #FFB84D;
            box-shadow: 
                0 0 0 4px rgba(255, 184, 77, 0.1),
                0 8px 25px rgba(255, 184, 77, 0.15);
            transform: translateY(-2px);
            background: white;
        }

        .form-input::placeholder {
            color: #a1a1aa;
            font-weight: 400;
        }

        .password-input-group {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            width: 32px;
            height: 32px;
        }

        .password-toggle:hover {
            background: rgba(255, 184, 77, 0.1);
        }

        .password-toggle .icon {
            margin: 0;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 28px;
        }

        .forgot-password a {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover {
            color: #FFB84D;
        }

        .submit-button {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #FFB84D 0%, #FF9500 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            margin-bottom: 28px;
            position: relative;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 12px 35px rgba(255, 184, 77, 0.4),
                0 4px 15px rgba(255, 184, 77, 0.2);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .social-divider {
            text-align: center;
            margin: 28px 0;
            position: relative;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .social-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.3), transparent);
        }

        .social-divider span {
            background: rgba(255, 255, 255, 0.9);
            padding: 0 20px;
            position: relative;
        }

        .social-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
        }

        .social-button {
            flex: 1;
            padding: 14px 12px;
            border: 2px solid rgba(226, 232, 240, 0.6);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(10px);
        }

        .social-button:hover {
            border-color: #FFB84D;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 184, 77, 0.15);
        }

        .form-container {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }

        .form-container.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .signup-link {
            text-align: center;
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
        }

        .signup-link a {
            color: #FFB84D;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .signup-link a:hover {
            text-decoration: underline;
            color: #FF9500;
        }

        .error-message {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #dc2626;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(239, 68, 68, 0.2);
            animation: shake 0.5s ease-in-out;
        }

        .success-message {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            color: #16a34a;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .back-link {
            text-align: center;
            margin-top: 24px;
        }

        .back-link a {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link a:hover {
            color: #FFB84D;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            color: rgba(0, 0, 0, 0.4);
            font-size: 12px;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .footer a {
            color: rgba(0, 0, 0, 0.6);
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #FFB84D;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 40px 30px;
                margin: 20px;
                max-width: 420px;
            }
            
            .login-title {
                font-size: 28px;
            }
            
            .social-buttons {
                flex-direction: column;
            }
            
            .form-input {
                padding: 16px 20px;
            }
            
            .submit-button {
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
                margin: 15px;
            }
            
            .login-title {
                font-size: 24px;
            }
        }

        @media (max-width: 768px) {
            body {
                background-size: cover;
                background-position: center top;
                background-attachment: scroll;
                padding-top: 30px;
                overflow-x: hidden;
            }
            
            .login-container {
                width: 100%;
                border-radius: 20px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            }
            
            .login-subtitle {
                font-size: 15px;
                line-height: 1.4;
            }
            
            .form-tabs {
                margin-bottom: 25px;
                gap: 6px;
            }
            
            .tab-button {
                padding: 12px 20px;
                font-size: 15px;
                border-radius: 10px;
            }
            
            .form-group {
                margin-bottom: 18px;
            }
            
            .form-input {
                padding: 15px 18px;
                font-size: 16px;
                border-radius: 10px;
            }
            
            .submit-button {
                padding: 16px 24px;
                font-size: 16px;
                border-radius: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1 class="login-title">Bem-vindo ao Librali</h1>
            <p class="login-subtitle">Olá! Entre com seus dados para acessar<br>sua conta e começar a aprender</p>
        </div>

        <?php if ($mensagem): ?>
            <div class="<?php echo $tipo_mensagem === 'erro' ? 'error-message' : 'success-message'; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <div class="form-tabs">
            <button type="button" class="tab-button active" onclick="switchTab('login')">Entrar</button>
            <button type="button" class="tab-button" onclick="switchTab('registro')">Criar Conta</button>
        </div>

        <!-- Formulário de Login -->
        <div class="form-container active" id="login-form">
            <form method="POST">
                <input type="hidden" name="acao" value="login">
                
                <div class="form-group">
                    <input type="email" name="email" class="form-input" 
                           placeholder="Digite seu email" required>
                </div>
                
                <div class="form-group">
                    <div class="password-input-group">
                        <input type="password" name="senha" class="form-input" 
                               placeholder="Digite sua senha" required id="login-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('login-password')">
                            <span class="icon icon-eye"></span>
                        </button>
                    </div>
                </div>

               
                
                <button type="submit" class="submit-button">Entrar na minha conta</button>
            </form>

            

            <div class="signup-link">
                Ainda não tem conta? <a href="#" onclick="switchTab('registro'); return false;">Criar conta agora</a>
            </div>
        </div>

        <!-- Formulário de Registro -->
        <div class="form-container" id="registro-form">
            <form method="POST">
                <input type="hidden" name="acao" value="registro">
                
                <div class="form-group">
                    <input type="text" name="nome" class="form-input" 
                           placeholder="Qual é o seu nome?" required>
                </div>
                
                <div class="form-group">
                    <input type="email" name="email" class="form-input" 
                           placeholder="Digite seu email" required>
                </div>
                
                <div class="form-group">
                    <div class="password-input-group">
                        <input type="password" name="senha" class="form-input" 
                               placeholder="Crie uma senha (mínimo 6 caracteres)" required minlength="6" id="register-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('register-password')">
                            <span class="icon icon-eye"></span>
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <input type="date" name="data_nascimento" class="form-input" title="Quando você nasceu?">
                </div>
                
                <div class="form-group">
                    <input type="tel" name="telefone" class="form-input" 
                           placeholder="Telefone (opcional)" id="telefone">
                </div>
                
                <button type="submit" class="submit-button">Criar minha conta</button>
            </form>

           

            <div class="signup-link">
                Já tem uma conta? <a href="#" onclick="switchTab('login'); return false;">Entrar agora</a>
            </div>
        </div>

        <div class="back-link">
            <a href="../../index_kids.php">Voltar para o início</a>
        </div>
    </div>

    <div class="footer">
        Copyright @Librali 2025 
    </div>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });
            event.target.classList.add('active');
            
            document.querySelectorAll('.form-container').forEach(form => {
                form.classList.remove('active');
            });
            document.getElementById(tab + '-form').classList.add('active');
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.nextElementSibling;
            const icon = button.querySelector('.icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'icon icon-eye-off';
            } else {
                input.type = 'password';
                icon.className = 'icon icon-eye';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const mensagem = document.querySelector('.error-message, .success-message');
            if (mensagem) {
                setTimeout(() => {
                    mensagem.style.opacity = '0';
                    mensagem.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        mensagem.remove();
                    }, 300);
                }, 4000);
            }
            
            const inputs = document.querySelectorAll('.form-input');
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