<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Sobre Nós';
$active_page = 'sobre';
require __DIR__ . '/includes/header.php';
?>

<!-- ================= BANNER DA PÁGINA ================= -->
<section class="page-hero">
  <?php $sobre_hero_bg = encontrar_imagem('', 'sobre-hero-bg'); ?>
  <div class="page-hero-bg <?= $sobre_hero_bg ? '' : 'no-image' ?>"
       <?= $sobre_hero_bg ? "style=\"background-image:url('" . BASE_URL . "/assets/img/{$sobre_hero_bg}');\"" : '' ?>></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="<?= BASE_URL ?>/index.php">Início</a> <span>/</span> <span>Sobre Nós</span></div>
    <h1>Sobre a <?= CLINICA_NOME ?></h1>
    <p><?= CLINICA_SLOGAN ?>. Conheça a nossa história, missão e o que nos move todos os dias em Tete.</p>
  </div>
</section>

<!-- ================= NOSSA HISTÓRIA ================= -->
<section>
  <div class="container story-grid">
    <div class="story-visual reveal-left">
      <div class="about-image-shape" aria-hidden="true"></div>
      <div class="about-image-frame">
        <?php $historia_ficheiro = encontrar_imagem('', 'sobre-clinica'); ?>
        <?php if ($historia_ficheiro): ?>
          <img src="<?= BASE_URL ?>/assets/img/<?= $historia_ficheiro ?>" alt="Interior da <?= CLINICA_NOME ?>">
        <?php else: ?>
          <div class="img-placeholder">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 8"/></svg>
            Foto da clínica<br>(sobre-clinica)
          </div>
        <?php endif; ?>
      </div>
      <div class="story-badge">
        <strong><?= CLINICA_ANO_ABERTURA ?></strong>
        <span>ano em Tete</span>
      </div>
    </div>

    <div class="story-text reveal-right">
      <span class="eyebrow">A nossa história</span>
      <h2>Uma clínica pensada para a sua tranquilidade</h2>
      <p>
        A <?= CLINICA_NOME ?> nasceu em Tete com um propósito claro: tornar o cuidado dentário
        acessível, moderno e livre daquele receio que tantas vezes afasta as pessoas do dentista.
        Desde o primeiro dia, apostámos em equipamento atual e num atendimento próximo, pensado
        para toda a família — das crianças aos mais idosos.
      </p>
      <p>
        Trabalhamos todos os dias para que cada visita à <?= CLINICA_NOME ?> seja simples, rápida
        e, sempre que possível, com um sorriso à saída — tanto o do paciente como o nosso.
      </p>
      <div class="hero-cta" style="margin-top:8px;">
        <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary">Marcar Consulta</a>
      </div>
    </div>
  </div>
</section>

<!-- ================= MISSÃO, VISÃO E VALORES + FECHO ================= -->
<?php $mvv_bg = encontrar_imagem('', 'sobre-mvv-bg'); ?>
<section class="mvv-section<?= $mvv_bg ? ' has-bg-image' : '' ?>" <?= $mvv_bg ? "style=\"background-image:url('" . BASE_URL . "/assets/img/{$mvv_bg}');\"" : '' ?>>
  <?php if ($mvv_bg): ?><div class="section-bg-overlay" aria-hidden="true"></div><?php endif; ?>
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">O que nos guia</span>
      <h2>Missão, Visão e Valores</h2>
    </div>

    <div class="mv-grid">
      <div class="mv-card reveal">
        <span class="mv-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21c-4-3-8-6.5-8-11a5 5 0 0110-1 5 5 0 0110 1c0 4.5-4 8-8 11z"/></svg>
        </span>
        <h3>Missão</h3>
        <p>Cuidar da saúde oral de cada paciente com qualidade, empatia e proximidade, tornando o tratamento dentário uma experiência positiva para toda a família.</p>
      </div>
      <div class="mv-card reveal">
        <span class="mv-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/></svg>
        </span>
        <h3>Visão</h3>
        <p>Ser a clínica dentária de referência em Tete, reconhecida pela confiança dos pacientes e pela qualidade contínua do atendimento.</p>
      </div>
      <div class="mv-card reveal">
        <span class="mv-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2l2.4 7.2H22l-6 4.6 2.3 7.2L12 16.4l-6.3 4.6 2.3-7.2-6-4.6h7.6z"/></svg>
        </span>
        <h3>Valores</h3>
        <p>Cuidado humano, ética profissional, atualização constante e respeito por cada paciente, seja qual for a sua idade ou necessidade.</p>
      </div>
    </div>

   <div class="closing-band" style="margin-top:64px;">
      <?php $rodape_bg = encontrar_imagem('', 'sobre-rodape-bg'); ?>
      <div class="closing-band-bg <?= $rodape_bg ? '' : 'no-image' ?>"
           <?= $rodape_bg ? "style=\"background-image:url('" . BASE_URL . "/assets/img/{$rodape_bg}');\"" : '' ?>></div>
      <div class="closing-band-overlay"></div>

      <div class="closing-band-content reveal-repeat">
        <?php $rodape_logo = encontrar_imagem('', 'logo'); ?>
        <?php if ($rodape_logo): ?>
          <div class="closing-band-logo">
            <img src="<?= BASE_URL ?>/assets/img/<?= $rodape_logo ?>" alt="Logótipo <?= CLINICA_NOME ?>">
          </div>
        <?php endif; ?>
        <h2>Faça parte da nossa história</h2>
        <p>Venha conhecer a <?= CLINICA_NOME ?> e sinta a diferença de um atendimento pensado para si e para a sua família.</p>
        <div class="hero-cta">
          <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary">Marcar Consulta Online</a>
          <a href="<?= BASE_URL ?>/contactos.php" class="btn btn-ghost-light">Ver Contactos</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>