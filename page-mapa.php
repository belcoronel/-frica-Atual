<?php
<?php get_header(); ?>

<div id="primary" class="content-area clr">
  <main id="content" class="site-content clr" role="main">
    <article class="single-page-article clr">
      <div class="entry-content entry clr">

        <h1>Mapa Interativo da África</h1>
        <p>Clique em um país para ver os conteúdos relacionados.</p>

        <div class="map-container" style="width:100%;max-width:100%;overflow-x:auto">
        <?php
          // Lê o arquivo e imprime somente o bloco <svg>…</svg>
          $map_file = get_stylesheet_directory() . '/mapa-africa-final-correto2.html';
          if ( file_exists( $map_file ) ) {
              $html = file_get_contents( $map_file );

              // 1) tenta achar só o SVG
              if ( preg_match('/<svg[\s\S]*?<\/svg>/i', $html, $m) ) {
                  echo $m[0];
              } else {
                  // fallback: imprime tudo, mas **removendo** html/head/body
                  $clean = preg_replace('/<!DOCTYPE.*?>/i', '', $html);
                  $clean = preg_replace('/<\/?(html|head|body)[^>]*>/i', '', $clean);
                  echo $clean;
              }
          } else {
              echo '<p>Arquivo do mapa não encontrado.</p>';
          }
        ?>
        </div>

      </div>
    </article>
  </main>
</div>


<script>
(function () {
  function getUrlFromSvgAnchor(a){
    return (a && (
      (a.getAttribute && (a.getAttribute('href') || a.getAttribute('xlink:href'))) ||
      (a.href && (a.href.baseVal || a.href.animVal)) ||
      a.href // fallback
    )) || null;
  }

  // Captura no *capture phase* para rodar ANTES de plugins de PJAX/Barba/Swup etc.
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('.map-container a');
    if (!a) return;

    var url = getUrlFromSvgAnchor(a);
    if (!url) return;

    // mata qualquer interceptação AJAX
    e.preventDefault();
    e.stopImmediatePropagation();
    e.stopPropagation();

    window.location.assign(url);
  }, true); // <<< capture = true

  // Acessibilidade: Enter/Espaço
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    var a = e.target.closest && e.target.closest('.map-container a');
    if (!a) return;
    var url = getUrlFromSvgAnchor(a);
    if (!url) return;

    e.preventDefault();
    e.stopImmediatePropagation();
    e.stopPropagation();

    window.location.assign(url);
  }, true);
})();
</script>

<?php get_footer(); ?>
