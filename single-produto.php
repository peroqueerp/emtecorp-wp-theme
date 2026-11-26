<?php get_header(); ?>

<?php while (have_posts()) : the_post();
  $eyebrow   = emtecorp_field('eyebrow', '', get_the_ID());
  $sub_menu  = emtecorp_field('subtitulo_menu', '', get_the_ID());
  $slides    = function_exists('get_field') ? get_field('hero_slides', get_the_ID()) : null;
  $spec1_l   = emtecorp_field('spec_1_label', 'Material', get_the_ID());
  $spec1_v   = emtecorp_field('spec_1_valor', '', get_the_ID());
  $spec2_l   = emtecorp_field('spec_2_label', 'Diâmetro', get_the_ID());
  $spec2_v   = emtecorp_field('spec_2_valor', '', get_the_ID());
  $spec3_l   = emtecorp_field('spec_3_label', 'Norma', get_the_ID());
  $spec3_v   = emtecorp_field('spec_3_valor', '', get_the_ID());
  $spec4_l   = emtecorp_field('spec_4_label', 'Certificação', get_the_ID());
  $spec4_v   = emtecorp_field('spec_4_valor', 'ISO 9001', get_the_ID());
  $cat_id    = function_exists('get_field') ? get_field('catalogo_relacionado', get_the_ID()) : null;
  $cat_pdf   = $cat_id ? (function_exists('get_field') ? get_field('pdf_file', $cat_id) : null) : null;
  $cat_href  = $cat_pdf ? (is_array($cat_pdf) ? $cat_pdf['url'] : $cat_pdf) : null;
  $wa_link   = emtecorp_wa_link();
  $thumb_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<section class="pagehero" aria-labelledby="prod-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol>
      <li><a href="<?php echo home_url('/'); ?>">Início</a></li>
      <li><a href="<?php echo home_url('/produtos/'); ?>">Produtos</a></li>
      <li><span aria-current="page"><?php the_title(); ?></span>
    </ol></nav>

    <div class="pagehero__grid">
      <div>
        <?php if ($eyebrow) : ?><span class="eyebrow"><?php echo esc_html($eyebrow); ?></span><?php endif; ?>
        <h1 id="prod-title"><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p class="pagehero__lead"><?php the_excerpt(); ?></p><?php endif; ?>
        <div class="hero__actions">
          <a class="btn btn--signal" href="<?php echo esc_url($wa_link); ?>?text=Olá, preciso de cotação de <?php echo rawurlencode(get_the_title()); ?>" target="_blank" rel="noopener">
            Pedir cotação <svg><use href="#i-arrow"/></svg>
          </a>
          <?php if ($cat_href) : ?>
          <a class="btn btn--ghost" href="<?php echo esc_url($cat_href); ?>" target="_blank" rel="noopener">
            <svg><use href="#i-download"/></svg> Catálogo PDF
          </a>
          <?php endif; ?>
        </div>
        <?php if ($spec1_v || $spec2_v || $spec3_v || $spec4_v) : ?>
        <dl class="hero__specs">
          <?php if ($spec1_v) : ?><div><dt><?php echo esc_html($spec1_l); ?></dt><dd><?php echo esc_html($spec1_v); ?></dd></div><?php endif; ?>
          <?php if ($spec2_v) : ?><div><dt><?php echo esc_html($spec2_l); ?></dt><dd><?php echo esc_html($spec2_v); ?></dd></div><?php endif; ?>
          <?php if ($spec3_v) : ?><div><dt><?php echo esc_html($spec3_l); ?></dt><dd><?php echo esc_html($spec3_v); ?></dd></div><?php endif; ?>
          <?php if ($spec4_v) : ?><div><dt><?php echo esc_html($spec4_l); ?></dt><dd><?php echo esc_html($spec4_v); ?></dd></div><?php endif; ?>
        </dl>
        <?php endif; ?>
      </div>

      <figure class="specimen reveal" style="margin:0">
        <?php if (!empty($slides)) : ?>
        <div class="specimen__media specimen__media--slide seg-slide" id="prod-slideshow">
          <?php $first = true; foreach ($slides as $img) :
            $url = is_array($img) ? ($img['sizes']['segment-hero'] ?? $img['url']) : wp_get_attachment_image_url($img, 'segment-hero');
          ?>
            <img class="is-photo<?php echo $first ? ' slide-active' : ''; ?>"
                 src="<?php echo esc_url($url); ?>"
                 alt="<?php echo esc_attr(is_array($img) ? ($img['alt'] ?? get_the_title()) : get_the_title()); ?>"
                 width="900" height="675" <?php echo $first ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
          <?php $first = false; endforeach; ?>
          <div class="slide-dots" id="prod-dots"></div>
        </div>
        <script>
        (function(){
          var el = document.getElementById('prod-slideshow');
          if (!el) return;
          var imgs = el.querySelectorAll('img.is-photo'), dots = document.getElementById('prod-dots'), cur = 0;
          imgs.forEach(function(_,i){ var b = document.createElement('button'); b.className='slide-dot'+(i===0?' dot-active':''); b.setAttribute('aria-label','Slide '+(i+1)); b.addEventListener('click',function(){ go(i); }); dots.appendChild(b); });
          function go(n){ imgs[cur].classList.remove('slide-active'); dots.children[cur].classList.remove('dot-active'); cur=n; imgs[cur].classList.add('slide-active'); dots.children[cur].classList.add('dot-active'); }
          var t = setInterval(function(){ go((cur+1)%imgs.length); }, 3000);
          el.addEventListener('mouseenter', function(){ clearInterval(t); });
        })();
        </script>
        <?php elseif ($thumb_url) : ?>
        <div class="specimen__media">
          <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php the_title_attribute(); ?>" width="900" height="675" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
        </div>
        <?php endif; ?>
        <dl>
          <?php if ($spec1_v) : ?><div><dt><?php echo esc_html($spec1_l); ?></dt><dd><?php echo esc_html($spec1_v); ?></dd></div><?php endif; ?>
          <?php if ($spec2_v) : ?><div><dt><?php echo esc_html($spec2_l); ?></dt><dd><?php echo esc_html($spec2_v); ?></dd></div><?php endif; ?>
          <?php if ($spec3_v) : ?><div><dt><?php echo esc_html($spec3_l); ?></dt><dd><?php echo esc_html($spec3_v); ?></dd></div><?php endif; ?>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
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
$rel_prods = get_posts(['post_type'=>'produto','posts_per_page'=>4,'post__not_in'=>[get_the_ID()],'orderby'=>'rand']);
if ($rel_prods) : ?>
<section class="section section--brand">
  <div class="container">
    <div class="section__head">
      <div><span class="eyebrow">Veja também</span><h2>Produtos <em>relacionados.</em></h2></div>
    </div>
    <div class="related related--wide">
      <?php foreach ($rel_prods as $rp) :
        $rthumb = get_the_post_thumbnail_url($rp->ID, 'large');
      ?>
      <a class="rel reveal" href="<?php echo esc_url(get_permalink($rp->ID)); ?>">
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
