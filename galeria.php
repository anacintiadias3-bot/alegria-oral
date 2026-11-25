<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Galeria';
$active_page = 'galeria';
require __DIR__ . '/includes/header.php';

// Legendas e categorias já definidas (opcional). A chave é o nome do ficheiro SEM extensão.
$meta = [
    'clinica-exterior' => ['clinica',  'A nossa clínica em Tete'],
    'clinica-sala'     => ['clinica',  'Sala equipada e moderna'],
    'clinica-recepcao' => ['clinica',  'A nossa receção'],
    'momento-mulher-1' => ['momentos', 'Dia da Mulher na Alegria Oral'],
    'momento-mulher-2' => ['momentos', 'Celebrando com quem cuidamos'],
    'video-atendimento'=> ['acao',     'O cuidado em cada detalhe'],
];

$categorias_todas = [
    'todos'    => 'Todas',
    'clinica'  => 'A Clínica',
    'momentos' => 'Momentos',
    'acao'     => 'Em Ação',
    'outros'   => 'Outros',
];

// Lê todos os ficheiros da pasta
$pasta = __DIR__ . '/assets/img/galeria/';
$ficheiros = glob($pasta . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,mp4,webm}', GLOB_BRACE) ?: [];
$ficheiros = array_unique($ficheiros);
natsort($ficheiros);

$galeria_com_imagem = [];
foreach ($ficheiros as $caminho) {
    $nome = basename($caminho);
    $base = pathinfo($nome, PATHINFO_FILENAME);
    $ext  = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
    $tipo = in_array($ext, ['mp4', 'webm']) ? 'video' : 'imagem';

    if (isset($meta[$base])) {
        [$categoria, $legenda] = $meta[$base];
    } else {
        // Ficheiro novo: categoria "outros" e legenda tirada do nome
        $categoria = 'outros';
        $legenda = preg_replace('/^\d+[-_]?/', '', $base);
        $legenda = ucfirst(str_replace(['-', '_'], ' ', $legenda));
    }

    $galeria_com_imagem[] = [
        'src'       => 'galeria/' . rawurlencode($nome),
        'categoria' => $categoria,
        'legenda'   => $legenda,
        'tipo'      => $tipo,
    ];
}

// Só mostra os botões de filtro das categorias que têm ficheiros
$usadas = array_column($galeria_com_imagem, 'categoria');
$categorias_labels = array_filter(
    $categorias_todas,
    fn($chave) => $chave === 'todos' || in_array($chave, $usadas),
    ARRAY_FILTER_USE_KEY
);
?>

<!-- ================= BANNER DA PÁGINA ================= -->
<section class="page-hero page-hero-gallery">
  <?php $galeria_hero_bg = encontrar_imagem('', 'galeria-hero-bg'); ?>
  <div class="page-hero-bg <?= $galeria_hero_bg ? '' : 'no-image' ?>"
       <?= $galeria_hero_bg ? "style=\"background-image:url('" . BASE_URL . "/assets/img/{$galeria_hero_bg}');\"" : '' ?>></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Início</a> <span>/</span> <span>Galeria</span></div>
    <h1>A nossa clínica em imagens</h1>
    <p>Conheça os nossos espaços, os momentos que celebramos e o cuidado por trás de cada sorriso.</p>
  </div>
</section>

<!-- ================= FILTROS + GRID ================= -->
<section class="gallery-section">
  <div class="container">

    <?php if (!empty($galeria_com_imagem)): ?>
      <div class="gallery-filters reveal">
        <?php foreach ($categorias_labels as $chave => $label): ?>
          <button class="gallery-filter-btn<?= $chave === 'todos' ? ' active' : '' ?>" data-filter="<?= $chave ?>">
            <?= $label ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="gallery-grid" id="galleryGrid">
        <?php foreach ($galeria_com_imagem as $i => $item): ?>
          <div class="gallery-item<?= $item['tipo'] === 'video' ? ' gallery-item-video' : '' ?> reveal"
               data-category="<?= $item['categoria'] ?>"
               data-type="<?= $item['tipo'] ?>"
               style="transition-delay:<?= ($i % 6) * 0.08 ?>s">
            <?php if ($item['tipo'] === 'video'): ?>
              <video src="<?= BASE_URL ?>/assets/img/<?= $item['src'] ?>" muted loop playsinline preload="metadata"></video>
              <span class="gallery-play-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
              </span>
            <?php else: ?>
              <img src="<?= BASE_URL ?>/assets/img/<?= $item['src'] ?>" alt="<?= $item['legenda'] ?>" loading="lazy">
            <?php endif; ?>
            <div class="gallery-item-overlay">
              <span class="gallery-item-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
              </span>
              <span class="gallery-item-caption"><?= $item['legenda'] ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="gallery-empty reveal">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 8"/></svg>
        <p>Em breve, fotos e vídeos da nossa clínica por aqui.</p>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- ================= LIGHTBOX ================= -->
<div class="gallery-lightbox" id="galleryLightbox">
  <button class="gallery-lightbox-close" id="galleryLightboxClose" aria-label="Fechar">&times;</button>
  <button class="gallery-lightbox-nav prev" id="galleryPrev" aria-label="Anterior">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
  </button>
  <div class="gallery-lightbox-content">
    <img id="galleryLightboxImg" src="" alt="">
    <video id="galleryLightboxVideo" controls playsinline style="display:none;"></video>
    <p id="galleryLightboxCaption"></p>
    <span class="gallery-lightbox-counter" id="galleryLightboxCounter"></span>
  </div>
  <button class="gallery-lightbox-nav next" id="galleryNext" aria-label="Seguinte">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
  </button>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>