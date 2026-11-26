<?php get_header(); ?>

<section class="pagehero" aria-labelledby="prods-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Produtos</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Linha completa</span>
        <h1 id="prods-title">Esferas, rolamentos e <em>componentes industriais.</em></h1>
        <p class="pagehero__lead">Estoque próprio em Ribeirão Preto/SP com pronta entrega para todo o Brasil. Certificação ISO 9001 e mais de 72 anos de experiência.</p>
        <div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Pedir cotação <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo home_url('/catalogos/'); ?>">Ver catálogos PDF</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="mcards">
      <?php $i = 0; if (have_posts()) : while (have_posts()) : the_post();
        $i++;
        $idx   = str_pad($i, 2, '0', STR_PAD_LEFT);
        $delay = number_format((($i - 1) % 3) * 0.06, 2);
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
        $desc  = get_the_excerpt();
        $sub   = emtecorp_field('subtitulo_menu', '', get_the_ID());
      ?>
        <article class="mcard reveal" style="--d:<?php echo $delay; ?>s">
          <div class="mcard__media">
            <span class="mcard__idx"><?php echo $idx; ?></span>
            <?php if ($thumb) : ?><img class="is-photo" src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy"><?php endif; ?>
          </div>
          <div class="mcard__body">
            <h3><?php the_title(); ?></h3>
            <?php if ($desc) : ?><p><?php echo esc_html($desc); ?></p><?php endif; ?>
            <?php if ($sub) : ?><dl><dt>Linha</dt><dd><?php echo esc_html($sub); ?></dd></dl><?php endif; ?>
            <span class="link-arrow">Ver linha <svg><use href="#i-arrow"/></svg></span>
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
