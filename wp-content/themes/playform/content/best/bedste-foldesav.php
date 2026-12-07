<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-foldesav',
	'keyword'  => 'foldesav',
	'title'    => 'Foldesav: Vores bud på de 5 bedste foldesave til bål og lejr',
	'excerpt'  => 'En foldesav fylder næsten ingenting i rygsækken, men gør det nemt at save bålbrænde og grene til. Her er vores bud på de 5 bedste foldesave fra de butikker, vi samarbejder med.',
	'more_cat' => 'knive',
	'intro'    => <<<'HTML'
<p>Med en foldesav i lommen eller rygsækken kommer du langt med få gram. Du kan save grene til bålbrænde, rydde et par kviste til teltpladsen og lave pløkke og pinde til lejren – uden at slæbe på en tung buesav. Saven klappes sammen, når du er færdig, og bladet sidder trygt gemt i skaftet.</p><p>Her er fem foldesave, der dækker forskellige behov: den enkle klassiker, den japanske præcisionssav, den billige kædesav i lommeformat, den fladfoldede campsav og turlederen med selvlåsende klinge.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3123840006876',
			'price'   => 386,
			'name'    => 'Opinel No 18 Foldesav',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Foldesav med 18 cm savklinge i antirust-behandlet kulstofstål og lakeret skaft i bøg.',
			'why'     => <<<'HTML'
<p>Opinel No 18 er foldesaven til dig, der vil have en enkel, velkendt og alsidig sav til bål, have og tur. Den har en 18 cm lang og skarp savklinge i antirust-behandlet kulstofstål, og skaftet er i bøgetræ, der er lakeret, så det kan modstå fugt og dagligdagens slid.</p>
<p>Saven er stor nok til at tage ordentlige bidder af grene og kviste og alligevel lille nok til at ligge i rygsækkens sidelomme eller på værkstedshylden. Opinel er et velkendt navn i friluftsliv, og denne sav er et godt bud, hvis du kun vil have én foldesav til alt.</p>
HTML,
			'good'    => [ 'Allround til tur og have', 'Dig, der vil have en enkel sav', 'Grene til bålbrænde' ],
			'less'    => [ 'Meget tykke stammer – her er en buesav bedre' ],
		],
		[
			'ean'     => '4903585340171',
			'price'   => 315,
			'name'    => 'Silky Pocketboy Medium Teeth',
			'role'    => 'Bedst til bushcraft',
			'reviews' => [],
			'verdict' => 'Kompakt japansk foldesav fra Silky, som har over 100 års erfaring med robuste håndsave.',
			'why'     => <<<'HTML'
<p>Silky Pocketboy er til dig, der gerne vil have en foldesav fra et mærke, som lever af at lave håndsave. Silky er japansk og har mere end 100 års erfaring med robuste håndsave, og mange bushcraft-folk kender mærket netop for savene.</p>
<p>Pocketboy er den kompakte model, der er lavet til at have på sig eller i tasken, og Medium Teeth betyder mellemstore tænder – en mellemvej mellem hurtig og fin savning. Du får en sav, der er nem at have med, og som du kan bruge til bålbrænde og grene.</p>
HTML,
			'good'    => [ 'Bushcraft og lejrliv', 'Dig, der har brug for en kompakt sav', 'Grene og kviste' ],
			'less'    => [ 'Meget lavt budget' ],
		],
		[
			'ean'     => '5709388090171',
			'price'   => 148,
			'name'    => 'Robens Custer',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Kompakt foldesav med stålkæde i motorsavsdesign, der saver i begge retninger.',
			'why'     => <<<'HTML'
<p>Robens Custer er til dig, der vil have en sav i rygsækken uden at betale meget. Den er kompakt og har en stålkæde i motorsavsdesign med kraftige skæretænder, som kan æde sig gennem tykke stykker træ.</p>
<p>Tænderne er placeret, så kæden saver i begge retninger, og det giver en effektiv savning, hvor du ikke spilder kræfter på tilbagetrækningen. Den er et oplagt valg som reservesav i campingkassen, hvor man vil have noget praktisk og billigt.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Reservesav i tasken', 'Bålbrænde på lejren' ],
			'less'    => [ 'Dig, der savner et klassisk savblad' ],
		],
		[
			'ean'     => '0013658143814',
			'price'   => 429,
			'name'    => 'Gerber Freescape Camp Saw',
			'role'    => 'Bedst til rygsækken',
			'reviews' => [],
			'verdict' => 'Foldes helt fladt sammen uden at skulle skilles ad – ingen løse dele, der kan blive væk.',
			'why'     => <<<'HTML'
<p>Gerber Freescape Camp Saw er til dig, der vil have en sav, som pakker fladt og er nem at have med. Den har et innovativt design, hvor saven under transport foldes helt fladt sammen uden at skulle skilles ad på nogen måde.</p>
<p>Det betyder, at du ikke risikerer at miste løse dele ude i skoven, og at saven fylder meget lidt i rygsækken. Den er et godt valg til lejren, hvor du vil save bålbrænde og grene i håndterbare stykker uden at tænke på, at saven skal samles først.</p>
HTML,
			'good'    => [ 'Tur med rygsæk', 'Campingpladsen', 'Dig, der vil have en flad sav' ],
			'less'    => [ 'Dig, der leder efter den billigste sav' ],
		],
		[
			'ean'     => '7051750059285',
			'price'   => 319,
			'name'    => 'Øyo Tursag Hiking',
			'role'    => 'Bedst til vandreturen',
			'reviews' => [],
			'verdict' => 'Selvlåsende savklinge med diamantslebne tænder i japansk JIS-stål.',
			'why'     => <<<'HTML'
<p>Øyo Tursag Hiking er til dig, der går ture og vil have en sav, som gør det nemt at samle træ til bålet og rydde lidt krat. Savklingen er selvlåsende, så den holder sig åben, mens du arbejder, og den er lavet af japansk JIS-stål med diamantslebne tænder.</p>
<p>Den passer fint i en lomme på rygsækken og er en kompakt og praktisk tursav for dig, der vil have noget lidt skarpere end den helt billige.</p>
HTML,
			'good'    => [ 'Vandreture', 'Samle bålbrænde', 'Rydning af krat' ],
			'less'    => [ 'Meget tykke stammer' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en foldesav</h2><p>En foldesav er et lille redskab med mange forskelle. Du kan finde sav med buet klinge, lige klinge eller kæde, med fine tænder eller grove, og med skaft i træ eller gummi. Det rigtige valg afhænger af, hvad du skal save, og hvor ofte du gør det.</p>
<h3>Længde på savklingen</h3><p>En kort klinge på 12–15 cm er nem at have i lommen, men kræver mange strøg ved tykkere grene. En klinge på 18–25 cm tager større bidder pr. strøg og er bedre til bålbrænde. Til turen er en mellemstor sav ofte det bedste kompromis, mens større modeller passer bedre til sommerhuset og haven.</p>
<h3>Tænder og snit</h3><p>Grove tænder fjerner meget træ hurtigt og er gode til grønt og vådt træ. Fine tænder giver et pænere snit og passer til tørt træ og mere præcist arbejde. Mange foldesave saver på trækslaget, hvilket betyder, at du trækker saven mod dig for at save – det er lettere at kontrollere og giver en renere skæring.</p>
<h3>Låsning og sikkerhed</h3><p>Kig efter en sikker låsemekanisme, så bladet ikke klapper sammen, mens du saver. Selvlåsende klinger og stærke baglåse holder bladet åbent og beskytter fingrene. Hold altid fingrene bag savens skaft, og sav væk fra kroppen.</p>
<h3>Pleje</h3><p>Tør bladet af efter brug, og brug en let olieret klud, hvis klingen er i kulstofstål, som kan ruste. Fjern harpiks med lidt sprit, og opbevar saven foldet sammen og tør. Mange foldesave har udskiftelige klinger, så du ikke behøver at købe en ny sav, når tænderne bliver sløve. Til større brænde kan du kombinere saven med en <a href="/bedste-oekse/">øks</a>, og du kan se alle <a href="/udstyr/knive/">knive, økser og save</a> i vores udvalg. Til turen er vores guide til <a href="/vandrerygsaek/">vandrerygsække</a> også værd at kigge i.</p>
HTML,
	'faq'      => [
		[ 'Hvilken foldesav er bedst til bålbrænde?', 'En foldesav med en klinge på 18 cm eller mere og grove tænder er bedst til bålbrænde, fordi den tager store bidder pr. strøg. Til tyndere grene fungerer mindre save også fint.' ],
		[ 'Hvor tykke grene kan en foldesav save?', 'De fleste foldesave klarer grene på op til nogle få centimeters tykkelse uden problemer. Til tykkere stykker er en buesav eller en kædesav hurtigere.' ],
		[ 'Er en foldesav bedre end en øks?', 'Det afhænger af opgaven. En sav giver et rent snit og kræver mindre kraft til grene, mens en øks er hurtigere til at kløve og hugge. Mange har begge dele med.' ],
		[ 'Hvad betyder trækslag på en sav?', 'At saven skærer, når du trækker den mod dig. Det giver bedre kontrol og et pænere snit og er den metode, mange japanske save bruger.' ],
		[ 'Kan jeg have en foldesav med i flyet?', 'Nej, i håndbagagen kan en foldesav blive afvist, så pak den i indskrevet bagage, hvis du flyver. Tjek altid flyselskabets og lufthavnens regler før afrejse.' ],
		[ 'Hvordan holder jeg en foldesav skarp?', 'Tør klingen af efter brug, fjern harpiks, og skift klingen, når tænderne er sløve. De fleste foldesave har tænder, der ikke kan slibes hjemme.' ],
		[ 'Er en kædesav i lommeformat en god idé?', 'Den kan være et godt og billigt supplement, især til rygsækken. Kæden saver i begge retninger, men du skal bruge begge hænder og passe på fingrene.' ],
		[ 'Må jeg save grene i skoven?', 'Du må samle dødt træ op, der ligger på jorden, men det er ikke tilladt at save levende træer ned uden lov. Tjek grundejerens regler og lokale bestemmelser.' ],
		[ 'Hvad skal jeg vælge, hvis jeg kun vil have én foldesav?', 'En sav med 18–20 cm klinge, en sikker lås og et skaft, der ligger godt i hånden, dækker de fleste behov. Opinel No 18 er et enkelt og alsidigt bud.' ],
		[ 'Skal en foldesav have træskaft eller plastskaft?', 'Træ føles varmt og pænt, men kræver lidt pleje. Skaft i plast eller gummi tåler vejret og er nemmere at holde fast i, når hænderne er våde.' ],
	],
];
