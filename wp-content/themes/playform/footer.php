<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap">
		<div class="foot">
			<div class="foot__about">
				<img src="<?php echo esc_url( playform_asset( 'logo-white.svg' ) ); ?>" alt="<?php echo esc_attr( playform_site( 'name' ) ); ?>" width="146" height="46">
				<p>Vi har samlet <?php echo esc_html( playform_site( 'niche' ) ); ?> fra de butikker, vi samarbejder med på ét sted, så du får overblikket, inden du handler.</p>
				<span><?php echo esc_html( playform_site( 'email' ) ); ?></span>
			</div>
			<div class="foot__col">
				<span class="foot__title">Kategorier</span>
				<?php foreach ( playform_menu_spec() as [ $slug ] ) : ?>
					<?php $t = get_term_by( 'slug', $slug, 'product_cat' ); ?>
					<?php if ( $t instanceof WP_Term ) : ?><a href="<?php echo esc_url( playform_category_url( $slug ) ); ?>"><?php echo esc_html( playform_cat_label( $t ) ); ?></a><?php endif; ?>
				<?php endforeach; ?>
			</div>
			<div class="foot__col">
				<span class="foot__title">Populære</span>
				<?php foreach ( playform_footer_popular() as [ $label, $slug ] ) : ?>
					<a href="<?php echo esc_url( playform_category_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</div>
			<div class="foot__col">
				<span class="foot__title">Viden</span>
				<a href="<?php echo esc_url( playform_guide_url() ); ?>">Købsguides</a>
				<a href="<?php echo esc_url( playform_campaign_url( 'black-friday' ) ); ?>">Black Friday</a>
				<?php if ( function_exists( 'playform_gift_hub' ) && ( $pf_gh = playform_gift_hub( 'jul' ) ) ) : ?><a href="<?php echo esc_url( playform_gift_url( $pf_gh ) ); ?>"><?php echo esc_html( playform_gift_occasions()['jul']['eyebrow'] ); ?></a><?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/viden/' ) ); ?>">Nyheder</a>
			</div>
			<div class="foot__col">
				<span class="foot__title">Om <?php echo esc_html( playform_site( 'name' ) ); ?></span>
				<a href="<?php echo esc_url( playform_about_url() ); ?>"><?php echo esc_html( playform_about_title() ); ?></a>
				<a href="<?php echo esc_url( playform_how_url() ); ?>"><?php echo esc_html( playform_how_title() ); ?></a>
				<a href="<?php echo esc_url( playform_method_url() ); ?>">Sådan vælger vi produkter</a>
				<a href="<?php echo esc_url( home_url( '/vores-butikker/' ) ); ?>">Vores butikker</a>
				<a href="<?php echo esc_url( home_url( '/saadan-tjener-vi-penge/' ) ); ?>">Sådan tjener vi penge</a>
				<a href="<?php echo esc_url( home_url( '/privatlivspolitik/' ) ); ?>">Privatlivspolitik</a>
				<a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>">Cookies</a>
			</div>
		</div>
		<div class="foot__bottom">
			<span>Der er annoncer på <?php echo esc_html( playform_site( 'domain' ) ); ?>. Vi kan modtage provision, når du klikker videre og handler hos en af vores partnere – prisen er den samme for dig. Pris og lager kan være ændret siden seneste opdatering.</span>
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( playform_site( 'domain' ) . ' · ' . playform_site( 'company' ) . ' · CVR ' . playform_site( 'cvr' ) ); ?> · <button type="button" class="foot__link" data-cc-open>Cookie-indstillinger</button></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
