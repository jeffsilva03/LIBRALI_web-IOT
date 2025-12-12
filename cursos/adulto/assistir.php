<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../auth/adulto/login.php");
    exit();
}

require_once '../../config/database.php';


function getArrayValue($array, $key, $default = '') {
    return isset($array[$key]) ? $array[$key] : $default;
}

function isArray($value) {
    return is_array($value);
}


$database = new Database();
$db = $database->getConnection();



$modulo_id_direto = isset($_GET['modulo']) ? (int)$_GET['modulo'] : 0;
$curso_id_param = isset($_GET['curso']) ? (int)$_GET['curso'] : 0;


if ($modulo_id_direto > 0 && $curso_id_param == 0) {
    $stmt = $db->prepare("
        SELECT m.*, c.id as curso_id 
        FROM modulos m
        JOIN cursos c ON m.curso_id = c.id
        WHERE m.id = ? AND m.publicado = 1
    ");
    $stmt->execute([$modulo_id_direto]);
    $modulo_temp = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($modulo_temp) {
        $curso_id = $modulo_temp['curso_id'];
        $modulo_atual = $modulo_temp['numero_modulo'];
    } else {
        header("Location: index.php");
        exit();
    }
} 

else if ($curso_id_param > 0 && $modulo_id_direto > 0) {
    $curso_id = $curso_id_param;
    $modulo_atual = $modulo_id_direto;
} 

else {
    header("Location: index.php");
    exit();
}


$stmt = $db->prepare("
    SELECT i.*, c.titulo, c.total_modulos 
    FROM inscricoes i
    JOIN cursos c ON i.curso_id = c.id
    WHERE i.usuario_id = ? AND i.curso_id = ?
");
$stmt->execute([$_SESSION['usuario_id'], $curso_id]);
$inscricao = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inscricao) {
    header("Location: index.php");
    exit();
}

$stmt = $db->prepare("
    SELECT id, numero_modulo 
    FROM modulos 
    WHERE curso_id = ? AND publicado = 1 
    ORDER BY ordem ASC, numero_modulo ASC
");
$stmt->execute([$curso_id]);
$modulos_result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$modulos_disponiveis = [$curso_id => array_column($modulos_result, 'numero_modulo')];
$modulos_com_id = $modulos_result; 


if (!isset($modulos_disponiveis[$curso_id]) || !in_array($modulo_atual, $modulos_disponiveis[$curso_id])) {
    header("Location: assistir.php?curso={$curso_id}&modulo=1");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir_modulo'])) {
    $modulo_id_post = (int)$_POST['modulo_id'];
    
    
    $stmt = $db->prepare("SELECT id FROM progresso_modulos WHERE inscricao_id = ? AND modulo_id = ?");
    $stmt->execute([$inscricao['id'], $modulo_id_post]);
    
    if ($stmt->rowCount() > 0) {
        
        $stmt = $db->prepare("UPDATE progresso_modulos SET concluido = 1, data_conclusao = NOW() WHERE inscricao_id = ? AND modulo_id = ?");
        $stmt->execute([$inscricao['id'], $modulo_id_post]);
    } else {
        // Inserir
        $stmt = $db->prepare("INSERT INTO progresso_modulos (inscricao_id, modulo_id, concluido, data_conclusao) VALUES (?, ?, 1, NOW())");
        $stmt->execute([$inscricao['id'], $modulo_id_post]);
    }
    
    
    $total_modulos = count($modulos_disponiveis[$curso_id]);
    $stmt = $db->prepare("SELECT COUNT(*) as concluidos FROM progresso_modulos WHERE inscricao_id = ? AND concluido = 1");
    $stmt->execute([$inscricao['id']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $modulos_concluidos = $result['concluidos'];
    
    $progresso = ($modulos_concluidos / $total_modulos) * 100;
    $status = ($progresso >= 100) ? 'concluido' : 'em_andamento';
    
    $stmt = $db->prepare("UPDATE inscricoes SET progresso_percentual = ?, status = ? WHERE id = ?");
    $stmt->execute([$progresso, $status, $inscricao['id']]);
    
    header("Location: assistir.php?curso={$curso_id}&modulo={$modulo_atual}");
    exit();
}


$stmt = $db->prepare("
    SELECT * FROM modulos 
    WHERE curso_id = ? AND numero_modulo = ? AND publicado = 1
");
$stmt->execute([$curso_id, $modulo_atual]);
$modulo_info = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$modulo_info) {
    die("Erro: Módulo não encontrado.");
}


$stmt = $db->prepare("
    SELECT * FROM secoes_modulo 
    WHERE modulo_id = ? 
    ORDER BY ordem ASC
");
$stmt->execute([$modulo_info['id']]);
$secoes_bd = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $db->prepare("
    SELECT * FROM recursos_extras 
    WHERE modulo_id = ? 
    ORDER BY ordem ASC
");
$stmt->execute([$modulo_info['id']]);
$recursos_bd = $stmt->fetchAll(PDO::FETCH_ASSOC);


$conteudo_modulo = [
    'titulo' => $modulo_info['titulo'],
    'descricao' => $modulo_info['descricao'],
    'duracao' => $modulo_info['duracao_estimada'] ? $modulo_info['duracao_estimada'] . ' min' : '',
    'nivel' => ucfirst($modulo_info['tipo_conteudo'] ?? ''),
    'conteudo' => [
        'introducao' => [],
        'video_principal' => [],
        'secoes' => [],
        'exercicio_pratico' => [],
        'resumo' => []
    ],
    'recursos_extras' => []
];


foreach ($secoes_bd as $secao) {
    if ($secao['tipo'] == 'video' && empty($conteudo_modulo['conteudo']['video_principal'])) {
        
        $conteudo_modulo['conteudo']['video_principal'] = [
            'titulo' => $secao['titulo'],
            'url' => $secao['url_video'] ?? '',
            'duracao' => $secao['duracao_video'] ?? '',
            'descricao' => $secao['conteudo'] ?? ''
        ];
    } else {
        
        $secao_formatada = [
            'titulo' => $secao['titulo'],
            'texto' => $secao['conteudo'] ?? ''
        ];
        
        
        if (!empty($secao['url_video'])) {
            $secao_formatada['video'] = [
                'url' => $secao['url_video'],
                'duracao' => $secao['duracao_video'] ?? ''
            ];
        }
        
        
        if (!empty($secao['pontos_chave'])) {
            $pontos = json_decode($secao['pontos_chave'], true);
            if (is_array($pontos)) {
                $secao_formatada['pontos_chave'] = $pontos;
            }
        }
        
        // Adicionar dicas importantes (JSON)
        if (!empty($secao['dicas_importantes'])) {
            $dicas = json_decode($secao['dicas_importantes'], true);
            if (is_array($dicas)) {
                $secao_formatada['dicas_importantes'] = $dicas;
            }
        }
        
        $conteudo_modulo['conteudo']['secoes'][] = $secao_formatada;
    }
}

// Processar recursos extras
foreach ($recursos_bd as $recurso) {
    $conteudo_modulo['recursos_extras'][] = [
        'tipo' => $recurso['tipo'],
        'titulo' => $recurso['titulo'],
        'descricao' => $recurso['descricao'],
        'url' => $recurso['url']
    ];
}

$stmt = $db->prepare("SELECT concluido FROM progresso_modulos WHERE inscricao_id = ? AND modulo_id = ?");
$stmt->execute([$inscricao['id'], $modulo_info['id']]);
$progresso_modulo = $stmt->fetch(PDO::FETCH_ASSOC);
$modulo_concluido = $progresso_modulo ? (bool)$progresso_modulo['concluido'] : false;


$modulos = $modulos_disponiveis[$curso_id];
$indice_atual = array_search($modulo_atual, $modulos);
$proximo_modulo = isset($modulos[$indice_atual + 1]) ? $modulos[$indice_atual + 1] : null;
$modulo_anterior = ($indice_atual > 0) ? $modulos[$indice_atual - 1] : null;
$eh_ultimo = ($modulo_atual === end($modulos));


$conteudo = getArrayValue($conteudo_modulo, 'conteudo', []);
$introducao = getArrayValue($conteudo, 'introducao', []);
$video_principal = getArrayValue($conteudo, 'video_principal', []);
$secoes = getArrayValue($conteudo, 'secoes', []);

function extrair_id_youtube($url) {
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $match)) {
        return $match[1];
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($inscricao['titulo']); ?> - Módulo <?php echo $modulo_atual; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/assistir.css">
</head>
<body>
    <div class="layout-container">
        <aside class="sidebar" id="courseSidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo-link">
                    <img src="../../assets/images/logo.png" alt="Librali" class="sidebar-logo">
                </a>
                <button class="close-sidebar" id="closeSidebar" aria-label="Fechar menu">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>

            
            <div class="course-info">
                <h3 class="course-title"><?php echo htmlspecialchars($inscricao['titulo']); ?></h3>
                <div class="progress-bar-container">
                    <div class="progress-bar" style="width: <?php echo $inscricao['progresso_percentual']; ?>%"></div>
                </div>
                <span class="progress-text"><?php echo number_format($inscricao['progresso_percentual'], 0); ?>% completo</span>
            </div>

            
            <nav class="modules-nav">
                <div class="modules-title">Módulos do Curso</div>
                <ul class="modules-list">
                    <?php foreach ($modulos_com_id as $mod_info): ?>
                        <?php
                        $stmt = $db->prepare("SELECT concluido FROM progresso_modulos WHERE inscricao_id = ? AND modulo_id = ?");
                        $stmt->execute([$inscricao['id'], $mod_info['id']]);
                        $prog = $stmt->fetch(PDO::FETCH_ASSOC);
                        $concluido = $prog ? (bool)$prog['concluido'] : false;
                        $ativo = ($mod_info['numero_modulo'] == $modulo_atual);
                        ?>
                        <li class="module-item <?php echo $ativo ? 'active' : ''; ?> <?php echo $concluido ? 'completed' : ''; ?>">
                            <a href="assistir.php?curso=<?php echo $curso_id; ?>&modulo=<?php echo $mod_info['numero_modulo']; ?>" class="module-link">
                                <i class="fa-solid <?php echo $concluido ? 'fa-check-circle' : 'fa-circle'; ?>"></i>
                                <span>Módulo <?php echo $mod_info['numero_modulo']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Footer da Sidebar -->
            <div class="sidebar-footer">
                <a href="index.php" class="btn-back-sidebar">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Voltar aos Cursos</span>
                </a>
            </div>
        </aside>

        <!-- Conteúdo Principal -->
        <main class="main-content">
            <!-- Header Superior -->
            <header class="course-header">
                <div class="header-content">
                    <button class="btn-toggle-sidebar" id="toggleSidebar" aria-label="Abrir/Fechar menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    
                    <div class="header-info">
                        <h2 class="header-course-title"><?php echo htmlspecialchars($inscricao['titulo']); ?></h2>
                        <span class="header-module-badge">Módulo <?php echo $modulo_atual; ?></span>
                    </div>

                    <a href="index.php" class="back-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Sair</span>
                    </a>
                </div>
            </header>

            <!-- Conteúdo do Curso -->
            <div class="course-content">
                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i>
                    <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
                </div>
                <?php endif; ?>

                <!-- Header do Módulo -->
                <div class="module-header">
                    <div class="module-badge">Módulo <?php echo $modulo_atual; ?> de <?php echo count($modulos_disponiveis[$curso_id]); ?></div>
                    <h1 class="module-main-title"><?php echo htmlspecialchars(getArrayValue($conteudo_modulo, 'titulo')); ?></h1>
                    <p class="module-description"><?php echo htmlspecialchars(getArrayValue($conteudo_modulo, 'descricao')); ?></p>
                    
                    <?php if (getArrayValue($conteudo_modulo, 'duracao') || getArrayValue($conteudo_modulo, 'nivel')): ?>
                    <div class="module-meta">
                        <?php if (getArrayValue($conteudo_modulo, 'duracao')): ?>
                        <div class="meta-item">
                            <i class="fa-solid fa-clock"></i>
                            <span><?php echo htmlspecialchars(getArrayValue($conteudo_modulo, 'duracao')); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (getArrayValue($conteudo_modulo, 'nivel')): ?>
                        <div class="meta-item">
                            <i class="fa-solid fa-signal"></i>
                            <span><?php echo htmlspecialchars(getArrayValue($conteudo_modulo, 'nivel')); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Introdução -->
                <?php if (isArray($introducao) && getArrayValue($introducao, 'conteudo')): ?>
                <section class="content-section intro-section">
                    <div class="section-card">
                        <h2 class="section-subtitle"><?php echo htmlspecialchars(getArrayValue($introducao, 'titulo', 'Introdução')); ?></h2>
                        <div class="section-text">
                            <p><?php echo nl2br(htmlspecialchars(getArrayValue($introducao, 'conteudo'))); ?></p>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Vídeo Principal -->
                <?php if (isArray($video_principal) && !empty(getArrayValue($video_principal, 'url'))): ?>
                    <?php $video_id = extrair_id_youtube(getArrayValue($video_principal, 'url')); ?>
                    <?php if ($video_id): ?>
                <section class="content-section video-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-play-circle"></i>
                        <?php echo htmlspecialchars(getArrayValue($video_principal, 'titulo', 'Vídeo Principal')); ?>
                    </h2>
                    <div class="video-container">
                        <div class="video-wrapper">
                            <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video_id); ?>" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                        <?php if (getArrayValue($video_principal, 'descricao') || getArrayValue($video_principal, 'duracao')): ?>
                        <div class="video-info">
                            <?php if (getArrayValue($video_principal, 'titulo')): ?>
                            <h3 class="video-title"><?php echo htmlspecialchars(getArrayValue($video_principal, 'titulo')); ?></h3>
                            <?php endif; ?>
                            <?php if (getArrayValue($video_principal, 'duracao')): ?>
                            <div class="video-meta">
                                <span>
                                    <i class="fa-solid fa-clock"></i>
                                    <?php echo htmlspecialchars(getArrayValue($video_principal, 'duracao')); ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            <?php if (getArrayValue($video_principal, 'descricao')): ?>
                            <p class="video-description"><?php echo htmlspecialchars(getArrayValue($video_principal, 'descricao')); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Seções de Conteúdo -->
                <?php if (isArray($secoes)): ?>
                    <?php foreach ($secoes as $index => $secao): ?>
                        <?php if (isArray($secao)): ?>
                <section class="content-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-book-open"></i>
                        <?php echo htmlspecialchars(getArrayValue($secao, 'titulo')); ?>
                    </h2>
                    
                    <div class="section-card">
                        <?php if (getArrayValue($secao, 'texto')): ?>
                        <div class="section-text">
                            <p><?php echo nl2br(htmlspecialchars(getArrayValue($secao, 'texto'))); ?></p>
                        </div>
                        <?php endif; ?>

                        <?php 
                        // Vídeo da seção
                        $video_secao = getArrayValue($secao, 'video');
                        if (isArray($video_secao) && !empty(getArrayValue($video_secao, 'url'))):
                            $video_id_secao = extrair_id_youtube(getArrayValue($video_secao, 'url'));
                            if ($video_id_secao):
                        ?>
                        <div class="video-container" style="margin-top: 24px;">
                            <div class="video-wrapper">
                                <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video_id_secao); ?>" 
                                        frameborder="0" 
                                        allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                        <?php 
                            endif;
                        endif;
                        ?>
                    </div>

                    <?php 
                    $dicas = getArrayValue($secao, 'dicas_importantes');
                    if (isArray($dicas) && count($dicas) > 0):
                    ?>
                    <div class="tips-box">
                        <div class="tips-header">
                            <i class="fa-solid fa-lightbulb"></i>
                            <span>Dicas Importantes</span>
                        </div>
                        <ul class="tips-list">
                            <?php foreach ($dicas as $dica): ?>
                                <?php if (is_string($dica)): ?>
                            <li><?php echo htmlspecialchars($dica); ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </section>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                
                <?php 
                $exercicio = getArrayValue($conteudo, 'exercicio_pratico');
                if (isArray($exercicio)):
                ?>
                <section class="content-section exercise-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-dumbbell"></i>
                        Exercício Prático
                    </h2>
                    <div class="exercise-card">
                        <div class="exercise-header">
                            <i class="fa-solid fa-pencil"></i>
                            <h3><?php echo htmlspecialchars(getArrayValue($exercicio, 'titulo', 'Coloque em Prática')); ?></h3>
                        </div>
                        <p class="exercise-instructions"><?php echo htmlspecialchars(getArrayValue($exercicio, 'instrucoes')); ?></p>
                        
                        <?php 
                        $dicas_exercicio = getArrayValue($exercicio, 'dicas');
                        if (isArray($dicas_exercicio)):
                        ?>
                        <div class="exercise-tips">
                            <strong>💡 Dicas para praticar:</strong>
                            <ul>
                                <?php foreach ($dicas_exercicio as $dica_ex): ?>
                                    <?php if (is_string($dica_ex)): ?>
                                <li><?php echo htmlspecialchars($dica_ex); ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php 
                $resumo = getArrayValue($conteudo, 'resumo');
                if (isArray($resumo)):
                ?>
                <section class="content-section summary-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-list-check"></i>
                        Resumo
                    </h2>
                    <div class="summary-card">
                        <div class="summary-header">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <h3><?php echo htmlspecialchars(getArrayValue($resumo, 'titulo', 'O que você aprendeu')); ?></h3>
                        </div>
                        <?php 
                        $pontos = getArrayValue($resumo, 'pontos_principais');
                        if (isArray($pontos)):
                        ?>
                        <ul class="summary-list">
                            <?php foreach ($pontos as $ponto): ?>
                                <?php if (is_string($ponto)): ?>
                            <li><?php echo htmlspecialchars($ponto); ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php 
                $recursos = getArrayValue($conteudo_modulo, 'recursos_extras');
                if (isArray($recursos) && count($recursos) > 0):
                ?>
                <section class="content-section resources-section">
                    <h2 class="section-title">
                        <i class="fa-solid fa-box-archive"></i>
                        Recursos Extras
                    </h2>
                    <div class="resources-grid">
                        <?php foreach ($recursos as $recurso): ?>
                            <?php if (isArray($recurso)): ?>
                                <?php
                                $tipo = getArrayValue($recurso, 'tipo', 'link');
                                $icone = match($tipo) {
                                    'video' => 'fa-video',
                                    'pdf' => 'fa-file-pdf',
                                    'aplicativo' => 'fa-mobile-screen',
                                    'blog' => 'fa-blog',
                                    'material_interativo' => 'fa-laptop',
                                    default => 'fa-link'
                                };
                                ?>
                        <a href="<?php echo htmlspecialchars(getArrayValue($recurso, 'url', '#')); ?>" 
                           class="resource-card" target="_blank" rel="noopener noreferrer">
                            <div class="resource-icon">
                                <i class="fa-solid <?php echo $icone; ?>"></i>
                            </div>
                            <div class="resource-content">
                                <h4 class="resource-title"><?php echo htmlspecialchars(getArrayValue($recurso, 'titulo')); ?></h4>
                                <p class="resource-desc"><?php echo htmlspecialchars(getArrayValue($recurso, 'descricao')); ?></p>
                            </div>
                        </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <div class="module-navigation">
                    <?php if ($modulo_anterior): ?>
                    <a href="assistir.php?curso=<?php echo $curso_id; ?>&modulo=<?php echo $modulo_anterior; ?>" class="nav-btn prev">
                        <i class="fa-solid fa-chevron-left"></i>
                        <span>Módulo Anterior</span>
                    </a>
                    <?php else: ?>
                    <div></div>
                    <?php endif; ?>

                    <div class="nav-center">
                        <?php if (!$modulo_concluido): ?>
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="modulo_id" value="<?php echo $modulo_info['id']; ?>">
                            <button type="submit" name="concluir_modulo" class="btn-complete">
                                <i class="fa-solid fa-check"></i>
                                <span>Marcar como Concluído</span>
                            </button>
                        </form>
                        <?php else: ?>
                        <button class="btn-complete completed" disabled>
                            <i class="fa-solid fa-check-double"></i>
                            <span>Módulo Concluído</span>
                        </button>
                        <?php endif; ?>
                    </div>

                    <?php if ($proximo_modulo): ?>
                    <a href="assistir.php?curso=<?php echo $curso_id; ?>&modulo=<?php echo $proximo_modulo; ?>" class="nav-btn next">
                        <span>Próximo Módulo</span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    <?php elseif ($eh_ultimo): ?>
                    <a href="avaliacao.php?curso=<?php echo $curso_id; ?>" class="nav-btn next success">
                        <span>Concluir Curso</span>
                        <i class="fa-solid fa-trophy"></i>
                    </a>
                    <?php else: ?>
                    <div></div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="../../assets/js/assistir.js"></script>
</body>
</html>