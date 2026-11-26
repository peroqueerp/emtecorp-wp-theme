<?php get_header(); ?>

<?php while (have_posts()) : the_post();
  $eyebrow  = emtecorp_field('eyebrow', '', get_the_ID());
  $slides   = function_exists('get_field') ? get_field('hero_slides', get_the_ID()) : null;
  $prod_ids = function_exists('get_field') ? get_field('produtos_relacionados', get_the_ID()) : null;
  $thumb_url= get_the_post_thumbnail_url(get_the_ID(), 'full');
  $wa_link  = emtecorp_wa_link();
?>

<section class="pagehero" aria-labelledby="seg-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol>
      <li><a href="<?php echo home_url('/'); ?>">Início</a></li>
      <li><a href="<?php echo home_url('/segmentos/'); ?>">Segmentos</a></li>
      <li><span aria-current="page"><?php the_title(); ?></span></li>
    </ol></nav>

    <div class="pagehero__grid">
      <div>
        <?php if ($eyebrow) : ?><span class="eyebrow"><?php echo esc_html($eyebrow); ?></span><?php endif; ?>
        <h1 id="seg-title"><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p class="pagehero__lead"><?php the_excerpt(); ?></p><?php endif; ?>
        <div class="hero__actions">
          <a class="btn btn--signal" href="<?php echo esc_url($wa_link); ?>?text=Olá, preciso de componentes para <?php echo rawurlencode(get_the_title()); ?>" target="_blank" rel="noopener">
            Pedir cotação <svg><use href="#i-arrow"/></svg>
          </a>
          <a class="btn btn--ghost" href="<?php echo home_url('/produtos/'); ?>">Ver produtos</a>
        </div>
      </div>

      <figure class="specimen reveal" style="margin:0">
        <?php if (!empty($slides)) : ?>
        <div class="specimen__media specimen__media--slide seg-slide" id="seg-slideshow">
          <?php $first = true; foreach ($slides as $img) :
            $url = is_array($img) ? ($img['sizes']['segment-hero'] ?? $img['url']) : wp_get_attachment_image_url($img, 'segment-hero');
          ?>
            <img class="is-photo<?php echo $first ? ' slide-active' : ''; ?>"
                 src="<?php echo esc_url($url); ?>"
                 alt="<?php echo esc_attr(is_array($img) ? ($img['alt'] ?? get_the_title()) : get_the_title()); ?>"
                 width="900" height="675" <?php echo $first ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
          <?php $first = false; endforeach; ?>
          <div class="slide-dots" id="seg-dots"></div>
        </div>
        <script>
        (function(){
          var el = document.getElementById('seg-slideshow');
          if (!el) return;
          var imgs = el.querySelectorAll('img.is-photo'), dots = document.getElementById('seg-dots'), cur = 0;
          imgs.forEach(function(_,i){ var b = document.createElement('button'); b.className='slide-dot'+(i===0?' dot-active':''); b.setAttribute('aria-label','Slide '+(i+1)); b.addEventListener('click',function(){ go(i); }); dots.appendChild(b); });
          function go(n){ imgs[cur].classList.remove('slide-active'); dots.children[cur].classList.remove('dot-active'); cur=n; imgs[cur].classList.add('slide-active'); dots.children[cur].classList.add('dot-active'); }
          var t = setInterval(function(){ go((cur+1)%imgs.length); }, 3000);
          el.addEventListener('mouseenter', function(){ clearInterval(t); });
        })();
        </script>
        <?php else :
          $_seg_img = $thumb_url ?: wp_get_attachment_image_url(119, 'full');
        ?>
        <div class="specimen__media">
          <img src="<?php echo esc_url($_seg_img); ?>" alt="<?php the_title_attribute(); ?>" width="900" height="675" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
        </div>
        <?php endif; ?>
        <dl>
          <div><dt>Segmento</dt><dd><?php the_title(); ?></dd></div>
          <div><dt>Estoque</dt><dd>Pronta entrega</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
          <div><dt>Atendimento</dt><dd>Nacional</dd></div>
        </dl>
      </figure>
    </div>
  </div>
</section>

<?php if (get_the_content()) : ?>
<section class="section">
  <div class="container prose">
    <?php the_content(); ?>
  </div>
</section>
<?php endif; ?>

<?php
$mcard_prods = [];
if (!empty($prod_ids)) {
    $mcard_prods = get_posts(['post_type'=>'produto','post__in'=>is_array($prod_ids) ? $prod_ids : [$prod_ids],'orderby'=>'post__in','posts_per_page'=>-1]);
} else {
    $mcard_prods = get_posts(['post_type'=>'produto','posts_per_page'=>8,'orderby'=>'menu_order','order'=>'ASC']);
}
if ($mcard_prods) : ?>
<section class="section section--brand">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Componentes para este segmento</span><h2>Produtos <em>disponíveis.</em></h2></div>
    </div>
    <div class="mcards">
      <?php foreach ($mcard_prods as $p) :
        $pthumb = get_the_post_thumbnail_url($p->ID, 'large');
        $psub   = emtecorp_field('subtitulo_menu', '', $p->ID);
      ?>
      <article class="mcard reveal">
        <div class="mcard__media"><?php if ($pthumb) : ?><img class="is-photo" src="<?php echo esc_url($pthumb); ?>" alt="<?php echo esc_attr($p->post_title); ?>" loading="lazy"><?php endif; ?></div>
        <div class="mcard__body">
          <h3><?php echo esc_html($p->post_title); ?></h3>
          <?php if ($psub) : ?><p><?php echo esc_html($psub); ?></p><?php endif; ?>
          <span class="link-arrow">Ver detalhes <svg><use href="#i-arrow"/></svg></span>
        </div>
        <a class="cover" href="<?php echo esc_url(get_permalink($p->ID)); ?>" aria-label="<?php echo esc_attr($p->post_title); ?>"></a>
      </article>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FAQ -->
<section class="section section--white" id="faq" aria-labelledby="faq-title">
  <div class="container split">
    <div>
      <span class="eyebrow">Perguntas frequentes</span>
      <h2 id="faq-title" style="font-size:var(--fs-h2);margin-top:18px;max-width:14ch">Dúvidas do segmento <?php the_title(); ?>.</h2>
      <p style="margin-top:20px;max-width:44ch">Não encontrou sua resposta? Nosso time técnico responde pelo WhatsApp de segunda a sexta, das 08:00 às 17:30.</p>
    </div>
    <div class="faq">
      <details open><summary>Vocês atendem o meu segmento com condições especiais?</summary><p>Sim. Para indústrias, revendas e distribuidores, oferecemos compra programada — você agenda os pedidos e ganha descontos — e descontos por volume.</p></details>
      <details><summary>Qual o prazo de entrega?</summary><p>Itens em estoque são enviados em até 24 h para todo o Brasil.</p></details>
      <details><summary>Os produtos têm certificação?</summary><p>Sim. Os produtos da Emtecorp têm certificação de qualidade ISO 9001; as esferas de aço também têm ISO/TS 16949:2009.</p></details>
      <details><summary>Vocês atendem indústria e revenda?</summary><p>Sim. Atendemos indústrias, revendas e equipes de manutenção em todo o Brasil, com envio imediato em até 1 dia útil para itens em estoque. Com a compra programada, você agenda seus pedidos e ganha descontos por volume.</p></details>
    </div>
  </div>
</section>

<!-- Linhas relacionadas -->
<?php
$rel_prods = !empty($prod_ids)
    ? get_posts(['post_type'=>'produto','post__in'=>is_array($prod_ids)?$prod_ids:[$prod_ids],'orderby'=>'post__in','posts_per_page'=>4])
    : get_posts(['post_type'=>'produto','posts_per_page'=>4,'orderby'=>'menu_order','order'=>'ASC']);
if ($rel_prods) : ?>
<section class="section" aria-labelledby="rel-title" style="padding-block:clamp(56px,6vw,96px)">
  <div class="container">
    <div class="related-head">
      <h2 id="rel-title">Linhas relacionadas</h2>
      <a class="link-arrow" href="<?php echo esc_url(home_url('/produtos/')); ?>">Todos os produtos <svg><use href="#i-arrow"/></svg></a>
    </div>
    <div class="related">
      <?php foreach ($rel_prods as $rp) :
        $rthumb = get_the_post_thumbnail_url($rp->ID, 'large');
      ?>
      <a class="rel" href="<?php echo esc_url(get_permalink($rp->ID)); ?>">
        <span class="rel__media"><?php if ($rthumb) : ?><img class="is-photo" src="<?php echo esc_url($rthumb); ?>" alt="" loading="lazy"><?php endif; ?></span>
        <span><?php echo esc_html($rp->post_title); ?> <svg><use href="#i-arrow"/></svg></span>
      </a>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php endwhile; ?>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
