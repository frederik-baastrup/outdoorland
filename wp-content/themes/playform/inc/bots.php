<?php
/**
 * Spar CPU (SiteGround-kvote ramt 18. nov. 2026): stop tunge robotter tidligt og hold søgemaskiner væk fra
 * filter-, sorterings- og søgeadresser, som giver uendelig mange varianter af de samme sider.
 */
defined( 'ABSPATH' ) || exit;

/** SEO-/AI-træningscrawlere, der ikke giver besøgende, men koster CPU. AI-søgning og -assistenter (OAI-SearchBot, ChatGPT-User, PerplexityBot, Perplexity-User, Claude-User, Claude-SearchBot) må gerne læse siderne (GEO, 29. nov. 2026). Søgemaskiner (Google, Bing, DuckDuckGo) er ikke med. */
function playform_heavy_bot(): bool {
	$ua = (string) ( $_SERVER['HTTP_USER_AGENT'] ?? '' );
	return '' !== $ua && (bool) preg_match( '~AhrefsBot|SemrushBot|MJ12bot|DotBot|PetalBot|Bytespider|GPTBot|ClaudeBot|anthropic-ai|CCBot|Amazonbot|meta-externalagent|FacebookBot|DataForSeoBot|BLEXBot|SeznamBot|serpstatbot|Barkrowler|ImagesiftBot|YandexBot|Baiduspider|Sogou|AwarioBot|MauiBot|Timpibot|omgili|Diffbot|YouBot|SiteAuditBot|ZoominfoBot~i', $ua );
}

/** Robot på en adresse med parametre (filtre, sortering, søgning)? Alle sitets rigtige sider har rene adresser. */
function playform_bot_on_filter_url(): bool {
	if ( empty( $_GET ) ) {
		return false;
	}
	return (bool) preg_match( '~bot|crawl|spider|slurp~i', (string) ( $_SERVER['HTTP_USER_AGENT'] ?? '' ) );
}

/*
 * Midlertidig CPU-log (10. dec. 2026): Outdoorland bruger ca. 40.000 CPU-sekunder i døgnet, mest kl. 2–7 om natten.
 * Hver PHP-forespørgsel skriver én kort linje (time, robot/menneske, sidetype, CPU-ms) i uploads/playform/req/<dato>.log.
 * Sammendraget står i ?pf_dbsize=… under 'req'. Filer over 3 dage slettes.
 */
$GLOBALS['playform_ru0'] = getrusage();
register_shutdown_function(
	static function () {
		$r0 = $GLOBALS['playform_ru0'];
		$r1 = getrusage();
		$ms = (int) ( ( $r1['ru_utime.tv_sec'] - $r0['ru_utime.tv_sec'] + $r1['ru_stime.tv_sec'] - $r0['ru_stime.tv_sec'] ) * 1000
			+ ( $r1['ru_utime.tv_usec'] - $r0['ru_utime.tv_usec'] + $r1['ru_stime.tv_usec'] - $r0['ru_stime.tv_usec'] ) / 1000 );
		$ua = (string) ( $_SERVER['HTTP_USER_AGENT'] ?? '' );
		if ( PHP_SAPI === 'cli' ) {
			$who = 'cli';
		} elseif ( preg_match( '~(Googlebot|bingbot|Applebot|DuckDuckBot|YandexBot|Baiduspider|OAI-SearchBot|ChatGPT-User|PerplexityBot|Claude-\w+|SiteGround[\w ]*|WordPress|facebookexternalhit|[\w-]*(bot|crawl|spider)[\w-]*)~i', $ua, $m ) ) {
			$who = substr( $m[1], 0, 30 );
		} else {
			$who = '' === $ua ? 'tom' : 'menneske';
		}
		$uri  = (string) ( $_SERVER['REQUEST_URI'] ?? '' );
		$path = parse_url( $uri, PHP_URL_PATH ) ?: '/';
		$type = preg_match( '~^/produkt/~', $path ) ? 'produkt' : ( preg_match( '~^/wp-cron~', $path ) ? 'cron' : ( preg_match( '~^/wp-(admin|json|login)~', $path ) ? 'wp' : ( preg_match( '~^/go/~', $path ) ? 'go' : ( '/' === $path ? 'forside' : 'andet' ) ) ) );
		if ( str_contains( $uri, '?' ) ) {
			$type .= '?';
		}
		$dir = WP_CONTENT_DIR . '/uploads/playform/req';
		if ( ! is_dir( $dir ) ) {
			@mkdir( $dir, 0755, true ); // phpcs:ignore
		}
		@file_put_contents( $dir . '/' . gmdate( 'Ymd' ) . '.log', gmdate( 'H' ) . "|$who|$type|" . http_response_code() . "|$ms\n", FILE_APPEND ); // phpcs:ignore
	}
);

if ( playform_heavy_bot() || playform_bot_on_filter_url() ) {
	status_header( 403 );
	// Aldrig cache: SiteGrounds cache skelner ikke mellem robotter og mennesker (en cachet 403 lukkede forsider ude, 20. nov. 2026).
	header( 'Cache-Control: no-store, no-cache, private, max-age=0' );
	header( 'X-Cache-Enabled: False' );
	header( 'X-Robots-Tag: noindex' );
	exit;
}

/**
 * Adresser med parametre (?maerke=, ?pris=, ?side= …) uden menneske-cookie (pf_h, sat af main.js ved første klik,
 * tryk eller scroll) får en lille JavaScript-side, der sætter cookien og genindlæser. Rigtige besøgende mærker det
 * ikke; scrapere, der ikke kører JavaScript, koster næsten ingen CPU. Indført 24. nov. 2026 efter et
 * angreb på Myappeal: 70 kald i sekundet på /produkter?maerke=… fra tusindvis af IP-adresser.
 */
function playform_needs_challenge(): bool {
	if ( empty( $_SERVER['QUERY_STRING'] ) || ! empty( $_COOKIE['pf_h'] ) || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
		return false;
	}
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	foreach ( array_keys( $_COOKIE ) as $c ) {
		if ( 0 === strpos( (string) $c, 'wordpress_logged_in_' ) ) {
			return false;
		}
	}
	$uri = (string) ( $_SERVER['REQUEST_URI'] ?? '' );
	return ! preg_match( '~^/(wp-|go/|xmlrpc|feed|sitemap)|[?&](pf_list|preview|rest_route|wc-ajax|p|page_id)=~', $uri );
}

if ( playform_needs_challenge() ) {
	status_header( 200 );
	header( 'Cache-Control: no-store, no-cache, private, max-age=0' );
	header( 'X-Cache-Enabled: False' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><title>…</title>'
		. '<script>document.cookie="pf_h=1;path=/;max-age=31536000;SameSite=Lax";location.reload();</script>'
		. '<noscript><p style="font:16px system-ui,sans-serif;margin:40px">Slå JavaScript til for at bruge filtrene.</p></noscript>';
	exit;
}

add_filter(
	'robots_txt',
	static function ( $out ) {
		$rules  = "Disallow: /*?\nCrawl-delay: 5\n";
		$out    = (string) $out;
		$out    = preg_replace( '~^(User-agent:\s*\*\s*)$~mi', "$1\n" . rtrim( $rules ), $out, 1, $n );
		if ( ! $n ) {
			$out .= "\nUser-agent: *\n" . $rules;
		}
		foreach ( [ 'AhrefsBot', 'SemrushBot', 'MJ12bot', 'DotBot', 'PetalBot', 'Bytespider', 'GPTBot', 'ClaudeBot', 'CCBot', 'Amazonbot', 'meta-externalagent', 'DataForSeoBot', 'BLEXBot' ] as $b ) {
			$out .= "\nUser-agent: $b\nDisallow: /\n";
		}
		return $out;
	},
	98
);

// Spar CPU (21. nov. 2026): WooCommerce' baggrundsjob til Analytics, Marketing og forslag bruges ikke.
add_filter( 'woocommerce_admin_disabled', '__return_true' );
add_filter( 'woocommerce_allow_marketplace_suggestions', '__return_false' );
add_filter( 'woocommerce_background_image_regeneration', '__return_false' );
add_filter( 'pre_option_woocommerce_analytics_enabled', static fn() => 'no' );
add_filter( 'pre_option_woocommerce_feature_marketplace_enabled', static fn() => 'no' );
add_filter( 'action_scheduler_retention_period', static fn() => DAY_IN_SECONDS );
