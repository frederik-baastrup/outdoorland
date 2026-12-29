<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Outdoorland samler udstyr til camping, vandring, fiskeri og jagt fra de butikker, vi samarbejder med. Læs, hvem der driver siden, og hvordan den fungerer.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Det forkerte telt opdager man som regel først, når det regner. Outdoorland er lavet, så du kan sammenligne udstyret hjemme i sofaen, mens der stadig er tid til at vælge om.</p>

<h2>Fra soveposer til fiskehjul</h2>
<p>Siden dækker camping, friluftskøkken, rygsække, vandrestøvler, vandsport, fiskeri og jagt. Udstyret kommer fra <a href="/vores-butikker/">de butikker, vi har en aftale med</a>. Mange af dem er specialbutikker, som man ikke nødvendigvis støder på, når man søger bredt.</p>
<p>Ved du ikke, hvad du skal kigge efter, så find <a href="/koebsguide/">en købsguide</a> til emnet. Der står, hvad der er værd at betale for, og hvornår den billige model er rigelig.</p>

<h2>Hvem har lavet Outdoorland?</h2>
{WHO}
<p>Det har Frederik Jensen. Han er redaktør og ejer af virksomheden Mondae, som siden hører under. Outdoorland er uafhængig af de butikker og mærker, du finder på siden.</p>

<h2>Sådan bliver indholdet til</h2>
<ul>
<li>Pris og lagerstatus henter vi hver dag i butikkernes egne data.</li>
<li>Købsguiderne sammenligner specifikationer, pris og anmeldelser fra andre. Vi har ikke haft udstyret med på tur, og det skjuler vi ikke. Metoden står <a href="/saadan-vaelger-vi-produkter/">her</a>.</li>
<li>Teksterne skrives med AI. Den må kun bruge oplysninger, der findes i forvejen, og redaktøren hæfter for resultatet.</li>
<li>Betalte artikler får mærket "Annonce", så du altid kan se forskel.</li>
</ul>

<h2>Hvad koster det dig?</h2>
<p>Ingenting. Butikken betaler os en provision, hvis du handler efter et klik herfra, og din pris er uændret. Vil du have hele forklaringen, så læs <a href="/saadan-tjener-vi-penge/">Sådan tjener vi penge</a>.</p>

<h2>Kontakt Outdoorland</h2>
<p>Ris, ros og rettelser er velkomne på {MAIL}. Driver du en butik og vil have dit udstyr med, kan du bruge samme adresse. Ordrer og reklamationer klarer du direkte med butikken.</p>
{FACTS}
HTML,
];
