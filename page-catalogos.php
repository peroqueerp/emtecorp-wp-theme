<?php
/*
 * Template Name: Catálogos
 */
get_header();

$todos = get_posts(['post_type'=>'catalogo','posts_per_page'=>-1,'orderby'=>'menu_order','order'=>'ASC']);
?>

<section class="pagehero" aria-labelledby="page-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Catálogos</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Edição 2026</span>
        <h1 id="page-title">Catálogos técnicos <em>em PDF.</em></h1>
        <p class="pagehero__lead">Tabelas de medidas, tolerâncias e aplicações para baixar e compartilhar com engenharia e suprimentos.</p>
        <dl class="hero__specs">
          <div><dt>Catálogos</dt><dd><?php echo count($todos); ?></dd></div>
          <div><dt>Formato</dt><dd>PDF</dd></div>
          <div><dt>Atualização</dt><dd>2026</dd></div>
          <div><dt>Download</dt><dd>Gratuito</dd></div>
        </dl>
      </div>

      <?php if (!empty($todos)) :
        $primeiro = $todos[0];
        $primeira_pdf = function_exists('get_field') ? get_field('pdf_file', $primeiro->ID) : null;
        $primeira_pdf_url = $primeira_pdf ? (is_array($primeira_pdf) ? $primeira_pdf['url'] : $primeira_pdf) : '#';
      ?>
      <figure class="specimen reveal" style="margin:0">
        <div class="specimen__media specimen__media--slide seg-slide" id="cat-slideshow" style="position:relative;overflow:hidden;cursor:pointer">
          <span class="specimen__tag" id="cat-tag">Edição 2026</span>
          <?php $first = true; foreach ($todos as $c) :
            $cover = get_the_post_thumbnail_url($c->ID, 'catalog-cover');
          ?>
            <?php if ($cover) : ?>
            <img class="is-photo<?php echo $first ? ' slide-active' : ''; ?>"
                 src="<?php echo esc_url($cover); ?>"
                 alt="<?php echo esc_attr($c->post_title); ?>"
                 width="800" height="800" <?php echo $first ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
            <?php endif; $first = false; endforeach; ?>
          <div class="slide-dots" id="cat-dots"></div>
          <a id="cat-link" href="<?php echo esc_url($primeira_pdf_url); ?>" target="_blank" rel="noopener" aria-label="Baixar catálogo"
             style="position:absolute;inset:0;z-index:3;display:flex;align-items:flex-end;justify-content:center;padding-bottom:48px;text-decoration:none">
            <span style="background:rgba(123,216,143,.92);color:#0b0f0d;font-weight:700;font-size:.78rem;letter-spacing:.08em;padding:7px 18px;border-radius:20px;display:flex;align-items:center;gap:6px;pointer-events:none">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>
              BAIXAR PDF
            </span>
          </a>
        </div>
        <dl>
          <div><dt>Catálogo</dt><dd id="cat-nome"><?php echo esc_html($primeiro->post_title); ?></dd></div>
          <div><dt>Dados</dt><dd>Catálogo oficial</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
          <div><dt>Edição</dt><dd>2026</dd></div>
        </dl>
      </figure>

      <script>
      (function(){
        var el   = document.getElementById('cat-slideshow');
        if (!el) return;
        var imgs = el.querySelectorAll('img.is-photo');
        var dots = document.getElementById('cat-dots');
        var nome = document.getElementById('cat-nome');
        var link = document.getElementById('cat-link');
        var catalogs = [
          <?php foreach ($todos as $c) :
            $pdf = function_exists('get_field') ? get_field('pdf_file', $c->ID) : null;
            $pdf_url = $pdf ? (is_array($pdf) ? $pdf['url'] : $pdf) : '#';
          ?>
          { nome: <?php echo json_encode($c->post_title); ?>, pdf: <?php echo json_encode($pdf_url); ?> },
          <?php endforeach; ?>
        ];
        var cur = 0;
        imgs.forEach(function(_, i){
          var b = document.createElement('button');
          b.className = 'slide-dot' + (i===0?' dot-active':'');
          b.setAttribute('aria-label','Slide '+(i+1));
          b.addEventListener('click', function(){ go(i); });
          dots.appendChild(b);
        });
        function go(n){
          imgs[cur].classList.remove('slide-active');
          dots.children[cur].classList.remove('dot-active');
          cur = n;
          imgs[cur].classList.add('slide-active');
          dots.children[cur].classList.add('dot-active');
          if (nome) nome.textContent = catalogs[cur].nome;
          if (link) link.href = catalogs[cur].pdf;
        }
        var t = setInterval(function(){ go((cur+1)%imgs.length); }, 3000);
        el.addEventListener('mouseenter', function(){ clearInterval(t); });
      })();
      </script>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section--brand">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Download gratuito</span><h2>Todos os catálogos <em>2026.</em></h2></div>
    </div>
    <div class="cat-grid">
      <?php foreach ($todos as $c) :
        $pdf   = function_exists('get_field') ? get_field('pdf_file', $c->ID) : null;
        $href  = $pdf ? (is_array($pdf) ? $pdf['url'] : $pdf) : '#';
        $cover = get_the_post_thumbnail_url($c->ID, 'catalog-cover');
        $sub   = function_exists('get_field') ? get_field('subtitulo', $c->ID) : '';
      ?>
        <a class="cat-card reveal" href="<?php echo esc_url($href); ?>" target="_blank" rel="noopener">
          <?php if ($cover) : ?>
          <div class="cat-card__cover"><img src="<?php echo esc_url($cover); ?>" alt="Capa <?php echo esc_attr($c->post_title); ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="cat-card__info">
            <strong><?php echo esc_html($c->post_title); ?></strong>
            <?php if ($sub) : ?><small><?php echo esc_html($sub); ?></small><?php endif; ?>
          </div>
          <span class="cat-card__btn"><svg><use href="#i-download"/></svg> Baixar PDF</span>
        </a>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
