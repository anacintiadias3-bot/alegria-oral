<?php require_once __DIR__ . '/config.php'; ?>
<footer class="site-footer">
    <div class="pattern-layer" data-parallax aria-hidden="true"></div>
    <div class="pattern-shapes" aria-hidden="true">
      <span class="pattern-shape s1"></span>
      <span class="pattern-shape s2"></span>
      <span class="pattern-shape s3"></span>
    </div>
    <div class="container footer-grid">
      <div class="footer-brand">
        <span class="logo-text light"><?= CLINICA_NOME ?></span>
        <p><?= CLINICA_SLOGAN ?>.</p>
        <div class="social-links">
          <a href="<?= LINK_FACEBOOK ?>" target="_blank" rel="noopener" aria-label="Facebook">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14C17.17 2.1 15.95 2 14.66 2 11.95 2 10 3.66 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
          </a>
          <a href="<?= LINK_INSTAGRAM ?>" target="_blank" rel="noopener" aria-label="Instagram">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.2c3.2 0 3.6 0 4.85.07 1.17.05 2.1.25 2.6.45.65.25 1.1.55 1.6 1.05.5.5.8.95 1.05 1.6.2.5.4 1.43.45 2.6.07 1.25.07 1.65.07 4.85s0 3.6-.07 4.85c-.05 1.17-.25 2.1-.45 2.6-.25.65-.55 1.1-1.05 1.6-.5.5-.95.8-1.6 1.05-.5.2-1.43.4-2.6.45-1.25.07-1.65.07-4.85.07s-3.6 0-4.85-.07c-1.17-.05-2.1-.25-2.6-.45-.65-.25-1.1-.55-1.6-1.05-.5-.5-.8-.95-1.05-1.6-.2-.5-.4-1.43-.45-2.6C2.2 15.6 2.2 15.2 2.2 12s0-3.6.07-4.85c.05-1.17.25-2.1.45-2.6.25-.65.55-1.1 1.05-1.6.5-.5.95-.8 1.6-1.05.5-.2 1.43-.4 2.6-.45C8.4 2.2 8.8 2.2 12 2.2zm0 1.8c-3.15 0-3.52 0-4.76.07-.96.04-1.48.2-1.83.34-.46.18-.79.4-1.13.74-.34.34-.56.67-.74 1.13-.14.35-.3.87-.34 1.83C3.13 8.85 3.13 9.22 3.13 12s0 3.15.07 4.4c.04.95.2 1.47.34 1.82.18.46.4.79.74 1.13.34.34.67.56 1.13.74.35.14.87.3 1.83.34C8.48 20.5 8.85 20.5 12 20.5s3.52 0 4.76-.07c.96-.04 1.48-.2 1.83-.34.46-.18.79-.4 1.13-.74.34-.34.56-.67.74-1.13.14-.35.3-.87.34-1.82.07-1.25.07-1.62.07-4.4s0-3.15-.07-4.4c-.04-.96-.2-1.48-.34-1.83a3.04 3.04 0 00-.74-1.13 3.04 3.04 0 00-1.13-.74c-.35-.14-.87-.3-1.83-.34C15.52 4 15.15 4 12 4zm0 3.4a4.6 4.6 0 110 9.2 4.6 4.6 0 010-9.2zm0 1.8a2.8 2.8 0 100 5.6 2.8 2.8 0 000-5.6zm4.8-2a1.08 1.08 0 110 2.16 1.08 1.08 0 010-2.16z"/></svg>
          </a>
          <a href="<?= LINK_WHATSAPP ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.35A10 10 0 1012 2zm0 1.8a8.2 8.2 0 014.9 14.8l-.35.26.32 1.9-1.94-.5-.32.2a8.2 8.2 0 11-2.6-16.66zm-3.2 4.4c-.2 0-.5.02-.77.32-.26.3-1 1-1 2.4s1.03 2.8 1.17 3c.15.2 2.03 3.2 5 4.36 2.47.96 2.97.77 3.5.72.55-.05 1.75-.72 2-1.4.24-.7.24-1.28.17-1.4-.07-.13-.27-.2-.55-.35-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.24-.46-2.37-1.47-.87-.78-1.47-1.74-1.64-2.04-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.53.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.66-.94-2.27-.24-.58-.5-.5-.67-.5z"/></svg>
          </a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Navegação</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/sobre.php">Sobre Nós</a></li>
          <li><a href="<?= BASE_URL ?>/servicos.php">Serviços</a></li>
          <li><a href="<?= BASE_URL ?>/galeria.php">Galeria</a></li>
          <li><a href="<?= BASE_URL ?>/faq.php">Perguntas Frequentes</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Horário</h4>
        <p><?= CLINICA_HORARIO_SEMANA ?></p>
        <p><?= CLINICA_HORARIO_SABADO ?></p>
      </div>

<div class="footer-col">
  <h4>Contactos</h4>
  <p><a href="https://www.google.com/maps?q=-16.141827680638762,33.62524646984858&z=18" target="_blank" rel="noopener"><?= CLINICA_ENDERECO ?></a></p>
  <p><a href="tel:<?= CLINICA_TELEFONE_LINK ?>"><?= CLINICA_TELEFONE ?></a></p>
  <p><a href="mailto:<?= CLINICA_EMAIL ?>"><?= CLINICA_EMAIL ?></a></p>
</div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <p>&copy; <?= date('Y') ?> <?= CLINICA_NOME ?>. Todos os direitos reservados.</p>
      </div>
    </div>
  </footer>

  <div class="fab-menu" id="fabMenu">
  <div class="fab-options" id="fabOptions">
    <a href="<?= LINK_WHATSAPP ?>" target="_blank" rel="noopener" class="fab-option fab-whatsapp">
      <span class="fab-option-label">WhatsApp</span>
      <span class="fab-option-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.35A10 10 0 1012 2zm0 1.8a8.2 8.2 0 014.9 14.8l-.35.26.32 1.9-1.94-.5-.32.2a8.2 8.2 0 11-2.6-16.66zm-3.2 4.4c-.2 0-.5.02-.77.32-.26.3-1 1-1 2.4s1.03 2.8 1.17 3c.15.2 2.03 3.2 5 4.36 2.47.96 2.97.77 3.5.72.55-.05 1.75-.72 2-1.4.24-.7.24-1.28.17-1.4-.07-.13-.27-.2-.55-.35-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.24-.46-2.37-1.47-.87-.78-1.47-1.74-1.64-2.04-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.53.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.66-.94-2.27-.24-.58-.5-.5-.67-.5z"/></svg>
      </span>
    </a>

    <a href="tel:<?= CLINICA_TELEFONE_LINK ?>" class="fab-option fab-call">
      <span class="fab-option-label">Ligar</span>
      <span class="fab-option-icon">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.12.9.32 1.78.6 2.63a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.45-1.45a2 2 0 012.11-.45c.85.28 1.73.48 2.63.6A2 2 0 0122 16.92z"/></svg>
      </span>
    </a>

   <a href="https://www.google.com/maps?q=-16.141827680638762,33.62524646984858&z=18" target="_blank" rel="noopener" class="fab-option fab-map">
      <span class="fab-option-label">Google Maps</span>
      <span class="fab-option-icon">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
      </span>
    </a>
  </div>

  <button class="fab-main" id="fabMainBtn" aria-label="Abrir opções de contacto" aria-expanded="false">
    <svg class="fab-icon-plus" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
  </button>
</div>

  <script src="<?= BASE_URL ?>/js/main.js?v=<?= @filemtime(__DIR__ . '/../js/main.js') ?: time() ?>"></script>
</body>
</html>
