<?php
/**
 * Købsguide: multitool. Fakta kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-multitool',
	'keyword'  => 'multitool',
	'title'    => 'Multitool: Vores bud på de 5 bedste multitools og lommeknive til friluftslivet',
	'excerpt'  => 'Skal du have et multitool med i rygsækken, i bæltet eller på nøgleringen? Her er vores bud på de 5 bedste multitools fra de butikker, vi samarbejder med – fra Leathermans Wave Plus til den klassiske schweizerkniv.',
	'more_cat' => 'multitools',
	'intro'    => <<<'HTML'
<p>Et godt multitool er et af de små stykker udstyr, du aldrig fortryder at have med. Det kan fikse en løs skrue ved teltet, skære snor over, åbne en dåse eller klemme en splint ud af en fisk. Alt sammen uden at du skal slæbe en hel værktøjskasse rundt.</p><p>Her er fem multitools, der dækker forskellige behov: det store tangmultitool til krævende opgaver, det lette multitool til hverdagen, et prisvenligt valg, et lille nøgleringsværktøj og den klassiske schweizerkniv. Længere nede kan du læse om, hvad du skal kigge efter, og hvordan du vælger efter dine behov.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0037447000737',
			'price'   => 900,
			'name'    => 'Leatherman Wave Plus',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Leathermans mest populære multiværktøj, nu med udskiftelig premium wire cutter og plads til bits.',
			'why'     => <<<'HTML'
<p>Leatherman Wave Plus er opdateret udgave af Leathermans mest populære multiværktøj. Plus-udgaven har en udskiftelig premium wire cutter og mulighed for at montere forskellige bits, så den kan tilpasses de opgaver, du skal løse.</p>
<p>Wave er kendt og elsket for de udvendige og selvlåsende knivblade, som gør det nemt at åbne og bruge dem med én hånd. Det er et alsidigt, solidt værktøj, som passer lige så godt i rygsækken som i værktøjskassen derhjemme.</p>
HTML,
			'good'    => [ 'Dig, der vil have ét multitool til det meste', 'Telt, bål og reparationer', 'Dig, der vil kunne tilpasse værktøjet med bits' ],
			'less'    => [ 'Dig, der kun vil have noget til nøglebundtet' ],
		],
		[
			'ean'     => '0037447017490',
			'price'   => 750,
			'name'    => 'Leatherman Skeletool CX',
			'role'    => 'Bedst til hverdagen',
			'reviews' => [],
			'verdict' => 'Ultralet og stilren konstruktion på blot 142 gram og 10 cm lukket – til hverdagsbrug og friluftsliv.',
			'why'     => <<<'HTML'
<p>Leatherman Skeletool CX er til dig, der vil have maksimal funktionalitet i en let og stilren konstruktion. Det vejer blot 142 gram og er 10 cm langt lukket, så det er kompakt nok til at have med hver dag.</p>
<p>Selvom det er let, er det stadig robust nok til almindelig friluftsbrug. Et godt valg, hvis du vil have et multitool, du faktisk har på dig, fordi du knap nok mærker det.</p>
HTML,
			'good'    => [ 'Daglig brug', 'Vandreture, hvor vægten tæller', 'Dig, der vil have et pænt design' ],
			'less'    => [ 'Dig, der har brug for mange funktioner' ],
		],
		[
			'ean'     => '0013658152144',
			'price'   => 348,
			'name'    => 'Gerber Suspension-NXT',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Gerbers Suspension-NXT er kvalitetsværktøj med fokus på detaljen – til både hverdag og krævende opgaver.',
			'why'     => <<<'HTML'
<p>Gerber Suspension-NXT er et multitool, hvor der er kælet for detaljerne. Det giver følelsen af at holde et ordentligt stykke kvalitetsværktøj, der kan bruges til de krævende opgaver, både hjemme i hverdagen og ude i naturen.</p>
<p>Prisen er lavere end for de store Leatherman-modeller, så det er et godt sted at starte, hvis du ikke har haft et tangmultitool før. Du får et værktøj, der gør det, du forventer, uden at du skal bruge ret meget.</p>
HTML,
			'good'    => [ 'Dig, der får det første tangmultitool', 'Hverdag og friluftsliv', 'Dig, der vil spare lidt penge' ],
			'less'    => [ 'Dig, der vil have det allerletteste værktøj' ],
		],
		[
			'ean'     => '0037447020209',
			'eans'    => [ '0037447026928', '0037447640698' ],
			'price'   => 375,
			'name'    => 'Leatherman Micra',
			'role'    => 'Bedst til nøgleringen',
			'reviews' => [],
			'verdict' => 'Kompakt multitool med 10 værktøjer, 6,35 cm sammenfoldet og cirka 50 gram.',
			'why'     => <<<'HTML'
<p>Leatherman Micra samler 10 anvendelige værktøjer i et lille multitool. Sammenfoldet er det 6,35 cm langt og vejer cirka 50 gram, så det kan sidde i nøglebundtet eller ligge i lommen uden at fylde.</p>
<p>Det er et godt supplement til fisketuren og friluftslivet, hvor du ikke vil bære et stort værktøj hele tiden. Det klarer de små opgaver, mens et større multitool tager de store.</p>
HTML,
			'good'    => [ 'Nøglering og lomme', 'Fisketuren', 'Dig, der vil have et lille ekstra værktøj' ],
			'less'    => [ 'Større opgaver, hvor du har brug for en tang' ],
		],
		[
			'ean'     => '7611160100092',
			'price'   => 199,
			'name'    => 'Victorinox Spartan',
			'role'    => 'Den klassiske schweizerkniv',
			'reviews' => [],
			'verdict' => 'Klassisk schweizerkniv på 91 mm med 12 funktioner, bl.a. proptrækker og dåseåbner.',
			'why'     => <<<'HTML'
<p>Victorinox Spartan er en klassisk schweizerkniv på 91 mm med 12 funktioner, blandt andet proptrækker og dåseåbner. Den har ingen tang, men et velsorteret udvalg af redskaber, der dækker de fleste af de små opgaver, du møder på en tur.</p>
<p>Det er et godt valg til dig, der foretrækker en lommekniv frem for et tangmultitool. Den er let at have i lommen og er nem at bruge uden at skulle lære mange funktioner at kende.</p>
HTML,
			'good'    => [ 'Madlavning og picnic', 'Dig, der foretrækker en lommekniv', 'Mindre budget' ],
			'less'    => [ 'Dig, der har brug for en tang' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et multitool</h2><h3>Tangmultitool eller lommekniv</h3><p>Et tangmultitool har en tang som omdrejningspunkt og er godt til reparationer, ledning og greb. En schweizerkniv har ingen tang, men har typisk flere knive, sakse og små redskaber, der klapper ud fra siden. Vælg efter, hvilken slags opgaver du skal løse hyppigst.</p><h3>Vægt og størrelse</h3><p>Et stort multitool vejer mere og fylder mere, men er også stærkere og mere komfortabelt at holde. Skal det med på vandreture eller sidde i lommen hver dag, er en lille eller let model ofte det bedste valg.</p><h3>Funktioner</h3><p>Flere funktioner er ikke altid bedre. Tænk over, hvilke du faktisk kommer til at bruge: en kniv, en sav, en skruetrækker, en dåseåbner eller en wire cutter. Har du brug for en bestemt funktion, så tjek, at den sidder på værktøjet.</p><h3>Låsning og knivblad</h3><p>Et selvlåsende knivblad er sikrere at bruge. Kan knivbladene åbnes udefra, er det nemt at bruge værktøjet med én hånd, selv uden at folde tangen ud.</p><h3>Materialer og vedligeholdelse</h3><p>Rustfrit stål er et godt valg, hvis værktøjet skal ud i fugt. Tør værktøjet af efter brug, og smør ledene en gang imellem, så alt kører let.</p><p>Se hele udvalget af <a href="/udstyr/multitools/">multitools</a> og find det rigtige tilbehør.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste multitool til friluftsliv?', 'Et tangmultitool som Leatherman Wave Plus er et godt valg, fordi det dækker mange opgaver. Vil du spare vægt, er et lettere multitool eller en lille schweizerkniv et godt alternativ.' ],
		[ 'Hvad er forskellen på et multitool og en schweizerkniv?', 'Et multitool har normalt en tang som hovedfunktion, mens en schweizerkniv har knive og redskaber, der klapper ud fra siden. Begge dele kan bruges til friluftsliv.' ],
		[ 'Hvilket multitool er bedst til nybegyndere?', 'Et enkelt og prisvenligt tangmultitool som Gerber Suspension-NXT er et godt sted at begynde. Du får de mest brugte funktioner uden at betale for ting, du ikke bruger.' ],
		[ 'Må jeg have et multitool med på rejse?', 'Det afhænger af reglerne, hvor du er. Tjek altid de gældende regler for kniv og værktøj, og læg værktøjet i indskrevet bagage, hvis du skal flyve.' ],
		[ 'Hvor tungt er et godt multitool?', 'Det varierer meget. Skeletool CX vejer 142 gram, mens små modeller som Micra vejer omkring 50 gram. Vælg efter, hvor meget du vil bære.' ],
		[ 'Hvad betyder det, at knivbladet er selvlåsende?', 'Det betyder, at knivbladet låser sig fast, når det er åbnet, og ikke kan klappe sammen over fingrene. Det er vigtigt for sikkerheden, når du skærer.' ],
		[ 'Hvordan vedligeholder jeg et multitool?', 'Tør det af efter brug, rens det for snavs, og sæt en lille dråbe olie på ledene en gang imellem. Slib knivbladet, når det bliver sløvt.' ],
		[ 'Kan jeg bruge et multitool til at lave bål?', 'Ja, du kan bruge knivbladet og eventuelt savbladet til at forberede brænde og optændingsflis. Til større opgaver er en rigtig friluftskniv eller økse dog bedre.' ],
		[ 'Hvilke funktioner er vigtigst i et multitool?', 'Det afhænger af dig, men mange har mest glæde af tang, kniv, skruetrækker og dåseåbner. Tænk over de opgaver, du kommer ud for hyppigst.' ],
		[ 'Skal jeg vælge et multitool med eller uden bits?', 'Med bits kan du tilpasse værktøjet til flere typer skruer. Det er en fordel, hvis du bruger det til reparationer, men ikke nødvendigt til lettere hverdagsbrug.' ],
	],
];
