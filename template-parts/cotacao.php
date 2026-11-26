<?php
$wa_link  = emtecorp_wa_link();
$tel      = emtecorp_opt('telefone', '551621113666');
$tel_disp = emtecorp_opt('telefone_exibicao', '(16) 2111-3666');
$email    = emtecorp_opt('email', 'vendas2@emtecorp.com.br');
?>

<section class="section section--dark quote" id="cotacao" aria-labelledby="quote-title">
  <div class="container quote__grid">
    <div>
      <span class="eyebrow">Cotação rápida</span>
      <h2 id="quote-title">Precisa de um componente? A gente resolve.</h2>
      <p class="quote__lead">Envie sua solicitação com diâmetro, material e quantidade. Respondemos em até 2 horas no horário comercial.</p>
      <div class="quote__contacts">
        <a href="<?php echo esc_url($wa_link); ?>?text=Olá, preciso de uma cotação" target="_blank" rel="noopener">
          <svg><use href="#i-wa"/></svg>
          <span><small>WhatsApp comercial</small><?php echo esc_html($tel_disp); ?></span>
        </a>
        <a href="mailto:<?php echo esc_attr($email); ?>">
          <svg><use href="#i-mail"/></svg>
          <span><small>E-mail</small><?php echo esc_html($email); ?></span>
        </a>
        <a href="https://maps.google.com/?q=R.+Coelho+Neto,+379+Ribeirão+Preto" target="_blank" rel="noopener">
          <svg><use href="#i-pin"/></svg>
          <span><small>Endereço</small>R. Coelho Neto, 379 · Campos Elísios · Ribeirão Preto/SP</span>
        </a>
        <span class="quote__hours">
          <svg><use href="#i-clock"/></svg>
          <span><small>Horário de atendimento</small>Segunda a sexta, das 08:00 às 17:30</span>
        </span>
      </div>
    </div>

    <form class="form reveal" id="quote-form" novalidate>
      <div class="form__head"><h3>Solicitar cotação</h3><span class="chip chip--light mono">RESPOSTA ÁGIL</span></div>
      <div class="form__grid">
        <div class="field"><label for="q-nome">Nome</label><input id="q-nome" name="nome" autocomplete="name" required></div>
        <div class="field"><label for="q-emp">Empresa</label><input id="q-emp" name="empresa" autocomplete="organization" required></div>
        <div class="field"><label for="q-mail">E-mail corporativo</label><input id="q-mail" name="email" type="email" autocomplete="email" required></div>
        <div class="field"><label for="q-tel">Telefone / WhatsApp</label><input id="q-tel" name="telefone" type="tel" autocomplete="tel" inputmode="tel" required></div>
        <div class="field"><label for="q-prod">Produto</label>
          <select id="q-prod" name="produto" required>
            <option value="Esferas de aço">Esferas de aço</option>
            <option value="Rolamentos">Rolamentos</option>
            <option value="Mancais">Mancais de rolamento</option>
            <option value="Microesferas de vidro">Microesferas de vidro</option>
            <option value="Ímãs de neodímio">Ímãs de neodímio</option>
            <option value="Bolas para moagem">Bolas para moagem</option>
            <option value="Bike e Moto">Bike &amp; Moto</option>
            <option value="BBs para airgun">BBs para airgun</option>
            <option value="Polimento">Polimento e vibroacabamento</option>
            <option value="Esferas de vidro">Esferas de vidro</option>
            <option value="Outro">Outro</option>
          </select>
        </div>
        <div class="field"><label for="q-qtd">Quantidade <i>(opcional)</i></label><input id="q-qtd" name="quantidade" placeholder="ex.: 50 kg ou 10.000 un."></div>
        <div class="field field--full"><label for="q-cnpj">CNPJ <i>(opcional)</i></label><input id="q-cnpj" name="cnpj" inputmode="numeric" placeholder="00.000.000/0000-00"></div>
        <div class="field field--full"><label for="q-msg">Especificação</label><textarea id="q-msg" name="mensagem" placeholder="Material, diâmetro (mm ou pol.), grau de precisão, aplicação…"></textarea></div>
      </div>
      <div class="form__foot">
        <p class="form__legal">Ao enviar, você concorda em ser contatado pela equipe comercial. Seus dados não são compartilhados.</p>
        <button class="btn btn--primary" type="submit">Enviar pelo WhatsApp <svg><use href="#i-arrow"/></svg></button>
      </div>
      <p class="form__ok" role="status">Pronto! Abrimos o WhatsApp com sua solicitação preenchida — é só enviar.</p>
    </form>
  </div>
</section>

<script>
(function() {
  var form = document.getElementById('quote-form');
  if (!form) return;
  var waBase = '<?php echo esc_js($wa_link); ?>';
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    var nome     = form.querySelector('[name="nome"]').value     || '';
    var empresa  = form.querySelector('[name="empresa"]').value  || '';
    var email    = form.querySelector('[name="email"]').value    || '';
    var tel      = form.querySelector('[name="telefone"]').value || '';
    var produto  = form.querySelector('[name="produto"]').value  || '';
    var qtd      = form.querySelector('[name="quantidade"]').value || '';
    var cnpj     = form.querySelector('[name="cnpj"]').value     || '';
    var msg      = form.querySelector('[name="mensagem"]').value  || '';

    if (typeof emtecorp_ajax !== 'undefined' && emtecorp_ajax.rd_ok) {
      var fd = new FormData();
      fd.append('action',   'emtecorp_rd_lead');
      fd.append('nonce',    emtecorp_ajax.nonce);
      fd.append('nome',     nome);
      fd.append('empresa',  empresa);
      fd.append('telefone', tel);
      fd.append('email',    email);
      fd.append('mensagem', 'Produto: ' + produto + (qtd ? ' | Qtd: ' + qtd : '') + (cnpj ? ' | CNPJ: ' + cnpj : '') + (msg ? ' | ' + msg : ''));
      fd.append('produto',  produto.substring(0, 80));
      fetch(emtecorp_ajax.url, { method: 'POST', body: fd }).catch(function(){});
    }

    var text = 'Olá! Meu nome é ' + nome +
      (empresa  ? ' da empresa ' + empresa : '') +
      '. Produto de interesse: ' + produto +
      (qtd      ? '. Quantidade: ' + qtd : '') +
      (email    ? '. E-mail: ' + email : '') +
      '. Telefone: ' + tel +
      (cnpj     ? '. CNPJ: ' + cnpj : '') +
      (msg      ? '. Especificação: ' + msg : '');

    window.open(waBase + '?text=' + encodeURIComponent(text), '_blank');

    var ok = form.querySelector('.form__ok');
    if (ok) { ok.style.display = 'block'; }
  });
})();
</script>
