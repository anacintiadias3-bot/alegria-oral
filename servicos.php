<?php
require_once __DIR__ . '/includes/config.php';
$page_title = 'Serviços';
$active_page = 'servicos';
require __DIR__ . '/includes/header.php';
?>

<!-- ================= BANNER DA PÁGINA ================= > 
<?php $servicos_banner_bg = encontrar_imagem('', 'servicos-banner-fundo'); ?> 
<section class="page-hero">
  <div class="page-hero-bg<?= $servicos_banner_bg ? '' : ' no-image' ?>" data-parallax-bg <?= $servicos_banner_bg ? 'style="background-image:url(\'' . BASE_URL . '/assets/img/' . $servicos_banner_bg . '\')"' : '' ?> aria-hidden="true"></div>
  <div class="page-hero-overlay" aria-hidden="true"></div>
  <div class="pattern-layer" data-parallax aria-hidden="true"></div>
  <div class="pattern-shapes" aria-hidden="true">
    <span class="pattern-shape s1"></span>
    <span class="pattern-shape s2"></span>
    <span class="pattern-shape s3"></span>
  </div>
  <div class="container page-hero-content">

    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>/index.php">Início</a> <span>/</span> <span>Serviços</span>
    </div>
    <h1>Nossos Serviços</h1>
    <p>Cuidamos do seu sorriso com excelência, tecnologia e carinho, em cada etapa da sua vida.</p>
  </div>
</section>*/



<!-- ================= BANNER DA PÁGINA ================= -->
<?php $servicos_banner_video = file_exists(__DIR__ . '/assets/img/servicos-banner-video.mp4') ? 'servicos-banner-video.mp4' : null; ?>
<section class="page-hero page-hero-video">
  <?php if ($servicos_banner_video): ?>
   <video class="page-hero-video-el" autoplay muted loop playsinline preload="auto" aria-hidden="true">
      <source src="<?= BASE_URL ?>/assets/img/<?= $servicos_banner_video ?>" type="video/mp4">
    </video>
  <?php else: ?>
    <div class="page-hero-bg no-image" aria-hidden="true"></div>
  <?php endif; ?>
  <div class="page-hero-overlay" aria-hidden="true"></div>
  <div class="pattern-layer" data-parallax aria-hidden="true"></div>
  <div class="pattern-shapes" aria-hidden="true">
    <span class="pattern-shape s1"></span>
    <span class="pattern-shape s2"></span>
    <span class="pattern-shape s3"></span>
  </div>
  <div class="container page-hero-content">

    <div class="breadcrumb">
      <a href="<?= BASE_URL ?>/index.php">Início</a> <span>/</span> <span>Serviços</span>
    </div>
    <h1>Nossos Serviços</h1>
    <p>Cuidamos do seu sorriso com excelência, tecnologia e carinho, em cada etapa da sua vida.</p>
  </div>
</section>

<!-- ================= GRID DE SERVIÇOS ================= -->
<section>
  <div class="container">
    <div class="split-seed reveal">
      <span class="split-seed-dot"></span>
      <span class="split-seed-line"></span>
    </div>

    <div class="services-grid" id="servicosGrid">
      <?php
      $servicos = [
        ['key' => 'consulta', 'icon' => 'M12 3c-3 0-5 2.5-5 5.5C7 12 9 14 9 17c0 2 1.3 3 3 3s3-1 3-3c0-3 2-5 2-8.5C17 5.5 15 3 12 3z',
          'title' => 'Consulta Dentária', 'desc' => 'Avaliação completa da sua saúde oral, com diagnóstico e plano de tratamento personalizado.'],
        ['key' => 'limpeza', 'icon' => 'M5 12h14M5 12a7 7 0 0114 0M5 12a7 7 0 0014 0M9 16l1.5 2M15 16l-1.5 2',
          'title' => 'Limpeza Dentária', 'desc' => 'Remoção profissional de tártaro e placa bacteriana, prevenindo cáries e doenças gengivais.'],
        ['key' => 'clareamento', 'icon' => 'M12 2l2.4 7.2H22l-6 4.6 2.3 7.2L12 16.4l-6.3 4.6 2.3-7.2-6-4.6h7.6z',
          'title' => 'Clareamento Dental', 'desc' => 'Procedimento estético seguro que devolve o brilho natural aos seus dentes.'],
        ['key' => 'ortodontia', 'icon' => 'M4 6h16M4 12h16M4 18h10',
          'title' => 'Ortodontia (Aparelhos)', 'desc' => 'Correção do alinhamento dentário com aparelhos fixos, melhorando função e estética.'],
        ['key' => 'piercing', 'icon' => 'M12 4v16m-6-8h12',
          'title' => 'Piercing dental', 'desc' => 'Solução definitiva para substituir dentes perdidos, com aparência e função naturais.'],
        ['key' => 'extracoes', 'icon' => 'M6 6l12 12M18 6L6 18',
          'title' => 'Extrações', 'desc' => 'Remoção de dentes danificados ou impactados com técnicas modernas e indolores.'],
        ['key' => 'canal', 'icon' => 'M12 2v6M12 16v6M4.9 4.9l4.2 4.2M14.9 14.9l4.2 4.2M2 12h6M16 12h6M4.9 19.1l4.2-4.2M14.9 9.1l4.2-4.2',
          'title' => 'Tratamento de Canal', 'desc' => 'Endodontia para salvar dentes com infeção na polpa, aliviando a dor.'],
        ['key' => 'proteses', 'icon' => 'M4 6h16M4 12h16M4 18h16',
          'title' => 'Próteses Dentárias', 'desc' => 'Reabilitação funcional e estética com próteses fixas ou móveis.'],
        ['key' => 'odontopediatria', 'icon' => 'M4.9 4.9l4.2 4.2M14.9 14.9l4.2 4.2M2 12h6M16 12h6',
          'title' => 'Odontopediatria', 'desc' => 'Cuidado especializado e divertido para os pequenos pacientes, num ambiente calmo.'],
          ['key' => 'restauracoes', 'icon' => 'M4.9 4.9l4.2 4.2M14.9 14.9l4.2 4.2M2 12h6M16 12h6',
          'title' => 'Restauracoes dentarias', 'desc' => 'Cuidado especializado e divertido para os pequenos pacientes, num ambiente calmo.'],
      ];
      foreach ($servicos as $s):
        $img_servico = encontrar_imagem('servicos', $s['key']);
      ?>
        <div class="service-card reveal" data-modal="<?= $s['key'] ?>" style="cursor:pointer;">
<?php if ($img_servico): ?>
  <div class="servico-img-wrap" data-lightbox-img="<?= BASE_URL ?>/assets/img/<?= $img_servico ?>" data-lightbox-title="<?= $s['title'] ?>">
    <img src="<?= BASE_URL ?>/assets/img/<?= $img_servico ?>" alt="<?= $s['title'] ?>">
    <div class="servico-img-overlay">
      <span class="servico-img-overlay-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
      </span>
      <span>Ver</span>
    </div>
  </div>
<?php endif; ?>
          <span class="service-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?= $s['icon'] ?>"/></svg>
          </span>
          <h3><?= $s['title'] ?></h3>
          <p><?= $s['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= MODAL DE DETALHES ================= -->
<div class="servico-modal-overlay" id="servicoModal">
  <div class="servico-modal-box">
    <button class="modal-close" id="modalClose" aria-label="Fechar">&times;</button>
    <div class="modal-body" id="modalBody"></div>
  </div>
</div>

<!-- ================= BANDA DE FECHO ================= -->
<section>
  <div class="container">
<?php $cta_bg = encontrar_imagem('', 'cta-fundo'); ?>
<div class="closing-band reveal">
  <div class="closing-band-bg<?= $cta_bg ? '' : ' no-image' ?>" <?= $cta_bg ? 'style="background-image:url(\'' . BASE_URL . '/assets/img/' . $cta_bg . '\')"' : '' ?> aria-hidden="true"></div>
  <div class="closing-band-overlay" aria-hidden="true"></div>
      <div class="closing-band-content">
        <h2>Pronto para cuidar do seu sorriso?</h2>
        <p>Marque a sua consulta online em poucos minutos ou visite-nos diretamente na clínica.</p>
        <div class="hero-cta">
          <a href="<?= LINK_MARCACAO ?>" target="_blank" rel="noopener" class="btn btn-primary">Marcar Consulta</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const detalhes = {
    consulta: "Avaliação completa da saúde oral, com diagnóstico e plano de tratamento personalizado para cada paciente.",
    limpeza: "Remoção profissional de tártaro e placa bacteriana, prevenindo cáries e doenças gengivais.",
    clareamento: "Procedimento estético seguro que devolve o brilho natural aos seus dentes.",
    ortodontia: "Correção do alinhamento dentário com aparelhos fixos, melhorando função e estética.",
    implantes: "Solução definitiva para substituir dentes perdidos, com aparência e função naturais.",
    extracoes: "Remoção de dentes danificados ou impactados com técnicas modernas e indolores.",
    canal: "Tratamento da polpa dentária infetada, salvando o dente e aliviando a dor.",
    proteses: "Próteses fixas ou removíveis que restauram a função mastigatória e o sorriso.",
    odontopediatria: "Atendimento especializado e acolhedor para crianças, num ambiente descontraído."
  };


// Lightbox de imagens dos serviços
  const lightbox = document.getElementById('imgLightbox');
  const lightboxImg = document.getElementById('imgLightboxImg');
  const lightboxCaption = document.getElementById('imgLightboxCaption');
  const lightboxClose = document.getElementById('imgLightboxClose');

  document.querySelectorAll('.servico-img-wrap').forEach(wrap => {
    wrap.addEventListener('click', function (e) {
      e.stopPropagation(); // não abre o modal de detalhes do card
      document.querySelectorAll('.servico-img-wrap').forEach(w => w.classList.remove('clicada'));
      this.classList.add('clicada');

      lightboxImg.src = this.getAttribute('data-lightbox-img');
      lightboxImg.alt = this.getAttribute('data-lightbox-title');
      lightboxCaption.textContent = this.getAttribute('data-lightbox-title');
      lightbox.classList.add('ativo');
    });
  });

  lightboxClose.addEventListener('click', () => lightbox.classList.remove('ativo'));
  lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.classList.remove('ativo'); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') lightbox.classList.remove('ativo'); });


  const modal = document.getElementById('servicoModal');
  const modalBody = document.getElementById('modalBody');
  const modalClose = document.getElementById('modalClose');

  document.querySelectorAll('#servicosGrid .service-card').forEach(card => {
    card.addEventListener('click', function () {
      const chave = this.getAttribute('data-modal');
      const titulo = this.querySelector('h3').textContent;
      modalBody.innerHTML = `<h3>${titulo}</h3><p>${detalhes[chave]}</p>`;
      modal.classList.add('ativo');
    });
  });

  modalClose.addEventListener('click', () => modal.classList.remove('ativo'));
  modal.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('ativo'); });
});
</script>

<!-- ================= LIGHTBOX DE IMAGEM ================= -->
<div class="img-lightbox-overlay" id="imgLightbox">
  <button class="img-lightbox-close" id="imgLightboxClose" aria-label="Fechar">&times;</button>
  <div class="img-lightbox-content">
    <img id="imgLightboxImg" src="" alt="">
    <p id="imgLightboxCaption"></p>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>