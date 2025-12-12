<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once '../config/database.php';


function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Usuário não autenticado. Faça login para acessar os desafios.',
            'redirect' => 'auth/login.php'
        ]);
        exit;
    }
    return $_SESSION['usuario_id'];
}


try {
    $database = new Database();
    $conn = $database->getConnection();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao conectar com banco de dados'
    ]);
    exit;
}

function buscarDesafioDoDia($conn, $usuario_id) {
    $hoje = date('Y-m-d');
    
    $sql = "SELECT dd.*, pd.palavra, pd.categoria, pd.dificuldade, pd.id as palavra_id
            FROM desafios_diarios dd
            INNER JOIN palavras_desafio pd ON dd.palavra_id = pd.id
            WHERE dd.usuario_id = ? AND dd.data_desafio = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id, $hoje]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        return $result;
    }
    
    return criarNovoDesafio($conn, $usuario_id, $hoje);
}

function criarNovoDesafio($conn, $usuario_id, $data) {
    $sql = "SELECT id, palavra, categoria, dificuldade 
            FROM palavras_desafio 
            WHERE ativa = 1 
            AND id NOT IN (
                SELECT palavra_id 
                FROM desafios_historico 
                WHERE usuario_id = ? 
                AND DATE(data_desafio) = ?
            )
            ORDER BY RAND() 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id, $data]);
    $palavra = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$palavra) {
        $sql = "SELECT id, palavra, categoria, dificuldade 
                FROM palavras_desafio 
                WHERE ativa = 1 
                ORDER BY RAND() 
                LIMIT 1";
        $stmt = $conn->query($sql);
        $palavra = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    $sql_insert = "INSERT INTO desafios_diarios (usuario_id, data_desafio, palavra_id) 
                   VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->execute([$usuario_id, $data, $palavra['id']]);
    
    return [
        'id' => $conn->lastInsertId(),
        'palavra' => $palavra['palavra'],
        'palavra_id' => $palavra['id'],
        'categoria' => $palavra['categoria'],
        'dificuldade' => $palavra['dificuldade'],
        'completado' => 0,
        'acertou' => null
    ];
}

function gerarAlternativas($conn, $palavra_correta, $categoria) {
    $alternativas = [$palavra_correta];
    
    $sql = "SELECT DISTINCT palavra 
            FROM palavras_desafio 
            WHERE palavra != ? 
            AND (categoria = ? OR categoria = 'geral')
            AND ativa = 1
            ORDER BY RAND() 
            LIMIT 3";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$palavra_correta, $categoria]);
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $alternativas[] = $row['palavra'];
    }
    
    if (count($alternativas) < 4) {
        $placeholders = implode(',', array_fill(0, count($alternativas), '?'));
        $sql = "SELECT DISTINCT palavra 
                FROM palavras_desafio 
                WHERE palavra NOT IN ($placeholders)
                AND ativa = 1
                ORDER BY RAND() 
                LIMIT " . (4 - count($alternativas));
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($alternativas);
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alternativas[] = $row['palavra'];
        }
    }
    
    shuffle($alternativas);
    
    return $alternativas;
}

function buscarEstatisticas($conn, $usuario_id) {
    $sql = "SELECT 
                COALESCE(ofensiva_atual, 0) as ofensiva_atual,
                COALESCE(ofensiva_maxima, 0) as ofensiva_maxima,
                COALESCE(total_acertos, 0) as total_acertos,
                COALESCE(total_erros, 0) as total_erros,
                ultima_atividade
            FROM desafios_ofensivas 
            WHERE usuario_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        return $result;
    }
    
    return [
        'ofensiva_atual' => 0,
        'ofensiva_maxima' => 0,
        'total_acertos' => 0,
        'total_erros' => 0,
        'ultima_atividade' => null
    ];
}

function validarResposta($conn, $usuario_id, $palavra_id, $resposta) {
    $sql = "SELECT palavra FROM palavras_desafio WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$palavra_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $palavra_correta = $result['palavra'];
    
    $acertou = (strtoupper(trim($resposta)) === strtoupper(trim($palavra_correta))) ? 1 : 0;
    
    $sql_hist = "INSERT INTO desafios_historico (usuario_id, palavra_id, resposta_usuario, acertou) 
                 VALUES (?, ?, ?, ?)";
    $stmt_hist = $conn->prepare($sql_hist);
    $stmt_hist->execute([$usuario_id, $palavra_id, $resposta, $acertou]);
    
    $hoje = date('Y-m-d');
    $sql_update = "UPDATE desafios_diarios 
                   SET completado = 1, acertou = ?, tentativas = tentativas + 1, data_completado = NOW()
                   WHERE usuario_id = ? AND data_desafio = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->execute([$acertou, $usuario_id, $hoje]);
    
    return [
        'acertou' => (bool)$acertou,
        'palavra_correta' => $palavra_correta
    ];
}


$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        case 'obter_desafio':
            if ($method !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $usuario_id = verificarLogin();
            $desafio = buscarDesafioDoDia($conn, $usuario_id);
            $alternativas = gerarAlternativas($conn, $desafio['palavra'], $desafio['categoria']);
            $stats = buscarEstatisticas($conn, $usuario_id);
            
            echo json_encode([
                'success' => true,
                'desafio' => [
                    'palavra' => $desafio['palavra'],
                    'palavra_id' => $desafio['palavra_id'],
                    'alternativas' => $alternativas,
                    'completado' => (bool)$desafio['completado'],
                    'categoria' => $desafio['categoria']
                ],
                'estatisticas' => $stats
            ]);
            break;
            
        case 'validar_resposta':
            if ($method !== 'POST') {
                throw new Exception('Método não permitido');
            }
            
            $usuario_id = verificarLogin();
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['resposta']) || !isset($data['palavra_id'])) {
                throw new Exception('Dados incompletos');
            }
            
            $resultado = validarResposta($conn, $usuario_id, $data['palavra_id'], $data['resposta']);
            $stats = buscarEstatisticas($conn, $usuario_id);
            
            echo json_encode([
                'success' => true,
                'acertou' => $resultado['acertou'],
                'palavra_correta' => $resultado['palavra_correta'],
                'estatisticas' => $stats
            ]);
            break;
            
        case 'estatisticas':
            if ($method !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $usuario_id = verificarLogin();
            $stats = buscarEstatisticas($conn, $usuario_id);
            
            echo json_encode([
                'success' => true,
                'estatisticas' => $stats
            ]);
            break;
            
        case 'ranking':
            if ($method !== 'GET') {
                throw new Exception('Método não permitido');
            }
            
            $sql = "SELECT u.nome, o.ofensiva_atual, o.ofensiva_maxima, o.total_acertos
                    FROM usuarios u
                    INNER JOIN desafios_ofensivas o ON u.id = o.usuario_id
                    ORDER BY o.ofensiva_atual DESC, o.total_acertos DESC
                    LIMIT 10";
            
            $stmt = $conn->query($sql);
            $ranking = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'ranking' => $ranking
            ]);
            break;
            
        default:
            throw new Exception('Ação não encontrada');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>