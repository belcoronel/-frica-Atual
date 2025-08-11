<?php
/**
 * Template de Resultados de Busca - África Atual
 */

get_header();

$info_paises = [
    'Argélia' => [
        'emoji' => '🇩🇿',
        'capital' => 'Argel',
        'populacao' => '44 milhões',
        'lingua' => 'Árabe / Berbere'
    ],
    'Angola' => [
        'emoji' => '🇦🇴',
        'capital' => 'Luanda',
        'populacao' => '35 milhões',
        'lingua' => 'Português'
    ],
    'Benim' => [
        'emoji' => '🇧🇯',
        'capital' => 'Porto Novo',
        'populacao' => '13 milhões',
        'lingua' => 'Francês'
    ],
    'Botsuana' => [
        'emoji' => '🇧🇼',
        'capital' => 'Gaborone',
        'populacao' => '2,6 milhões',
        'lingua' => 'Inglês / Setswana'
    ],
    'Burquina Fasso' => [
        'emoji' => '🇧🇫',
        'capital' => 'Uagadugu',
        'populacao' => '22 milhões',
        'lingua' => 'Francês'
    ],
    'Burúndi' => [
        'emoji' => '🇧🇮',
        'capital' => 'Gitega',
        'populacao' => '12 milhões',
        'lingua' => 'Quirundi / Francês / Inglês'
    ],
    'Cabo Verde' => [
        'emoji' => '🇨🇻',
        'capital' => 'Praia',
        'populacao' => '0,5 milhão',
        'lingua' => 'Português / Crioulo cabo-verdiano'
    ],
    'Camarões' => [
        'emoji' => '🇨🇲',
        'capital' => 'Iaundé',
        'populacao' => '27 milhões',
        'lingua' => 'Francês / Inglês'
    ],
    'Chade' => [
        'emoji' => '🇹🇩',
        'capital' => 'Jamena',
        'populacao' => '17 milhões',
        'lingua' => 'Francês / Árabe'
    ],
    'Comores' => [
        'emoji' => '🇰🇲',
        'capital' => 'Moroni',
        'populacao' => '0,9 milhão',
        'lingua' => 'Comoriano / Árabe / Francês'
    ],
    'Congo-Brazzaville' => [
        'emoji' => '🇨🇬',
        'capital' => 'Brazzaville',
        'populacao' => '6 milhões',
        'lingua' => 'Francês'
    ],
    'Congo-Kinshasa' => [
        'emoji' => '🇨🇩',
        'capital' => 'Kinshasa',
        'populacao' => '95 milhões',
        'lingua' => 'Francês / Línguas bantu'
    ],
    'Costa do Marfim' => [
        'emoji' => '🇨🇮',
        'capital' => 'Yamoussoukro',
        'populacao' => '29 milhões',
        'lingua' => 'Francês'
    ],
    'Djibuti' => [
        'emoji' => '🇩🇯',
        'capital' => 'Djibuti',
        'populacao' => '1 milhão',
        'lingua' => 'Francês / Árabe'
    ],
    'Egito' => [
        'emoji' => '🇪🇬',
        'capital' => 'Cairo',
        'populacao' => '109 milhões',
        'lingua' => 'Árabe'
    ],
    'Eritreia' => [
        'emoji' => '🇪🇷',
        'capital' => 'Asmara',
        'populacao' => '3,7 milhões',
        'lingua' => 'Tigrínia / Árabe / Inglês'
    ],
    'Essuatíni' => [
        'emoji' => '🇸🇿',
        'capital' => 'Mbabane',
        'populacao' => '1,2 milhão',
        'lingua' => 'Inglês / Siswati'
    ],
    'Etiópia' => [
        'emoji' => '🇪🇹',
        'capital' => 'Adis Abeba',
        'populacao' => '126 milhões',
        'lingua' => 'Amárico'
    ],
    'Gabão' => [
        'emoji' => '🇬🇦',
        'capital' => 'Libreville',
        'populacao' => '2,3 milhões',
        'lingua' => 'Francês'
    ],
    'Gâmbia' => [
        'emoji' => '🇬🇲',
        'capital' => 'Banjul',
        'populacao' => '2,6 milhões',
        'lingua' => 'Inglês'
    ],
    'Gana' => [
        'emoji' => '🇬🇭',
        'capital' => 'Acra',
        'populacao' => '33 milhões',
        'lingua' => 'Inglês'
    ],
    'Guiné' => [
        'emoji' => '🇬🇳',
        'capital' => 'Conacri',
        'populacao' => '13 milhões',
        'lingua' => 'Francês'
    ],
    'Guiné-Bissau' => [
        'emoji' => '🇬🇼',
        'capital' => 'Bissau',
        'populacao' => '2 milhões',
        'lingua' => 'Português'
    ],
    'Guiné Equatorial' => [
        'emoji' => '🇬🇶',
        'capital' => 'Malabo',
        'populacao' => '1,4 milhão',
        'lingua' => 'Espanhol / Francês / Português'
    ],
    'Lesoto' => [
        'emoji' => '🇱🇸',
        'capital' => 'Maseru',
        'populacao' => '2,3 milhões',
        'lingua' => 'Inglês / Sesoto'
    ],
    'Libéria' => [
        'emoji' => '🇱🇷',
        'capital' => 'Monróvia',
        'populacao' => '5 milhões',
        'lingua' => 'Inglês'
    ],
    'Líbia' => [
        'emoji' => '🇱🇾',
        'capital' => 'Trípoli',
        'populacao' => '7 milhões',
        'lingua' => 'Árabe'
    ],
    'Madagáscar' => [
        'emoji' => '🇲🇬',
        'capital' => 'Antananarivo',
        'populacao' => '30 milhões',
        'lingua' => 'Malgaxe / Francês'
    ],
    'Maláui' => [
        'emoji' => '🇲🇼',
        'capital' => 'Lilongué',
        'populacao' => '20 milhões',
        'lingua' => 'Inglês / Chewa'
    ],
    'Mali' => [
        'emoji' => '🇲🇱',
        'capital' => 'Bamaco',
        'populacao' => '22 milhões',
        'lingua' => 'Francês'
    ],
    'Marrocos' => [
        'emoji' => '🇲🇦',
        'capital' => 'Rabat',
        'populacao' => '37 milhões',
        'lingua' => 'Árabe / Berbere'
    ],
    'Maurícia' => [
        'emoji' => '🇲🇺',
        'capital' => 'Port Louis',
        'populacao' => '1,3 milhão',
        'lingua' => 'Inglês / Francês / Crioulo'
    ],
    'Mauritânia' => [
        'emoji' => '🇲🇷',
        'capital' => 'Nouakchott',
        'populacao' => '4,6 milhões',
        'lingua' => 'Árabe'
    ],
    'Moçambique' => [
        'emoji' => '🇲🇿',
        'capital' => 'Maputo',
        'populacao' => '33 milhões',
        'lingua' => 'Português'
    ],
    'Namíbia' => [
        'emoji' => '🇳🇦',
        'capital' => 'Windhoek',
        'populacao' => '2,5 milhões',
        'lingua' => 'Inglês'
    ],
    'Níger' => [
        'emoji' => '🇳🇪',
        'capital' => 'Niamei',
        'populacao' => '26 milhões',
        'lingua' => 'Francês'
    ],
    'Nigéria' => [
        'emoji' => '🇳🇬',
        'capital' => 'Abuja',
        'populacao' => '223 milhões',
        'lingua' => 'Inglês'
    ],
    'Quênia' => [
        'emoji' => '🇰🇪',
        'capital' => 'Nairóbi',
        'populacao' => '54 milhões',
        'lingua' => 'Inglês / Suaíli'
    ],
    'República Centro-Africana' => [
        'emoji' => '🇨🇫',
        'capital' => 'Bangui',
        'populacao' => '5,5 milhões',
        'lingua' => 'Francês / Sango'
    ],
    'Ruanda' => [
        'emoji' => '🇷🇼',
        'capital' => 'Quigali',
        'populacao' => '13 milhões',
        'lingua' => 'Quiniaruanda / Francês / Inglês'
    ],
    'São Tomé e Príncipe' => [
        'emoji' => '🇸🇹',
        'capital' => 'São Tomé',
        'populacao' => '0,2 milhão',
        'lingua' => 'Português'
    ],
    'Senegal' => [
        'emoji' => '🇸🇳',
        'capital' => 'Dacar',
        'populacao' => '18 milhões',
        'lingua' => 'Francês'
    ],
    'Serra Leoa' => [
        'emoji' => '🇸🇱',
        'capital' => 'Freetown',
        'populacao' => '8 milhões',
        'lingua' => 'Inglês'
    ],
    'Seicheles' => [
        'emoji' => '🇸🇨',
        'capital' => 'Victoria',
        'populacao' => '0,1 milhão',
        'lingua' => 'Crioulo / Francês / Inglês'
    ],
    'Somália' => [
        'emoji' => '🇸🇴',
        'capital' => 'Mogadíscio',
        'populacao' => '18 milhões',
        'lingua' => 'Somali / Árabe'
    ],
    'Sudão' => [
        'emoji' => '🇸🇩',
        'capital' => 'Cartum',
        'populacao' => '48 milhões',
        'lingua' => 'Árabe / Inglês'
    ],
    'Sudão do Sul' => [
        'emoji' => '🇸🇸',
        'capital' => 'Juba',
        'populacao' => '11 milhões',
        'lingua' => 'Inglês'
    ],
    'Tanzânia' => [
        'emoji' => '🇹🇿',
        'capital' => 'Dodoma',
        'populacao' => '63 milhões',
        'lingua' => 'Suaíli / Inglês'
    ],
    'Togo' => [
        'emoji' => '🇹🇬',
        'capital' => 'Lomé',
        'populacao' => '8,5 milhões',
        'lingua' => 'Francês'
    ],
    'Tunísia' => [
        'emoji' => '🇹🇳',
        'capital' => 'Túnis',
        'populacao' => '12 milhões',
        'lingua' => 'Árabe'
    ],
    'Uganda' => [
        'emoji' => '🇺🇬',
        'capital' => 'Campala',
        'populacao' => '48 milhões',
        'lingua' => 'Inglês / Suaíli'
    ],
    'Zâmbia' => [
        'emoji' => '🇿🇲',
        'capital' => 'Lusaca',
        'populacao' => '20 milhões',
        'lingua' => 'Inglês'
    ],
    'Zimbábue' => [
        'emoji' => '🇿🇼',
        'capital' => 'Harare',
        'populacao' => '16 milhões',
        'lingua' => 'Inglês / Shona / Ndebele'
    ],
];

$iso_codes = [
    'Argélia' => 'dz',
    'Angola' => 'ao',
    'Benim' => 'bj',
    'Botsuana' => 'bw',
    'Burquina Fasso' => 'bf',
    'Burúndi' => 'bi',
    'Cabo Verde' => 'cv',
    'Camarões' => 'cm',
    'Chade' => 'td',
    'Comores' => 'km',
    'Congo-Brazzaville' => 'cg',
    'Congo-Kinshasa' => 'cd',
    'Costa do Marfim' => 'ci',
    'Djibuti' => 'dj',
    'Egito' => 'eg',
    'Eritreia' => 'er',
    'Essuatíni' => 'sz',
    'Etiópia' => 'et',
    'Gabão' => 'ga',
    'Gâmbia' => 'gm',
    'Gana' => 'gh',
    'Guiné' => 'gn',
    'Guiné-Bissau' => 'gw',
    'Guiné Equatorial' => 'gq',
    'Lesoto' => 'ls',
    'Libéria' => 'lr',
    'Líbia' => 'ly',
    'Madagáscar' => 'mg',
    'Maláui' => 'mw',
    'Mali' => 'ml',
    'Marrocos' => 'ma',
    'Maurícia' => 'mu',
    'Mauritânia' => 'mr',
    'Moçambique' => 'mz',
    'Namíbia' => 'na',
    'Níger' => 'ne',
    'Nigéria' => 'ng',
    'Quênia' => 'ke',
    'República Centro-Africana' => 'cf',
    'Ruanda' => 'rw',
    'São Tomé e Príncipe' => 'st',
    'Senegal' => 'sn',
    'Serra Leoa' => 'sl',
    'Seicheles' => 'sc',
    'Somália' => 'so',
    'Sudão' => 'sd',
    'Sudão do Sul' => 'ss',
    'Tanzânia' => 'tz',
    'Togo' => 'tg',
    'Tunísia' => 'tn',
    'Uganda' => 'ug',
    'Zâmbia' => 'zm',
    'Zimbábue' => 'zw',
];

    $busca = sanitize_text_field(get_search_query());
    $busca_normalizada = ucfirst(mb_strtolower($busca, 'UTF-8'));
    $pais = $info_paises[$busca_normalizada] ?? ['emoji'=>'🌍','capital'=>'','populacao'=>'','lingua'=>''];
    $iso = $iso_codes[$busca_normalizada] ?? null;
    $img_path = $iso ? get_stylesheet_directory_uri() . "/assets/bandeiras/{$iso}.svg" : null;
?>

<div class="container clr" style="margin-top: 2rem;">
    <div class="pais-cabecalho" style="background-color: #E6F4ED; border-left: 10px solid #046A38; padding: 2.5rem; border-radius: 1rem;">
        <?php if (!empty($img_path)): ?>
            <img src="<?= esc_url($img_path) ?>" alt="" aria-hidden="true" style="width: 72px; height: auto; border-radius: 6px; margin-bottom: 1rem;">
        <?php endif; ?>
        <h1 style="font-size: 3rem; font-weight: 800; color: #BD5D0C; margin: 0 0 1.25rem;">
            <?= esc_html($pais['emoji']) ?> <?= esc_html($busca_normalizada) ?>
        </h1>
        <p style="font-size: 1.4rem; color: #1C1C1C; margin: 0 0 1.5rem; line-height: 1.8;">
            <?php if ($pais['capital']) : ?><strong>Capital:</strong> <?= esc_html($pais['capital']) ?>.<br><?php endif; ?>
            <?php if ($pais['populacao']) : ?><strong>População estimada:</strong> <?= esc_html($pais['populacao']) ?>.<br><?php endif; ?>
            <?php if ($pais['lingua']) : ?><strong>Língua principal:</strong> <?= esc_html($pais['lingua']) ?>.<?php endif; ?>
        </p>
        <a href="https://africaatual.com.br/mapa-africa-final-correto2.html" style="font-size: 1.80rem; font-weight: 500; color: #046A38; text-decoration: underline;">
            ← Voltar ao Mapa Interativo
        </a>
    </div>
</div>

<?php do_action('ocean_before_content_wrap'); ?>
<div id="content-wrap" class="container clr">
    <?php do_action('ocean_before_primary'); ?>
    <div id="primary" class="content-area clr">
        <?php do_action('ocean_before_content'); ?>
        <div id="content" class="site-content clr">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    get_template_part('partials/search/layout');
                endwhile;
                oceanwp_pagination();
            else :
                get_template_part('partials/none');
            endif;
            ?>
        </div>
        <?php do_action('ocean_after_content'); ?>
    </div>
    <?php do_action('ocean_after_primary'); ?>
</div>
<?php do_action('ocean_after_content_wrap'); ?>
<?php get_footer(); ?>
