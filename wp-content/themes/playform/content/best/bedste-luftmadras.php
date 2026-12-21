<?php
/**
 * Omskrevet fra det gamle outdoorland.dk (/bedste-luftmadras-test/ → /bedste-luftmadras/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-luftmadras',
	'title'    => 'Luftmadras: Vores bud på de 5 bedste til telt, gæster og festival',
	'excerpt'  => 'En god luftmadras kan redde nattesøvnen i teltet og når gæsterne kommer. Her er vores bud på de 5 bedste luftmadrasser fra de butikker, vi samarbejder med.',
	'more_cat' => 'liggeunderlag',
	'intro'    => <<<'HTML'
<p>En god nats søvn i teltet starter med det, du ligger på. En luftmadras løfter dig væk fra den kolde, ujævne jord, og når den ikke er i brug, fylder den næsten ingenting.</p><p>Herunder er vores bud på de 5 bedste luftmadrasser hos de butikker, vi samarbejder med.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4001690400237',
			'price'   => 335,
			'name'    => 'High Peak Single Comfort Plus',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Blød enkeltmadras med indbygget pumpe, så du selv bestemmer, hvor fast den skal være.',
			'why'     => <<<'HTML'
<p>High Peak Single Comfort Plus er luftmadrassen til campingferien og gæsteværelset, hvor komforten kommer før vægten. Den er til én person og blød at ligge på, og den indbyggede pumpe betyder, at du ikke skal huske en ekstra pumpe hjemmefra.</p>
<p>Pumpen bruger du også til at justere hårdheden: lidt mere luft giver en fastere madras, lidt mindre en blødere. Til kolde nætter er det en god idé at lægge et tæppe eller et skumunderlag under – en almindelig luftmadras holder ikke kulden fra jorden ude.</p>
HTML,
			'good'    => [ 'Campingferie i bil', 'Gæstemadras', 'Justerbar hårdhed' ],
			'less'    => [ 'Vandreture', 'Kolde nætter uden ekstra underlag' ],
		],
		[
			'ean'     => '4021504290199',
			'price'   => 799,
			'name'    => 'Origin Outdoors Silver-Air',
			'role'    => 'Bedst isoleret',
			'reviews' => [],
			'verdict' => 'Oppusteligt liggeunderlag med R-værdi 5,6, Thermolite-fyld og reflekterende belægning – og det vejer kun 590 g.',
			'why'     => <<<'HTML'
<p>Origin Outdoors Silver-Air er til dig, der vil sove varmt i teltet, også når nætterne bliver kolde. Med en R-værdi på 5,6 er det det bedst isolerede valg i guiden, og det er netop isoleringen, der adskiller et liggeunderlag fra en almindelig luftmadras, hvor kulden fra jorden trænger op.</p>
<p>Varmen kommer fra to ting: et fyld af Thermolite og en reflekterende belægning, der holder mere af kropsvarmen inde. Underlaget er 6 cm tykt, så du ligger blødt, og med en vægt på 590 g kan det sagtens komme med i rygsækken på en vandretur.</p>
HTML,
			'good'    => [ 'Kolde nætter i telt', 'Vandre- og cykelture', 'Dig, der fryser let' ],
			'less'    => [ 'Dig, der vil have en høj madras som en rigtig seng' ],
		],
		[
			'ean'     => '5045274557503',
			'price'   => 499,
			'name'    => 'Trespass Night Hive',
			'role'    => 'Bedst til vandring og festival',
			'reviews' => [],
			'verdict' => 'Kompakt liggeunderlag med luftfyldte skumkamre, der er nemt at have med på turen.',
			'why'     => <<<'HTML'
<p>Trespass Night Hive er til dig, der skal bære underlaget selv – på vandreturen, til festivalen eller på cykelferien. Pakket sammen er det meget kompakt, så det kan ligge i eller på rygsækken uden at fylde det hele.</p>
<p>Underlaget er bygget med luftfyldte skumkamre. Luften giver komfort, og skummet hjælper med at holde på varmen, så du ikke mærker kulden fra jorden på samme måde som på en almindelig luftmadras. Det er ikke lige så tykt som en gæstemadras, men til en nat eller to i teltet er det et let og praktisk valg.</p>
HTML,
			'good'    => [ 'Festival og vandring', 'Dig, der rejser let', 'Telt med lidt plads' ],
			'less'    => [ 'Gæsteseng derhjemme' ],
		],
		[
			'ean'     => '3138522082611',
			'price'   => 330,
			'name'    => 'Coleman Maxi Comfort Single',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Komfortabel og holdbar enkelt luftmadras, 198 x 82 x 22 cm.',
			'why'     => <<<'HTML'
<p>Coleman Maxi Comfort Single er en enkel og holdbar luftmadras på 198 x 82 x 22 cm til teltet, sommerhuset eller gæsteværelset.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Telt og sommerhus' ],
			'less'    => [ 'Kolde nætter' ],
		],
		[
			'ean'     => '4001690410335',
			'price'   => 473,
			'name'    => 'High Peak Dallas Twin',
			'role'    => 'Bedst til to',
			'reviews' => [],
			'verdict' => 'Dobbelt luftmadras fra High Peak, så I kan sove to på én madras i teltet eller på gæsteværelset.',
			'why'     => <<<'HTML'
<p>High Peak Dallas Twin er til jer, der er to og hellere vil dele én madras end ligge på hver sin. Det er en dobbelt luftmadras med plads til to personer, så der ikke opstår en kold sprække mellem to enkeltmadrasser midt om natten.</p>
<p>Madrassen er lavet til komfort, men er samtidig kompakt, når luften er lukket ud. Den fylder derfor ikke meget i bilen på vej til campingpladsen eller i skabet, når den ikke er i brug.</p>
<p>Guidens andre modeller er alle til én person. Dallas Twin er valget, når I er et par, eller når gæsterne kommer to ad gangen.</p>
HTML,
			'good'    => [ 'Par i telt', 'Gæster, der kommer to', 'Campingferie i bil' ],
			'less'    => [ 'Dig, der sover alene', 'Kolde nætter uden ekstra isolering' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en luftmadras</h2><h3>Luftmadras eller liggeunderlag?</h3><p>En luftmadras er tyk og blød og god til campingpladsen og gæsteværelset. Et liggeunderlag er lettere og isolerer bedre – det er bedst til vandreture og kolde nætter.</p><h3>Isolering</h3><p>Luft leder kulden fra jorden op. Sov du koldt på en almindelig luftmadras, så læg et tæppe eller et skumunderlag under, eller vælg en isoleret model.</p><h3>Pumpe</h3><p>En indbygget pumpe sparer dig for at medbringe en ekstra pumpe. Ellers er en elpumpe til bilens 12 V-stik en god investering.</p><p>Se alle <a href="/camping/liggeunderlag/">liggeunderlag og luftmadrasser</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvorfor fryser man på en luftmadras?', 'Luften i madrassen bliver kold af jorden. Læg et isolerende lag under eller over, eller vælg en isoleret madras.' ],
		[ 'Hvor tyk skal en luftmadras være?', 'Til camping er 20–25 cm almindeligt. Højere madrasser er mere som en rigtig seng.' ],
		[ 'Hvordan finder man et hul i en luftmadras?', 'Pust den op, og pensl sæbevand på overfladen. Der hvor der kommer bobler, er hullet.' ],
	],
];
