<?php
class Helpers {
    public static function calcularIdade($data_nascimento) {
        if (!$data_nascimento) return null;
        
        $nascimento = new DateTime($data_nascimento);
        $hoje = new DateTime();
        return $hoje->diff($nascimento)->y;
    }
    
    public static function formatarData($data, $formato = 'd/m/Y') {
        return date($formato, strtotime($data));
    }
    
    public static function formatarDataRelativa($data) {
        $timestamp = strtotime($data);
        $agora = time();
        $diferenca = $agora - $timestamp;
        
        if ($diferenca < 60) {
            return 'agora mesmo';
        } elseif ($diferenca < 3600) {
            $minutos = floor($diferenca / 60);
            return $minutos . ' minuto' . ($minutos > 1 ? 's' : '') . ' atrás';
        } elseif ($diferenca < 86400) {
            $horas = floor($diferenca / 3600);
            return $horas . ' hora' . ($horas > 1 ? 's' : '') . ' atrás';
        } elseif ($diferenca < 2592000) {
            $dias = floor($diferenca / 86400);
            return $dias . ' dia' . ($dias > 1 ? 's' : '') . ' atrás';
        } else {
            return self::formatarData($data);
        }
    }
    
    public static function gerarSlug($texto) {
        $texto = strtolower($texto);
        $texto = preg_replace('/[^a-z0-9\s-]/', '', $texto);
        $texto = preg_replace('/[\s-]+/', '-', $texto);
        return trim($texto, '-');
    }
    
    public static function calcularProgressoCurso($modulos_concluidos, $total_modulos) {
        if ($total_modulos == 0) return 0;
        return round(($modulos_concluidos / $total_modulos) * 100, 1);
    }
    
    public static function validarCPF($cpf) {
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        
        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                return false;
            }
        }
        
        return true;
    }
    
    public static function redimensionarImagem($origem, $destino, $largura_max = 1200, $qualidade = 85) {
        $info = getimagesize($origem);
        if (!$info) return false;
        
        list($largura_original, $altura_original, $tipo) = $info;
        
        $proporcao = $largura_original / $altura_original;
        
        if ($largura_original > $largura_max) {
            $nova_largura = $largura_max;
            $nova_altura = $largura_max / $proporcao;
        } else {
            $nova_largura = $largura_original;
            $nova_altura = $altura_original;
        }
        
        switch ($tipo) {
            case IMAGETYPE_JPEG:
                $imagem_original = imagecreatefromjpeg($origem);
                break;
            case IMAGETYPE_PNG:
                $imagem_original = imagecreatefrompng($origem);
                break;
            case IMAGETYPE_WEBP:
                $imagem_original = imagecreatefromwebp($origem);
                break;
            default:
                return false;
        }
        
        $nova_imagem = imagecreatetruecolor($nova_largura, $nova_altura);
        
        if ($tipo == IMAGETYPE_PNG) {
            imagealphablending($nova_imagem, false);
            imagesavealpha($nova_imagem, true);
            $transparente = imagecolorallocatealpha($nova_imagem, 255, 255, 255, 127);
            imagefill($nova_imagem, 0, 0, $transparente);
        }
        
        imagecopyresampled($nova_imagem, $imagem_original, 0, 0, 0, 0, 
                          $nova_largura, $nova_altura, $largura_original, $altura_original);
        
        $sucesso = false;
        switch ($tipo) {
            case IMAGETYPE_JPEG:
                $sucesso = imagejpeg($nova_imagem, $destino, $qualidade);
                break;
            case IMAGETYPE_PNG:
                $sucesso = imagepng($nova_imagem, $destino);
                break;
            case IMAGETYPE_WEBP:
                $sucesso = imagewebp($nova_imagem, $destino, $qualidade);
                break;
        }
        
        imagedestroy($imagem_original);
        imagedestroy($nova_imagem);
        
        return $sucesso;
    }

}
?>