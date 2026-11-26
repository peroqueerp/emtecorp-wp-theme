<?php
/*
 * Template Name: Contato
 */
get_header();

$tel      = emtecorp_opt('telefone', '551621113666');
$tel_disp = emtecorp_opt('telefone_exibicao', '(16) 2111-3666');
$email    = emtecorp_opt('email', 'vendas2@emtecorp.com.br');
$end      = emtecorp_opt('endereco', "R. Coelho Neto, 379\nCampos Elísios · Ribeirão Preto/SP\nCEP 14080-630");
$horario  = emtecorp_opt('horario', 'Segunda a sexta, das 08:00 às 17:30');
$wa_link  = emtecorp_wa_link();
?>

<section class="pagehero" aria-labelledby="contato-title">
  <div class="container">
    <nav class="crumbs" aria-label="Você está em"><ol><li><a href="<?php echo home_url('/'); ?>">Início</a></li><li><span aria-current="page">Contato</span></li></ol></nav>
    <div class="pagehero__grid">
      <div>
        <span class="eyebrow">Fale conosco</span>
        <h1 id="contato-title">Entre em contato <em>com nossa equipe.</em></h1>
        <p class="pagehero__lead">Precisa de cotação, suporte técnico ou informações sobre produtos? Nossa equipe responde em até 2 horas no horário comercial.</p>
        <dl class="hero__specs">
          <div><dt>Telefone</dt><dd><?php echo esc_html($tel_disp); ?></dd></div>
          <div><dt>Atendimento</dt><dd>Seg–Sex</dd></div>
          <div><dt>Horário</dt><dd>08:00–17:30</dd></div>
          <div><dt>Localização</dt><dd>Ribeirão Preto/SP</dd></div>
        </dl>
      </div>

      <div class="contato-cards reveal">
        <a class="contato-channel" href="<?php echo esc_url($wa_link); ?>?text=Olá, preciso de ajuda" target="_blank" rel="noopener">
          <span class="contato-channel__icon"><svg><use href="#i-whatsapp"/></svg></span>
          <div>
            <strong>WhatsApp</strong>
            <small>Resposta rápida · Chat</small>
          </div>
          <svg class="link-arrow"><use href="#i-arrow"/></svg>
        </a>
        <a class="contato-channel" href="tel:<?php echo esc_attr(preg_replace('/\D/','',$tel)); ?>">
          <span class="contato-channel__icon"><svg><use href="#i-phone"/></svg></span>
          <div>
            <strong><?php echo esc_html($tel_disp); ?></strong>
            <small><?php echo esc_html($horario); ?></small>
          </div>
          <svg class="link-arrow"><use href="#i-arrow"/></svg>
        </a>
        <a class="contato-channel" href="mailto:<?php echo esc_attr($email); ?>">
          <span class="contato-channel__icon"><svg><use href="#i-mail"/></svg></span>
          <div>
            <strong><?php echo esc_html($email); ?></strong>
            <small>Resposta em até 1 dia útil</small>
          </div>
          <svg class="link-arrow"><use href="#i-arrow"/></svg>
        </a>
        <div class="contato-channel">
          <span class="contato-channel__icon"><svg><use href="#i-pin"/></svg></span>
          <div>
            <strong>Endereço</strong>
            <small style="white-space:pre-line"><?php echo esc_html($end); ?></small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contato-grid">
      <div>
        <span class="eyebrow">Formulário de contato</span>
        <h2>Envie sua <em>mensagem.</em></h2>
        <p>Preencha o formulário e nossa equipe comercial entrará em contato o mais breve possível.</p>

        <?php
        $cf7_id = emtecorp_opt('cf7_cotacao_id');
        if ($cf7_id && function_exists('wpcf7_contact_form_tag_func')) :
          echo do_shortcode('[contact-form-7 id="' . esc_attr($cf7_id) . '" title="Cotação"]');
        else : ?>
        <form class="form-contato" id="form-contato-wa" action="<?php echo esc_url($wa_link); ?>" method="get" target="_blank">
          <div class="form-row form-row--2">
            <div>
              <label for="ct-nome">Nome *</label>
              <input type="text" id="ct-nome" name="nm" required placeholder="Seu nome completo">
            </div>
            <div>
              <label for="ct-empresa">Empresa</label>
              <input type="text" id="ct-empresa" name="emp" placeholder="Nome da empresa">
            </div>
          </div>
          <div class="form-row form-row--2">
            <div>
              <label for="ct-tel">Telefone *</label>
              <input type="tel" id="ct-tel" name="tel" required placeholder="(16) 99999-0000">
            </div>
            <div>
              <label for="ct-email">E-mail *</label>
              <input type="email" id="ct-email" name="eml" required placeholder="email@empresa.com.br">
            </div>
          </div>
          <div class="form-row">
            <label for="ct-cnpj">CNPJ *</label>
            <input type="text" id="ct-cnpj" name="cnpj" required placeholder="00.000.000/0001-00">
          </div>
          <div class="form-row">
            <label for="ct-assunto">Assunto</label>
            <select id="ct-assunto" name="ass">
              <option value="Cotação">Cotação de produto</option>
              <option value="Informações técnicas">Informações técnicas</option>
              <option value="Rastreamento">Rastreamento de pedido</option>
              <option value="Outros">Outros assuntos</option>
            </select>
          </div>
          <div class="form-row">
            <label for="ct-msg">Mensagem *</label>
            <textarea id="ct-msg" name="msg" required rows="5" placeholder="Descreva sua necessidade em detalhes…"></textarea>
          </div>
          <button type="submit" class="btn btn--signal">Enviar mensagem <svg><use href="#i-arrow"/></svg></button>
        </form>
        <script>
        document.getElementById('form-contato-wa') && document.getElementById('form-contato-wa').addEventListener('submit', function(e){
          e.preventDefault(); var f = e.target;
          var msg = '[' + f.ass.value + '] ' + f.nm.value +
            (f.emp.value ? ' / ' + f.emp.value : '') +
            ' | Tel: ' + f.tel.value + ' | Email: ' + f.eml.value +
            ' | CNPJ: ' + (f.cnpj.value||'—') +
            '\n\n' + f.msg.value;
          window.open('<?php echo esc_js($wa_link); ?>?text=' + encodeURIComponent(msg), '_blank');
        });
        </script>
        <?php endif; ?>
      </div>

      <div>
        <span class="eyebrow">Localização</span>
        <h2>Onde estamos <em>localizados.</em></h2>
        <p style="white-space:pre-line"><?php echo esc_html($end); ?></p>
        <p><?php echo esc_html($horario); ?></p>
        <div class="contato-map" style="margin-top:24px;border-radius:12px;overflow:hidden;aspect-ratio:4/3">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3697.4!2d-47.816!3d-21.172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zEmtecorp+Esferas!5e0!3m2!1spt-BR!2sbr!4v1"
            width="100%" height="100%" style="border:0;display:block" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" title="Localização Emtecorp"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
