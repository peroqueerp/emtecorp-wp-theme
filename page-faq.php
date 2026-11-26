<?php
/*
 * Template Name: FAQ
 */
get_header();

$hero_img = function_exists('get_field') ? get_field('faq_hero_imagem') : null;
$hero_src = $hero_img ? (is_array($hero_img) ? $hero_img['url'] : $hero_img) : emtecorp_theme_img('informacoes/esferas-de-aco-emtecorp.png');

$faqs = [];
for ($i = 1; $i <= 10; $i++) {
    $p = function_exists('get_field') ? get_field("faq_q{$i}_pergunta") : '';
    $r = function_exists('get_field') ? get_field("faq_q{$i}_resposta") : '';
    if ($p) $faqs[] = ['p' => $p, 'r' => $r];
}

if (empty($faqs)) {
    $faqs = [
        ['p'=>'Qual o prazo de entrega para todo o Brasil?','r'=>'Trabalhamos com envio imediato em até 1 dia útil após a confirmação do pedido. Para capitais, o prazo médio é de 3 a 5 dias úteis. Para o interior e demais regiões, consulte nosso time comercial.'],
        ['p'=>'Vocês emitem nota fiscal eletrônica?','r'=>'Sim. Todos os nossos pedidos são acompanhados de Nota Fiscal Eletrônica (NF-e). Atendemos empresas de todos os portes, com CNPJ ativo.'],
        ['p'=>'Quais materiais de esferas vocês trabalham?','r'=>'Trabalhamos com esferas de aço cromo (SAE 52100), aço carbono, aço inoxidável (AISI 304 e 316), tungstênio, cobre, alumínio, latão, titânio, vidro e cerâmica. Consulte disponibilidade para outros materiais.'],
        ['p'=>'Qual o diâmetro mínimo e máximo disponível?','r'=>'Nosso estoque cobre diâmetros de 0,5 mm a 100 mm nas linhas mais comuns. Para diâmetros fora deste range, consulte disponibilidade e prazo de importação.'],
        ['p'=>'Vocês trabalham com clientes pessoa física?','r'=>'Atendemos preferencialmente empresas (CNPJ). Para pedidos de pessoa física, entre em contato para verificar possibilidade conforme o volume e produto solicitado.'],
        ['p'=>'Como funciona o processo de cotação?','r'=>'Envie sua solicitação pelo WhatsApp ou pelo formulário do site informando: produto, diâmetro, material, grau de precisão (quando aplicável) e quantidade. Retornamos com proposta em até 2 horas no horário comercial.'],
        ['p'=>'Vocês possuem certificação de qualidade?','r'=>'Sim. A Emtecorp possui certificação ISO 9001, garantindo padrão de qualidade em todos os processos, desde a seleção de fornecedores até a expedição dos pedidos.'],
        ['p'=>'Qual o pedido mínimo?','r'=>'O pedido mínimo varia por produto. Entre em contato para verificar a quantidade mínima do item desejado. Para itens em estoque, geralmente não há pedido mínimo restritivo.'],
    ];
}
?>

<section class="pagehero" aria-labelledby="faq-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">FAQ</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Perguntas frequentes</span>
        <h1 id="faq-title">Dúvidas sobre nossos <em>produtos e serviços.</em></h1>
        <p class="pagehero__lead">Encontre respostas sobre materiais, prazos, pedido mínimo, certificação e mais. Não achou? Fale com nosso time.</p>
        <div class="hero__actions">
          <a class="btn btn--signal" href="#cotacao">Falar com especialista <svg><use href="#i-arrow"/></svg></a>
          <a class="btn btn--ghost" href="<?php echo home_url('/catalogos/'); ?>">Ver catálogos</a>
        </div>
      </div>
      <figure class="specimen reveal" style="margin:0">
        <div class="specimen__media" style="overflow:hidden">
          <img src="<?php echo esc_url($hero_src); ?>" alt="Esferas de aço Emtecorp" width="900" height="675" fetchpriority="high" style="width:100%;height:100%;object-fit:cover">
        </div>
        <dl>
          <div><dt>Atendimento</dt><dd>Seg–Sex 08–17:30</dd></div>
          <div><dt>Resposta</dt><dd>Em até 2 horas</dd></div>
          <div><dt>Certificação</dt><dd>ISO 9001</dd></div>
          <div><dt>Fundação</dt><dd>1954</dd></div>
        </dl>
      </figure>
    </div>
  </div>
</section>

<section class="section" aria-label="Perguntas e respostas">
  <div class="container">
    <div class="faq-grid">
      <dl class="faq-list">
        <?php foreach ($faqs as $i => $faq) : ?>
        <div class="faq-item">
          <dt>
            <button class="faq-btn" aria-expanded="false" aria-controls="faq-answer-<?php echo $i; ?>" id="faq-q-<?php echo $i; ?>">
              <?php echo esc_html($faq['p']); ?>
              <svg class="faq-icon" aria-hidden="true"><use href="#i-chevron"/></svg>
            </button>
          </dt>
          <dd class="faq-answer" id="faq-answer-<?php echo $i; ?>" role="region" aria-labelledby="faq-q-<?php echo $i; ?>" hidden>
            <p><?php echo wp_kses_post($faq['r']); ?></p>
          </dd>
        </div>
        <?php endforeach; ?>
      </dl>

      <aside class="faq-aside">
        <div class="faq-contact-card">
          <span class="eyebrow">Não encontrou?</span>
          <h2>Fale com nosso time técnico.</h2>
          <p>Nossos especialistas estão disponíveis para esclarecer dúvidas técnicas e comerciais.</p>
          <a href="<?php echo esc_url(emtecorp_wa_link()); ?>?text=Olá, tenho uma dúvida" target="_blank" rel="noopener" class="btn btn--signal btn--full">
            <svg><use href="#i-whatsapp"/></svg> WhatsApp
          </a>
          <a href="mailto:<?php echo esc_attr(emtecorp_opt('email','vendas2@emtecorp.com.br')); ?>" class="btn btn--ghost btn--full" style="margin-top:8px">
            Enviar e-mail
          </a>
        </div>
      </aside>
    </div>
  </div>
</section>

<script>
(function(){
  document.querySelectorAll('.faq-btn').forEach(function(btn){
    btn.addEventListener('click', function(){
      var expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', !expanded);
      var ans = document.getElementById(btn.getAttribute('aria-controls'));
      if (ans) expanded ? ans.setAttribute('hidden','') : ans.removeAttribute('hidden');
    });
  });
})();
</script>

<?php get_template_part('template-parts/cotacao'); ?>
<?php get_footer(); ?>
