<?php
/**
 * Købsguide: tarp (30. nov. 2026). Fakta kun fra butikkernes produktdata..
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-tarp',
	'keyword'  => 'tarp',
	'title'    => 'Tarp: Vores bud på de 5 bedste tarps til hængekøje, bushcraft og lejren',
	'excerpt'  => 'En tarp giver tørvejr og læ uden at fylde i rygsækken. Her er vores bud på de 5 bedste tarps fra de butikker, vi samarbejder med – fra billig basistarp til ultralet solotarp.',
	'more_cat' => 'tarp-shelter',
	'intro'    => <<<'HTML'
<p>En tarp er den enkleste måde at få tag over hovedet på. Spænd den op mellem to træer over hængekøjen, slå den ud som skråtag over bålstedet, eller brug den som ekstra overdækning foran teltet. Den vejer lidt, pakker småt og kan sættes op på mange måder – derfor er den en fast del af udstyret hos bushcraftere, hængekøjefolk og vandrere.</p><p>Men tarps er ikke ens. Størrelsen afgør, hvor tørt du sidder, materialet afgør vægten, og antallet af fastgørelsespunkter afgør, hvor mange måder du kan slå den op på. Her er fem tarps til forskellige behov og budgetter, valgt ud fra butikkernes produktdata og vores egen vurdering. Vi har ikke afprøvet dem selv.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0610696771025',
			'price'   => 499,
			'name'    => 'DD Hammocks Tarp 3x3',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Firkantet 3 x 3 meter tarp i 190T polyester med PU-belægning og 19 forstærkede fastgørelsespunkter.',
			'why'     => <<<'HTML'
<p>DD Hammocks Tarp 3x3 er den tarp, de fleste hængekøjefolk ender med at vælge, fordi den passer til så mange situationer. Med 3 x 3 meter dækker den en hængekøje med god margin til siderne, og den er stor nok til to personer, der skal sidde i læ ved bålet.</p>
<p>Materialet er 190T polyester med en PU-belægning på 3.000 mm vandsøjle, så den er bygget til rigtige regnskyl. Tarpen har 19 forstærkede fastgørelsespunkter, fordelt langs kanterne og på midten. Det giver dig mulighed for at slå den op som skråtag, som A-tag eller som lukket læ mod vinden – alt efter vejr og terræn.</p>
HTML,
			'good'    => [ 'Hængekøjen i skoven', 'Bushcraft og lejrliv', 'Dig, der vil have mange opsætninger' ],
			'less'    => [ 'Ultralet vandring, hvor hvert gram tæller' ],
		],
		[
			'ean'     => '5902194521970',
			'price'   => 405,
			'name'    => 'Bushmen Easy Tarp 4x3',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Tarp på 4 x 3 meter, der kommer som en samlet pakke med tilbehøret, så du kan slå den op med det samme.',
			'why'     => <<<'HTML'
<p>Bushmen Easy Tarp 4x3 er lavet til dig, der vil i gang uden først at skulle finde snor, pløkker og andet grej hver for sig. Tarpen kommer som en komplet pakke med det tilbehør, der skal til, så den er klar til første tur, når du pakker den ud.</p>
<p>Med 4 x 3 meter har den en ekstra meter i den ene retning i forhold til en kvadratisk 3 x 3, og det giver mere tag over hængekøjen, bålpladsen eller campingbordet. Prisen er den laveste i guiden, så den er oplagt til sommerhuset, haven, festivalen og de første nætter i skoven.</p>
HTML,
			'good'    => [ 'Første tarp', 'Det lille budget', 'Dig, der vil have lidt ekstra areal' ],
			'less'    => [ 'Lange ture, hvor du skal bære vægten' ],
		],
		[
			'ean'     => '5703384098285',
			'price'   => 755,
			'name'    => 'Nordisk Voss 20 PU Tarp',
			'role'    => 'Mest dækning',
			'reviews' => [],
			'verdict' => 'Stor tarp på 460 x 430 cm i ripstop-polyester med PU-belægning og 21 forstærkede fastgørelsespunkter – til lejren, hvor mange skal sidde tørt.',
			'why'     => <<<'HTML'
<p>Nordisk Voss 20 er guidens største tarp og den, du vælger, når der skal være plads til hele selskabet under taget. Med 460 x 430 cm kan den dække et bord, et køkken og flere stole på én gang eller bygge en stor forhal foran teltet.</p>
<p>Stoffet er ripstop-polyester med PU-belægning, som er slidstærkt og holder vandet ude. Der sidder 21 forstærkede fastgørelsespunkter langs kanterne og på midten, så du kan spænde den ud på mange måder. Til gengæld er en så stor tarp mest til bil, kano og faste lejrpladser, ikke til rygsækken på en lang vandretur.</p>
HTML,
			'good'    => [ 'Lejren med flere personer', 'Overdækning foran teltet', 'Bil- og kanoture' ],
			'less'    => [ 'Dig, der vil have laveste vægt' ],
		],
		[
			'ean'     => '5709388156686',
			'price'   => 1088,
			'name'    => 'Robens Vestis Solo Tarp UL',
			'role'    => 'Bedst til ultralet solotur',
			'reviews' => [],
			'verdict' => 'Teknisk ultralet solotarp i 2,50 x 2,30 meter fra Robens’ Ultralight-serie.',
			'why'     => <<<'HTML'
<p>Robens Vestis Solo Tarp UL er til dig, der går alene og vil have et let og kompakt læ. Den er en del af Robens’ Ultralight-serie og er designet til maksimal funktion med minimal vægt. Med målene 2,50 x 2,30 meter dækker den en person og lidt udstyr.</p>
<p>Det er en tarp for vandreren, der tæller gram, og som vil have et tag over hovedet uden at slæbe et fuldt telt. Er I to, eller skal du sidde og lave mad under den, så vælg en større model.</p>
HTML,
			'good'    => [ 'Soloture til fods', 'Ultralet pakning', 'Hurtig opsætning som læ' ],
			'less'    => [ 'To personer eller stor lejr' ],
		],
		[
			'ean'     => '9327868042050',
			'price'   => 1279,
			'name'    => 'Sea to Summit Escapist 15D Tarp Medium',
			'role'    => 'Bedst til tur med vandrestave',
			'reviews' => [],
			'verdict' => 'Tarp i 15D Ultra-Sil Nano nylon, 2 x 2,6 meter, med otte forstærkede fastgørelsespunkter og 1.200 mm vandsøjle.',
			'why'     => <<<'HTML'
<p>Sea to Summit Escapist 15D Medium er en tynd og let tarp til dig, der går langt og vil have et fleksibelt læ. Stoffet er 15D Ultra-Sil Nano nylon med belægning, der giver en vandsøjle på 1.200 mm.</p>
<p>Der er otte forstærkede fastgørelsespunkter af Hypalon, og de er lavet, så du kan bruge dine vandrestave som teltstænger. På den måde sparer du en stang i oppakningen. Størrelsen på 2 x 2,6 meter passer til en solorejsende, der vil have et lille og let tag.</p>
HTML,
			'good'    => [ 'Lange vandreture', 'Dig, der bruger vandrestave', 'Let og kompakt pakning' ],
			'less'    => [ 'Store grupper og lejrliv med bål' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en tarp</h2><h3>Størrelse</h3><p>3 x 3 meter er en god størrelse til en hængekøje eller to personer. Skal du kun have læ til dig selv og et lille underlag, kan du nøjes med en solotarp på omkring 2 x 2,5 meter. Til lejren med bord, køkken og flere personer skal du op i større arealer på omkring 20 kvadratmeter.</p><h3>Vægt og materiale</h3><p>Tykkere polyester er robust og billigt, men tungere. Tynd nylon er let og pakker småt, men skal behandles med lidt mere omtanke. Vælg efter, hvor langt du skal bære den.</p><h3>Vandsøjle</h3><p>Vandsøjlen i millimeter viser, hvor meget vand stoffet kan holde ude. Under en tarp, hvor du ikke har gulv, er 1.500 mm til 3.000 mm tilstrækkeligt til almindeligt dansk regnvejr. Husk, at sømme og knuder også skal være i orden.</p><h3>Fastgørelsespunkter</h3><p>Jo flere forstærkede øjer og løkker, desto flere måder kan du slå tarpen op på. Med 16 til 20 punkter kan du lave alt fra skråtag til lukket læ.</p><h3>Snor, pløkker og træer</h3><p>De fleste tarps leveres kun som stof. Medbring snor, pløkker og evt. stænger eller vandrestave til opsætning, hvis der ikke er træer. Slå tarpen skråt, så regnen løber af, og lad den hænge lidt over jorden, så der kommer frisk luft ind.</p><p>Se alle <a href="/camping/tarp-shelter/">tarps og shelters</a>, find en <a href="/outdoor-haengekoeje-med-myggenet/">hængekøje med myggenet</a> og kig på <a href="/camping/liggeunderlag/">liggeunderlag</a> til natten.</p>
HTML,
	'faq'      => [
		[ 'Hvad er en tarp?', 'En tarp er et stykke vandtæt stof med fastgørelsespunkter, som du spænder ud som tag over lejren. Den bruges til hængekøjer, bushcraft og som ekstra læ ved teltet.' ],
		[ 'Hvilken størrelse tarp skal jeg vælge til en hængekøje?', 'En tarp på 3 x 3 meter dækker de fleste hængekøjer med god margin til siderne. Er hængekøjen lang, eller vil du have plads til udstyret, så vælg en større model.' ],
		[ 'Hvad er forskellen på en tarp og et telt?', 'Et telt har bund og vægge, mens en tarp kun er et tag. En tarp er lettere og mere fleksibel, men giver mindre beskyttelse mod insekter og vind.' ],
		[ 'Er en tarp vandtæt?', 'Ja, de fleste tarps har en PU-belægning, der giver en vandsøjle fra omkring 1.200 mm og opefter. Sømme og knuder kan stadig lække, så slå tarpen stramt op.' ],
		[ 'Hvordan slår jeg en tarp op?', 'Bind to hjørner fast i træer eller stænger i højden, og pløk de andre hjørner ud til siderne. Slå den skråt, så regnvandet løber af, og stram snorene, så den ikke flagrer i vinden.' ],
		[ 'Kan jeg sove under en tarp uden telt?', 'Ja, mange sover under tarp i hængekøje eller med sovepose og liggeunderlag. Det kræver lidt øvelse, og i insektsæsonen er et myggenet en fordel.' ],
		[ 'Hvor meget vejer en tarp?', 'Det varierer meget. En ultralet solotarp i tynd nylon vejer meget lidt, mens en stor tarp til lejren i polyester er tungere og bedst egnet til bil- og kanoture.' ],
		[ 'Hvordan holder jeg en tarp i god stand?', 'Tør den helt, før du pakker den sammen, så undgår du fugt og lugt. Fjern grene og sand, og opbevar den tørt og løst pakket.' ],
		[ 'Kan jeg bruge en tarp i haven eller på festival?', 'Ja, en tarp er et billigt og fleksibelt tag til haven, sommerhuset og festivalen. Husk snor og pløkker, og vælg en stor størrelse, hvis I skal sidde flere under den.' ],
	],
];
