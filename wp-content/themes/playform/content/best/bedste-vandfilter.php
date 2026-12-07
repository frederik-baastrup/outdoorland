<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-vandfilter',
	'keyword'  => 'vandfilter',
	'title'    => 'Vandfilter: Vores bud på de 5 bedste vandfiltre til vandretur og nødsituationer',
	'excerpt'  => 'Med et vandfilter kan du drikke fra bæk, sø og vandløb, uden at slæbe på flere liter vand. Her er vores bud på de 5 bedste vandfiltre fra de butikker, vi samarbejder med.',
	'more_cat' => 'vandfilter',
	'intro'    => <<<'HTML'
<p>Vand er tungt, og det fylder. Hver liter vejer et kilo, og på en flerdagestur eller i en lejr med mange munde at mætte bliver det hurtigt en kæmpe byrde. Et vandfilter lader dig i stedet fylde op ved vandløbet og drikke direkte, så du kun behøver at bære det, du skal bruge i dag.</p><p>Et vandfilter er også en klog ting at have liggende til nødsituationer. Når hanen ikke virker, eller når en tur går anderledes end planlagt, giver det dig adgang til drikkevand fra de kilder, der er til stede.</p><p>Her er fem vandfiltre, der dækker de mest almindelige behov: flasken, der filtrerer direkte, den lette filterstrå, tyngdekraftsposen til lejren, filteret til de store mængder og rensesystemet til ekspeditioner og stærkt forurenede vandkilder.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0604375214026',
			'price'   => 476,
			'name'    => 'Katadyn BeFree 1,0 L',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Blød, foldbar 1-liters flaske med hulfiberfilter, der fjerner bakterier og protozoer fra vandet.',
			'why'     => <<<'HTML'
<p>Katadyn BeFree er vandfilteret for dig, der vil have en enkel løsning, der virker uden besvær. Filteret sidder i en fleksibel flaske og kombinerer et effektivt hulfiberfilter med en blød flaske, så du fylder den op i en bæk og drikker af den.</p>
<p>Hulfiberfilteret fjerner bakterier og protozoer fra vandet. Flasken er lavet i blødt TPU-materiale, som trykkes sammen, efterhånden som du drikker, så den fylder mindre og kan stoppes i lommen på rygsækken, når den er tom. Det gør den til et nemt valg til både vandreture og løb på sti.</p>
HTML,
			'good'    => [ 'Vandreture og løb på sti', 'Dig, der vil have en enkel løsning', 'Lav plads i rygsækken' ],
			'less'    => [ 'Store grupper, der skal bruge meget vand' ],
		],
		[
			'ean'     => '7640144289089',
			'price'   => 195,
			'name'    => 'LifeStraw Peak Series Solo',
			'role'    => 'Billigst og let',
			'reviews' => [],
			'verdict' => 'Let filter til enkel brug, der fjerner bakterier, parasitter og mikroplast og skrues direkte på kompatible softflasker.',
			'why'     => <<<'HTML'
<p>LifeStraw Peak Series Solo er til dig, der prioriterer lav vægt og enkel funktion og samtidig ikke vil bruge mange penge. Det er et lille filter, der er udviklet til friluftsbrug, og som du kan have med uden at lægge mærke til det i rygsækken.</p>
<p>Filteret fjerner bakterier, parasitter og mikroplast fra vandet, så du kan drikke af naturlige vandkilder. Det skrues direkte på kompatible softflasker, så du kan filtrere og drikke direkte, eller du kan trykke vandet gennem filteret og over i en anden flaske. Det er et oplagt første vandfilter og en god backup, hvis du allerede har et større system.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Dig, der tæller gram', 'Backup i rygsækken' ],
			'less'    => [ 'Store grupper og lange ophold i lejr' ],
		],
		[
			'ean'     => '7640144286361',
			'eans'    => [ '7640144286354' ],
			'price'   => 492,
			'name'    => 'LifeStraw Peak Gravity 3 L',
			'role'    => 'Bedst til lejren',
			'reviews' => [],
			'verdict' => '3-liters vandpose med integreret membranmikrofilter, slange og ophæng – tyngdekraften gør arbejdet.',
			'why'     => <<<'HTML'
<p>LifeStraw Peak Gravity er til dig, der er flere om vandet, og som slår lejr i længere tid ad gangen. Systemet består af en slidstærk 3-liters vandpose med integreret membranmikrofilter, en slange og et ophæng. Du fylder posen, hænger den op, og så løber vandet gennem filteret af sig selv.</p>
<p>Membranmikrofilteret har en porestørrelse på 0,2 mikron og fjerner bakterier, parasitter, mikroplast og sand. Du slipper for at pumpe, og du kan lave rent vand, mens du gør noget andet – for eksempel slår telt op eller laver mad. Det er især smart til gruppeture, spejderlejre og base camps.</p>
HTML,
			'good'    => [ 'Gruppeture og lejrliv', 'Dig, der vil slippe for at pumpe', 'Rent vand til madlavning' ],
			'less'    => [ 'Dig, der skal drikke direkte fra bækken undervejs' ],
		],
		[
			'ean'     => '7612013196705',
			'price'   => 747,
			'name'    => 'Katadyn Hiker Pro',
			'role'    => 'Bedst til store mængder',
			'reviews' => [],
			'verdict' => 'Mikrofilter til backpackere med glasfiberpatron, aktivt kul og høj flowhastighed.',
			'why'     => <<<'HTML'
<p>Katadyn Hiker Pro er designet til backpackere og friluftsfolk, der skal filtrere store mængder vand fra søer og vandløb. Filteret bruger en glasfiberpatron med aktivt kul, som typisk bruges til at tage smag og lugt, og det har en høj flowhastighed, så du ikke skal vente længe på, at vandet er klar.</p>
<p>Det betyder, at filteret passer til dig, der er afsted i flere dage og skal fylde flere liter vand pr. dag – til drikkeflasker, til madlavning og til morgenkaffen. Det er et større og dyrere system end en lille filterflaske, men du får til gengæld hurtigere filtrering, når der er flere at fylde vand på.</p>
HTML,
			'good'    => [ 'Flerdagesture', 'Store mængder vand', 'Dig, der vil have mere end bare rent vand' ],
			'less'    => [ 'Letvægtsture, hvor hvert gram tæller' ],
		],
		[
			'ean'     => '0604375212923',
			'price'   => 3563,
			'name'    => 'Katadyn Explorer Pro Purifier',
			'role'    => 'Til de krævende vandkilder',
			'reviews' => [],
			'verdict' => 'Professionelt rensesystem med filtrering i tre trin, lavet til ekspeditioner, basecamp og stærkt forurenede vandkilder.',
			'why'     => <<<'HTML'
<p>Katadyn Explorer Pro Purifier hører til i den tunge ende af guiden. Det er et professionelt system til vandrensning, som Katadyn har udviklet til krævende ekspeditioner, til brug i en basecamp og til længere ophold, hvor vandkilderne er stærkt forurenede. Vandet renses i tre trin i stedet for ét.</p>
<p>Det er altså ikke filteret til en weekend i Rold Skov. Det giver mening, hvis du rejser langt væk, bor i lejr i længere tid, eller vil have et solidt system liggende til nødsituationer, hvor du ikke kan vælge, hvilket vand du får. Til almindelige ture i Norden er en af de lettere modeller i guiden nok, og skal du kun rense vand til dig selv på en rejse, findes der også purifier-flasker til en brøkdel af prisen. Pumpen her er til dig, der skal forsyne en hel lejr.</p>
HTML,
			'good'    => [ 'Ekspeditioner og lange rejser', 'Basecamp og længere ophold', 'Stærkt forurenede vandkilder' ],
			'less'    => [ 'Lavt budget', 'Korte ture i Danmark' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et vandfilter</h2><p>Et vandfilter kan se enkelt ud, men der er stor forskel på, hvordan de renser, hvor meget de kan filtrere, og hvordan de bruges. Det rigtige valg afhænger af, hvor du skal bruge det, hvor mange I er, og hvor langt væk fra drikkevand du kommer.</p>
<h3>Filter eller purifier</h3><p>De fleste vandfiltre til friluftsbrug fjerner bakterier og protozoer, som er de mest almindelige årsager til mavesygdom fra naturvand. Vira er meget mindre og kan slippe igennem mange filtre. Hvis du rejser til områder med dårlig sanitet, bør du vælge en model, der er beregnet til at rense vandet for flere typer smitte, ofte kaldet en purifier. Til de fleste ture i Norden er et almindeligt filter det, du har brug for.</p>
<h3>Flaske, strå, pose eller pumpe</h3><p>En filterflaske eller et filterstrå er det lette og enkle valg til dig, der er alene eller to på tur. Du drikker direkte fra vandkilden eller fylder flasken i farten. En tyngdekraftspose er smart til lejren, hvor du skal bruge meget vand og ikke vil stå og pumpe. En pumpe er hurtig og kan bruges selv i lavt vand, men fylder og vejer mere. Til store grupper og flerdagesture er pose og pumpe det bedste valg.</p>
<h3>Flowhastighed og kapacitet</h3><p>Flowhastigheden fortæller, hvor hurtigt vandet kommer gennem filteret. Ved et lavt flow kan du blive stående længe, hvis du skal fylde mange liter. Kapaciteten fortæller, hvor mange liter filteret kan rense, før patronen skal skiftes – jo flere liter, jo billigere over tid.</p>
<h3>Vægt, frostrisiko og pleje</h3><p>Vægt og størrelse har betydning på længere ture. Kig også efter, om filteret tåler frost: Et hulfiberfilter kan blive ødelagt, hvis det fryser, mens der stadig er vand i det. Skyl filteret med rent vand efter brug, tør det, hvis producenten anbefaler det, og følg anvisningen for rensning og opbevaring. Hvis du leder efter en ny drikkeflaske til turen, kan du se vores <a href="/friluftskoekken/termoflasker/">termoflasker og drikkedunke</a> eller finde hele udvalget under <a href="/friluftskoekken/vandfilter/">vandfilter</a>. Til turen kan du også læse vores guides til <a href="/vandrerygsaek/">vandrerygsække</a> og <a href="/lommelygte/">lommelygter</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste vandfilter til vandreturen?', 'Til de fleste vandreture er en filterflaske eller et let filter, der skrues på en flaske, det bedste valg. Det er enkelt, let og klar, så snart du har fundet vand.' ],
		[ 'Fjerner et vandfilter bakterier?', 'Ja, de fleste vandfiltre til friluftsbrug fjerner bakterier og protozoer. Tjek altid producentens oplysninger om, hvad netop dit filter renser for.' ],
		[ 'Hvad er forskellen på et vandfilter og en purifier?', 'Et filter fjerner bakterier og protozoer, mens en purifier også er beregnet til at håndtere mindre smitte som vira. Purifiere er især relevante på rejser til områder med dårlig sanitet.' ],
		[ 'Kan jeg drikke vand fra en sø med et vandfilter?', 'Ja, med et velfungerende filter kan du drikke vand fra søer og vandløb. Vælg gerne rindende vand frem for stillestående, og fyld op, hvor vandet er klart.' ],
		[ 'Hvor længe holder et vandfilter?', 'Det afhænger af modellen. Hvert filter har en kapacitet opgivet i liter, og når den er brugt, skal patronen skiftes. Skyl og pas filteret, så det holder længere.' ],
		[ 'Må et vandfilter fryse?', 'Nej, det må de fleste ikke. Frost kan beskadige hulfibre og membraner, så opbevar filteret tørt og frostfrit, og tag det med ind i soveposen, hvis det er koldt om natten.' ],
		[ 'Skal jeg filtrere vand i Danmark?', 'Dansk hanevand er drikkeligt, men vand fra bække, søer og åer bør filtreres eller koges, før du drikker det. Vandet kan indeholde bakterier og parasitter.' ],
		[ 'Hvad er bedst: vandfilter eller at koge vandet?', 'Koger du vandet, er det rent, men det tager tid og brændstof. Et filter er hurtigere og kræver ingen varme, så mange har begge dele med på ture, hvor det er vigtigt.' ],
		[ 'Er et vandfilter godt at have i nødsituationer?', 'Ja, et lille vandfilter fylder næsten ikke og giver dig adgang til drikkevand fra de kilder, der er til stede, hvis hanen ikke virker.' ],
		[ 'Hvilket vandfilter passer til en gruppe?', 'Et tyngdekraftssystem med en stor pose eller en pumpe med høj flowhastighed passer bedst til en gruppe, fordi du kan fylde mange liter vand uden at stå og klemme.' ],
	],
];
