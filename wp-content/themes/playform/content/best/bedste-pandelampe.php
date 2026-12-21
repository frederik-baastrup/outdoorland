<?php
/**
 * Ny købsguide (30. nov. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-pandelampe',
	'keyword'  => 'pandelampe',
	'title'    => 'Pandelampe: Vores bud på de 5 bedste pandelamper til vandring, løb og lejr',
	'excerpt'  => 'En god pandelampe giver dig lys og frie hænder, når mørket falder på. Her er vores bud på de 5 bedste pandelamper fra de butikker, vi samarbejder med – fra den lette løbelampe til den kraftige lampe med flodlys.',
	'more_cat' => 'pandelamper',
	'intro'    => <<<'HTML'
<p>Så snart solen går ned, er en pandelampe en af de mest nyttige ting i rygsækken. Du får lys, præcis hvor du kigger, og begge hænder fri til at lave mad, slå telt op, justere stave eller bare gå videre. Derfor tager mange en pandelampe med, selv når de ikke regner med at være ude i mørke.</p><p>Moderne pandelamper er både små, lette og genopladelige. Mange har rødt lys, der er blidt for øjnene i lejren, og nogle er lavet specielt til løb, hvor lampen skal sidde stabilt og ikke vippe. Her er fem pandelamper, der dækker forskellige behov: allround til turen, den billige og lette, løbelampen, den ultralette og den kraftige til skoven.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3342540846371',
			'price'   => 499,
			'name'    => 'Petzl Actik Core',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kraftig, genopladelig og let pandelampe med 625 lumen til løb, trekking og klatring.',
			'why'     => <<<'HTML'
<p>Petzl Actik Core er pandelampen for dig, der vil have én lampe til det meste. Den er kraftig, genopladelig og let, og den er designet til dynamiske udendørsaktiviteter som løb, trekking og klatring. Med en lysstyrke på 625 lumen giver den komfortabelt og effektivt lys, så du trygt kan bevæge dig i mørket.</p>
<p>Petzl er et velkendt navn blandt klatrere og bjergfolk. Lampen kan lades op via et genopladeligt batteri, og den passer lige så godt til hundeturen som til en nat i telt.</p>
HTML,
			'good'    => [ 'Trekking og vandreture', 'Løb og aftenture', 'Dig, der vil have én lampe til alt' ],
			'less'    => [ 'Lavt budget' ],
		],
		[
			'ean'     => '7318860208768',
			'eans'    => [ '7318860208768', '7318860208744', '7318860208430', '7318860208751' ],
			'price'   => 292,
			'name'    => 'Silva Seek 450 Recharge',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Kompakt, genopladelig pandelampe med 450 lumen, USB-C, rødt lys og aftagelig lampeenhed – kun 69 g.',
			'why'     => <<<'HTML'
<p>Silva Seek 450 Recharge er pandelampen til dig, der vil have meget for pengene. Den har 450 lumen, lader via USB-C og vejer kun 69 g, så den er let at have på hovedet i flere timer. Du kan tage lampeenheden af pandebåndet og bruge den som lommelygte eller i et lejrlys.</p>
<p>Lampen har også rødt lys, som er blidt for øjnene, når du skal finde noget i teltet, uden at blænde dine medrejsende. Den er vandafvisende efter IPX5 og tåler dermed regnvejr. Seek findes i flere farver, og prisen gør den til et godt valg både som første pandelampe og som lampe nummer to til tasken.</p>
HTML,
			'good'    => [ 'Vandreture og camping', 'Dig, der vil have god værdi', 'Lampe nummer to til tasken' ],
			'less'    => [ 'Meget krævende terræn og kraftig regn' ],
		],
		[
			'ean'     => '0850051307364',
			'price'   => 519,
			'name'    => 'BioLite Dash 450',
			'role'    => 'Bedst til løb',
			'reviews' => [],
			'verdict' => 'Let løbepandelampe på 78 g med 450 lumen, 90 m spotstråle, rødt baglys og USB-C-opladning.',
			'why'     => <<<'HTML'
<p>BioLite Dash 450 er pandelampen til løberen. Den er en let lampe på 78 g, der er bygget til at sidde stabilt, når du bevæger dig. Med 450 lumen og en spotstråle på 90 m ser du langt frem ad stien, og det røde baglys gør dig synlig for andre, der kommer bagfra.</p>
<p>Lampen lades via USB-C, så du kan bruge samme kabel som til telefonen. Den er især oplagt, hvis du løber morgen eller aften i mørket og vil have lys, der følger dit blik, uden at du skal holde på en lygte. Går du lange ture med rygsæk, kan du også bruge den, men den er tænkt til løb.</p>
HTML,
			'good'    => [ 'Løb i mørket', 'Aftenture med hunden', 'Dig, der vil være synlig bagfra' ],
			'less'    => [ 'Lavt budget' ],
		],
		[
			'ean'     => '9010109533782',
			'price'   => 299,
			'name'    => 'Nitecore NU25 MCT UL',
			'role'    => 'Letvægtsvalget',
			'reviews' => [],
			'verdict' => 'Ultralet pandelampe på 50 g med 400 lumen, 132 m rækkevidde, hvidt og rødt lys, USB-C og IP66.',
			'why'     => <<<'HTML'
<p>Nitecore NU25 MCT UL er til dig, der tæller gram. Den vejer kun 50 g, men rækker alligevel 132 m frem og giver 400 lumen. Det er en lampe, du knap mærker på hovedet.</p>
<p>Du får både hvidt og rødt lys, og lampen lades via USB-C. Den er IP66-klassificeret, så den tåler både støv og kraftig regn, og en diffuser medfølger, hvis du vil have et blødere lys til lejren eller til at læse. Det er et godt valg til letvægtsture, hvor du vil spare på vægten uden at gå på kompromis med lysstyrken.</p>
HTML,
			'good'    => [ 'Letvægtsture', 'Dig, der vil spare vægt', 'Regn og støv' ],
			'less'    => [ 'Dem, der vil have en meget kraftig lampe til skoven' ],
		],
		[
			'ean'     => '0850006103478',
			'price'   => 519,
			'name'    => 'BioLite Range 500',
			'role'    => 'Bedst til vejr og vind',
			'reviews' => [],
			'verdict' => 'Kraftig pandelampe med 500 lumen, 100 m lyskegle, flodlys, rødt lys, USB-C hurtigopladning og IP67.',
			'why'     => <<<'HTML'
<p>BioLite Range 500 er til dig, der vil have en pandelampe, der kan klare det meste – også hårdt vejr. Den giver 500 lumen med en lyskegle på 100 m, og du kan skifte til et bredt flodlys, når du arbejder tæt på og vil se hele området omkring dig.</p>
<p>Lampen har også rødt lys og lades via USB-C med hurtigopladning. IP67 betyder, at den er tæt mod støv og kan tåle at blive dyppet i vand, hvilket gør den til et godt valg til regnfulde ture, kajak og alt det, hvor noget kan gå galt. Den er et solidt bud, hvis du går ture i al slags vejr og vil have en lampe, du kan stole på.</p>
HTML,
			'good'    => [ 'Dårligt vejr og våde ture', 'Skov og stier', 'Arbejde i lejren' ],
			'less'    => [ 'Letvægtsture' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en pandelampe</h2><p>Pandelamper ser ens ud, men de er meget forskellige i lysstyrke, batteri, vejrbestandighed og komfort. Her er de ting, der betyder mest, når du skal vælge.</p>
<h3>Lumen og rækkevidde</h3><p>Lumen fortæller, hvor meget lys lampen sender ud. 200–350 lumen er rigeligt til lejren og almindelige stier, mens 400–600 lumen giver et kraftigt lys til hurtig løb, mørke skove og terræn, hvor du har brug for at se langt frem. Rækkevidden fortæller, hvor langt lyset når. En høj lumenværdi holder dog sjældent hele natten, så kig også på, hvor længe lampen kan lyse på de lavere trin.</p>
<h3>Genopladeligt eller batterier</h3><p>De fleste vælger en genopladelig lampe, fordi du kan lade den med et USB-kabel fra en powerbank eller en stikkontakt. En lampe med AAA-batterier er et godt backupvalg på lange ture, hvor du ikke kan lade op, og hvor du nemt kan skifte batterier. Nogle modeller kan begge dele.</p>
<h3>Lyskegle, rødt lys og vægt</h3><p>Et bredt flodlys er godt til nærarbejde og i lejren, mens en smal spotstråle viser dig vejen langt frem. Mange pandelamper har begge dele. Rødt lys er blidt for øjnene og påvirker nattesynet mindre, så det er oplagt, når du skal rode i teltet eller læse kortet. Vægten har betydning på længere ture og under løb: Jo lettere lampen er, jo mindre generer den.</p>
<h3>Vejrbestandighed og komfort</h3><p>IPX-klassifikationen fortæller, hvor godt lampen tåler vand. IPX4 tåler stænk, IPX6 kraftige vandstråler og IPX7 eller IP67 kan tåle kortvarig neddypning. Til turen i Danmark er alt fra IPX4 og op ofte rigeligt, men i kajak eller kraftig regn er en højere klasse en fordel. Pandebåndet bør sidde fast uden at trykke, og lampen bør kunne vippes, så du kan sigte lyset. Vil du have lys i hånden, kan du se vores guide til <a href="/lommelygte/">lommelygter</a>, og hele udvalget af <a href="/udstyr/pandelamper/">pandelamper</a> finder du her. Til turen kan du læse mere om <a href="/vandrerygsaek/">vandrerygsække</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor mange lumen skal en pandelampe have?', 'Til vandring og lejren er 200–400 lumen rigeligt. Til løb, mørke skove og hurtig færdsel er 400–600 lumen bedre, fordi du ser længere frem.' ],
		[ 'Hvad er den bedste pandelampe til vandring?', 'En genopladelig pandelampe med 300–500 lumen, rødt lys og lav vægt er et godt valg til de fleste vandreture. Petzl Actik Core er et allround bud.' ],
		[ 'Hvad betyder IPX på en pandelampe?', 'IPX fortæller, hvor godt lampen tåler vand. Jo højere tal, jo bedre beskyttelse: IPX4 tåler stænk, mens IPX7 og IP67 tåler kortvarig neddypning.' ],
		[ 'Er genopladelige pandelamper bedre end dem med batterier?', 'Genopladelige er mere praktiske og billigere i længden. Lamper med batterier er gode som backup på lange ture, hvor du ikke kan lade op.' ],
		[ 'Hvorfor har pandelamper rødt lys?', 'Rødt lys er blidt for øjnene og påvirker nattesynet mindre. Det er oplagt i lejren, i teltet og når du læser kort uden at blænde andre.' ],
		[ 'Hvor længe holder batteriet i en pandelampe?', 'Det afhænger af modellen og lysstyrken. På lavt lys holder lampen betydeligt længere end på højeste trin, så tjek brændtiden på de forskellige trin.' ],
		[ 'Kan jeg løbe med en almindelig pandelampe?', 'Ja, men en lampe, der er lavet til løb, sidder mere stabilt og er lettere. Vælg en model med komfortabelt pandebånd, der ikke vipper under bevægelse.' ],
		[ 'Hvordan lader jeg en pandelampe?', 'De fleste lades via USB-kabel fra en powerbank, computer eller stikkontakt. Nyere modeller bruger USB-C, så du kan bruge samme kabel som til telefonen.' ],
		[ 'Skal jeg have flodlys eller spotlys?', 'Flodlys er bredt og godt til nærarbejde og lejren, mens spotlys når langt og er bedst til at se frem ad stien. Mange lamper kan begge dele.' ],
		[ 'Kan en pandelampe bruges til jagt og fiskeri?', 'Ja, mange bruger pandelamper til fiskeri og friluftsliv. Rødt lys gør, at du kan færdes i mørke uden at forstyrre dine omgivelser.' ],
	],
];
