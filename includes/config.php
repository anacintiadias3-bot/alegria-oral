<?php
/**
 * Configurações gerais do site — Alegria Oral
 * Edite aqui os dados que aparecem em todo o site.
 */

// Informações da clínica
define('CLINICA_NOME', 'Alegria Oral');
define('CLINICA_SLOGAN', 'O seu sorriso, a nossa alegria');
define('CLINICA_ENDERECO', 'Bairro Chingodzi, Cruzamento Ceta, Cidade de Tete');
define('CLINICA_MAPS_LINK', 'https://www.google.com/maps?q=-16.141827680638762,33.62524646984858&z=18');
define('CLINICA_TELEFONE', '+258 86 022 0033');
define('CLINICA_TELEFONE_LINK', '+258860220033');
define('CLINICA_EMAIL', 'info@alegriaoral.com');
define('CLINICA_HORARIO_SEMANA', 'Segunda a Sexta: 8h30 – 18h00');
define('CLINICA_HORARIO_SABADO', 'Sábado: 8h30 – 13h00');
define('CLINICA_ANO_ABERTURA', 1); // anos em funcionamento

// Link externo de marcação de consultas (Sanusbill)
define('LINK_MARCACAO', 'https://sanusbill.com/schedule/68a7fa0253038e83f0341855/clinic');

// Redes sociais — SUBSTITUA pelos links reais da clínica
define('LINK_FACEBOOK', 'https://www.facebook.com/share/17xtazZV4X/');
define('LINK_INSTAGRAM', 'https://www.instagram.com/alegria_oral?igsh=MTJqaTg5ZjB3M3pyZQ==');
define('LINK_WHATSAPP', 'https://wa.me/258860220033');

// Caminho base (ajuste se o site correr numa subpasta do WAMP, ex: /alegriaoral)
//define('BASE_URL', '/clinica_alegria');
// Local (XAMPP) usa a subpasta; online usa a raiz
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    define('BASE_URL', '/clinica_alegria');
} else {
    define('BASE_URL', '');
}

/**
 * Procura um ficheiro de imagem testando várias extensões (webp, png, jpg, jpeg).
 * Uso: encontrar_imagem('partners', 'partner-mediplus') -> 'partner-mediplus.webp' (ou null se não existir nenhuma)
 */
function encontrar_imagem($subpasta, $nome_base) {
    $extensoes = ['webp', 'png', 'jpg', 'jpeg'];
    $subpasta = trim($subpasta, '/');
    $prefixo = $subpasta === '' ? '' : "{$subpasta}/";
    foreach ($extensoes as $ext) {
        $caminho_ficheiro = __DIR__ . "/../assets/img/{$prefixo}{$nome_base}.{$ext}";
        if (file_exists($caminho_ficheiro)) {
            return "{$prefixo}{$nome_base}.{$ext}";
        }
    }
    return null;
}
