# Changelog — Emtecorp WordPress Theme

Todas as alterações relevantes são documentadas aqui.
Formato baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.0.0/).

---

## [1.2.0] — 2026-12-01

### Corrigido
- `front-page.php`: proof section corrigida para espelhar exatamente `/empresa`
  (100+ mil clientes, 300 ton, 5 ton/mês, 55 mil indústrias)
- `front-page.php`: catálogos restaurados com layout de capas (`cat-grid` / `cat-card`)
  em vez do layout PDF-cards anterior
- `front-page.php`: seção "01 — Linhas de produto" com fundo verde (`section--brand`)
- `template-parts/promo.php`: ordem dos slides corrigida — Estoque em primeiro,
  7 slides com vídeo YouTube incluído no último
- `home.php`: thumbnail do blog usando tamanho `large` em vez de `blog-thumb`
  (que não estava registrado, causando thumbs invisíveis)
- `archive-segmento.php`: fundo verde restaurado (`section--brand`)

### Removido
- `front-page.php`: seção "Soluções por mercado, não só por catálogo." (título de segmentos)
- `front-page.php`: seção "03 — Segmentos" completa
- `front-page.php`: seção "04 — Operação" (Sua produção não para por falta de componente)
- `front-page.php`: seção "05 — Como comprar" (Da especificação à entrega, sem atrito)
- `front-page.php`: seção "06 — Marcas próprias" (Qualidade com nome e sobrenome)

---

## [1.1.0] — 2026-11-26

### Adicionado
- `front-page.php`: buscador de esferas interativo completo (sphx) substituindo o specsheet estático
  — esfera SVG animada, slider de diâmetro, 8 materiais (cromo, inox304, inox316, inox440,
  carbono, forjado, tungstênio, plástico), busca por texto, chips de aplicação
- `template-parts/promo.php`: carousel de banners criado a partir da versão v3 original
  (7 slides: Estoque, Precisão G10-G2000, Polimento, Mancais FANN, Ímãs N35,
  Esferas de vidro, Vídeo)

### Corrigido
- URLs de imagem no sphx e promo usando `home_url('/')` como base para funcionar no WP

---

## [1.0.0] — 2026-11-26

### Adicionado
- Commit inicial do tema WordPress Emtecorp
- `front-page.php`, `home.php`, `archive-segmento.php`, `single-segmento.php`
- `archive-produto.php`, `single-produto.php`
- `functions.php`, `style.css`, `header.php`, `footer.php`
- `template-parts/cotacao.php`
- `.gitignore` excluindo logs, `.DS_Store`, `node_modules`
