<?php
/**
 * Købsguide: trekkingstave. Fakta kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-trekkingstave',
	'keyword'  => 'trekkingstave',
	'title'    => 'Trekkingstave: Vores bud på de 5 bedste trekkingstave og vandrestave',
	'excerpt'  => 'Skal du have trekkingstave med på vandreturen? Her er vores bud på de 5 bedste trekkingstave fra de butikker, vi samarbejder med – fra enkle aluminiumsstave til ultralette carbonmodeller.',
	'more_cat' => 'vandrestave',
	'intro'    => <<<'HTML'
<p>Trekkingstave aflaster knæ og ryg, giver stabilitet på ujævnt underlag og hjælper dig med at holde tempoet, når rygsækken er tung. Mange fortæller, at de først for alvor opdager forskellen efter den første lange nedstigning, hvor stavene tager en del af belastningen.</p><p>Her er fem trekkingstave, der dækker forskellige behov: en robust allround-stav, en prisvenlig aluminiumsstav, en ultraletvægts carbonstav, det billigste sæt i let aluminium og en kompromisløs stav til hele året. Nedenfor kan du også læse, hvad du skal kigge efter, når du vælger.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0793661665182',
			'eans'    => [ '0793661665182', '0793661666288' ],
			'price'   => 583,
			'name'    => 'Black Diamond Trail',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Gedigne allround-trekkingstave i tre sektioner af let og stærkt aluminium med hurtig FlickLock-justering.',
			'why'     => <<<'HTML'
<p>Black Diamond Trail er den seneste generation af de populære allround-trekkingstave, og den tredelte udgave er lavet af let og stærkt 7075-aluminium. Konstruktionen er tænkt til at kunne bruges mange sæsoner i træk.</p>
<p>FlickLock-justeringen gør det hurtigt og sikkert at tilpasse længden undervejs, også når terrænet skifter. Det er en stav, du kan bruge både på dagsture og flerdagsture, og som passer til de fleste fødder og trin.</p>
HTML,
			'good'    => [ 'Dagsture og flerdagsture', 'Dig, der vil justere længden hurtigt', 'Dig, der vil have en alsidig stav' ],
			'less'    => [ 'Dig, der vil have den allerletteste stav' ],
		],
		[
			'ean'     => '8023349031995',
			'price'   => 449,
			'name'    => 'Masters Scout',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Solide teleskopiske vandrestave i aluminium med komfortabelt greb – god balance mellem kvalitet og pris.',
			'why'     => <<<'HTML'
<p>Masters Scout er et solidt valg til vandrere, der ønsker en god balance mellem kvalitet og pris. De teleskopiske stave består af tre sektioner i slidstærkt aluminium og har et komfortabelt T6-greb samt en justerbar sort pol.</p>
<p>Du får en stav, der er enkel at bruge, og som klarer almindelige vandreture uden at koste for meget. Det er et godt sted at starte, hvis du er ny i trekking og vil prøve, om stave er noget for dig.</p>
HTML,
			'good'    => [ 'Begyndere', 'Weekendture og dagsture', 'Dig, der vil have en fornuftig pris' ],
			'less'    => [ 'Dig, der vil have kulfiber og lav vægt' ],
		],
		[
			'ean'     => '0793661667087',
			'eans'    => [ '0793661667087', '0793661667070', '0793661667094' ],
			'price'   => 1107,
			'name'    => 'Black Diamond Distance Carbon FLZ',
			'role'    => 'Ultralet carbonstav',
			'reviews' => [],
			'verdict' => 'Tredelte stave i 100 % kulfiber med Z-Pole-teknologi, der folder hurtigt ud og er lette at have med.',
			'why'     => <<<'HTML'
<p>Black Diamond Distance Carbon FLZ er tredelte stave fremstillet af 100 % kulfiber. De foldes hurtigt ud ved hjælp af Speed Cone-teknologi, og FlickLock+ systemet med aluminiumslås gør det muligt at justere længden.</p>
<p>Den lave vægt mærkes, når du går mange timer, og de foldede stave fylder ikke meget i rygsækken. De er dyre, men et godt valg, hvis du går mange kilometer, og hvor hver gram tæller.</p>
HTML,
			'good'    => [ 'Lange ture', 'Dig, der vil spare vægt', 'Dig, der vil have stave, der kan foldes sammen' ],
			'less'    => [ 'Dig, der vil holde budgettet lavt' ],
		],
		[
			'ean'     => '5709388149978',
			'price'   => 383,
			'name'    => 'Robens Grasmere T7',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Sæt med lette og stærke vandrestave i 7075-aluminium til vandreture, trekking og ujævnt terræn.',
			'why'     => <<<'HTML'
<p>Robens Grasmere T7 er guidens billigste bud og et sæt stave, der giver dig ekstra støtte og balance, uden at du skal bruge mange penge. Stavene er lavet af 7075-aluminium, som er en let og samtidig stærk legering, og de er tænkt til både almindelige vandreture og mere krævende terræn.</p>
<p>Det gør dem til et oplagt valg, hvis du vil finde ud af, om trekkingstave er noget for dig, eller hvis du vil have et ekstra sæt til familien eller sommerhuset. Går du mange kilometer hver uge, kan det betale sig at se på de lettere eller mere robuste modeller i guiden.</p>
HTML,
			'good'    => [ 'Dig, der vil holde budgettet lavt', 'Dagsture og weekendture', 'Et ekstra sæt til familien' ],
			'less'    => [ 'Dig, der vil have kulfiber og laveste vægt' ],
		],
		[
			'ean'     => '0040818102381',
			'price'   => 735,
			'name'    => 'MSR DynaLock Explore',
			'role'    => 'Til alle årstider',
			'reviews' => [],
			'verdict' => 'Robuste tredelte teleskopstave fra MSR, der kombinerer styrke og praktisk funktion til fire sæsoner.',
			'why'     => <<<'HTML'
<p>MSR DynaLock Explore er skabt til krævende brugere, som vil have en teleskopstav med kompromisløs styrke og praktisk funktionalitet. Staven er tredelt og har en længde på 100–140 cm.</p>
<p>Det er en stav, der er bygget til fire sæsoner, så du kan tage den med på vandretur om sommeren og på vinterture. Længden på 100–140 cm gør, at den passer til de fleste.</p>
HTML,
			'good'    => [ 'Fire-sæsons brug', 'Dig, der går i krævende terræn', 'Dig, der vil have en solid stav' ],
			'less'    => [ 'Dig, der leder efter det billigste valg' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du trekkingstave</h2><h3>Aluminium eller carbon</h3><p>Aluminiumsstave er robuste og billigere. De kan tage et slag, og hvis de bliver bøjet, kan de ofte rettes ud. Carbonstave er lettere, og det mærkes efter mange timer, men de er dyrere og mere følsomme overfor skarpe slag. Vælg efter, hvor ofte du går, og hvor meget vægt betyder for dig.</p><h3>Justering og låsesystem</h3><p>Der er to hovedtyper af låse. Med FlickLock klapper du en lås op og i, og det går hurtigt og kan gøres med handsker på. Twist-Lock drejes, og kræver lidt mere omtanke, men er enkelt og let. Uanset typen skal låsen holde fast, også når du læner din vægt på staven.</p><h3>Længde og foldbare stave</h3><p>Som tommelfingerregel skal albuen være cirka 90 grader, når du holder på grebet med staven ned i jorden. Teleskopstave kan justeres i længde, mens foldbare stave pakker meget lille sammen og er lette at have i rygsækken.</p><h3>Greb og håndstrop</h3><p>Grebet skal være behageligt, også når hænderne sveder. Kork og skum er almindelige materialer. En god håndstrop fordeler vægten og aflaster grebet.</p><h3>Spidser, tallerkener og tilbehør</h3><p>Hårdmetalspidser giver godt greb på sten og fast jord. Gummidupper beskytter spidsen og er rare på asfalt. Tallerkener forhindrer, at stavene synker i blødt underlag som sne og mudder.</p><p>Se hele udvalget af <a href="/udstyr/vandrestave/">vandrestave</a> og find de rigtige tilbehør.</p>
HTML,
	'faq'      => [
		[ 'Hvad er de bedste trekkingstave?', 'Det afhænger af dine behov. Black Diamond Trail er et alsidigt valg til de fleste, mens carbonstave som Distance Carbon FLZ er bedst, hvis du går mange timer og vil spare vægt.' ],
		[ 'Skal jeg bruge en eller to trekkingstave?', 'De fleste bruger to stave, fordi de så fordeler belastningen jævnt og får bedre balance. En enkelt stav kan dog være rar, hvis du kun vil have lidt hjælp eller skal bruge en hånd til andet.' ],
		[ 'Hvilken længde skal trekkingstave have?', 'Staven har den rigtige længde, når din albue er omkring 90 grader, når du holder på grebet med spidsen i jorden. Teleskopstave kan justeres, så du kan forkorte på opstigninger og forlænge på nedstigninger.' ],
		[ 'Er carbon eller aluminium bedst til trekkingstave?', 'Carbon er lettere, men dyrere og mere skrøbeligt ved skarpe slag. Aluminium er billigere og mere robust. Begge dele kan være det rigtige valg afhængigt af din måde at gå på.' ],
		[ 'Hvad er forskellen på FlickLock og Twist-Lock?', 'FlickLock er en klaplås, der åbnes og lukkes med en hånd. Twist-Lock lukkes ved at dreje staven. FlickLock er typisk hurtigst at bruge, især med handsker på.' ],
		[ 'Kan jeg tage trekkingstave med i flyet?', 'Stave kan normalt ikke komme med i håndbagagen. Pak dem i indskrevet bagage, eller vælg foldbare stave, der fylder mindre.' ],
		[ 'Hvordan bruger jeg trekkingstave korrekt?', 'Før hånden op nedefra gennem strappen, og lad strappen bære vægten i stedet for at klemme om grebet. Sæt stavene skråt bagud og skub dig frem i takt med dine skridt.' ],
		[ 'Er trekkingstave gode for knæene?', 'Ja, mange oplever, at stavene aflaster knæ og led, især på nedstigninger og med tung rygsæk. De giver også ekstra stabilitet på ujævnt underlag.' ],
		[ 'Hvordan vedligeholder jeg mine trekkingstave?', 'Skyl dem af efter våde ture, og lad dem tørre i adskilt tilstand, før du pakker dem sammen. Så undgår du korrosion og låse, der sidder fast.' ],
		[ 'Hvad bruger man tallerkener til på trekkingstave?', 'Tallerkener sidder nederst på staven og forhindrer, at den synker for dybt ned i sne eller blød jord. De fleste stave leveres med små tallerkener, som kan udskiftes.' ],
	],
];
