<?php get_header(); ?>

<section class="pagehero" aria-labelledby="segs-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Segmentos</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Por segmento</span>
        <h1 id="segs-title">Componentes para <em>cada indústria.</em></h1>
        <p class="pagehero__lead">Esferas e componentes para automotivo, bicicletas, aeronáutica, médico e muito mais. Encontre a solução certa para o seu segmento.</p>
        <div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Pedir cotação <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo home_url('/produtos/'); ?>">Ver produtos</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section--brand" id="lista">
  <div class="container">
    <div class="mcards mcards--2">
      <?php
      $i = 0;
      if (have_posts()) : while (have_posts()) : the_post();
        $i++;
        $idx   = str_pad($i, 2, '0', STR_PAD_LEFT);
        $delay = number_format((($i - 1) % 3) * 0.06, 2);
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'segment-hero');
        $sub   = emtecorp_field('subtitulo_menu', '', get_the_ID());
        $rel   = function_exists('get_field') ? get_field('produtos_relacionados', get_the_ID()) : [];
        $itens = is_array($rel) ? count($rel) : 0;
        $desc  = get_the_excerpt();
      ?>
        <article class="mcard reveal" style="--d:<?php echo $delay; ?>s">
          <div class="mcard__media">
            <span class="mcard__idx"><?php echo $idx; ?></span>
            <?php if ($thumb) : ?><img class="is-photo" src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy"><?php endif; ?>
          </div>
          <div class="mcard__body">
            <h3><?php the_title(); ?></h3>
            <?php if ($desc) : ?><p><?php echo esc_html($desc); ?></p><?php endif; ?>
            <?php if ($sub || $itens) : ?>
            <dl>
              <?php if ($sub) : ?><dt>Foco</dt><dd><?php echo esc_html($sub); ?></dd><?php endif; ?>
              <?php if ($itens) : ?><dt>Itens</dt><dd><?php echo $itens; ?></dd><?php endif; ?>
            </dl>
            <?php endif; ?>
            <span class="link-arrow">Ver segmento <svg><use href="#i-arrow"/></svg></span>
          </div>
          <a class="cover" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>"></a>
        </article>
      <?php endwhile; endif; ?>
    </div>
    <?php the_posts_pagination(['mid_size'=>2,'prev_text'=>'← Anterior','next_text'=>'Próxima →']); ?>
  </div>
</section>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
