<?php get_header(); ?>

<section class="pagehero" aria-labelledby="blog-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Blog</span></li></ol></nav>
    <div>
      <span class="eyebrow">Conteúdo técnico</span>
      <h1 id="blog-title">Blog <em>Emtecorp.</em></h1>
      <p class="pagehero__lead">Guias técnicos, comparativos de materiais e dicas de aplicação para engenheiros e compradores industriais.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="posts posts--grid">
      <?php if (have_posts()) : while (have_posts()) : the_post();
        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'blog-thumb');
        $cats  = get_the_category();
      ?>
        <a class="post reveal" href="<?php the_permalink(); ?>">
          <?php if ($thumb) : ?>
          <div class="post__img"><img src="<?php echo esc_url($thumb); ?>" alt="" loading="lazy"></div>
          <?php endif; ?>
          <div>
            <div class="post__meta">
              <?php if ($cats) : ?><b><?php echo esc_html($cats[0]->name); ?></b><?php endif; ?>
              <span><?php echo get_the_date('d \d\e F \d\e Y'); ?></span>
            </div>
            <h3 style="margin-top:10px"><?php the_title(); ?></h3>
          </div>
        </a>
      <?php endwhile; endif; ?>
    </div>
    <?php the_posts_pagination(['mid_size'=>2,'prev_text'=>'← Artigos anteriores','next_text'=>'Próximos artigos →']); ?>
  </div>
</section>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
