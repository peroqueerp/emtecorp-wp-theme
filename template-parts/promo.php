<?php
/**
 * Carrossel de banners (Promo). Alimentado pelo post type "banner" quando disponível.
 * Fallback: slides estáticos do site v3.
 */
$base = home_url('/');
$img  = $base . 'imagens/';
$dou  = $base . 'doutor/uploads/6/';
?>
  <section class="promo" aria-labelledby="promo-title">
    <div class="container">
      <h2 class="sr-only" id="promo-title">Destaques e lançamentos</h2>
      <div class="promo__frame" data-carousel data-interval="6500" role="region" aria-roledescription="carrossel" aria-label="Destaques Emtecorp">
        <div class="promo__track">

          <article class="promo__slide promo__slide--bare is-active" role="group" aria-roledescription="slide" aria-label="1 de 7">
            <div class="promo__media">
              <picture>
                <source srcset="<?php echo esc_url($img.'estoque-emtecorp.webp'); ?>" type="image/webp">
                <img src="<?php echo esc_url($img.'estoque-emtecorp.jpg'); ?>" alt="Galpão e estoque da Emtecorp em Ribeirão Preto">
              </picture>
            </div>
            <div class="promo__body">
              <span class="promo__tag">Desde 1954 · 3ª geração</span>
              <h3><em>70 anos</em> ao lado da indústria brasileira.</h3>
              <p>O maior estoque de esferas, envio em até 24 h e atendimento para todo o Brasil — com a confiança de quem está na terceira geração.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/empresa/')); ?>">Nossa história <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url($base.'pdf/2026/portfolio-produtos-emtecorp-2026.pdf'); ?>" target="_blank" rel="noopener"><svg><use href="#i-download"/></svg> Portfólio 2026</a>
              </div>
            </div>
          </article>

          <article class="promo__slide promo__slide--bare" role="group" aria-roledescription="slide" aria-label="2 de 7">
            <div class="promo__media">
              <img src="<?php echo esc_url($dou.'blog/2026/03/blog-esfera-de-alta-precisao-esferas-g10-esferas-zeradas-e-a-lideranca-da-emtecorp-em-esferas-tecnicas-d77f46174b.png'); ?>" alt="Esfera de aço sendo medida com micrômetro" loading="lazy" style="object-position:70% 50%">
            </div>
            <div class="promo__body">
              <span class="promo__tag">Precisão AFBMA · ISO 9001</span>
              <h3>Esferas do <em>G10 ao G2000</em>, medidas que você pode especificar.</h3>
              <p>De 1 a 127 mm em cromo, carbono, inox e tungstênio, com tabela de tolerâncias para acertar o grau na primeira compra.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/produtos/esferas-de-aco/aco-cromo/')); ?>#precisao">Ver tolerâncias <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url(home_url('/produtos/esferas-de-aco/')); ?>">Todas as esferas</a>
              </div>
            </div>
          </article>

          <article class="promo__slide" role="group" aria-roledescription="slide" aria-label="3 de 7">
            <div class="promo__media">
              <img src="<?php echo esc_url($img.'segmentos/segmento-polimento.jpg'); ?>" alt="Esferas e mídias de aço inox 304 para polimento" loading="lazy">
            </div>
            <div class="promo__body">
              <span class="promo__tag">Lançamento · Polimento</span>
              <h3>Polimento e vibroacabamento <em>sem contaminação</em>.</h3>
              <p>Esferas, mídias e satélites em inox 304 de 1 a 6,35 mm, além de esferas de vidro para tamboreador.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/produtos/polimento/')); ?>">Conhecer a linha <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url($base.'pdf/2026/catalogo-polimento-emtecorp-2026.pdf'); ?>" target="_blank" rel="noopener"><svg><use href="#i-download"/></svg> Catálogo 2026</a>
              </div>
            </div>
          </article>

          <article class="promo__slide" role="group" aria-roledescription="slide" aria-label="4 de 7">
            <div class="promo__media">
              <img src="<?php echo esc_url($dou.'produtos/2025/06/cover-mancal-de-rolamento-edf7581faf.png'); ?>" alt="Mancais de rolamento FANN" loading="lazy">
            </div>
            <div class="promo__body">
              <span class="promo__tag">Linha FANN · Mancais</span>
              <h3>Mancais UCP, UCF e UCFL <em>a pronta-entrega</em>.</h3>
              <p>Para eixos de 17 a 50,8 mm, com rolamento incorporado e certificação ISO 9001. Monte hoje, sem esperar importação.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/produtos/mancal-de-rolamento/')); ?>">Ver modelos <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url($base.'pdf/2026/catalogo-mancal-emtecorp-2026.pdf'); ?>" target="_blank" rel="noopener"><svg><use href="#i-download"/></svg> Catálogo 2026</a>
              </div>
            </div>
          </article>

          <article class="promo__slide promo__slide--bare" role="group" aria-roledescription="slide" aria-label="5 de 7">
            <div class="promo__media">
              <img src="<?php echo esc_url($img.'segmentos/segmento-terras-raras.jpg'); ?>" alt="Ímãs de neodímio em disco e bloco" loading="lazy">
            </div>
            <div class="promo__body">
              <span class="promo__tag">Ímãs de neodímio · N35</span>
              <h3>Força máxima, <em>banho de níquel</em> e qualquer quantidade.</h3>
              <p>Discos, blocos, ímãs com furo e modelos para pesca magnética que sustentam até 250 kg.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/produtos/imas-de-neodimio/')); ?>">Ver tabela de força <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url($base.'pdf/2026/catalogo-imas-neodimio-emtecorp-2026.pdf'); ?>" target="_blank" rel="noopener"><svg><use href="#i-download"/></svg> Catálogo 2026</a>
              </div>
            </div>
          </article>

          <article class="promo__slide" role="group" aria-roledescription="slide" aria-label="6 de 7">
            <div class="promo__media">
              <img src="<?php echo esc_url($dou.'blog/2025/09/blog-esferas-de-vidro-aplicacoes-industriais-vantagens-e-diferenciais-emtecorp-162c51ad33.png'); ?>" alt="Esferas de vidro maciças" loading="lazy" style="object-position:30% 50%">
            </div>
            <div class="promo__body">
              <span class="promo__tag">Nova linha · Esferas de vidro</span>
              <h3>Esferas de vidro maciças, <em>quimicamente inertes</em>.</h3>
              <p>De 1,5 a 5 mm para polimento suave, esterilização, moagem e dispersão de pigmentos.</p>
              <div class="promo__actions">
                <a class="btn btn--signal" href="<?php echo esc_url(home_url('/produtos/esferas-de-vidro/')); ?>">Conhecer a linha <svg><use href="#i-arrow"/></svg></a>
                <a class="btn btn--ghost" href="<?php echo esc_url($base.'pdf/2026/catalogo-esferas-de-vidro-emtecorp-2026.pdf'); ?>" target="_blank" rel="noopener"><svg><use href="#i-download"/></svg> Catálogo 2026</a>
              </div>
            </div>
          </article>

          <article class="promo__slide promo__slide--bare promo__slide--video" role="group" aria-roledescription="slide" aria-label="7 de 7">
            <div class="promo__media promo__media--video">
              <iframe src="https://www.youtube.com/embed/QHbNrsntehM?autoplay=1&mute=1&loop=1&playlist=QHbNrsntehM&controls=0&rel=0&showinfo=0&modestbranding=1" title="Esferas de aço Emtecorp" allow="autoplay; encrypted-media" allowfullscreen loading="lazy"></iframe>
            </div>
          </article>

        </div>

        <div class="promo__nav">
          <div class="promo__tabs" role="tablist" aria-label="Escolher destaque">
            <button type="button" role="tab" aria-selected="true"><span>Estoque</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Precisão G10–G2000</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Polimento</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Mancais FANN</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Ímãs N35</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Esferas de vidro</span><i></i></button>
            <button type="button" role="tab" aria-selected="false" tabindex="-1"><span>Vídeo</span><i></i></button>
          </div>
          <div class="promo__ctrl">
            <span class="promo__count mono" aria-hidden="true"><b>01</b> / 07</span>
            <button type="button" class="promo__btn" data-dir="-1" aria-label="Destaque anterior"><svg><use href="#i-left"/></svg></button>
            <button type="button" class="promo__btn" data-play aria-label="Pausar rotação"><svg class="i-pause" viewBox="0 0 24 24"><path fill="currentColor" d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg><svg class="i-play" viewBox="0 0 24 24"><path fill="currentColor" d="M8 5v14l11-7z"/></svg></button>
            <button type="button" class="promo__btn" data-dir="1" aria-label="Próximo destaque"><svg><use href="#i-right"/></svg></button>
          </div>
        </div>
      </div>
    </div>
  </section>
