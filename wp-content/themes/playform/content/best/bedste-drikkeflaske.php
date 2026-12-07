<?php
/**
 * Købsguide: drikkeflaske. Fakta kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-drikkeflaske',
	'keyword'  => 'drikkeflaske',
	'title'    => 'Drikkeflaske: Vores bud på de 5 bedste drikkeflasker til vandretur og hverdag',
	'excerpt'  => 'Plast, stål eller isoleret? Her er vores bud på de 5 bedste drikkeflasker til vandring, løb og hverdagen fra de butikker, vi samarbejder med.',
	'more_cat' => 'termoflasker',
	'intro'    => <<<'HTML'
<p>Du drikker mere, når du har en god flaske ved hånden. Det gælder på vandreturen, i cykelkurven, på kontoret og i bilen, og derfor er det værd at bruge lidt tid på at vælge en flaske, der passer til dit liv. Er den for tung, for svær at åbne eller for utæt, ender den i skabet.</p><p>I denne guide har vi samlet fem drikkeflasker med forskellig karakter: en klassisk, solid vandflaske i plast, en let sportsflaske med hurtig drikketud, en rustfri flaske uden isolering, en termo-model med sugerør og en isoleret flaske i rustfrit stål. Vi har valgt dem ud fra butikkernes produktdata og vores vurdering af, hvad du faktisk får brug for i praksis.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0886798053349',
			'price'   => 126,
			'name'    => 'CamelBak Thrive Chug 1 L',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Stor flaske på 1 liter med Chug-drikketud, lækagesikkert skruelåg over tuden og integreret bærehåndtag.',
			'why'     => <<<'HTML'
<p>CamelBak Thrive Chug på 1,0 liter har en stor drikketud, som gør det muligt at drikke hurtigt, uden at du skal skrue hele låget af. Tuden beskyttes af et skruelåg, der gør flasken lækagesikker under transport, og det integrerede bærehåndtag gør den nem at tage med.</p>
<p>Det er en flaske, der virker i mange situationer: på vandreturen, på cyklen, i sportstasken og på skrivebordet. Størrelsen på 1 liter betyder, at du sjældent behøver at fylde op undervejs.</p>
HTML,
			'good'    => [ 'Vandring og sport', 'Dig, der vil drikke hurtigt og nemt', 'Hverdagsbrug på kontor og i bil' ],
			'less'    => [ 'Dig, der vil have, at drikken holder temperaturen i timevis' ],
		],
		[
			'ean'     => '0661195006071',
			'price'   => 121,
			'name'    => 'Nalgene Wide Mouth Sustain 1 L',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Drønsolid drikkeflaske med bred åbning, lavet af BPA- og BPS-fri plast med en stor andel genanvendt materiale.',
			'why'     => <<<'HTML'
<p>Nalgene er et amerikansk mærke, der er kendt for sine drønsolide drikke- og opbevaringsflasker. Wide Mouth Sustain er lavet af BPA- og BPS-fri plast, hvor en stor del er genindvundet materiale, så du får en robust flaske med en mindre miljøbelastning.</p>
<p>Den brede åbning er let at fylde med is, bruse- eller proteinpulver og er også nem at rengøre. Det er en flaske, du kan lade skramle rundt i rygsækken uden at tænke over det, og som mange har holdt af i årevis.</p>
HTML,
			'good'    => [ 'Dig, der vil have en robust flaske til lille budget', 'Brede åbninger til is og pulver', 'Rygsæk og campingbrug' ],
			'less'    => [ 'Dig, der vil have isoleret flaske med kold eller varm drik i lang tid' ],
		],
		[
			'ean'     => '0763332080521',
			'price'   => 249,
			'name'    => 'Klean Kanteen Classic Flip Seal Sport 800 ml',
			'role'    => 'Bedst i rustfrit stål',
			'reviews' => [],
			'verdict' => 'Let rustfri stålflaske på 80 centiliter uden isolering, til både børn og voksne i hverdagen.',
			'why'     => <<<'HTML'
<p>Klean Kanteen Classic er en vandflaske i rustfrit stål med en kapacitet på 80 centiliter. Den er designet til at gøre det nemt for både børn og voksne at holde sig hydreret i hverdagen, og den lette konstruktion uden isolering gør den enkel at have med overalt.</p>
<p>Flip Seal-låget med drikketud passer til sport og aktivitet, hvor du gerne vil drikke med én hånd. Rustfrit stål giver en flaske, der ikke tager smag, og som holder til mange års brug.</p>
HTML,
			'good'    => [ 'Dig, der vil have stål frem for plast', 'Børn og voksne i hverdagen', 'Sport og aktivitet' ],
			'less'    => [ 'Dig, der vil have varm eller kold drik i mange timer' ],
		],
		[
			'ean'     => '0888830347607',
			'price'   => 175,
			'name'    => 'Yeti Rambler med sugerør 739 ml',
			'role'    => 'Bedst til kolde drikke',
			'reviews' => [],
			'verdict' => 'Termo-drikkedunk med sugerør, der passer i en kopholder og også kan bruges til varme drikke uden låg og sugerør.',
			'why'     => <<<'HTML'
<p>Yeti Rambler med sugerør er den ultimative drikkedunk til iskaffen og alle andre kolde drikke. Fjerner du låg og sugerør, kan den også bruges som krus til varme drikke, og den passer ned i enhver kopholder.</p>
<p>Med 739 ml er den stor nok til en hel formiddag, og den termoisolerede konstruktion giver mulighed for at nyde sin drik koldt langt hen ad dagen. Det er en drikkedunk til dig, der bruger meget tid i bilen, på kontoret eller på stranden.</p>
HTML,
			'good'    => [ 'Iskaffe og kolde drikke', 'Kopholder i bilen', 'Dig, der vil drikke med sugerør' ],
			'less'    => [ 'Letvægtsvandring, hvor hvert gram tæller' ],
		],
		[
			'ean'     => '4021504281456',
			'price'   => 169,
			'name'    => 'Origin Outdoors termodrikkeflaske 1 L',
			'role'    => 'Bedst isoleret',
			'reviews' => [],
			'verdict' => 'Isoleret flaske i rustfrit stål på 1 liter, der er 100 procent lækfri, holder koldt op til 18 timer og varmt op til 8.',
			'why'     => <<<'HTML'
<p>Origin Outdoors termodrikkeflaske er lavet i rustfrit stål, har et indhold på 1 liter og er beskrevet som 100 procent lækfri. Den holder koldt i op til 18 timer og varmt i op til 8 timer, så du kan fylde den om morgenen og have en drik med lav eller høj temperatur langt ind på eftermiddagen.</p>
<p>Det gør den til et godt valg til lange dage i skoven, på marken, i værkstedet eller på vandretur. Den er til dig, der vil have en flaske, der kan det hele, uden at du skal betale for det dyreste mærke.</p>
HTML,
			'good'    => [ 'Lange dage med koldt eller varmt', 'Dig, der vil have lækfri flaske', 'Vandring og friluftsliv' ],
			'less'    => [ 'Dig, der vil have en meget let, uisoleret flaske' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en drikkeflaske</h2><p>Der findes flasker i alle former, materialer og prisklasser. Her er de ting, du bør overveje, før du vælger.</p><h3>Materiale</h3><p>Plastflasker, ofte i tritan eller lignende, er lette og billige. De er gode til sport og rygsækken, men kan tage smag eller lugt med tiden. Rustfrit stål er mere robust, tager ikke smag og kan holde i mange år, men vejer lidt mere. Glas er rent, men sjældent praktisk på tur.</p><h3>Isolering</h3><p>En uisoleret flaske er let, men drikken tager hurtigt omgivelsernes temperatur. En isoleret flaske med dobbelt væg holder drikken kold eller varm i mange timer. Det er en fordel på varme sommerdage, og om vinteren, hvis du vil have te eller kaffe med, men flasken er tungere og dyrere.</p><h3>Størrelse</h3><p>En flaske på 0,5 liter er rigeligt i hverdagen og på kontoret. Til vandring, cykelture og lange dage er 0,75 til 1 liter mere praktisk, især hvis du ikke kan fylde op undervejs.</p><h3>Låg og drikketud</h3><p>Et skruelåg er tæt og enkelt. En drikketud med sportsventil gør det nemt at drikke med én hånd, mens en bred åbning gør det nemt at fylde med is og rengøre. Vil du have sugerør, så vælg en model med afmonterbart låg, så den er nem at vaske.</p><h3>Tæthed</h3><p>Hvis flasken skal ligge i en taske, så tjek, at låget kan lukkes helt og har en pakning. Det er en skuffelse at finde vand i bunden af rygsækken.</p><h3>Rengøring</h3><p>Vask flasken efter brug, og lad den tørre med låget af. Brede åbninger gør rengøring lettere, især hvis du har haft saft eller proteinpulver i den.</p><p>Se alle <a href="/friluftskoekken/termoflasker/">termoflasker og drikkedunke</a> og se også vores guide til den bedste <a href="/bedste-termokande/">termokande</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste drikkeflaske?', 'Den bedste flaske afhænger af, hvad du skal bruge den til. Til sport og vandring er en let flaske med drikketud god, mens en isoleret model er bedst til lange dage og varme eller kolde drikke.' ],
		[ 'Er stål eller plast bedst til en drikkeflaske?', 'Stål er mere robust og tager ikke smag, mens plast er lettere og billigere. Til rygsækken kan plast være bedst, til hverdagen vælger mange stål.' ],
		[ 'Hvor stor skal en drikkeflaske være?', 'Til hverdagen er 0,5 liter nok. Til vandring og lange dage er 0,75 til 1 liter bedre.' ],
		[ 'Hvad er BPA-fri?', 'BPA-fri betyder, at plasten ikke indeholder stoffet bisphenol A. Mange moderne flasker er BPA-fri, og det står typisk i produktbeskrivelsen.' ],
		[ 'Kan man putte varme drikke i en almindelig drikkeflaske?', 'Det afhænger af materialet og producentens anvisninger. Brug kun varme drikke i en flaske, der er beregnet til det, især hvis den er lavet af plast.' ],
		[ 'Hvordan holder jeg min drikkeflaske ren?', 'Vask den med varmt vand og opvaskemiddel efter brug, og lad den tørre med låget af. En flaskebørste hjælper med at nå bunden.' ],
		[ 'Hvordan fjerner jeg lugt fra en drikkeflaske?', 'Fyld flasken med varmt vand og natron, og lad den stå natten over. Skyl grundigt bagefter.' ],
		[ 'Er en isoleret drikkeflaske værd at købe?', 'Ja, hvis du vil have kold eller varm drik i mange timer. Er du mest ude for at holde dig hydreret med vand, kan en uisoleret flaske være nok.' ],
		[ 'Kan jeg lægge en drikkeflaske i fryseren?', 'Det kan du med nogle plastflasker, men du bør aldrig fylde en flaske helt op, da vandet udvider sig ved frost. Isolerede flasker bør normalt ikke i fryseren.' ],
		[ 'Hvad er en Chug-låg og en drikketud?', 'En Chug-drikketud er en bred tud, der gør det nemt at drikke hurtigt uden at tage låget af. Den er praktisk ved sport og vandring.' ],
	],
];
