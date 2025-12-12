<?php
class Config {
    const DB_HOST = 'sql100.infinityfree.com';
    const DB_NAME = 'if0_40602793_librali';
    const DB_USER = 'if0_40602793';
    const DB_PASS = '3XOeu3uakjdVTm';
    
    
    const SITE_NAME = 'Librali';
    const SITE_URL = 'http://localhost';
    const SITE_EMAIL = 'contato@librali.com';
    
    
    const MIN_NOTA_APROVACAO = 7;
    const MAX_TENTATIVAS_AVALIACAO = 3;
    const TEMPO_LIMITE_AVALIACAO = 30; 
    
    
    const UPLOAD_MAX_SIZE = 50 * 1024 * 1024; 
    const ALLOWED_VIDEO_TYPES = ['mp4', 'webm', 'mov'];
    const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'webp'];
    const ALLOWED_DOC_TYPES = ['pdf', 'doc', 'docx'];
    
    
    const VIDEOS_PATH = 'assets/videos/';
    const IMAGES_PATH = 'assets/images/';
    const DOCS_PATH = 'assets/documentos/';
    const CONTEUDO_PATH = 'cursos/conteudo/';
    
    
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_USER = 'seu-email@gmail.com';
    const SMTP_PASS = 'sua-senha-app';
    
    
    public static function getBaseUrl() {
        return self::SITE_URL;
    }
    
    public static function getCursosUrl() {
        return self::SITE_URL . '/cursos/';
    }
    
    public static function getAuthUrl() {
        return self::SITE_URL . '/auth/';
    }
    
    public static function formatarTempo($minutos) {
        $horas = floor($minutos / 60);
        $mins = $minutos % 60;
        
        if ($horas > 0) {
            return $horas . 'h' . ($mins > 0 ? ' ' . $mins . 'min' : '');
        }
        return $mins . ' minutos';
    }
    
    public static function gerarCodigoCertificado($inscricao_id) {
        return 'CERT-' . date('Y') . '-' . str_pad($inscricao_id, 6, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(md5(time()), 0, 4));
    }
    
    public static function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function sanitizarTexto($texto) {
        return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
    }
}


