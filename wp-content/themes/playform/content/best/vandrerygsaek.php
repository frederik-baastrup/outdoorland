<?php
/**
 * Omskrevet fra det gamle outdoorland.dk (samme adresse). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'vandrerygsaek',
	'title'    => 'Vandrerygsæk: Vores bud på de 5 bedste til lange vandreture',
	'excerpt'  => 'Den rigtige vandrerygsæk gør turen lettere. Her er vores bud på de 5 bedste vandrerygsække fra de butikker, vi samarbejder med – fra 45 til 75 liter.',
	'more_cat' => 'vandrerygsaekke',
	'intro'    => <<<'HTML'
<p>På en vandretur over flere dage bærer du alt på ryggen: telt, sovepose, mad og tøj. En god vandrerygsæk flytter vægten ned på hofterne, så skuldrene ikke brænder efter de første kilometer.</p><p>Herunder er vores bud på de 5 bedste vandrerygsække hos de butikker, vi samarbejder med, lige nu.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7323451017537',
			'price'   => 2373,
			'name'    => 'Fjällräven Kajka 65',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Træramme, slidstærkt Vinylon F og adgang fra top, front og bund – bygget til tung oppakning.',
			'why'     => <<<'HTML'
<p>Fjällräven Kajka 65 er rygsækken til de lange trekkingture, hvor du bærer telt, sovepose og mad til mange dage gennem krævende terræn. Kajka-serien er en af de mest roste vandrerygsække blandt både brugere og fagpresse, og denne opdaterede udgave har fået et lettere design og to praktiske sidelommer.</p>
<p>Bæresystemet er bygget op om en træramme, der fordeler selv meget tung last godt. Med Perfect Fit-systemet justerer du hurtigt både ryglængde og skulderbredde, så den sidder rigtigt. Stoffet er Vinylon F, der modstår fugt og slid. Du kommer til hovedrummet fra toppen, gennem en lynlås foran og via et separat bundrum til soveposen eller vådt udstyr. Tophætten med lynlåslommer kan tages af og bruges som dagtursrygsæk.</p>
<p>Et aftageligt regnslag følger med, og der er fæstepunkter til stave og isøkse. Rygsækken vejer 3.150 g.</p>
HTML,
			'good'    => [ 'Lange ture med tung oppakning', 'Mange års brug', 'Dig, der vil kunne nå alt udstyr nemt' ],
			'less'    => [ 'Gramjægere – den vejer 3.150 g' ],
		],
		[
			'ean'     => '0843820108866',
			'price'   => 1546,
			'name'    => 'Osprey Aether 55',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => '55 liter med justerbar ryg, bæreevne op til 27 kg og adgang til hovedrummet fra top, bund og front.',
			'why'     => <<<'HTML'
<p>Osprey Aether 55 er til dig, der skal bære tung oppakning på ture over flere dage. AirScape-ryggen har formstøbte skumpaneler, der sidder tæt på kroppen og lader luften cirkulere, og systemet er bygget til at bære op til 27 kg. Denne S/M-udgave passer ryglængder fra 43 til 51 cm.</p>
<p>Med Fit-on-the-Fly kan du justere polstringen i hoftebælte og skulderstropper undervejs, uden at tage rygsækken af. Du kommer til hovedrummet gennem toppen, bunden eller en stor U-lynlås foran, så du ikke skal grave efter tingene. Der er bundrum til soveposen, dybe stretchlommer i siderne og plads til drikkesystem.</p>
<p>Regnslaget følger med. Stoffet er bluesign-certificeret 420D-nylon uden PFC, og rygsækken vejer 2190 g.</p>
HTML,
			'good'    => [ 'Flerdagsture med tung oppakning', 'Dig, der vil finjustere pasformen', 'Rejser med meget bagage' ],
			'less'    => [ 'Dagsture og lette ture, hvor 55 liter er for meget' ],
		],
		[
			'ean'     => '7045952820651',
			'price'   => 1320,
			'name'    => 'Lundhags Padje Light 60 L',
			'role'    => 'Lettest',
			'reviews' => [],
			'verdict' => 'Kun 1.150 g for 60 liter plus 14 liters stretchlommer – med aluramme og ventileret ryg.',
			'why'     => <<<'HTML'
<p>Lundhags Padje Light 60 L er til dig, der vil gå langt med telt, sovepose og liggeunderlag uden at slæbe på unødig vægt. Den vejer kun 1.150 g, men har stadig ramme og et rigtigt hoftebælte. Denne Regular Long-udgave passer typisk til personer over ca. 180 cm.</p>
<p>En 360° ramme af 8 mm aluminium holder formen og fører vægten ned på hofterne, og hoftebæltet har skum i flere densiteter. Carry Comfort 2.0 holder rygsækken lidt væk fra ryggen, så du sveder mindre. Hovedrummet på 60 liter lukkes med rulletop og Y-rem, og store stretchlommer foran og på siderne giver 14 liter ekstra – 74 liter i alt.</p>
<p>Der er lynlåslomme med nøgleclips, flytbare elastikløkker til stave eller isøkse, dobbelt sidekompression og plads til drikkesystem. Stoffet er primært genanvendt nylon med PU-belægning.</p>
HTML,
			'good'    => [ 'Letvægtsvandring', 'Lange ture med telt', 'Høje vandrere over ca. 180 cm' ],
			'less'    => [ 'Meget tung oppakning', 'Dig, der vil have mange rum og lynlåse' ],
		],
		[
			'ean'     => '7323451155642',
			'price'   => 1976,
			'name'    => 'Fjällräven Kajka X-Lätt 45',
			'role'    => 'Bedste lette Kajka',
			'reviews' => [],
			'verdict' => 'Kajka-holdbarhed til 1.155 g: Vinylon F, birketræramme og justerbar ryglængde.',
			'why'     => <<<'HTML'
<p>Fjällräven Kajka X-Lätt 45 er til dig, der vil have den robuste Kajka-kvalitet, men går med en lettere oppakning på flerdagsture. Den vejer 1.155 g med alt på og kan komme ned omkring 1.050 g, når du fjerner de dele, du ikke skal bruge.</p>
<p>Stoffet er Fjällrävens slidstærke Vinylon F, og bund, ryg og hoftebælte er forstærket med genanvendt ripstop-polyamid. Birketrærammen giver en stabil vægtfordeling, og ryglængden kan justeres. Hovedrummet på 45 liter lukkes med en snekrave, låget har to lynlåslommer, og stretchlommerne på siderne kan nås fra både top og side.</p>
<p>Frontlommen kan tages af, og den indvendige lomme kan bruges som en lille crossbody-taske. Den er klar til drikkesystem, og sidekompressionen kan fjernes for at spare vægt.</p>
HTML,
			'good'    => [ 'Flerdagsture med let oppakning', 'Dig, der vil have en slidstærk letvægtsrygsæk', 'Mindre til mellemstore rygge (S/M)' ],
			'less'    => [ 'Lange ture med meget udstyr', 'Regnslag skal købes ekstra' ],
		],
		[
			'ean'     => '7045952820613',
			'price'   => 2200,
			'name'    => 'Lundhags Saruk Pro 75 L',
			'role'    => 'Mest plads',
			'reviews' => [],
			'verdict' => 'Slidstærk 75-liters arbejdshest med stiv aluramme, lynlås foran og i bunden og regnslag med.',
			'why'     => <<<'HTML'
<p>Lundhags Saruk Pro 75 L er rygsækken til de lange ture ud i vildmarken, hvor du skal bære telt, sovepose og mad til mange dage. Den er en af Lundhags' mest slidstærke og fleksible rygsække, og denne Regular Long-udgave passer til ryglængder på 46–56 cm – typisk personer over ca. 180 cm.</p>
<p>Carry Comfort 4.0 er stift og støttende med en 360° ramme af 8 mm aluminium og to V-formede alustivere, så vægten ender på hofterne. Hoftebæltet har justerbar bredde og udvidelige lommer. Med dobbelt lynlås foran og lynlås i bunden kommer du til udstyret uden at pakke alt ud, og de store sidelommer kan udvides, når der skal mere med.</p>
<p>Regnslag følger med, låget kan tages af, og der er lomme til drikkeblære. Den vejer 3.020 g.</p>
HTML,
			'good'    => [ 'Lange ture og vinter', 'Meget og tungt udstyr', 'Høje vandrere' ],
			'less'    => [ 'Korte ture', 'Gramjægere – den vejer 3.020 g' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en vandrerygsæk</h2><h3>Størrelse</h3><p>30–45 liter rækker til ture med overnatning i hytter. 50–65 liter er standard til ture i telt på 3–7 dage. 70 liter og derover er til lange ture, vinter og ekspeditioner.</p><h3>Pasform</h3><p>Rygsækken skal passe til din rygs længde. Mange modeller fås i flere størrelser eller har justerbar ryg. Hoftebæltet skal sidde på hoftekammen og bære det meste af vægten.</p><h3>Prøv med vægt</h3><p>Prøv rygsækken med 10–15 kg i, før du tager på tur, og justér skulderstropper, hoftebælte og load lifters.</p><p>Se alle <a href="/rygsaekke/vandrerygsaekke/">vandrerygsække</a>.</p>
<h3>Det skal du undgå</h3>
<p><strong>Den forkerte rygstørrelse.</strong> En vandrerygsæk skal passe til længden af din ryg, ikke til din højde. Mange modeller kan justeres – tjek, at din ryglængde ligger inden for intervallet.</p>
<p><strong>For stor rygsæk.</strong> Er der plads, bliver den fyldt. Til vandreture med overnatning i hytte er 30–45 liter ofte nok; først til telt, sovepose og mad til flere dage skal du op i størrelse.</p>
<p><strong>Hoftebælte uden polstring.</strong> Det meste af vægten skal bæres på hofterne, ikke på skuldrene. Et tyndt bælte gør lange dage tunge.</p>
<p><strong>At gå i den første gang på den lange tur.</strong> Pak rygsækken med den vægt, du skal bære, og gå en kortere tur først. Så finder du ud af, om stropperne trykker, før det gælder.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor skal en vandrerygsæk være?', '50–65 liter til ture i telt på 3–7 dage. Mindre, hvis du sover i hytter.' ],
		[ 'Hvor meget må en vandrerygsæk veje pakket?', 'En tommelfingerregel er højst 20–25 % af din kropsvægt.' ],
		[ 'Hvad er load lifters?', 'Små stropper fra skulderstropperne til rygsækkens top, der trækker vægten ind mod kroppen.' ],
	],
];
