<?php
/**
 * Hovedmenu og mega-menu.
 *
 * Alle menupunkter har samme panel: Kategorier (venstre) | underkategorier for den markerede (midt) | Pris (højre).
 * Grupperingskategorier (playform_virtual_groups()) samler rigtige kategorier og har en oversigtsside
 * i stedet for et produktgitter. Fitbase bruger dem (Træningsmaskiner, Styrketræning); Kitzhen har ingen.
 */

defined( 'ABSPATH' ) || exit;

/** Grupperingskategorier og de rigtige kategorier, de samler (bruges også af opsætningen). */
function playform_virtual_groups(): array {
	return [];
}

/** Er det en grupperingskategori (oversigtsside uden egne produkter)? */
function playform_is_virtual_category( string $slug ): bool {
	return isset( playform_virtual_groups()[ $slug ] );
}

function playform_category_url( string $slug, array $args = [] ): string {
	if ( isset( $args['sub'] ) ) {
		$slug = $args['sub'];
		unset( $args['sub'] );
	}
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$url  = $term ? get_term_link( $term ) : home_url( '/' );
	if ( is_wp_error( $url ) ) {
		$url = home_url( '/' );
	}
	return $args ? add_query_arg( $args, $url ) : $url;
}

/** Underkategorier med produkter: [ [ navn, [ 'sub' => slug ], antal ], … ] */
function playform_sub_links( string $parent ): array {
	$out  = [];
	$defs = class_exists( '\Playform\Feeds\Config' ) ? ( \Playform\Feeds\Config::subcategories()[ $parent ] ?? [] ) : [];
	foreach ( $defs as $slug => $def ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && $term->count > 0 ) {
			$out[] = [ $term->name, [ 'sub' => $slug ], (int) $term->count ];
		}
	}
	return $out;
}

/** Den øverste kategori (menupunktet) for en kategori-slug. */
function playform_root_slug( string $slug ): string {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) {
		return '';
	}
	foreach ( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) as $id ) {
		$a = get_term( $id, 'product_cat' );
		if ( $a instanceof WP_Term ) {
			$term = $a;
		}
	}
	return $term->slug;
}

/**
 * Prisintervaller med produkter i en kategori (inkl. underkategorier). Caches, da de kræver en optælling.
 *
 * @return array<int,array{0:string,1:string}> [ [ label, nøgle til ?pris= ], … ]
 */
function playform_price_ranges( WP_Term $term ): array {
	$ranges = playform_price_bands();
	$all = get_transient( 'playform_price_ranges' );
	if ( ! is_array( $all ) ) {
		$all = [];
	}
	if ( ! isset( $all[ $term->term_id ] ) ) {
		global $wpdb;
		$ids   = array_merge( [ $term->term_id ], array_map( 'intval', (array) get_term_children( $term->term_id, 'product_cat' ) ) );
		$tt    = array_map( 'intval', (array) get_terms( [ 'taxonomy' => 'product_cat', 'include' => $ids, 'hide_empty' => false, 'fields' => 'tt_ids' ] ) );
		$found = [];
		if ( $tt ) {
			$in    = implode( ',', $tt );
			$cases = [];
			$i = 0;
			foreach ( $ranges as [ , $min, $max ] ) {
				$cases[] = $wpdb->prepare( 'SUM(CASE WHEN pm.meta_value + 0 >= %d AND pm.meta_value + 0 < %d THEN 1 ELSE 0 END)', $min, min( $max, 999999999 ) ) . ' AS r' . $i++;
			}
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$row = $wpdb->get_row(
				'SELECT ' . implode( ', ', $cases ) . " FROM (SELECT DISTINCT tr.object_id FROM {$wpdb->term_relationships} tr WHERE tr.term_taxonomy_id IN ($in)) x
				JOIN {$wpdb->posts} p ON p.ID = x.object_id AND p.post_status = 'publish'
				JOIN {$wpdb->postmeta} pm ON pm.post_id = x.object_id AND pm.meta_key = '_price'",
				ARRAY_A
			);
			$i = 0;
			foreach ( array_keys( $ranges ) as $key ) {
				if ( (int) ( $row[ 'r' . $i++ ] ?? 0 ) > 0 ) {
					$found[] = $key;
				}
			}
		}
		$all[ $term->term_id ] = $found;
		set_transient( 'playform_price_ranges', $all, 12 * HOUR_IN_SECONDS );
	}
	$out = [];
	foreach ( $all[ $term->term_id ] as $key ) {
		$out[] = [ $ranges[ $key ][0], $key ];
	}
	return $out;
}

/** Billede til oversigtssidernes kategorikort. */
function playform_category_image( string $slug, string $fallback = '' ): string {
	// Billeder lægges i assets/img/cat-<slug>.jpg (og th-<slug>.jpg til mobilmenuen). Mangler det, bruges forælderens
	// og til sidst en neutral pladsholder.
	foreach ( [ $slug, $fallback ] as $s ) {
		if ( $s !== '' && is_file( get_template_directory() . "/assets/img/cat-$s.jpg" ) ) {
			return playform_asset( "cat-$s.jpg" );
		}
	}
	return playform_asset( 'cat-placeholder.svg' );
}

/** Lille, kvadratisk udgave af kategoribilledet til mobilmenuen (assets/img/th-*.jpg). Tom, hvis kategorien ikke har sit eget. */
function playform_category_thumb( string $slug ): string {
	return is_file( get_template_directory() . "/assets/img/th-$slug.jpg" ) ? playform_asset( "th-$slug.jpg" ) : '';
}

/**
 * Menuens opbygning: [ menupunkt, kategorier i venstre kolonne ]. null = menupunktets egne underkategorier.
 * En kategori kan angives som [ slug, visningsnavn ], fx når en underkategori står for sig selv.
 */
function playform_menu_spec(): array {
	return [
		[ 'camping', null ],
		[ 'friluftskoekken', null ],
		[ 'rygsaekke', null ],
		[ 'fodtoej', null ],
		[ 'udstyr', null ],
		[ 'fiskeri', null ],
		[ 'vandsport', null ],
		[ 'jagt', null ],
	];
}

/** Outdoorland: små linjeikoner foran menupunkterne (vises på brede skærme). slug => ikon i playform_icon(). */
function playform_menu_icons(): array {
	return [ 'camping' => 'tent', 'friluftskoekken' => 'pot', 'rygsaekke' => 'backpack', 'fodtoej' => 'boot', 'udstyr' => 'flashlight', 'fiskeri' => 'fish', 'vandsport' => 'kayak', 'jagt' => 'binoculars' ];
}

/** Visningsnavne fra menuen (fx "Romaskiner" for kategorien "Romaskine"), slug => navn. */
function playform_menu_labels(): array {
	// Kategorierne hedder ental (som folk søger), men i menu, faner og "Tilbud på …" læser flertal bedst.
	$out = [
		// Hovedkategorier: korte navne i topmenuen.
		'camping'          => 'Camping',
		'friluftskoekken'  => 'Friluftskøkken',
		'rygsaekke'        => 'Rygsække',
		'fodtoej'          => 'Fodtøj',
		'udstyr'           => 'Udstyr',
		'fiskeri'          => 'Fiskeri',
		'vandsport'        => 'Vandsport',
		'jagt'             => 'Jagt',
	];
	foreach ( playform_menu_spec() as [ $slug, $cats ] ) {
		if ( isset( playform_virtual_groups()[ $slug ] ) ) {
			$out[ $slug ] = playform_virtual_groups()[ $slug ]['label'];
		}
		foreach ( (array) $cats as $c ) {
			if ( is_array( $c ) ) {
				$out[ $c[0] ] = $c[1];
			}
		}
	}
	return $out;
}

/** Kategoriens navn, som det står i menuen. */
function playform_cat_label( WP_Term $term ): string {
	return playform_menu_labels()[ $term->slug ] ?? wp_specialchars_decode( $term->name );
}

/** Kategorier, der har en "Tilbud på …"-side: alle menupunkter og kategorierne i deres venstre kolonne. */
function playform_tilbud_slugs(): array {
	$out = [];
	foreach ( playform_menu_spec() as [ $slug, $cats ] ) {
		$out[] = $slug;
		if ( $cats === null ) {
			$cats = class_exists( '\Playform\Feeds\Config' ) ? array_keys( \Playform\Feeds\Config::subcategories()[ $slug ] ?? [] ) : [];
		}
		foreach ( $cats as $c ) {
			$out[] = is_array( $c ) ? $c[0] : $c;
		}
	}
	return $out;
}

/** URL til "Tilbud på …" for en kategori (eller alle tilbud). */
function playform_tilbud_url( ?WP_Term $term = null ): string {
	return $term ? trailingslashit( get_term_link( $term ) ) . user_trailingslashit( 'tilbud' ) : home_url( user_trailingslashit( 'tilbud' ) );
}

/** Står vi på en tilbudsside (/…/tilbud/ eller /tilbud/)? */
function playform_is_tilbud_page(): bool {
	return (bool) get_query_var( 'pf_tilbud' );
}

/**
 * Topmenuen (ejerens valg 29. dec. 2026): seks punkter med 5-6 underkategorier og 2-3 købsguides hver, så den interne
 * linkværdi samles på de sider, folk søger efter. De øvrige underkategorier står
 * som faner på hovedkategorien; Vandsport (og Jagt for sig selv) ligger i sidefoden og mobilmenuen.
 * playform_menu_spec() har fortsat alle 8 hovedkategorier – den styrer URL-regler, så den må ikke skæres ned.
 */
function playform_menu_top(): array {
	return [
		[ 'camping', 'Camping', [ 'telte', 'soveposer', 'liggeunderlag', 'haengekoejer', 'campingmoebler', 'tarp-shelter' ], [ 'familietelt' => 'Bedste familietelt', 'sovepose' => 'Bedste sovepose', 'campingstol' => 'Bedste campingstol' ] ],
		[ 'friluftskoekken', 'Friluftskøkken', [ 'stormkoekken', 'kogegrej', 'grill', 'koeletasker', 'baal', 'vandfilter' ], [ 'lille-grill-transportabel' => 'Bedste transportable grill', 'bedste-koelebox' => 'Bedste køleboks', 'baalfad' => 'Bedste bålfad' ] ],
		[ 'rygsaekke', 'Rygsække', [ 'vandrerygsaekke', 'dagsrygsaekke', 'duffelbags' ], [ 'vandrerygsaek' => 'Bedste vandrerygsæk', 'bedste-dagsrygsaek' => 'Bedste dagsrygsæk' ] ],
		[ 'fodtoej', 'Fodtøj', [ 'vandrestoevler', 'vandresko' ], [ 'vandrestoevler' => 'Bedste vandrestøvler' ] ],
		[ 'udstyr', 'Udstyr', [ 'kikkerter', 'pandelamper', 'lommelygter', 'knive', 'multitools', 'vandrestave' ], [ 'bedste-kikkert' => 'Bedste kikkert', 'bedste-pandelampe' => 'Bedste pandelampe', 'lommelygte' => 'Bedste lommelygte' ] ],
		[ 'fiskeri', 'Fiskeri & jagt', [ 'fiskestaenger', 'fiskehjul', 'waders', 'jagtoptik', 'jagtstoevler', 'luftvaaben' ], [ 'bedste-waders' => 'Bedste waders', 'termisk-kikkert' => 'Bedste termiske kikkert', 'vildtkamera' => 'Bedste vildtkamera' ], 'jagt' ],
	];
}

/** Hovedkategorier, der ikke står i topmenuen (sidefod og mobilmenu). */
function playform_menu_rest(): array {
	$out = [];
	foreach ( [ 'jagt', 'vandsport' ] as $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $t instanceof WP_Term && $t->count > 0 ) {
			$out[] = [ playform_cat_label( $t ), playform_category_url( $slug ), $slug ];
		}
	}
	return $out;
}

/**
 * Topmenuens data. Hvert punkt: label, slug, url, tilbud, 'all' = "Se alle"-links, 'primary' = underkategorier
 * og 'guides' = [ navn, url ].
 *
 * @return array<int,array>
 */
function playform_menu(): array {
	static $menu = null;
	if ( $menu !== null ) {
		return $menu;
	}
	$menu = [];
	foreach ( playform_menu_top() as $def ) {
		[ $slug, $label, $cats, $guides ] = $def;
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			continue;
		}
		$primary = [];
		foreach ( $cats as $cslug ) {
			$ct = get_term_by( 'slug', $cslug, 'product_cat' );
			if ( $ct && $ct->count > 0 ) {
				$primary[] = [ 'label' => playform_cat_label( $ct ), 'slug' => $cslug, 'url' => playform_category_url( $cslug ), 'tilbud' => playform_tilbud_url( $ct ), 'img' => playform_category_image( $cslug, $slug ), 'subs' => [], 'prices' => [] ];
			}
		}
		$all = [];
		foreach ( array_filter( [ $slug, $def[4] ?? '' ] ) as $a ) {
			$t = get_term_by( 'slug', $a, 'product_cat' );
			if ( $t ) {
				$all[] = [ 'Se alt i ' . mb_strtolower( playform_cat_label( $t ) ), playform_category_url( $a ) ];
			}
		}
		$links = [];
		foreach ( $guides as $g => $name ) {
			$links[] = [ $name, home_url( "/$g/" ) ];
		}
		$menu[] = [
			'label'   => $label,
			'slug'    => $slug,
			'url'     => playform_category_url( $slug ),
			'tilbud'  => playform_tilbud_url( $term ),
			'img'     => playform_category_image( $slug ),
			'all'     => $all,
			'primary' => $primary,
			'guides'  => $links,
		];
	}
	return $menu;
}

/** Populære kategorier, der vises i søgefeltet, før man har skrevet noget. */
function playform_search_shortcuts(): array {
	$out = [];
	foreach ( [ 'telte', 'soveposer', 'vandrerygsaekke', 'vandrestoevler', 'liggeunderlag', 'pandelamper', 'stormkoekken', 'fiskestaenger' ] as $slug ) {
		$t = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $t && $t->count > 0 ) {
			$out[] = [ $t->name, get_term_link( $t ) ];
		}
	}
	return $out;
}

/** "Populære" i sidefoden: [ visningsnavn, kategori-slug ]. */
function playform_footer_popular(): array {
	return [
		[ 'Telte', 'telte' ],
		[ 'Soveposer', 'soveposer' ],
		[ 'Vandrerygsække', 'vandrerygsaekke' ],
		[ 'Vandrestøvler', 'vandrestoevler' ],
		[ 'Pandelamper', 'pandelamper' ],
	];
}
