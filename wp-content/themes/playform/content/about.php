<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Outdoorland samler udstyr til camping, vandring, fiskeri og jagt fra de butikker, vi samarbejder med. Læs, hvem der driver siden, og hvordan den fungerer.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Outdoorland er for dig, der hellere vil være ude end inde. Vi samler udstyr til camping, vandring, vandsport, fiskeri og jagt fra en lang række danske butikker.</p>

<h2>Hvad er Outdoorland?</h2>
<p>Friluftsliv kan være en nat i telt med børnene, en uge på vandretur eller en tidlig morgen ved åen. Outdoorland samler udstyret til det hele på ét sted, så du kan planlægge turen uden at skulle lede i mange forskellige shops.</p>
<p>Hos os finder du telte, soveposer, rygsække, vandrestøvler, friluftskøkkener, fiskegrej og jagtudstyr fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>. Flere af dem er mindre specialbutikker med stor viden om deres felt. Priser og lagerstatus opdateres hver dag.</p>

<h2>Få hjælp til at pakke rigtigt</h2>
<p>Hvor stort skal teltet være til fire personer? Hvilken kølebokstype passer til din ferie? Den slags svarer vi på i <a href="/koebsguide/">købsguiderne</a>, som hjælper dig med at vælge ud fra den tur, du skal på.</p>

<h2>Hvem har lavet Outdoorland?</h2>
{WHO}
<p>Frederik Jensen er redaktør og har bygget Outdoorland som en del af sin virksomhed, Mondae. Idéen er at gøre vejen fra lysten til en tur til en pakket rygsæk så kort som muligt.</p>

<h2>Fra Outdoorland til butikken</h2>
<p>Finder du noget, du vil have med på tur, fører linket dig til butikken, hvor du køber det. Butikken betaler os en provision, og derfor er siden gratis at bruge. Du kan læse mere om <a href="/saadan-vaelger-vi-produkter/">udvælgelsen af produkter</a> og om, <a href="/saadan-tjener-vi-penge/">hvordan vi tjener penge</a>.</p>

<h2>Skriv til os</h2>
<p>Har du et forslag til en guide, eller driver du en butik med udstyr til friluftsliv? Så kontakt os på {MAIL}.</p>
{FACTS}
HTML,
];
