<?php
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/kids/login.php");
    exit();
}

require_once '../../config/database.php';


$database = new Database();
$db = $database->getConnection();

$mensagem = '';
$tipo_mensagem = '';


if (!isset($_GET['modulo']) || empty($_GET['modulo'])) {
    header("Location: index.php");
    exit();
}

$modulo_id = (int)$_GET['modulo'];
$usuario_id = $_SESSION['usuario_id'];


$mostrar_popup_app = ($modulo_id == 2);


$stmt = $db->prepare("
    SELECT mk.*, ck.titulo as curso_titulo, ck.faixa_etaria, ck.cor_destaque
    FROM modulos_kids mk
    JOIN cursos_kids ck ON mk.curso_kids_id = ck.id
    WHERE mk.id = ? AND mk.publicado = 1
");
$stmt->execute([$modulo_id]);
$modulo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$modulo) {
    header("Location: index.php");
    exit();
}


$stmt = $db->prepare("
    SELECT ik.id as inscricao_id, ik.status
    FROM inscricoes_kids ik
    WHERE ik.usuario_id = ? AND ik.curso_kids_id = ?
");
$stmt->execute([$usuario_id, $modulo['curso_kids_id']]);
$inscricao = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inscricao) {
    header("Location: index.php");
    exit();
}


$stmt = $db->prepare("
    SELECT * FROM progresso_modulos_kids 
    WHERE inscricao_kids_id = ? AND modulo_kids_id = ?
");
$stmt->execute([$inscricao['inscricao_id'], $modulo_id]);
$progresso = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$progresso) {
    $stmt = $db->prepare("
        INSERT INTO progresso_modulos_kids (inscricao_kids_id, modulo_kids_id, data_inicio) 
        VALUES (?, ?, NOW())
    ");
    $stmt->execute([$inscricao['inscricao_id'], $modulo_id]);
    
    
    $stmt = $db->prepare("
        SELECT * FROM progresso_modulos_kids 
        WHERE inscricao_kids_id = ? AND modulo_kids_id = ?
    ");
    $stmt->execute([$inscricao['inscricao_id'], $modulo_id]);
    $progresso = $stmt->fetch(PDO::FETCH_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir_modulo'])) {
    $estrelas = (int)$_POST['estrelas'];
    $pontuacao = (int)$_POST['pontuacao'];
    
    
    $stmt = $db->prepare("
        UPDATE progresso_modulos_kids 
        SET completado = 1, 
            pontuacao = ?, 
            estrelas_modulo = ?, 
            data_conclusao = NOW(),
            ultima_visualizacao = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$pontuacao, $estrelas, $progresso['id']]);
    
    
    $stmt = $db->prepare("
        UPDATE inscricoes_kids 
        SET estrelas_ganhas = estrelas_ganhas + ?,
            ultima_atividade = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$estrelas, $inscricao['inscricao_id']]);
    
    $mensagem = 'Parabéns! Você ganhou ' . $estrelas . ' estrelas!';
    $tipo_mensagem = 'sucesso';
    
    
    $stmt = $db->prepare("
        SELECT * FROM progresso_modulos_kids 
        WHERE inscricao_kids_id = ? AND modulo_kids_id = ?
    ");
    $stmt->execute([$inscricao['inscricao_id'], $modulo_id]);
    $progresso = $stmt->fetch(PDO::FETCH_ASSOC);
}


$stmt = $db->prepare("
    SELECT mk.*, 
           pm.completado,
           pm.estrelas_modulo
    FROM modulos_kids mk
    LEFT JOIN progresso_modulos_kids pm ON mk.id = pm.modulo_kids_id 
                                         AND pm.inscricao_kids_id = ?
    WHERE mk.curso_kids_id = ? AND mk.publicado = 1
    ORDER BY mk.ordem ASC, mk.numero_modulo ASC
");
$stmt->execute([$inscricao['inscricao_id'], $modulo['curso_kids_id']]);
$todos_modulos = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $db->prepare("
    UPDATE progresso_modulos_kids 
    SET ultima_visualizacao = NOW() 
    WHERE id = ?
");
$stmt->execute([$progresso['id']]);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($modulo['titulo']); ?> - Librali Kids</title><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        @font-face {
            font-family: 'Brockmann';
            src: url('../../assets/fonts/brockmann.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }

        :root {
            --laranja: #f8c630;
            --preto: #1a1a1a;
            --branco: #fffaf8;
            --roxo-kids: #864cff;
            --verde-kids: #4bc4a4;
            --azul-kids: #1D2199;
            --rosa-kids: #ff6b9d;
            --amarelo-kids: #ffd93d;
            --background-kids: #fff5f2;
            --cinza-claro: #9fa0a3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, header, nav, button, a, h1, h2, h3, h4, h5, h6, p, span, li, input, textarea, label {
            font-family: 'Brockmann', sans-serif;
        }

        body {
            background-color: var(--background-kids);
            color: var(--preto);
            min-height: 100vh;
            overflow-x: hidden;
        }

        header {
            position: absolute;
            top: 0;
            width: 100%;
            background-color: var(--branco);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        header img {
            width: 120px;
        }

        nav {
            display: flex;
            gap: 20px;
            position: relative;
        }

        nav a {
            text-decoration: none;
            color: var(--preto);
            padding: 6px 20px;
            border: 1px solid var(--preto);
            border-radius: 20px;
            transition: all 0.3s ease;
            font-size: 15px;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--laranja);
            z-index: -1;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
            border-radius: 20px;
        }

        nav a:hover::before {
            transform: scaleX(1);
        }

        nav a:hover {
            color: var(--preto);
            border-color: var(--laranja);
        }

        .btns {
            display: flex;
            gap: 15px;
            align-items: center;
            opacity: 0;
        }

        .btn-voltar {
            background: linear-gradient(135deg, var(--azul-kids) 0%, #3a4bc9 100%);
            color: var(--branco);
            border: none;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(29, 33, 153, 0.3);
            text-decoration: none;
        }

        .btn-voltar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(29, 33, 153, 0.5);
        }

        .hero-assistir {
            height: 100vh;
            background: url('../../assets/images/fundoHero_kids.png') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px 20px 20px;
            margin-top: 110px;
            padding-top:250px;
            position: relative;
            overflow: hidden;
        }

        .video-container {
            background: var(--branco);
            border-radius: 30px;
            padding: 40px;
            max-width: 900px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .modulo-header {
            margin-bottom: 30px;
        }

        .modulo-numero {
            background: var(--laranja);
            color: var(--preto);
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 15px;
            transform: rotate(-2deg);
        }

        .modulo-titulo {
            font-family: 'Bricolage Grotesque', sans-serif !important;
            font-weight: 700;
            font-size: 36px;
            color: var(--preto);
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .modulo-descricao {
            color: var(--cinza-claro);
            font-size: 16px;
            margin-bottom: 20px;
        }

        .video-area {
            background: linear-gradient(145deg, #f0f8ff, #e6f3ff);
            border-radius: 20px;
            height: 400px;
            margin: 30px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px dashed var(--azul-kids);
            position: relative;
            overflow: hidden;
        }

        .video-placeholder {
            text-align: center;
            color: var(--azul-kids);
            padding: 40px;
        }

        .video-placeholder h3 {
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .video-placeholder p {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.8;
        }

        .play-button {
            background: var(--laranja);
            color: var(--preto);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 auto;
            box-shadow: 0 8px 25px rgba(248, 198, 48, 0.4);
        }

        .play-button:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(248, 198, 48, 0.6);
        }

        .progresso-container {
            margin: 30px 0;
            text-align: center;
        }

        .progresso-label {
            font-size: 16px;
            font-weight: 600;
            color: var(--preto);
            margin-bottom: 15px;
        }

        .progresso-barra {
            background: #e2e8f0;
            height: 12px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
            position: relative;
        }

        .progresso-fill {
            background: linear-gradient(90deg, var(--verde-kids), var(--azul-kids));
            height: 100%;
            border-radius: 10px;
            width: 0%;
            transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .progresso-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(255,255,255,0.4) 50%, transparent 60%);
            animation: progressShine 2s infinite;
        }

        @keyframes progressShine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .acoes-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0;
            gap: 20px;
            flex-wrap: wrap;
        }

        .estrelas-container {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .estrela {
            font-size: 32px;
            color: #e2e8f0;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .estrela.filled {
            color: var(--laranja);
            animation: starFill 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes starFill {
            0% { transform: scale(1); }
            50% { transform: scale(1.3) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        .botoes-acao {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn-acao {
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-jogo {
            background: var(--roxo-kids);
            color: var(--branco);
        }

        .btn-jogo:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(134, 76, 255, 0.4);
        }

        .btn-concluir {
            background: var(--verde-kids);
            color: var(--branco);
        }

        .btn-concluir:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(75, 196, 164, 0.4);
        }

        .secao-modulos {
            background-color: var(--background-kids);
            padding: 80px 20px;
        }

        .secao-modulos h2 {
            font-family: 'Bricolage Grotesque', sans-serif !important;
            font-weight: 700;
            font-size: 45px;
            text-align: center;
            margin-bottom: 15px;
            color: var(--preto);
            line-height: 1.2;
        }

        .secao-modulos .destaque {
            background-color: var(--laranja);
            color: var(--branco);
            padding: 8px 25px;
            border-radius: 4px;
            display: inline-block;
            transform: rotate(-3deg);
            font-weight: 700;
        }

        .secao-subtitulo {
            text-align: center;
            color: var(--azul-kids);
            font-size: 16px;
            margin-bottom: 60px;
            font-weight: 500;
        }

        .modulos-grid {
            display: flex;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
            max-width: 1100px;
            margin: 0 auto;
        }

        .modulo-card {
            position: relative;
            background: var(--branco);
            border-radius: 20px;
            width: 300px;
            padding: 85px 25px 35px 25px;
            text-align: left;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .modulo-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .modulo-card.atual {
            border-color: var(--laranja);
            background: linear-gradient(135deg, #fff8e1, #ffffff);
        }

        .modulo-card.completado {
            border-color: var(--verde-kids);
            background: linear-gradient(135deg, #e8f5e8, #ffffff);
        }

        .personagem-modulo {
            position: absolute;
            top: -60px;
            left: 35px;
            z-index: 2;
        }

        .modulo-status {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--branco);
            font-weight: 700;
        }

        .modulo-status.atual {
            background: var(--laranja);
        }

        .modulo-status.completado {
            background: var(--verde-kids);
        }

        .modulo-status.bloqueado {
            background: var(--cinza-claro);
        }

        .modulo-card h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--preto);
        }

        .modulo-card p {
            color: var(--cinza-claro);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .modulo-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: var(--cinza-claro);
        }

        .modulo-estrelas {
            display: flex;
            gap: 2px;
        }

        .modulo-estrelas .estrela {
            font-size: 16px;
        }

        .modal-conquista {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--branco);
            border-radius: 30px;
            padding: 50px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalSlideUp 0.6s ease-out;
        }

        @keyframes modalSlideUp {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .conquista-icon {
            background: var(--laranja);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 35px;
            color: var(--preto);
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        .conquista-titulo {
            font-family: 'Bricolage Grotesque', sans-serif !important;
            font-size: 32px;
            font-weight: 700;
            color: var(--preto);
            margin-bottom: 15px;
        }

        .conquista-estrelas {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 25px 0;
        }

        .conquista-estrelas .estrela {
            font-size: 40px;
        }

        .btn-continuar {
            background: var(--azul-kids);
            color: var(--branco);
            border: none;
            padding: 15px 35px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-continuar:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(29, 33, 153, 0.4);
        }

        .mensagem-feedback {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 15px;
            color: var(--branco);
            font-weight: 600;
            z-index: 9999;
            transition: all 0.5s ease;
            animation: slideInRight 0.6s ease-out;
        }

        .mensagem-feedback.sucesso {
            background: var(--verde-kids);
        }

        @keyframes slideInRight {
            0% {
                opacity: 0;
                transform: translateX(100%);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .confete-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 9998;
        }

        .confete {
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            animation: confeteFall 4s linear infinite;
        }

        @keyframes confeteFall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            nav {
                gap: 10px;
            }

            nav a {
                padding: 5px 15px;
                font-size: 14px;
            }

            .video-container {
                padding: 25px;
                margin: 0 10px;
            }

            .modulo-titulo {
                font-size: 28px;
            }

            .video-area {
                height: 300px;
                margin: 20px 0;
            }

            .acoes-container {
                flex-direction: column;
                gap: 15px;
            }

            .modulos-grid {
                flex-direction: column;
                align-items: center;
                gap: 20px;
                padding: 0 10px;
            }

            .modal-content {
                padding: 30px;
                margin: 20px;
            }
        }

        @media (max-width: 480px) {
            .hero-assistir {
                padding: 100px 10px 20px;
            }

            .video-container {
                padding: 20px;
            }

            .modulo-titulo {
                font-size: 24px;
            }

            .video-area {
                height: 250px;
            }

            .botoes-acao {
                flex-direction: column;
                width: 100%;
            }

            .btn-acao {
                width: 100%;
                justify-content: center;
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }


header {
  position: absolute;
  top: 0;
  width: 100%;
  background-color: var(--branco);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 50px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  z-index: 10;
}

header img {
  width: 120px;
  height: auto;
}


nav {
  display: flex;
  gap: 50px;
  margin-left:70px;
  position: relative;
}

nav a {
  text-decoration: none;
  color: var(--preto);
  padding: 6px 20px;
  border: 1px solid var(--preto);
  border-radius: 20px;
  transition: all 0.3s ease;
  font-size: 15px;
  font-weight: 500;
  position: relative;
  overflow: hidden;
}

nav a::before {
  content: "";
  position: absolute;
  inset: 0;
  background: var(--laranja);
  z-index: -1;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.4s ease;
  border-radius: 20px;
}

nav a:hover::before {
  transform: scaleX(1);
}

nav a:hover {
  color: var(--preto);
  border-color: var(--laranja);
}

@keyframes confete {
  0% { transform: translateY(0) scale(1); opacity: 1; }
  100% { transform: translateY(-30px) scale(0); opacity: 0; }
}

.confete {
  position: absolute;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  pointer-events: none;
  animation: confete 1s ease-out forwards;
}

.nav-link {
  position: relative;
  overflow: hidden;
}

.confete-container {
  position: absolute;
  inset: 0;
  pointer-events: none;
  overflow: hidden;
  border-radius: 20px;
  z-index: 1;
}

.confete-interno {
  position: absolute;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  animation: confete-interno 0.8s ease-out forwards;
}

@keyframes confete-interno {
  0% {
    transform: translateY(0) translateX(0) scale(1);
    opacity: 1;
  }
  100% {
    transform: translateY(100px) translateX(var(--tx, 0)) scale(0);
    opacity: 0;
  }
}

.btns {
  display: flex;
  gap: 12px;
  align-items: center;
}

.btn-entrar {
  background: linear-gradient(135deg, #FFFFFF 0%, #F8F9FA 100%);
  color: #000000;
  border: 2px solid #E5E7EB;
  padding: 10px 24px;
  border-radius: 30px;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  display: inline-flex;
  align-items: center;
  gap: 10px;
  position: relative;
  overflow: hidden;
  box-shadow: 
    0 4px 15px rgba(0, 0, 0, 0.08),
    inset 0 1px 0 rgba(255, 255, 255, 0.8);
  letter-spacing: 0.3px;
  min-width: 110px;
  justify-content: center;
  z-index: 1;
}

.btn-entrar::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, #f8c630 0%, #ffb347 100%);
  z-index: -1;
  opacity: 0;
  transition: opacity 0.4s ease;
  border-radius: 30px;
}

.btn-entrar::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 0;
  height: 0;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 50%;
  transform: translate(-50%, -50%);
  transition: width 0.6s ease, height 0.6s ease;
  z-index: -1;
}

.btn-entrar:hover {
  transform: translateY(-3px);
  border-color: #f8c630;
  color: #000000;
  box-shadow: 
    0 8px 25px rgba(248, 198, 48, 0.25),
    0 4px 10px rgba(0, 0, 0, 0.1),
    inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.btn-entrar:hover::before {
  opacity: 1;
}

.btn-entrar:hover::after {
  width: 300px;
  height: 300px;
}

.btn-entrar:active {
  transform: translateY(-1px);
  box-shadow: 
    0 4px 15px rgba(248, 198, 48, 0.2),
    inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.btn-entrar i {
  font-size: 16px;
  transition: transform 0.3s ease, color 0.3s ease;
  color: #f8c630;
  position: relative;
  z-index: 2;
}

.btn-entrar:hover i {
  transform: translateX(2px) scale(1.1);
  color: #000000;
}

.btn-kids-toggle {
  background: #FFFFFF;
  color: #1a1a1a;
  border: 2px solid #1a1a1a;
  padding: 10px 22px;
  border-radius: 30px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  letter-spacing: 0.2px;
  min-width: 160px;
  justify-content: center;
  z-index: 1;
}

.btn-kids-toggle::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: #1a1a1a;
  transform: translateY(100%);
  transition: transform 0.3s ease;
  z-index: -1;
  border-radius: 30px;
}

.btn-kids-toggle:hover::before {
  transform: translateY(0);
}

.btn-kids-toggle:hover {
  background: #1a1a1a;
  color: #FFFFFF;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  border-color: #1a1a1a;
}

.btn-kids-toggle:active {
  transform: translateY(0);
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.btn-kids-toggle i {
  font-size: 16px;
  transition: all 0.3s ease;
  color: #1a1a1a;
}

.btn-kids-toggle:hover i {
  color: #FFFFFF;
  transform: rotate(-5deg);
}

.btn-kids-toggle span {
  font-weight: 700;
  transition: all 0.3s ease;
}

@media (max-width: 1024px) {
  .btns {
    gap: 10px;
  }
  
  .btn-entrar {
    padding: 9px 20px;
    min-width: 100px;
    font-size: 14px;
  }
  
  .btn-kids-toggle {
    padding: 11px 22px;
    min-width: 150px;
    font-size: 13px;
  }
}

@media (max-width: 768px) {
  header {
    padding: 15px 30px;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
  }
  
  nav {
    order: 3;
    width: 100%;
    justify-content: center;
    margin-top: 10px;
  }
  
  .btns {
    gap: 8px;
  }
  
  .btn-entrar {
    padding: 8px 16px;
    min-width: 90px;
    font-size: 13px;
  }
  
  .btn-entrar i {
    font-size: 14px;
  }
  
  .btn-kids-toggle {
    padding: 9px 18px;
    min-width: 140px;
    font-size: 12px;
  }
  
  .btn-kids-toggle i {
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  header {
    padding: 15px 20px;
  }
  
  nav {
    gap: 10px;
  }
  
  nav a {
    padding: 6px 12px;
    font-size: 14px;
  }
  
  .btns {
    flex-direction: column;
    gap: 6px;
    align-items: flex-end;
  }
  
  .btn-entrar, 
  .btn-kids-toggle {
    width: 140px;
    min-width: unset;
    justify-content: center;
    padding: 8px 12px;
  }
  
  .btn-entrar span,
  .btn-kids-toggle span {
    font-size: 12px;
  }
}

        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.4s ease-out;
        }

        .popup-container {
            background: var(--branco);
            border-radius: 25px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            position: relative;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 10px 25px rgba(0, 0, 0, 0.1);
            animation: popupSlide 0.5s ease-out;
            border: 3px solid var(--laranja);
        }

        .popup-icon {
            font-size: 4rem;
            color: var(--azul-kids);
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        .popup-title {
            font-size: 2rem;
            font-weight: 900;
            color: var(--preto);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .popup-subtitle {
            font-size: 1.1rem;
            color: var(--cinza-claro);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .popup-description {
            font-size: 1rem;
            color: var(--preto);
            margin-bottom: 30px;
            line-height: 1.5;
            padding: 0 10px;
        }

        .popup-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-download {
            background: linear-gradient(135deg, var(--azul-kids), var(--roxo-kids));
            color: var(--branco);
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-download::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-download:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(29, 33, 153, 0.3),
                0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-download:hover::before {
            left: 100%;
        }

        .btn-later {
            background: var(--branco);
            color: var(--preto);
            border: 2px solid var(--cinza-claro);
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-later:hover {
            background: var(--background-kids);
            border-color: var(--azul-kids);
            transform: translateY(-2px);
        }

        .popup-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--cinza-claro);
            cursor: pointer;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .popup-close:hover {
            background: var(--background-kids);
            color: var(--preto);
            transform: rotate(90deg);
        }

        .app-features {
            display: flex;
            justify-content: space-around;
            margin: 25px 0;
            gap: 20px;
            flex-wrap: wrap;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            flex: 1;
            min-width: 120px;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--branco);
            margin-bottom: 5px;
        }

        .feature-item:nth-child(1) .feature-icon {
            background: var(--verde-kids);
        }

        .feature-item:nth-child(2) .feature-icon {
            background: var(--rosa-kids);
        }

        .feature-item:nth-child(3) .feature-icon {
            background: var(--amarelo-kids);
            color: var(--preto);
        }

        .feature-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--preto);
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        @keyframes popupSlide {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% {
                transform: translateY(0);
            }
            40%, 43% {
                transform: translateY(-15px);
            }
            70% {
                transform: translateY(-7px);
            }
            90% {
                transform: translateY(-3px);
            }
        }

        /* Responsividade do popup */
        @media (max-width: 600px) {
            .popup-container {
                padding: 25px;
                margin: 20px;
            }

            .popup-title {
                font-size: 1.6rem;
            }

            .popup-subtitle {
                font-size: 1rem;
            }

            .app-features {
                flex-direction: column;
                gap: 15px;
            }

            .feature-item {
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
            }

            .btn-download, .btn-later {
                width: 100%;
                justify-content: center;
            }
        }

    </style>
</head>
<body>
  <header>
    <img src="../../assets/images/logo_kids.png" alt="Logo Librali Kids">
    <nav>
      <a href="../../index_kids.php" class="nav-link">
        Home
        <div class="confete-container"></div>
      </a>
      <a href="../../index_kids.php" class="nav-link">
        Sobre Nós
        <div class="confete-container"></div>
      </a>
      <a href="../../index_kids.php" class="nav-link">
        Cursos
        <div class="confete-container"></div>
      </a>
      <a href="#" class="nav-link">
        Jogos
        <div class="confete-container"></div>
      </a>
    </nav>
    <div class="btns">
      <button class="btn-entrar">
        <i class="fas fa-sign-in-alt"></i>
        Entrar
      </button>
      <button class="btn-kids-toggle active-kids">
        <i class="fa-solid fa-user"></i>
        <span>Versão Adulto</span>
      </button>
    </div>
  </header>
    <?php if (!empty($mensagem)): ?>
        <div class="mensagem-feedback <?php echo $tipo_mensagem; ?>" id="mensagem-feedback">
            <i class="fas fa-star"></i> <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <!-- Hero Section - Área Principal do Vídeo -->
    <section class="hero-assistir">
        <div class="video-container">
            <div class="modulo-header">
                <div class="modulo-numero">
                    Módulo <?php echo $modulo['numero_modulo']; ?>
                </div>
                <h1 class="modulo-titulo"><?php echo htmlspecialchars($modulo['titulo']); ?></h1>
                <p class="modulo-descricao"><?php echo htmlspecialchars($modulo['descricao']); ?></p>
            </div>

            <!-- Área do Vídeo -->
            <div class="video-area">
                <div class="video-placeholder">
                    <h3>Vídeo Interativo em Libras</h3>
                    <p>Clique no botão play para começar!</p>
                    <div class="play-button" onclick="iniciarVideo()">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>

            <!-- Barra de Progresso -->
            <div class="progresso-container">
                <div class="progresso-label">Progresso do Vídeo</div>
                <div class="progresso-barra">
                    <div class="progresso-fill" id="progressoFill"></div>
                </div>
            </div>

            <!-- Ações e Estrelas -->
            <div class="acoes-container">
                <div class="estrelas-container">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <span class="estrela <?php echo $i <= ($progresso['estrelas_modulo'] ?? 0) ? 'filled' : ''; ?>" id="star<?php echo $i; ?>">
                            <?php echo $i <= ($progresso['estrelas_modulo'] ?? 0) ? '★' : '☆'; ?>
                        </span>
                    <?php endfor; ?>
                </div>
                
                <div class="botoes-acao">
                    <button class="btn-acao btn-jogo" onclick="abrirJogo()">
                        <i class="fas fa-gamepad"></i>
                        Mini Jogos
                    </button>
                    
                    <button class="btn-acao btn-concluir" onclick="concluirModulo()">
                        <i class="fas fa-trophy"></i>
                        Concluir Módulo
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção Lista de Módulos -->
    <section class="secao-modulos">
        <h2>Continue Sua <span class="destaque">Jornada</span></h2>
        <p class="secao-subtitulo">Outros módulos do curso te esperam</p>
        
        <div class="modulos-grid">
            <?php foreach ($todos_modulos as $item): ?>
                <div class="modulo-card <?php echo $item['id'] == $modulo_id ? 'atual' : ($item['completado'] ? 'completado' : ''); ?>" 
                     onclick="navegarModulo(<?php echo $item['id']; ?>)">
                    
                    <div class="personagem-modulo">
                        <div class="modulo-status <?php echo $item['id'] == $modulo_id ? 'atual' : ($item['completado'] ? 'completado' : 'bloqueado'); ?>">
                            <?php if ($item['completado']): ?>
                                <i class="fas fa-check"></i>
                            <?php elseif ($item['id'] == $modulo_id): ?>
                                <i class="fas fa-play"></i>
                            <?php else: ?>
                                <?php echo $item['numero_modulo']; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($item['titulo']); ?></h3>
                    <p><?php echo htmlspecialchars($item['descricao']); ?></p>
                    
                    <div class="modulo-meta">
                        <span><i class="fas fa-clock"></i> <?php echo $item['duracao_estimada']; ?>min</span>
                        
                        <?php if ($item['estrelas_modulo'] > 0): ?>
                        <div class="modulo-estrelas">
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                                <span class="estrela <?php echo $i <= $item['estrelas_modulo'] ? 'filled' : ''; ?>">
                                    <?php echo $i <= $item['estrelas_modulo'] ? '★' : '☆'; ?>
                                </span>
                            <?php endfor; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Modal de Conquista -->
    <div class="modal-conquista" id="modalConquista">
        <div class="modal-content">
            <div class="conquista-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h2 class="conquista-titulo">Parabéns!</h2>
            <p>Você completou este módulo!</p>
            <div class="conquista-estrelas" id="conquistaEstrelas">
                <span class="estrela">★</span>
                <span class="estrela">★</span>
                <span class="estrela">★</span>
            </div>
            <p>Continue sua jornada de aprendizado!</p>
            <button class="btn-continuar" onclick="fecharModal()">Continuar</button>
        </div>
    </div>

    <!-- Container para confetes -->
    <div class="confete-container" id="confeteContainer"></div>

    <script>
        let videoIniciado = false;
        let videoPausado = false;
        let progresso = 0;
        let intervaloProgresso;

        function iniciarVideo() {
            if (!videoIniciado) {
                videoIniciado = true;
                videoPausado = false;
                atualizarInterfaceVideo();
                iniciarProgresso();
            } else if (videoPausado) {
                videoPausado = false;
                atualizarInterfaceVideo();
                iniciarProgresso();
            }
        }

        function atualizarInterfaceVideo() {
            const statusTexto = videoPausado ? 
                '<p style="margin-top: 10px; color: var(--laranja); font-weight: bold; animation: pulse 1s ease-in-out infinite;">Vídeo Pausado</p>' : 
                '';
            
            const icone = videoPausado ? 'fa-pause' : 'fa-video';
            const titulo = videoPausado ? 'Vídeo Pausado' : 'Assistindo vídeo...';
            
            document.querySelector('.video-placeholder').innerHTML = `
                <div style="color: var(--azul-kids); text-align: center;">
                    <i class="fas ${icone}" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <h3>${titulo}</h3>
                    <p>Conteúdo interativo em Libras para crianças</p>
                    ${statusTexto}
                    <div style="margin-top: 20px;">
                        ${videoPausado ? 
                            `<button onclick="iniciarVideo()" style="background: var(--verde-kids); color: var(--branco); border: none; padding: 12px 24px; border-radius: 25px; margin: 5px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fas fa-play"></i> Continuar
                            </button>` :
                            `<button onclick="pausarVideo()" style="background: var(--branco); color: var(--preto); border: 2px solid var(--azul-kids); padding: 12px 24px; border-radius: 25px; margin: 5px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fas fa-pause"></i> Pausar
                            </button>`
                        }
                        <button onclick="reiniciarVideo()" style="background: var(--laranja); color: var(--preto); border: none; padding: 12px 24px; border-radius: 25px; margin: 5px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-redo"></i> Reiniciar
                        </button>
                    </div>
                </div>
            `;
        }

        function iniciarProgresso() {
            if (intervaloProgresso) {
                clearInterval(intervaloProgresso);
            }
            
            intervaloProgresso = setInterval(function() {
                progresso += 2;
                document.getElementById('progressoFill').style.width = progresso + '%';
                
                if (progresso >= 100) {
                    clearInterval(intervaloProgresso);
                    videoCompleto();
                }
            }, 100);
        }

        function pausarVideo() {
            if (intervaloProgresso) {
                clearInterval(intervaloProgresso);
            }
            videoPausado = true;
            atualizarInterfaceVideo();
        }

        function reiniciarVideo() {
            if (intervaloProgresso) {
                clearInterval(intervaloProgresso);
            }
            progresso = 0;
            document.getElementById('progressoFill').style.width = '0%';
            videoIniciado = false;
            videoPausado = false;
            
            document.querySelector('.video-placeholder').innerHTML = `
                <h3>Vídeo Interativo em Libras</h3>
                <p>Clique no botão play para começar!</p>
                <div class="play-button" onclick="iniciarVideo()">
                    <i class="fas fa-play"></i>
                </div>
            `;
        }

        function videoCompleto() {
            preencherEstrelas(3);
            criarConfetes();
        }

        function abrirJogo() {
            alert('🎮 Que legal! Os mini-jogos estão sendo preparados especialmente para você! Em breve você poderá jogar e aprender ainda mais Libras de forma divertida!');
        }

        function concluirModulo() {
            const estrelas = progresso >= 100 ? 3 : progresso >= 75 ? 2 : 1;
            const pontuacao = Math.floor((progresso / 100) * 100);
            
            document.getElementById('conquistaEstrelas').innerHTML = '';
            for (let i = 1; i <= 3; i++) {
                const estrela = document.createElement('span');
                estrela.className = 'estrela';
                estrela.innerHTML = i <= estrelas ? '★' : '☆';
                estrela.style.color = i <= estrelas ? '#f8c630' : '#ddd';
                document.getElementById('conquistaEstrelas').appendChild(estrela);
            }
            
            document.getElementById('modalConquista').style.display = 'flex';
            criarConfetes();
            
            setTimeout(() => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="concluir_modulo" value="1">
                    <input type="hidden" name="estrelas" value="${estrelas}">
                    <input type="hidden" name="pontuacao" value="${pontuacao}">
                `;
                document.body.appendChild(form);
                form.submit();
            }, 3000);
        }

        function fecharModal() {
            document.getElementById('modalConquista').style.display = 'none';
        }

        function navegarModulo(moduloId) {
            window.location.href = `assistir_kids.php?modulo=${moduloId}`;
        }

        function preencherEstrelas(quantidade) {
            for (let i = 1; i <= 3; i++) {
                const estrela = document.getElementById(`star${i}`);
                if (i <= quantidade) {
                    setTimeout(() => {
                        estrela.classList.add('filled');
                        estrela.innerHTML = '★';
                    }, i * 300);
                } else {
                    estrela.classList.remove('filled');
                    estrela.innerHTML = '☆';
                }
            }
        }
function criarConfetes(elemento) {
  const rect = elemento.getBoundingClientRect();
  const cores = ['#f8c630', '#1D2199', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4'];
  
  for (let i = 0; i < 12; i++) {
    setTimeout(() => {
      const confete = document.createElement('div');
      confete.className = 'confete-interno';
      
      const x = rect.left + (Math.random() * rect.width);
      const y = rect.top + rect.height;
      
      confete.style.position = 'fixed';
      confete.style.left = x + 'px';
      confete.style.top = y + 'px';
      confete.style.background = cores[Math.floor(Math.random() * cores.length)];
      confete.style.animationDelay = Math.random() * 0.3 + 's';
      confete.style.animationDuration = (0.8 + Math.random() * 0.4) + 's';
      
      const tx = (Math.random() - 0.5) * 100;
      confete.style.setProperty('--tx', `${tx}px`);
      
      document.body.appendChild(confete);
      
      setTimeout(() => {
        if (confete.parentNode) {
          confete.remove();
        }
      }, 1500);
    }, i * 50);
  }
}

function configurarAlternanciaVersao() {
  const btnToggle = document.querySelector('.btn-kids-toggle');
  
  if (!btnToggle) return;
  
  const currentLocation = window.location.pathname;
  const currentURL = window.location.href;
  
  const isKidsVersion = currentLocation.includes('kids') || 
                        currentURL.includes('kids') || 
                        document.body.classList.contains('kids-version');
  
  if (isKidsVersion) {
    btnToggle.innerHTML = '<i class="fa-solid fa-user"></i><span>Versão Adulto</span>';
    btnToggle.onclick = () => {
      window.location.href = 'index.php'; 
    };
  } else {
    btnToggle.innerHTML = '<i class="fa-solid fa-child"></i><span>Versão Kids</span>';
    btnToggle.onclick = () => {
      window.location.href = 'kids.php'; 
    };
  }
}

function inicializarHeader() {
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(link => {
    link.addEventListener('mouseenter', function() {
      criarConfetes(this);
    });
  });

  configurarAlternanciaVersao();
  
  const btnEntrar = document.querySelector('.btn-entrar');
  if (btnEntrar) {
    btnEntrar.addEventListener('click', function(e) {
      e.preventDefault();
      window.location.href = 'login.php'; 
    });
  }
  
  console.log('Header inicializado com sucesso!');
}

document.addEventListener('DOMContentLoaded', inicializarHeader);
if (typeof window !== 'undefined') {
  window.headerFunctions = {
    criarConfetes,
    configurarAlternanciaVersao,
    inicializarHeader
  };
}

        setTimeout(function() {
            const msg = document.getElementById('mensagem-feedback');
            if (msg) {
                msg.style.opacity = '0';
                msg.style.transform = 'translateX(100%)';
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);

        document.addEventListener('DOMContentLoaded', function() {
            const elementos = document.querySelectorAll('.video-container, .modulo-card');
            elementos.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'all 0.6s ease';
                
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>

    <script>
        function fecharPopupApp() {
            const popup = document.getElementById('popupApp');
            if (popup) {
                popup.style.animation = 'fadeOut 0.3s ease-out';
                setTimeout(() => {
                    popup.style.display = 'none';
                }, 300);
            }
        }

        function abrirLojaApp() {
            // Detectar sistema operacional
            const userAgent = navigator.userAgent || navigator.vendor || window.opera;
            
            if (/android/i.test(userAgent)) {
                window.open('https://play.google.com/store/apps/details?id=com.librali.kids', '_blank');
            } else if (/iPad|iPhone|iPod/.test(userAgent)) {
                window.open('https://apps.apple.com/app/librali-kids/id123456789', '_blank');
            } else {
                alert('📱 O app Librali Kids está disponível para download na Google Play Store (Android) e App Store (iOS)!\n\n🎮 Continue aprendendo Libras com jogos exclusivos e muito mais diversão!');
            }
            
            fecharPopupApp();
        }

        <?php if ($mostrar_popup_app): ?>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const popup = document.getElementById('popupApp');
                if (popup) {
                    popup.style.display = 'flex';
                }
            }, 1000);
        });
        <?php endif; ?>

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharPopupApp();
            }
        });
    </script>

    <?php if ($mostrar_popup_app): ?>
    <div class="popup-overlay" id="popupApp">
        <div class="popup-container">
            <button class="popup-close" onclick="fecharPopupApp()">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="popup-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            
            <h2 class="popup-title">🚀 Continue no App!</h2>
            <p class="popup-subtitle">Os próximos módulos estão disponíveis apenas no nosso aplicativo!</p>
            
            <div class="app-features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <span class="feature-text">Mini-jogos exclusivos</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <span class="feature-text">Sistema de conquistas</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="feature-text">Experiência completa</span>
                </div>
            </div>
            
            <p class="popup-description">
                No app você terá acesso a todos os módulos, jogos interativos, 
                acompanhamento do progresso offline e muito mais diversão aprendendo Libras!
            </p>
            
            <div class="popup-buttons">
                <a href="#" class="btn-download" onclick="abrirLojaApp()">
                    <i class="fab fa-google-play"></i>
                    Baixar App
                </a>
                <button class="btn-later" onclick="fecharPopupApp()">
                    Talvez depois
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>