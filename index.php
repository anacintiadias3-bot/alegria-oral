<?php



require_once __DIR__ . '/includes/config.php';
$page_title = 'Início';
$active_page = 'home';
require __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="hero-bg-slides" id="heroBgSlides" aria-hidden="true">
    <?php
    $hero_bgs = [];
    foreach ([1, 2, 3] as $n) {
        $encontrado = encontrar_imagem('', "hero-bg-{$n}");
        if ($encontrado) $hero_bgs[] = $encontrado;
    }
    ?>
    <?php if (empty($hero_bgs)): ?>
      <div class="hero-bg-slide ph1 active"></div>
    <?php else: ?>
      <?php foreach ($hero_bgs as $i => $bg): ?>
        <div class="hero-bg-slide ph<?= ($i % 3) + 1 ?><?= $i === 0 ? ' active' : '' ?>" style="background-image:url('<?= BASE_URL ?>/assets/img/<?= $bg ?>');"></div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div class="hero-overlay" aria-hidden="true"></div>

  <div class="container hero-grid">
    <div class="hero-content">
      <span class="eyebrow"> 
Consultório Dentário Alegria Oral  </span>
      <h1 class="hero-title">Cuidamos do seu sorriso com <span class="accent">alegria</span> e confiança</h1>
      <p class="hero-text">
        Na <?= CLINICA_NOME ?> combinamos técnica moderna e atendimento humano para
        cuidar de si e da sua família, do primeiro dente ao sorriso de sempre.
      </p>
      <div class="hero-cta">
        <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary">Marcar Consulta</a>
        <a href="<?= BASE_URL ?>/servicos.php" class="btn btn-outline btn-ghost-light">Ver Serviços</a>
      </div>
      <div class="hero-stats">
  <div class="hero-stat"><strong data-count="9" data-suffix="+">0</strong><span>especialidades</span></div>
  <div class="hero-stat"><strong>Toda</strong><span>a família</span></div>
  <div class="hero-stat"><strong>Seg–Sáb</strong><span>com atendimento</span></div>
  <div class="hero-stat"><strong data-count="1000" data-suffix="+">0</strong><span>clientes satisfeitos</span></div>
</div>
    </div>

    <div class="hero-visual">
      <div class="hero-blob" aria-hidden="true"></div>
  <div class="smile-card smile-card-dynamic smile-card-clean">
  <?php
  $pares_antes_depois = [];
  for ($n = 1; $n <= 6; $n++) {
      $antes  = encontrar_imagem('antes-depois', "antes-{$n}");
      $depois = encontrar_imagem('antes-depois', "depois-{$n}");
      if ($antes && $depois) $pares_antes_depois[] = ['antes' => $antes, 'depois' => $depois];
  }
  ?>

  <?php if (!empty($pares_antes_depois)): ?>

<div class="ba-slider" id="baSlider">

    <span class="ba-badge" id="baBadge">
        Antes
    </span>

    <?php foreach ($pares_antes_depois as $i => $par): ?>

    <div class="ba-pair <?= $i == 0 ? 'active' : '' ?>" data-index="<?= $i ?>">

        <img src="<?= BASE_URL ?>/assets/img/<?= $par['depois'] ?>" class="after-img" alt="Depois">

        <div class="before-wrapper">
            <img src="<?= BASE_URL ?>/assets/img/<?= $par['antes'] ?>" class="before-img" alt="Antes">
        </div>

        <div class="slider-line"></div>
        <div class="slider-handle"></div>

    </div>

    <?php endforeach; ?>

</div>

<?php else: ?>

<div class="ba-slider ba-placeholder">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
        <rect x="3" y="5" width="18" height="14" rx="2"/>
        <circle cx="9" cy="10" r="2"/>
        <path d="M21 16l-5-5-9 8"/>
    </svg>

    <span>
        Fotos de antes e depois<br>
        (pasta antes-depois)
    </span>
</div>

<?php endif; ?>
</div>
    </div>
  </div>
</section>

<!-- ================= SOBRE RÁPIDO ================= -->
<section id="sobre" class="about-quick-section">
  <div class="container about-quick">
    <div class="about-quick-text reveal-left">
      <span class="eyebrow">Quem somos</span>
      <h2>Uma clínica jovem, feita para durar a vida toda</h2>
      <p>
        Há <?= CLINICA_ANO_ABERTURA ?> ano a cuidar de sorrisos em Tete, a <?= CLINICA_NOME ?> nasceu
        com um propósito simples: tornar a ida ao dentista uma experiência tranquila,
        acessível e mesmo agradável — para crianças, adultos e idosos.
      </p>
      <div class="highlight-list">
        <div class="highlight-item">
          <span class="highlight-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.2H22l-6 4.6 2.3 7.2L12 16.4l-6.3 4.6 2.3-7.2-6-4.6h7.6z"/></svg>
          </span>
          <div><h4>Cuidado de qualidade</h4><p>Equipamento e técnicas atuais em cada consulta.</p></div>
        </div>
        <div class="highlight-item">
          <span class="highlight-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 21v-2a4 4 0 014-4h4a4 4 0 014 4v2M9 11a3 3 0 100-6 3 3 0 000 6zM17 11a3 3 0 100-6 3 3 0 000 6z"/></svg>
          </span>
          <div><h4>Para toda a família</h4><p>Do primeiro dente de leite ao sorriso da terceira idade.</p></div>
        </div>
        <div class="highlight-item">
          <span class="highlight-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
          </span>
          <div><h4>Flexibilidade</h4><p>Atendimento por marcação prévia ou por ordem de chegada.</p></div>
        </div>
      </div>
    </div>

    <div class="about-image-wrap reveal-right">
      <div class="about-image-shape" aria-hidden="true"></div>
      <div class="about-image-frame">
        <?php $sobre_ficheiro = encontrar_imagem('', 'sobre-clinica'); ?>
        <?php if ($sobre_ficheiro): ?>
          <img src="<?= BASE_URL ?>/assets/img/<?= $sobre_ficheiro ?>" alt="Equipa <?= CLINICA_NOME ?> em atendimento">
        <?php else: ?>
          <div class="img-placeholder">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 8"/></svg>
            Foto da clínica<br>(sobre-clinica)
          </div>
        <?php endif; ?>
      </div>
    
    </div>
  </div>
</section>

<!-- ================= SERVIÇOS (preview) ================= -->
<section class="section-alt">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">O que fazemos</span>
      <h2>Serviços pensados para cada sorriso</h2>
      <p>Da consulta de rotina a tratamentos mais avançados, tudo num só lugar.</p>
    </div>

    <div class="split-seed reveal">
      <span class="split-seed-dot"></span>
      <span class="split-seed-line"></span>
    </div>

     <?php
    // Lê todos os ficheiros da pasta e mostra imagens e vídeos automaticamente
    $pasta_media = __DIR__ . '/assets/img/doutores/';
    $url_media   = BASE_URL . '/assets/img/doutores/';
    $ficheiros   = glob($pasta_media . '*.{jpg,jpeg,png,webp,mp4,webm}', GLOB_BRACE) ?: [];
    natsort($ficheiros);
    ?>

    <div class="media-grid">
      <?php foreach ($ficheiros as $i => $caminho):
        $nome    = basename($caminho);
        $ext     = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
        $e_video = in_array($ext, ['mp4', 'webm']);
        $legenda = pathinfo($nome, PATHINFO_FILENAME);
        $legenda = preg_replace('/^\d+[-_]?/', '', $legenda);
        $legenda = ucfirst(str_replace(['-', '_'], ' ', $legenda));
        $atraso  = min($i, 8) * 0.08;
      ?>
        <figure class="media-card reveal" style="transition-delay: <?= $atraso ?>s">
          <?php if ($e_video): ?>
            <video muted loop playsinline preload="metadata">
              <source src="<?= $url_media . rawurlencode($nome) ?>" type="video/<?= $ext ?>">
            </video>
            <span class="media-badge">▶</span>
          <?php else: ?>
            <img src="<?= $url_media . rawurlencode($nome) ?>"
                 alt="<?= htmlspecialchars($legenda) ?> - <?= CLINICA_NOME ?>" loading="lazy">
          <?php endif; ?>
          <figcaption><?= htmlspecialchars($legenda) ?></figcaption>
        </figure>
      <?php endforeach; ?>

      <?php if (empty($ficheiros)): ?>
        <p style="grid-column:1/-1; text-align:center; color:var(--color-text-muted);">
          Adicione imagens e vídeos em assets/media/doutores/
        </p>
      <?php endif; ?>
    </div>

    <div class="services-more reveal">
      <a href="<?= BASE_URL ?>/servicos.php" class="btn btn-outline">Ver todos os serviços</a>
    </div>
  </div>
</section>

<!-- ================= DEPOIMENTOS ================= -->
<!-- ================= DEPOIMENTOS ================= -->
<section>
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Quem confia em nós</span>
      <h2>O que dizem os nossos pacientes</h2>
    </div>

    <div class="testimonials-wrap reveal">
      <button class="testimonial-arrow prev" aria-label="Depoimento anterior">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <div class="testimonial-track">
        <div class="testimonial-slides">
          <?php
          $depoimentos_img = [];
          for ($n = 1; $n <= 12; $n++) {
              $img = encontrar_imagem('depoimentos', "depoimento-{$n}");
              if ($img) $depoimentos_img[] = $img;
          }
          ?>
          <?php if (!empty($depoimentos_img)): ?>
            <?php foreach ($depoimentos_img as $img): ?>
              <div class="testimonial-slide">
                <div class="testimonial-img-card">
                  <img src="<?= BASE_URL ?>/assets/img/<?= $img ?>" alt="Depoimento de paciente da <?= CLINICA_NOME ?>">
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="testimonial-slide">
              <div class="testimonial-img-card testimonial-img-placeholder">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 8"/></svg>
                <span>Screenshots de depoimentos<br>(pasta depoimentos)</span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <button class="testimonial-arrow next" aria-label="Depoimento seguinte">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      </button>
      <div class="testimonial-controls"></div>
    </div>
  </div>
</section>
<!-- ================= PARCEIROS ================= -->
<section class="section-alt">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Parcerias</span>
      <h2>Trabalhamos com quem confia em nós</h2>
    </div>
    <div class="partners-marquee reveal">
      <div class="partners-track">
        <?php
        $parceiros = [
          ['nome' => 'Mediplus', 'base' => 'partner-mediplus', 'sigla' => 'MP'],
          ['nome' => 'Fidelidade Ímpar', 'base' => 'partner-fidelidade-impar', 'sigla' => 'FI'],
          ['nome' => 'Bettercare', 'base' => 'partner-bettercare', 'sigla' => 'BC'],
          ['nome' => 'OracleMed Health', 'base' => 'partner-oraclemed-health', 'sigla' => 'OH'],
          ['nome' => 'Máximo', 'base' => 'partner-maximo', 'sigla' => 'MX'],
          ['nome' => 'Momentum Moçambique', 'base' => 'partner-momentum-mocambique', 'sigla' => 'MM'],
           ['nome' => 'Diamond', 'base' => 'partner-diamond', 'sigla' => 'DM'],
        ];
        // Renderiza a lista duas vezes seguidas para o loop do carrossel ficar contínuo
        for ($rep = 0; $rep < 2; $rep++):
          foreach ($parceiros as $p):
            $ficheiro_encontrado = encontrar_imagem('partners', $p['base']);
            ?>
<div class="partner-badge" <?= $rep === 1 ? 'aria-hidden="true"' : '' ?> title="<?= $p['nome'] ?>">
  <?php if ($ficheiro_encontrado): ?>
    <img src="<?= BASE_URL ?>/assets/img/<?= $ficheiro_encontrado ?>" alt="Logótipo <?= $p['nome'] ?>">
  <?php else: ?>
    <span class="partner-fallback"><?= $p['sigla'] ?></span>
  <?php endif; ?>
</div>
        <?php endforeach;
        endfor; ?>
      </div>
    </div>
    
  </div>
</section>

<!-- ================= FAQ (preview) ================= -->
<!-- <section>
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Dúvidas comuns</span>
      <h2>Perguntas Frequentes</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item reveal-left">
        <button class="faq-question">Preciso de marcação para ser atendido? <span class="plus">+</span></button>
        <div class="faq-answer"><p>Não é obrigatório. Atendemos por marcação prévia através do nosso link de agendamento online, ou por ordem de chegada durante o nosso horário de funcionamento.</p></div>
      </div>
      <div class="faq-item reveal-right">
        <button class="faq-question">Que horários de atendimento têm? <span class="plus">+</span></button>
        <div class="faq-answer"><p><?= CLINICA_HORARIO_SEMANA ?> e <?= CLINICA_HORARIO_SABADO ?>.</p></div>
      </div>
      <div class="faq-item reveal-left">
        <button class="faq-question">Atendem crianças? <span class="plus">+</span></button>
        <div class="faq-answer"><p>Sim! Atendemos toda a família, incluindo odontopediatria para os mais pequenos.</p></div>
      </div>
    </div>
    <div class="faq-cta reveal">
      <a href="<?= BASE_URL ?>/faq.php" class="btn btn-outline">Ver todas as perguntas</a>
    </div>
  </div>
</section> -->

<!-- ================= CTA FINAL ================= -->
<section>
  <div class="container">
    <div class="cta-band reveal">
      <h2>Pronto para cuidar do seu sorriso?</h2>
      <p>Marque a sua consulta online em poucos minutos ou visite-nos diretamente na clínica.</p>
      <div class="hero-cta">
        <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary">Marcar Consulta Online</a>
        <a href="tel:<?= CLINICA_TELEFONE_LINK ?>" class="btn btn-ghost-light">Ligar Agora</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>


<!-- ================= LIGHTBOX DA SECÇÃO DE MÉDIA ================= -->
<div class="gallery-lightbox media-lightbox" id="mediaLightbox">
  <button class="gallery-lightbox-close" id="mediaLbClose" aria-label="Fechar">&times;</button>
  <button class="gallery-lightbox-nav prev" id="mediaLbPrev" aria-label="Anterior">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
  </button>
  <div class="gallery-lightbox-content">
    <img id="mediaLbImg" src="" alt="">
    <video id="mediaLbVideo" controls playsinline style="display:none;"></video>
    <p id="mediaLbCaption"></p>
    <span class="gallery-lightbox-counter" id="mediaLbCounter"></span>
  </div>
  <button class="gallery-lightbox-nav next" id="mediaLbNext" aria-label="Seguinte">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
  </button>
</div>
