<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-MZ">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? $page_title . ' — ' . CLINICA_NOME : CLINICA_NOME ?></title>
<meta name="description" content="<?= CLINICA_NOME ?> — clínica dentária em Tete. <?= CLINICA_SLOGAN ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=<?= @filemtime(__DIR__ . '/../css/style.css') ?: time() ?>">
</head>
<body>


<!-- Google Translate (motor escondido) -->
<div id="google_translate_element" style="display:none;"></div>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'pt',
    includedLanguages: 'en,fr,es,zu,sw,de',
    autoDisplay: false
  }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="<?= BASE_URL ?>/index.php" class="logo">
      <?php $logo_ficheiro = encontrar_imagem('', 'logo'); ?>
      <?php if ($logo_ficheiro): ?>
        <img src="<?= BASE_URL ?>/assets/img/<?= $logo_ficheiro ?>" alt="Logótipo <?= CLINICA_NOME ?>" class="logo-img">
      <?php else: ?>
        <span class="logo-mark" aria-hidden="true">
          <svg viewBox="0 0 40 40" width="36" height="36">
            <path d="M8 16c0-6 5-11 12-11s12 5 12 11c0 5-2 8-3 12-1 3-2 6-5 6s-3-4-4-8c-1-2-3-2-4 0-1 4-1 8-4 8s-4-3-5-6c-1-4-3-7-3-12z" fill="none" stroke="var(--color-primary)" stroke-width="2.2" stroke-linejoin="round"/>
          </svg>
        </span>
      <?php endif; ?>
      <span class="logo-text"><?= CLINICA_NOME ?></span>
    </a>

    <nav class="main-nav" id="mainNav">
      <ul>
        <li><a href="<?= BASE_URL ?>/index.php" class="<?= ($active_page ?? '') === 'home' ? 'active' : '' ?>">Início</a></li>
        <li><a href="<?= BASE_URL ?>/sobre.php" class="<?= ($active_page ?? '') === 'sobre' ? 'active' : '' ?>">Sobre Nós</a></li>
        <li><a href="<?= BASE_URL ?>/servicos.php" class="<?= ($active_page ?? '') === 'servicos' ? 'active' : '' ?>">Serviços</a></li>
        <li><a href="<?= BASE_URL ?>/galeria.php" class="<?= ($active_page ?? '') === 'galeria' ? 'active' : '' ?>">Galeria</a></li>
        <!-- <li><a href="<?= BASE_URL ?>/faq.php" class="<?= ($active_page ?? '') === 'faq' ? 'active' : '' ?>">FAQ</a></li> -->
        <li><a href="<?= BASE_URL ?>/contactos.php" class="<?= ($active_page ?? '') === 'contactos' ? 'active' : '' ?>">Contactos</a></li>
      </ul>
    </nav>

   <div class="header-actions">
  <div class="lang-switcher" id="langSwitcher">
    <button type="button" class="lang-btn" id="langBtn" aria-label="Escolher idioma">
      <img src="https://flagcdn.com/24x18/pt.png" alt="Português" id="langFlag">
      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
    </button>
    <div class="lang-list" id="langList">
      <div class="lang-item" data-lang="pt" data-flag="pt"><img src="https://flagcdn.com/24x18/pt.png" alt="PT"> <span>Português</span></div>
      <div class="lang-item" data-lang="en" data-flag="gb"><img src="https://flagcdn.com/24x18/gb.png" alt="EN"> <span>English</span></div>
      <div class="lang-item" data-lang="fr" data-flag="fr"><img src="https://flagcdn.com/24x18/fr.png" alt="FR"> <span>Français</span></div>
      <div class="lang-item" data-lang="es" data-flag="es"><img src="https://flagcdn.com/24x18/es.png" alt="ES"> <span>Español</span></div>
      <div class="lang-item" data-lang="sw" data-flag="tz"><img src="https://flagcdn.com/24x18/tz.png" alt="SW"> <span>Kiswahili</span></div>
      <div class="lang-item" data-lang="de" data-flag="de"><img src="https://flagcdn.com/24x18/de.png" alt="DE"> <span>Deutsch</span></div>
    </div>
  </div>
  <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Marcar Consulta</a>
  <button class="nav-toggle" id="navToggle" aria-label="Abrir menu" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>
</div>
  </div>
</header>
