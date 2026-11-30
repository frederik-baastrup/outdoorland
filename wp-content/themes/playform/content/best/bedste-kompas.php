<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'bedste-kompas',
	'title'   => 'Kompas: Vores bud på de 5 bedste kompasser til vandring og orientering',
	'excerpt' => 'Et kompas til skov, fjeld og kajak skal være let at aflæse og svare hver gang. Her er vores bud på de 5 bedste kompasser fra de butikker, vi samarbejder med.',
	'more_cat'=> 'udstyr',
	'keyword' => 'kompas',
	'intro'    => <<<'HTML'
<p>Mobilen løber tør for strøm, og skoven ser pludselig ens ud i alle retninger. Et kompas har ingen batterier, ingen dækning og ingen skærm, der kan gå i stykker, og derfor hører det stadig hjemme i rygsækken – også hvis du plejer at gå med GPS.</p><p>Her er vores bud på de 5 bedste kompasser hos de butikker, vi samarbejder med: fra et enkelt begynderkompas til et præcist linealkompas, et let spejlkompas og en model, der kan monteres på kajakken.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7318860194849',
			'price'   => 189,
			'name'    => 'Silva Ranger',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Robust linealkompas med DryFlex-greb, indbygget lup og målestok til 1:25.000- og 1:50.000-kort – et alsidigt valg til vandring.',
			'why'     => <<<'HTML'
<p>Silva Ranger er kompasset, du kan give til de fleste, der vil lære at navigere med kort. Det er et linealkompas, så du lægger kanten mod linjen på kortet, drejer huset og følger nålen. Kompashuset har et DryFlex-gummigreb, som giver et sikkert hold, også når hænderne er våde eller kolde.</p>
<p>I bundpladen sidder en indbygget lup, der gør det nemmere at læse små detaljer på kortet, og målestokkene til 1:25.000 og 1:50.000 passer til de kort, man typisk bruger på tur i Danmark og Norden. Der er desuden en millimeterskala og en deklinationsskala. Kompasset er beregnet til vandreture, jagt og backpacking, hvor du skal bruge noget enkelt, der holder.</p>
HTML,
			'good'    => [ 'Vandreture med kort', 'Dig, der vil lære at navigere', 'Vådt og koldt vejr' ],
			'less'    => [ 'Dig, der kun skal bruge et minikompas som reserve' ],
		],
		[
			'ean'     => '7318860195488',
			'price'   => 128,
			'name'    => 'Silva Field',
			'role'    => 'Bedst til begyndere',
			'reviews' => [],
			'verdict' => 'Enkelt begynderkompas med drejeligt hus, målestokke til 1:25.000 og 1:50.000 og aftagelig snor – til spejdere, skolen og de første ture.',
			'why'     => <<<'HTML'
<p>Silva Field er det oplagte første kompas. Det er lavet til begyndere og til undervisning og spejderaktiviteter, hvor enkelhed er vigtigere end ekstra funktioner. Det drejelige hus og de tydelige skalaer gør det let at forstå, hvad man gør, når man tager en retning fra kortet.</p>
<p>Kompasset har målestokke til 1:25.000 og 1:50.000 og en aftagelig snor, så det kan hænge om halsen og ikke forsvinde i bunden af tasken. Det er også et rimeligt valg, hvis børnene skal have deres eget kompas til skovturen eller til at lære at orientere sig.</p>
HTML,
			'good'    => [ 'Børn og spejdere', 'De første navigationsture', 'Dig, der vil have et enkelt og billigt kompas' ],
			'less'    => [ 'Dig, der vil have lup eller spejl til præcis pejling' ],
		],
		[
			'ean'     => '7318860185724',
			'price'   => 208,
			'name'    => 'Silva Ranger SL',
			'role'    => 'Bedst til præcis pejling',
			'reviews' => [],
			'verdict' => 'Let spejlkompas på 23 gram med sigtehul, solur og selvlysende markeringer – lille nok til altid at være med.',
			'why'     => <<<'HTML'
<p>Silva Ranger SL er et sigtekompas, hvor du holder spejlet op foran dig, sigter gennem hullet og aflæser retningen, mens du ser på mål og nål på samme tid. Det giver en mere præcis pejling over længere afstand end et almindeligt pladekompas, og det er derfor et godt valg til fjeld, klatring og terræn, hvor du skal finde et bestemt punkt i landskabet.</p>
<p>Kompasset vejer kun 23 gram og er så lille, at det kan sidde i lommen eller fastgøres med en sikkerhedsnål. Det har et indbygget solur og selvlysende markeringer, og det flyder, hvis det falder i vandet. Mange bruger det som reservekompas, der altid er med, ved siden af et større linealkompas.</p>
HTML,
			'good'    => [ 'Præcis pejling', 'Fjeldture og klatring', 'Som let reservekompas' ],
			'less'    => [ 'Dig, der vil lægge kompasset direkte på kortet som lineal' ],
		],
		[
			'ean'     => '7318860194726',
			'price'   => 325,
			'name'    => 'Silva Expedition',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => 'Linealkompas med høj præcision, aftagelig afstandssnor, forstørrelsesglas og selvlysende markeringer til erfarne brugere.',
			'why'     => <<<'HTML'
<p>Silva Expedition er til dig, der navigerer meget og stiller større krav. Det er et klassisk linealkompas med høj præcision og avancerede funktioner, udviklet til erfarne friluftsfolk og professionelle brugere. Det har en basisplade til kortarbejde, en aftagelig afstandssnor og et forstørrelsesglas, der hjælper på de fine linjer.</p>
<p>De selvlysende markeringer gør det muligt at aflæse retningen i mørke, når du skal følge en kurs om natten eller i tæt tåge. Det er et valg til længere ekspeditioner og til dig, der gerne vil have et kompas, der kan bruges i mange år.</p>
HTML,
			'good'    => [ 'Erfarne navigatører', 'Længere ture og ekspeditioner', 'Aflæsning i mørke' ],
			'less'    => [ 'Dig, der blot skal bruge et kompas til en enkelt skovtur' ],
		],
		[
			'ean'     => '7318860191237',
			'price'   => 480,
			'name'    => 'Silva 58 Kayak',
			'role'    => 'Til kajakken',
			'reviews' => [],
			'verdict' => 'Kompakt og let kajakkompas, der monteres på dækslinerne med gummistropper uden boring – vandtæt med ridsefast glas.',
			'why'     => <<<'HTML'
<p>Silva 58 Kayak er bygget til at sidde fast foran dig på kajakken, så du kan holde kursen over åbent vand uden at skulle grave i tasken. Det monteres på dækslinerne med gummistropper, så du ikke skal bore i skroget.</p>
<p>Kompasset er helt vandtæt og har et ridsefast glas, hvilket er nødvendigt, når det sidder udsat for sprøjt og slid. Det er kompakt og let, og det passer til både havkajak og turer på søer, hvor sigtbarheden pludselig kan forsvinde.</p>
HTML,
			'good'    => [ 'Havkajak og søture', 'Fast kurs på vandet', 'Vådt miljø' ],
			'less'    => [ 'Dig, der skal bruge kompasset sammen med et kort på land' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du det bedste kompas</h2><h3>Pladekompas eller spejlkompas</h3><p>Et pladekompas har en gennemsigtig basisplade med lineal, og du lægger det direkte på kortet for at finde en retning. Det er det mest almindelige valg til vandring og skovture. Et spejlkompas har et opklappeligt spejl og et sigtehul, så du kan pejle et punkt i terrænet langt mere præcist. Mange erfarne tager begge dele med.</p><h3>Målestok på kortet</h3><p>Tjek, at kompassets lineal passer til de kort, du bruger. 1:25.000 og 1:50.000 er de mest udbredte på tur. En lup i bundpladen er en fordel, hvis du har svært ved at se de fine linjer.</p><h3>Deklination og hældning</h3><p>Nålen peger mod magnetisk nord, mens kortets linjer følger det geografiske nord. Forskellen kaldes deklination, og den ændrer sig med stedet. Et kompas med deklinationsskala lader dig rette for den, hvilket især betyder noget på længere ture og i større områder.</p><h3>Selvlysende markeringer</h3><p>Skal du bruge kompasset i skumringen eller i mørke, er selvlysende markeringer en stor hjælp. De lader dig aflæse retningen uden pandelampe, og det sparer både strøm og nattesyn.</p><h3>Vægt og pakning</h3><p>Et kompas skal være let at have med, ellers bliver det i bilen. Vælg en model, der kan hænge i en snor om halsen eller sidde i lommen på rygsækkens hoftebælte, så du hurtigt kan hive det frem.</p><p>Se også vores guides til <a href="/vandrerygsaek/">vandrerygsæk</a> og <a href="/lommelygte/">lommelygte</a>, og se alle <a href="/udstyr/">udstyr</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste kompas til begyndere?', 'Et enkelt pladekompas med drejeligt hus og tydelige skalaer er det bedste til begyndere. Silva Field er lavet til netop det, og det har målestokke til 1:25.000 og 1:50.000.' ],
		[ 'Hvad er forskellen på et pladekompas og et spejlkompas?', 'Et pladekompas lægges direkte på kortet og bruges til at finde retninger. Et spejlkompas holdes op foran dig og giver en mere præcis pejling af punkter i terrænet.' ],
		[ 'Skal jeg bruge kompas, hvis jeg har GPS eller mobil?', 'Ja, kompasset er din reserve. Det kræver ingen strøm, ingen dækning og kan ikke løbe tør for batteri, så det virker, når elektronikken svigter.' ],
		[ 'Hvad er deklination på et kompas?', 'Deklination er forskellen mellem magnetisk nord, som nålen peger mod, og geografisk nord på kortet. Et kompas med deklinationsskala lader dig rette for forskellen.' ],
		[ 'Hvilken målestok skal et kompas have?', '1:25.000 og 1:50.000 er de mest almindelige at bruge på tur i Danmark og Norden. Vælg et kompas, hvis lineal passer til de kort, du bruger.' ],
		[ 'Kan et kompas bruges til kajak?', 'Ja, men et kajakkompas er bedst. Det monteres på dækslinerne og er bygget til at blive vådt, så du kan holde kursen uden at tage det i hånden.' ],
		[ 'Hvordan holder jeg mit kompas i orden?', 'Opbevar det væk fra magneter, mobiler og stål, som kan forstyrre nålen. Tjek, at nålen bevæger sig frit og ikke har en luftboble, før du tager af sted.' ],
		[ 'Hvad betyder selvlysende markeringer på et kompas?', 'Selvlysende markeringer gør det muligt at aflæse retningen i mørke uden lommelygte. De er en fordel til natture, tåge og skumring.' ],
		[ 'Kan børn bruge et rigtigt kompas?', 'Ja, et enkelt kompas som Silva Field er velegnet til børn og spejdere. Lad dem øve med en kendt rute først, så de lærer at stole på nålen.' ],
	],
];
