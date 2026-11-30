<?php
/**
 * Ny købsguide (5. nov. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'festivaltelt',
	'title'    => 'Festivaltelt: Vores bud på de 5 bedste billige telte til festival',
	'excerpt'  => 'Et festivaltelt skal være billigt, hurtigt at slå op og holde sig tørt. Her er vores bud på de 5 bedste festivaltelte fra de butikker, vi samarbejder med.',
	'more_cat' => 'telte',
	'intro'    => <<<'HTML'
<p>På festival er teltet stedet, hvor du sover (lidt), skifter tøj og holder tasken tør. Det behøver ikke koste meget – men det skal kunne slås op hurtigt, og det skal kunne klare en regnbyge.</p><p>Herunder er vores bud på de 5 bedste festivaltelte hos de butikker, vi samarbejder med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5703384084325',
			'price'   => 732,
			'name'    => 'Grand Canyon Robson 2',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Let tunneltelt til to fra Nordisks budgetmærke Grand Canyon – med 3.000 mm vandsøjle og apsis til bagagen.',
			'why'     => <<<'HTML'
<p>Grand Canyon Robson 2 er til jer, der vil have et ordentligt telt til festivalen, som også kan holde til weekendturene bagefter. Grand Canyon er Nordisks prisvenlige mærke: Der er sparet på materialer og detaljer for at holde prisen nede.</p>
<p>Teltet er et let tunneltelt med ét sovekammer til to personer. Oversejlet har en vandsøjle på 3.000 mm, så et festivalregnvejr ikke behøver at ødelægge natten. Foran er en apsis med løs bund, hvor I kan stille støvler, tasker og køletaske i læ. Ventilationsåbningerne i oversejlet lufter ud, så der ikke bliver så klamt indenfor om morgenen.</p>
HTML,
			'good'    => [ 'Festival for to', 'Weekendture efter festivalen', 'Dig, der vil have god vandsøjle for pengene' ],
			'less'    => [ 'Fjeldture og hårdt vejr' ],
		],
		[
			'ean'     => '5045279534981',
			'price'   => 499,
			'name'    => 'Trespass Beatnik 2',
			'role'    => 'Letvægtsvalget',
			'reviews' => [],
			'verdict' => 'Let festivaltelt til to på 1,8 kg med 1.500 mm vandsøjle, tapede sømme og hurtig opsætning.',
			'why'     => <<<'HTML'
<p>Trespass Beatnik 2 er lavet til festival og til dig, der skal slæbe teltet fra parkeringspladsen til campingområdet sammen med alt det andet. Det vejer kun 1,8 kg og pakker kompakt, så det fylder ikke meget i bilen eller på ryggen.</p>
<p>Der er plads til to personer, og opsætningen går hurtigt, så du kan komme i gang med festivalen. Oversejlet har 1.500 mm vandsøjle og tapede sømme – nok til en sommerbyge, men tag gerne en ekstra presenning med, hvis prognosen lover mange våde dage.</p>
HTML,
			'good'    => [ 'Festival for to', 'Dig, der vil have et let telt', 'Hurtig opsætning' ],
			'less'    => [ 'Mange dage med kraftig regn' ],
		],
		[
			'ean'     => '4001690101646',
			'price'   => 319,
			'name'    => 'High Peak Monodome XL',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Klassisk kuppeltelt til fire personer fra High Peak – det billigste valg til festival og camping.',
			'why'     => <<<'HTML'
<p>High Peak Monodome XL er det oplagte valg, når budgettet er stramt, men der skal være plads til hele vennegruppen. Det er et klassisk kuppeltelt til fire personer, lavet til festival og camping.</p>
<p>Kuppelformen gør teltet enkelt at slå op, og det står af sig selv, så du kan flytte det rundt, før det bliver pløkket fast. Vandsøjlen på 1500 mm klarer sig bedst i en sommer med pænt vejr – tjek prognosen, og tag eventuelt en ekstra presenning med.</p>
HTML,
			'good'    => [ 'Meget lavt budget', 'Vennegruppen på festival', 'Sommercamping i godt vejr' ],
			'less'    => [ 'Mange dage med kraftig regn' ],
		],
		[
			'ean'     => '5703384087647',
			'price'   => 795,
			'name'    => 'Grand Canyon Topeka 3',
			'role'    => 'Mest plads for pengene',
			'reviews' => [],
			'verdict' => 'Kuppeltelt med 125 cm til loftet, apsis til tasker og ventilation, der holder morgenvarmen nede.',
			'why'     => <<<'HTML'
<p>Grand Canyon Topeka 3 er til jer, der vil have rigtig plads på festivalen uden at betale meget. Grand Canyon er Nordisks budgetmærke, hvor der er sparet på materialer og detaljer, men kvaliteten er fornuftig til en uge på campingpladsen.</p>
<p>Med 125 cm til loftet kan I sidde op og klæde om, og bag den store fordør er en apsis til tasker og støvler. Når solen står på om morgenen, kan I rulle oversejlet op bagtil og åbne ventilationen, så luften kan strømme igennem. En regnbyge klarer oversejlet med 3000 mm vandsøjle.</p>
<p>Stængerne hægtes i kroge på inderteltet, så teltet står hurtigt, og alt pakkes i en pose med stålpløkker.</p>
HTML,
			'good'    => [ 'Festival for tre', 'To med meget bagage', 'Lavt budget' ],
			'less'    => [ 'Dig, der skal bære teltet langt – det vejer 3900 g' ],
		],
		[
			'ean'     => '5709388144676',
			'price'   => 421,
			'name'    => 'Easy Camp Reindal 3',
			'role'    => 'Bedst til at sove længe',
			'reviews' => [],
			'verdict' => 'Let tunneltelt til tre på ca. 2,9 kg med mørkere indertelt, så morgensolen ikke vækker dig så tidligt.',
			'why'     => <<<'HTML'
<p>Easy Camp Reindal 3 er til dig, der vil sove lidt længere på festivalen. Inderteltet er syet i et mørkere stof, så morgenlyset ikke slår lige så hårdt igennem. Der er plads til tre, og et lille fortelt giver ly til tasker og støvler.</p>
<p>Ventilation både foran og bagved lader luften strømme igennem og holder kondensen nede, når solen står på teltet. Oversejlet er PU-belagt polyester med 2000 mm vandsøjle, brandhæmmende og med PFC-fri vandafvisning. Stængerne er i glasfiber og bunden i polyethylen.</p>
<p>Teltet vejer ca. 2,9 kg og pakkes til ca. 50 × 15 cm, så det er nemt at bære fra bilen til campingområdet – og at tage med på vandre- eller cykelturen bagefter. Lommer og et ophæng til lanternen holder styr på småtingene.</p>
HTML,
			'good'    => [ 'Festival for tre – eller to med bagage', 'Dig, der vil sove længere', 'Cykel- og vandreture bagefter' ],
			'less'    => [ 'Mange dage med regn – vandsøjlen er 2000 mm' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et festivaltelt</h2><p>Vælg et lyst telt, hvis du vil sove længere om morgenen – det bliver ikke så varmt i solen. Tag ekstra pløkker med, og sæt en lille hængelås på lynlåsen, hvis du vil holde ubudne gæster ude.</p><p>Se også vores guides til <a href="/2-personers-telt/">2 personers telt</a>, <a href="/4-personers-telt/">4 personers telt</a>, <a href="/familietelt/">familietelt</a> og <a href="/8-personers-telt/">8 personers telt</a>, og se alle <a href="/camping/telte/">telte</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er et godt festivaltelt?', 'Et billigt, robust telt, der er hurtigt at slå op og har en vandsøjle på mindst 1500–2000 mm.' ],
		[ 'Er pop up-telte gode til festival?', 'Ja, de er hurtige at slå op. De kan dog være svære at folde sammen igen og fylder meget pakket.' ],
		[ 'Hvor stort skal festivalteltet være?', 'Vælg et telt til én person mere end jer, så der er plads til tasker.' ],
	],
];
