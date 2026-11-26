</main>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="container">
    <div class="footer__top">

      <!-- SOBRE -->
      <div class="footer__about">
        <a class="brand brand--footer" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Emtecorp — Esferas e Componentes">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/assinatura-emtecorp.png"
               alt="Emtecorp — Esferas e Componentes"
               style="width:100%;max-width:780px;height:auto">
        </a>
        <p><?php echo emtecorp_opt('footer_descricao', 'Fundada em 1954 a Emtecorp é líder de mercado em esferas de aço. São mais de 70 anos de dedicação a todo setor industrial nacional. São mais de 300 toneladas de esferas em estoque, atendimento em todo Brasil e envio do seu pedido em até 24h.'); ?></p>
        <div class="social">
          <a href="<?php echo esc_url(emtecorp_opt('instagram_url','https://www.instagram.com/emtecorpesferas/')); ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-ig"/></svg></a>
          <a href="<?php echo esc_url(emtecorp_opt('facebook_url','https://www.facebook.com/emtecorp')); ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>
          <a href="<?php echo esc_url(emtecorp_opt('linkedin_url','https://www.linkedin.com/company/emtecorp-esferas-e-componentes-ltda/')); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><svg><use href="#i-in"/></svg></a>
          <a href="<?php echo esc_url(emtecorp_opt('youtube_url','https://www.youtube.com/channel/UC2EEiY6zUJo3d3WU9exhk3Q')); ?>" target="_blank" rel="noopener" aria-label="YouTube"><svg><use href="#i-yt"/></svg></a>
          <a href="<?php echo esc_url(emtecorp_opt('tiktok_url','https://www.tiktok.com/@emtecorp')); ?>" target="_blank" rel="noopener" aria-label="TikTok"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/></svg></a>
        </div>
      </div>

      <!-- PRODUTOS -->
      <div>
        <h4>Produtos</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/produtos/esferas-de-aco/')); ?>">Esferas de aço</a></li>
          <li><a href="<?php echo esc_url(home_url('/produtos/rolamentos/')); ?>">Rolamentos</a></li>
          <li><a href="<?php echo esc_url(home_url('/produtos/mancal-de-rolamento/')); ?>">Mancais</a></li>
          <li><a href="<?php echo esc_url(home_url('/produtos/microesferas-de-vidro/')); ?>">Microesferas de vidro</a></li>
          <li><a href="<?php echo esc_url(home_url('/produtos/imas-de-neodimio/')); ?>">Ímãs de neodímio</a></li>
          <li><a href="<?php echo esc_url(home_url('/produtos/bolas-para-moagem/')); ?>">Bolas para moagem</a></li>
        </ul>
      </div>

      <!-- EMPRESA -->
      <div>
        <h4>Empresa</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/empresa/')); ?>">Sobre a Emtecorp</a></li>
          <li><a href="<?php echo esc_url(home_url('/segmentos/')); ?>">Segmentos</a></li>
          <li><a href="<?php echo esc_url(home_url('/engenharia/')); ?>">Engenharia</a></li>
          <li><a href="<?php echo esc_url(home_url('/catalogos/')); ?>">Catálogos</a></li>
          <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
          <li><a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a></li>
          <li><a href="<?php echo esc_url(home_url('/informacoes/')); ?>">Informações</a></li>
          <li><a href="<?php echo esc_url(home_url('/contato/')); ?>">Contato</a></li>
          <li><a href="<?php echo esc_url(home_url('/mapa-site/')); ?>">Mapa do site</a></li>
        </ul>
      </div>

      <!-- CONTATO -->
      <div>
        <h4>Contato</h4>
        <ul>
          <li><a href="<?php echo esc_url(emtecorp_wa_link()); ?>" target="_blank" rel="noopener"><?php echo emtecorp_opt('telefone_exibicao','(16) 2111-3666'); ?></a></li>
          <li><a href="mailto:<?php echo esc_attr(emtecorp_opt('email','vendas2@emtecorp.com.br')); ?>"><?php echo emtecorp_opt('email','vendas2@emtecorp.com.br'); ?></a></li>
          <li><?php echo wp_kses_post(emtecorp_opt('endereco','R. Coelho Neto, 379<br>Campos Elísios · Ribeirão Preto/SP<br>CEP 14080-630')); ?></li>
          <li><?php echo emtecorp_opt('horario','Segunda a sexta, das 08:00 às 17:30'); ?></li>
        </ul>
      </div>

    </div><!-- /footer__top -->

    <div class="footer__bottom">
      <span>© <?php echo date('Y'); ?> <?php echo emtecorp_opt('razao_social', 'Emtecorp Esferas e Componentes Ltda'); ?>. Todos os direitos reservados.</span>
      <span class="mono"><?php echo emtecorp_opt('footer_tagline', 'EST. 1954 · RIBEIRÃO PRETO · BRASIL'); ?></span>
    </div>

    <div class="footer__giant" aria-hidden="true">EMTECORP</div>
  </div>
</footer>

<!-- WhatsApp flutuante -->
<a class="wa-float" href="<?php echo esc_url(emtecorp_wa_link()); ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
  <svg><use href="#i-wa"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
