<?php
/**
 * Købsguide: Trangia og spritkogere. Fakta kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-trangia',
	'keyword'  => 'trangia',
	'title'    => 'Trangia: Vores bud på de 5 bedste stormkøkkener og spritbrændere til vandreturen',
	'excerpt'  => 'Skal du lave varm mad i blæsevejr uden at slæbe rundt på tung udrustning? Her er vores bud på de 5 bedste Trangia-stormkøkkener og spritbrændere fra de butikker, vi samarbejder med.',
	'more_cat' => 'stormkoekken',
	'intro'    => <<<'HTML'
<p>Et Trangia er stormkøkkenet, mange danskere lærte at bruge på spejderlejren, og det er stadig et af de mest brugte køkkener på vandre- og kanoture. Grunden er enkel: Brænderen brænder på sprit, den har ingen dele, der kan gå i stykker, og vindskærmen holder flammen i live, selv når det blæser hen over bakketoppen. Du kan derfor lave aftensmad, uanset hvad vejret finder på.</p><p>Men der findes mange modeller, størrelser og udgaver, og det kan være svært at se forskel. I denne guide har vi samlet fem valg: tre klassiske Trangia-sæt i forskellig størrelse, et sæt med gasbrænder og en ultralet spritbrænder i titanium til dig, der pakker minimalistisk. Vi tager udgangspunkt i butikkernes produktdata og vores egen vurdering af, hvad der er vigtigt, når et køkken skal med i rygsækken.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7315081402517',
			'price'   => 490,
			'name'    => 'Trangia Stormkøkken 25-1 UL',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Trangias basismodel i ultralet udgave med to gryder og en pande i let aluminium – det sæt, de fleste kan starte med.',
			'why'     => <<<'HTML'
<p>Stormkøkken 25-1 UL er Trangias basismodel i en letvægtsudgave. De to gryder på 1,5 og 1,75 liter og panden på 22 cm i diameter er alle lavet i let aluminium, så du får et komplet køkken uden at belaste ryggen mere end nødvendigt.</p>
<p>Størrelsen Large passer til to til tre personer, og det er den størrelse, der typisk ender i skabet hos familier, spejdere og par på vandretur. Du kan koge pasta i den ene gryde, mens du varmer sovsen i den anden, og panden giver mulighed for at stege i stedet for kun at koge.</p>
HTML,
			'good'    => [ 'To til tre personer på tur', 'Dig, der vil have et komplet sæt med gryder og pande', 'Vandring, kano og spejderture' ],
			'less'    => [ 'Soloture, hvor et mindre sæt fylder og vejer mindre' ],
		],
		[
			'ean'     => '7315081002854',
			'price'   => 299,
			'name'    => 'Trangia Mini',
			'role'    => 'Bedst til solo',
			'reviews' => [],
			'verdict' => 'Lille sæt til én person med spritbrænder, vindskærm og greb, der vejer omkring 330 gram.',
			'why'     => <<<'HTML'
<p>Trangia Mini er bygget til én person. Sættet består af en gryde på 0,8 liter og et non-stick-låg, der kan bruges som pande, og det leveres med spritbrænder, vindskærm og greb. Vægten er opgivet til 330 gram, så det er blandt de mest kompakte køkkener i guiden.</p>
<p>Det gør Mini til et oplagt valg, hvis du går alene, eller hvis du vil have et lille køkken til cykelturen, kajakken eller weekendens overnatning. Du kan lave en portion pasta, havregryn eller et par æg og have varm kaffe i samme omgang.</p>
HTML,
			'good'    => [ 'Soloture og overnatning', 'Dig, der vil spare vægt og plads', 'Cykel- og kajakture' ],
			'less'    => [ 'Familier eller grupper, der skal lave mad til flere' ],
		],
		[
			'ean'     => '7315081402715',
			'price'   => 419,
			'name'    => 'Trangia Stormkøkken 27-1 UL Small',
			'role'    => 'Bedst til to personer',
			'reviews' => [],
			'verdict' => 'Mindre sæt i ultralet udgave med to kasseroller på 1,0 liter, en stegepande og to vindskærme.',
			'why'     => <<<'HTML'
<p>Stormkøkken 27-1 UL Small er det mindre af Trangias to klassiske formater. Sættet indeholder to kasseroller på 1,0 liter hver, en stegepande på 18,5 cm og to vindskærme, der beskytter flammen mod vinden.</p>
<p>Det er et godt bud til dig, der går sammen med en anden og vil have et køkken, der pakker mindre end Large-størrelsen. De to kasseroller betyder, at I kan have to retter i gang på samme tid, og den lille stegepande er nem at håndtere, når du lige skal have nogle æg eller en bøf med.</p>
HTML,
			'good'    => [ 'Par og små grupper', 'Dig, der vil have mindre pakkemål end Large', 'To retter på én gang' ],
			'less'    => [ 'Større grupper, hvor to kasseroller på 1,0 liter bliver for småt' ],
		],
		[
			'ean'     => '7315081472558',
			'price'   => 1049,
			'name'    => 'Trangia 25-5 UL med gasbrænder',
			'role'    => 'Mest fleksible sæt',
			'reviews' => [],
			'verdict' => 'Ultralet stormkøkken med non-stick-gryder og -pande, vindskærme i let aluminium og gasbrænder i stedet for sprit.',
			'why'     => <<<'HTML'
<p>Trangia 25-5 UL kombinerer det velkendte stormkøkken med en gasbrænder. Både gryderne på 1,5 og 1,75 liter og panden på 22 cm er lavet i non-stick-udgave, mens læskærmene er i let aluminium. Resultatet er et køkken, der er nemt at rengøre efter aftensmaden.</p>
<p>Gas giver mulighed for at skrue op og ned for flammen, og mange synes, det er hurtigere end sprit, når vandet skal i kog. Til gengæld skal du have en gasdåse med, og du er afhængig af, at den kan skaffes, hvor du er. Det er til dig, der gerne vil have Trangias vindsikre opbygning, men foretrækker gassens kontrol.</p>
HTML,
			'good'    => [ 'Dig, der vil regulere flammen', 'Nem rengøring med non-stick', 'Ture, hvor du kan få fat i gasdåser' ],
			'less'    => [ 'Længere ekspeditioner, hvor brændstoffet skal kunne fås alle steder' ],
		],
		[
			'ean'     => '6956009300525',
			'price'   => 255,
			'name'    => 'Toaks Titanium Siphon Spritbrænder',
			'role'    => 'Bedst til minimalisten',
			'reviews' => [],
			'verdict' => 'Ultralet spritbrænder i titanium, der brugt med pløkker og et stykke foldet sølvpapir bliver til et meget let køkken.',
			'why'     => <<<'HTML'
<p>Toaks Titanium Siphon er en spritbrænder i titanium, som er både let og stærk. Anvendt sammen med tre lette pløkker og et stykke foldet sølvpapir har du et køkken med meget lav vægt.</p>
<p>Den passer til dig, der allerede har en let gryde eller kop i titanium og kun mangler selve varmekilden. Brænderen er ikke et komplet sæt som de øvrige valg, så du skal selv sørge for gryde og vindbeskyttelse, men til gengæld får du næsten ingenting at bære på.</p>
HTML,
			'good'    => [ 'Letvægtsvandring', 'Dig, der selv sammensætter dit køkken', 'Minimalistiske pakkelister' ],
			'less'    => [ 'Begyndere, der vil have et færdigt sæt med gryder og vindskærm' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et Trangia eller en spritbrænder</h2><p>Et stormkøkken er ikke en sag, du skifter hvert andet år. Vælger du rigtigt første gang, kan du bruge det i mange sæsoner. Her er de spørgsmål, du bør stille dig selv, før du køber.</p><h3>Hvor mange skal du lave mad til?</h3><p>Størrelsen er det vigtigste valg. Et sæt i størrelse Small med to kasseroller på omkring en liter passer til to personer. Størrelsen Large med gryder på op mod to liter passer bedre til tre eller flere. Går du alene, er et Mini-sæt let at have med, men husk, at du har mindre plads, når du vil lave mere end en portion.</p><h3>Aluminium, non-stick eller hård anodisering</h3><p>Standardudgaven er i aluminium, som leder varmen godt og vejer lidt. Non-stick gør det nemmere at stege og vaske op, men kræver, at du bruger redskaber, der ikke ridser belægningen. Hårdt anodiserede gryder er mere modstandsdygtige over for slid og er et godt valg, hvis køkkenet skal bruges meget og hårdt. Den ultralette udgave sparer vægt, så den er oplagt til længere vandreture.</p><h3>Sprit eller gas</h3><p>En spritbrænder har ingen bevægelige dele, og den kan ikke gå i stykker. Den kræver brændsel i flaske, og flammen kan ikke reguleres lige så præcist som på gas. En gasbrænder giver hurtigere regulering, men er afhængig af gasdåser og passer dårligere til lange ture uden mulighed for genopfyldning. Mange bruger sprit på rygsækture og gas, når de kører i bil og har gasdåserne med.</p><h3>Vindbeskyttelse</h3><p>Det er vindskærmen, der gør et Trangia til et stormkøkken. Den holder varmen samlet under gryden og beskytter flammen, så du bruger mindre brændstof, selv når det blæser. Har du en brænder uden indbygget vindskærm, bør du medbringe en separat.</p><h3>Tilbehør, der gør en forskel</h3><p>Et greb til gryderne, en flaske til brændsel og en taske eller et etui gør hverdagen på turen nemmere. Tjek også, om der følger en stegepande med, hvis du vil lave andet end kogt mad.</p><p>Se alle <a href="/friluftskoekken/stormkoekken/">stormkøkkener og brændere</a>, og find det rigtige <a href="/friluftskoekken/kogegrej/">kogegrej</a> til turen.</p>
HTML,
	'faq'      => [
		[ 'Hvad er et Trangia?', 'Et Trangia er et stormkøkken med brænder, gryder og vindskærm i ét sæt, som du kan bruge udendørs også i blæsevejr. Det er en svensk klassiker, som bruges på vandreture, kanoture og spejderlejre.' ],
		[ 'Hvilket Trangia er bedst til to personer?', 'Størrelsen Small passer til to personer, og Large giver mere plads, hvis I også vil have en større gryde. Vælger du Small, får du et mindre pakkemål, men kasserollerne rummer omkring en liter hver.' ],
		[ 'Hvad brænder et Trangia på?', 'Et klassisk Trangia brænder på sprit, som fyldes i brænderen. Der findes også udgaver med gasbrænder, hvor du bruger en gasdåse i stedet.' ],
		[ 'Kan man bruge en Trangia indendørs?', 'Nej, brug den kun udendørs eller i et godt ventileret rum. Spritbrændere afgiver kulilte, og du skal også tage højde for brandfaren ved åben ild.' ],
		[ 'Hvad er forskellen på UL og almindelig aluminium?', 'UL står for Ultra Light, og de ultralette sæt har gryder og pande i let aluminium. Du sparer vægt, og de er velegnede til vandreture, hvor hvert gram tæller.' ],
		[ 'Er non-stick i en Trangia en fordel?', 'Ja, hvis du ofte steger eller laver mad, der brænder på. Belægningen gør opvasken nemmere, men du skal undgå metalredskaber, der kan ridse den.' ],
		[ 'Hvor længe holder et Trangia?', 'Brænderen har ingen dele, der slides, så et Trangia kan holde mange år med almindelig pleje. Gryderne kan med tiden få buler eller slid i overfladen, men de kan bruges videre.' ],
		[ 'Kan jeg bruge en Trangia-brænder i et andet kogesæt?', 'Ofte ja, hvis gryden står stabilt og vinden holdes væk fra flammen. Brug en vindskærm, så brændstoffet udnyttes bedst muligt.' ],
		[ 'Hvordan slukker jeg en spritbrænder?', 'Du lægger det medfølgende låg eller en slukker over brænderen, så flammen kvæles. Lad den afkøle, før du pakker den væk.' ],
		[ 'Hvilken spritbrænder er bedst til letvægtsvandring?', 'En lille titaniumbrænder uden gryde og skærm vejer mindst, hvis du selv har resten af udstyret. Til gengæld er et komplet stormkøkken lettere at bruge, hvis du skal lave mad til flere.' ],
	],
];
