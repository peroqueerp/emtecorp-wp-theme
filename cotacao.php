<?php
$h2       = emtecorp_opt('home_cotacao_h2', 'Precisa de um componente? A gente resolve.');
$cf7_id   = emtecorp_opt('cf7_cotacao_id');
$wa_link  = emtecorp_wa_link();
$tel      = emtecorp_opt('telefone', '551621113666');
$tel_disp = emtecorp_opt('telefone_exibicao', '(16) 2111-3666');
$email    = emtecorp_opt('email', 'vendas2@emtecorp.com.br');
?>

<section class="section section--dark" id="cotacao" aria-labelledby="cotacao-title">
  <div class="container">
    <div class="section__head">
      <div>
        <span class="eyebrow">Cotação rápida</span>
        <h2 id="cotacao-title"><?php echo wp_kses_post($h2); ?></h2>
      </div>
    </div>

    <div class="cotacao-grid">
      <div class="cotacao-info">
        <p>Envie sua solicitação com diâmetro, material e quantidade. Respondemos em até 2 horas no horário comercial.</p>
        <ul class="cotacao-list">
          <li>
            <svg><use href="#i-check"/></svg>
            Estoque próprio em Ribeirão Preto/SP
          </li>
          <li>
            <svg><use href="#i-check"/></svg>
            Envio imediato · Frete para todo o Brasil
          </li>
          <li>
            <svg><use href="#i-check"/></svg>
            Certificação ISO 9001 · Nota fiscal eletrônica
          </li>
        </ul>
        <div class="cotacao-contacts">
          <a href="<?php echo esc_url($wa_link); ?>?text=Olá, preciso de uma cotação" target="_blank" rel="noopener" class="btn btn--signal">
            <svg><use href="#i-whatsapp"/></svg> WhatsApp
          </a>
          <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', $tel)); ?>" class="btn btn--ghost">
            <?php echo esc_html($tel_disp); ?>
          </a>
        </div>
        <p class="cotacao-email-line">ou envie para <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
      </div>

      <div class="cotacao-form">
        <?php if ($cf7_id && function_exists('wpcf7_contact_form_tag_func')) :
          echo do_shortcode('[contact-form-7 id="' . esc_attr($cf7_id) . '" title="Cotação"]');
        else : ?>
        <form class="form-cotacao" action="<?php echo esc_url($wa_link); ?>" method="get" target="_blank" id="form-cotacao-wa">
          <div class="form-row">
            <label for="cot-nome">Nome</label>
            <input type="text" id="cot-nome" name="nm" required placeholder="Seu nome">
          </div>
          <div class="form-row">
            <label for="cot-empresa">Empresa</label>
            <input type="text" id="cot-empresa" name="emp" placeholder="Empresa (opcional)">
          </div>
          <div class="form-row form-row--2">
            <div>
              <label for="cot-tel">Telefone</label>
              <input type="tel" id="cot-tel" name="tel" required placeholder="(16) 99999-0000">
            </div>
            <div>
              <label for="cot-email">E-mail</label>
              <input type="email" id="cot-email" name="eml" required placeholder="email@empresa.com.br">
            </div>
          </div>
          <div class="form-row">
            <label for="cot-cnpj">CNPJ</label>
            <input type="text" id="cot-cnpj" name="cnpj" required placeholder="00.000.000/0001-00">
          </div>
          <div class="form-row">
            <label for="cot-produto">Produto / especificação</label>
            <textarea id="cot-produto" name="prod" required rows="4" placeholder="Ex: Esfera de aço cromo SAE 52100, diâmetro 6,35mm, grau G25, quantidade 10.000 unidades."></textarea>
          </div>
          <button type="submit" class="btn btn--signal btn--full">
            Solicitar cotação <svg><use href="#i-arrow"/></svg>
          </button>
        </form>
        <script>
        (function() {
          var form = document.getElementById('form-cotacao-wa');
          if (!form) return;
          form.addEventListener('submit', function(e) {
            e.preventDefault();
            var f = e.target;
            var nome     = f.nm.value   || '';
            var empresa  = f.emp.value  || '';
            var tel      = f.tel.value  || '';
            var email    = f.eml.value  || '';
            var cnpj     = f.cnpj.value || '';
            var produto  = f.prod.value || '';

            // Envia para RD Station via AJAX (se token configurado)
            if (typeof emtecorp_ajax !== 'undefined' && emtecorp_ajax.rd_ok) {
              var fd = new FormData();
              fd.append('action',   'emtecorp_rd_lead');
              fd.append('nonce',    emtecorp_ajax.nonce);
              fd.append('nome',     nome);
              fd.append('empresa',  empresa);
              fd.append('telefone', tel);
              fd.append('email',    email);
              fd.append('mensagem', 'CNPJ: ' + cnpj + ' | Produto: ' + produto);
              fd.append('produto',  produto.substring(0, 80));
              fetch(emtecorp_ajax.url, { method: 'POST', body: fd }).catch(function(){});
            }

            // Abre WhatsApp normalmente
            var msg = 'Olá! Meu nome é ' + nome +
              (empresa ? ' da empresa ' + empresa : '') +
              '. Telefone: ' + tel +
              '. E-mail: ' + email +
              '. CNPJ: ' + cnpj +
              '. Produto: ' + produto;
            window.open('<?php echo esc_js($wa_link); ?>?text=' + encodeURIComponent(msg), '_blank');
          });
        })();
        </script>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
