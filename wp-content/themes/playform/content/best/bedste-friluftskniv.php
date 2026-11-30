<?php
/**
 * Købsguide: friluftskniv. Fakta kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-friluftskniv',
	'keyword'  => 'friluftskniv',
	'title'    => 'Friluftskniv: Vores bud på de 5 bedste faste knive til bushcraft og friluftsliv',
	'excerpt'  => 'Skal du have en kniv med på skovturen, vandreturen eller bushcraft-weekenden? Her er vores bud på de 5 bedste friluftsknive fra de butikker, vi samarbejder med – fra den billige allround-kniv til den gennemarbejdede bushcraftkniv.',
	'more_cat' => 'knive',
	'intro'    => <<<'HTML'
<p>En god friluftskniv er et af de mest brugte redskaber, du har med i naturen. Du bruger den til at snitte tændspåner, skære ost og pølse, lave pinde til brødet over bålet, skære snor og reparere udstyr. Den rigtige kniv gør alle de små opgaver nemmere og sikrere, mens den forkerte kan være frustrerende eller direkte farlig at arbejde med.</p><p>Her har vi samlet fem faste knive i forskellige prisklasser, så du kan finde den, der passer til din type friluftsliv. De er valgt ud fra butikkernes produktdata og vores vurdering af, hvad der gør en friluftskniv god i praksis. Fælles for dem er, at de alle har fast klinge, som er stærkere og enklere at passe på end en foldekniv.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7391846014058',
			'eans'    => [ '7391846014058', '7391846026662', '7391846026686' ],
			'price'   => 114,
			'name'    => 'Morakniv Companion (S)',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Populær allround-kniv med 2,5 mm Sandvik 12C27-klinge i rustfrit stål, ergonomisk håndtag og skede med bælteclip.',
			'why'     => <<<'HTML'
<p>Morakniv Companion (S) er en af de mest populære og kendte knive i Moraknivs sortiment, og det er der en god grund til. Den har en stærk Sandvik 12C27-klinge i rustfrit stål på 2,5 mm, kombineret med et ergonomisk polymerhåndtag, der er dækket af blødt grebsmateriale og har fingerbeskyttelse.</p>
<p>Skeden er lavet af polymer og har en bælteclip, så kniven sidder fast på bæltet, når du går. Den fungerer til vandretur, jagt, fiskeri og hverdagsbrug, og prisen er så lav, at den er et oplagt første valg. Den findes i flere farver.</p>
HTML,
			'good'    => [ 'Første friluftskniv', 'Vandreture, fiskeri og jagt', 'Dig, der vil have meget for pengene' ],
			'less'    => [ 'Dig, der har brug for en kraftigere klinge til hårdt arbejde' ],
		],
		[
			'ean'     => '7317843802719',
			'price'   => 255,
			'name'    => 'Hultafors Friluftskniv OK4',
			'role'    => 'Bedst til hårdt brug',
			'reviews' => [],
			'verdict' => 'Robust kniv med 3 mm klinge i japansk stål, skridhæmmende greb og skandinavisk slibning.',
			'why'     => <<<'HTML'
<p>Hultafors Friluftskniv OK4 er lavet til et aktivt friluftsliv og til hårdt brug. Klingen er 3 mm tyk og lavet af japansk stål, der er hærdet til 58–60 HRC, og den har fået en skandinavisk slibning, som er nem at vedligeholde og giver god kontrol i træ.</p>
<p>Skæftet er belagt med sanoprene, som ligger godt i hånden og har et skridhæmmende greb, også når fingrene er våde eller kolde. Det gør den til et godt valg, hvis du bruger kniven meget og vil have noget, der ikke svigter, når du snitter og arbejder i alt slags vejr.</p>
HTML,
			'good'    => [ 'Hårdt brug og lange ture', 'Våde og kolde fingre', 'Dig, der vil have en tyk, stærk klinge' ],
			'less'    => [ 'Dig, der vil have den billigste kniv' ],
		],
		[
			'ean'     => '7391846016236',
			'price'   => 296,
			'name'    => 'Morakniv Bushcraft Forest (S)',
			'role'    => 'Mest alsidig',
			'reviews' => [],
			'verdict' => 'Kraftig skovkniv i rustfrit stål med TPE-gummiskaft, skabt til jægeren, friluftsentusiasten og eventyreren.',
			'why'     => <<<'HTML'
<p>Morakniv Bushcraft Forest (S) er skabt til jægeren, friluftsentusiasten og eventyreren, der vil have en robust, alsidig og pålidelig kniv til alle tænkelige opgaver i naturen. Den kombinerer skandinavisk præcision med holdbarhed og er en kraftig skovkniv i rustfrit stål med et skaft af TPE-gummi.</p>
<p>Det er en kniv, der passer lige så godt til bålsted og lejr som til jagtturen. Den er et trin over den helt enkle allround-kniv, og kan du lide at lave mad og snitte i skoven, giver den en mere solid fornemmelse.</p>
HTML,
			'good'    => [ 'Bålsted, lejr og jagt', 'Dig, der vil have en kraftig skovkniv', 'Bushcraft for begyndere og øvede' ],
			'less'    => [ 'Dig, der vil have noget lille og let til lommen' ],
		],
		[
			'ean'     => '7391846027409',
			'price'   => 841,
			'name'    => 'Morakniv Garberg',
			'role'    => 'Bedst til krævende bushcraft',
			'reviews' => [],
			'verdict' => 'Bushcraftkniv med fuld tang i rustfrit stål og polymerskede – bygget til de mest krævende opgaver i naturen.',
			'why'     => <<<'HTML'
<p>Morakniv Garberg er en bushcraftkniv med fuld tang i rustfrit stål og polymerskede. Fuld tang betyder, at stålet går hele vejen gennem skaftet, og det giver en stærkere kniv, der kan klare mere hårdt arbejde til krævende opgaver i lejren.</p>
<p>Den er dyrere end de enkle modeller, men er også en kniv, du kan satse på, hvis du tager på lange ture og bruger kniven til bål og lejropgaver. Den findes også i udgaver med læderskede og med sort klinge, hvis du vil have et andet udtryk.</p>
HTML,
			'good'    => [ 'Krævende bushcraft og overlevelse', 'Dig, der kløver brænde og bygger lejr', 'Lange ture, hvor kniven skal holde' ],
			'less'    => [ 'Dig, der blot skal bruge en kniv til madpakken' ],
		],
		[
			'ean'     => '4250435720820',
			'price'   => 1000,
			'name'    => 'Petromax Bushcraft Knife 10,5 cm',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => 'Finsk bushcraftkniv med 80CrV2-kulstofstål, scandi-slibning, valnøddehåndtag og læderskede.',
			'why'     => <<<'HTML'
<p>Petromax Bushcraft Knife er en kniv til dig, der værdsætter ægte håndværk. Den er fremstillet i Finland og designet med fokus på funktionalitet og holdbarhed, og den har en klinge på 10,5 cm i 80CrV2-kulstofstål med scandi-slibning, et valnøddehåndtag og en læderskede.</p>
<p>Kulstofstål tager gerne en skarp æg, men skal tørres og plejes med lidt olie, så det ikke ruster. Det er en kniv, der får patina og karakter med årene, og den er et godt valg, hvis du vil have en pæn bushcraftkniv, der også ser godt ud i lejren.</p>
HTML,
			'good'    => [ 'Dig, der elsker håndværk og æstetik', 'Bushcraft og snitning', 'En kniv, der kan gå i arv' ],
			'less'    => [ 'Dig, der ikke gider vedligeholde kulstofstål' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en friluftskniv</h2><h3>Fast klinge eller foldekniv</h3><p>En kniv med fast klinge er stærkere og enklere at rengøre end en foldekniv, og den kan tåle hårdere arbejde. Foldeknive fylder mindre i lommen, men har en svaghed i hængslet, som kan give sig under hårdt brug.</p><h3>Stål: rustfrit eller kulstof</h3><p>Rustfrit stål er nemt at passe, og det er det mest almindelige. Kulstofstål kan blive meget skarpt og er nemt at slibe, men det skal tørres og olieres, så det ikke ruster. Vælg efter, hvor meget vedligehold du gider.</p><h3>Klingens længde og tykkelse</h3><p>En klinge på 9–12 cm er et godt kompromis til de fleste opgaver. En tykkere klinge er stærkere, men en tynd klinge er bedre til fint snitarbejde og madlavning.</p><h3>Fuld tang</h3><p>Fuld tang betyder, at klingen går hele vejen gennem skaftet. Det giver en stærkere kniv, der klarer kløvning og hårdt arbejde bedre, men den er ofte også tungere.</p><h3>Greb og skede</h3><p>Et ergonomisk greb med skridhæmmende overflade giver dig bedre kontrol, også i regn og kulde. Skeden skal sidde sikkert og gerne have en bælteclip, så kniven er nem at have med.</p><p>Se alle <a href="/udstyr/knive/">knive og økser</a>, og find den kniv, der passer til dig.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste friluftskniv?', 'Den bedste friluftskniv afhænger af, hvad du skal bruge den til. Til almindelig friluftsliv er en Morakniv eller en tilsvarende allround-kniv med fast klinge i rustfrit stål et godt valg.' ],
		[ 'Hvad betyder fuld tang?', 'Fuld tang betyder, at stålet fra klingen fortsætter hele vejen gennem skaftet. Det gør kniven stærkere og er en fordel, hvis du kløver brænde eller bruger kniven hårdt.' ],
		[ 'Skal en friluftskniv være rustfri?', 'Det er ikke et krav, men rustfrit stål er nemmest at passe. Kulstofstål kan blive skarpere, men skal tørres og olieres, så det ikke ruster.' ],
		[ 'Hvor lang skal klingen på en friluftskniv være?', 'Omkring 9–12 cm er et godt kompromis til de fleste opgaver, fra snitning til madlavning. Længere klinger er bedre til kraftigt arbejde, kortere til fint arbejde.' ],
		[ 'Hvad er scandi-slibning?', 'Scandi-slibning er en flad slibning uden sekundær facet, som er nem at vedligeholde og giver god kontrol i træ. Den er meget udbredt på skandinaviske friluftsknive.' ],
		[ 'Hvordan vedligeholder jeg en friluftskniv?', 'Tør den af efter brug, hold den skarp med en slibesten eller skærpe, og olier klingen let, hvis den er af kulstofstål. Opbevar den tørt i skeden eller et sted uden fugt.' ],
		[ 'Må jeg bære en kniv i Danmark?', 'Reglerne for at bære kniv offentligt er strenge. Du må kun have en kniv med dig, hvis du har et anerkendelsesværdigt formål, som friluftsliv, og den skal opbevares sikkert og ikke tages frem unødigt. Tjek altid de gældende regler.' ],
		[ 'Hvad er forskellen på en bushcraftkniv og en almindelig friluftskniv?', 'En bushcraftkniv er ofte kraftigere, har fuld tang og er bygget til snitning, kløvning og lejrarbejde. En almindelig friluftskniv er mere alsidig og kan være lettere og billigere.' ],
		[ 'Hvordan skærper jeg en friluftskniv?', 'Brug en slibesten eller en skærpe, og hold en jævn vinkel mod æggen. Start med den grove side og afslut med den fine, så får du en skarp og ren æg.' ],
		[ 'Kan jeg bruge en friluftskniv til madlavning?', 'Ja, de fleste friluftsknive duer til at skære pølse, ost og grøntsager. Brug en ren kniv og rengør den grundigt efter brug, så den ikke tager smag eller lugt med.' ],
	],
];
