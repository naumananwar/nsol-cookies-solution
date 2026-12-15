<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $wpdb;
$categories = $wpdb->get_results( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound,WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	"SELECT * FROM {$wpdb->prefix}nsol_cookie_categories WHERE is_active = 1 ORDER BY priority ASC"
);

$searchable = isset( $atts['searchable'] ) && $atts['searchable'] === 'true'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$compact    = isset( $atts['compact'] ) && $atts['compact'] === 'true'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$settings   = get_option( 'nsol_cookies_settings', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$texts      = isset( $settings['texts'] ) ? $settings['texts'] : array(); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>

<div id="nsol-cookie-declaration" class="nsol-cookie-declaration" role="region" aria-label="<?php esc_attr_e( 'Cookie Declaration', 'nsol-cookies-solution' ); ?>">
	<h3 class="nsol-declaration-title"><?php echo esc_html( isset( $texts['cookie_declaration_title'] ) ? $texts['cookie_declaration_title'] : __( 'Cookie Declaration', 'nsol-cookies-solution' ) ); ?></h3>
	<p class="nsol-declaration-updated">
		<?php echo esc_html( isset( $texts['last_updated_text'] ) ? $texts['last_updated_text'] : __( 'Last Updated', 'nsol-cookies-solution' ) ); ?>:
		<strong><?php echo esc_html( current_time( get_option( 'date_format' ) ) ); ?></strong>
	</p>

	<?php if ( $searchable ) : ?>
	<div class="nsol-declaration-search">
		<input type="text" id="nsol-declaration-search" class="nsol-declaration-search-input" placeholder="<?php esc_attr_e( 'Search cookies...', 'nsol-cookies-solution' ); ?>">
	</div>
	<?php endif; ?>

	<?php foreach ( $categories as $cat ) :
		$cookies = $wpdb->get_results( // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound,WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->prefix}nsol_cookies WHERE category_id = %d ORDER BY name ASC",
				$cat->id
			)
		);
		if ( empty( $cookies ) && $compact ) {
			continue;
		}
	?>
	<div class="nsol-declaration-category" data-category="<?php echo esc_attr( $cat->slug ); ?>">
		<button class="nsol-declaration-category-header" aria-expanded="<?php echo $compact ? 'false' : 'true'; ?>">
			<h4><?php echo esc_html( nsol_cookie_translate( $cat->name, 'category_' . $cat->id . '_name' ) ); ?></h4>
			<span class="nsol-declaration-cookie-count"><?php echo esc_html( count( $cookies ) . ' ' . _n( 'cookie', 'cookies', count( $cookies ), 'nsol-cookies-solution' ) ); ?></span>
			<svg class="nsol-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
		</button>
		<div class="nsol-declaration-category-body" style="<?php echo $compact ? 'display:none;' : ''; ?>">
			<?php if ( $cat->description ) : ?>
			<p class="nsol-declaration-category-desc"><?php echo esc_html( nsol_cookie_translate( $cat->description, 'category_' . $cat->id . '_description' ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $cookies ) ) : ?>
			<table class="nsol-declaration-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Name', 'nsol-cookies-solution' ); ?></th>
						<th><?php esc_html_e( 'Provider', 'nsol-cookies-solution' ); ?></th>
						<th><?php esc_html_e( 'Purpose', 'nsol-cookies-solution' ); ?></th>
						<th><?php esc_html_e( 'Duration', 'nsol-cookies-solution' ); ?></th>
						<th><?php esc_html_e( 'Type', 'nsol-cookies-solution' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $cookies as $cookie ) : // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound ?>
					<tr class="nsol-declaration-cookie-row" data-cookie="<?php echo esc_attr( $cookie->name ); ?>">
						<td><strong><?php echo esc_html( $cookie->name ); ?></strong></td>
						<td><?php echo esc_html( $cookie->provider ?: $cookie->domain ?: '-' ); ?></td>
						<td><?php echo esc_html( $cookie->description ?: '-' ); ?></td>
						<td><?php echo esc_html( $cookie->duration ?: '-' ); ?></td>
						<td><?php echo esc_html( $cookie->type ); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<?php else : ?>
			<p class="nsol-empty-state"><?php esc_html_e( 'No cookies in this category.', 'nsol-cookies-solution' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php endforeach; ?>
</div>
