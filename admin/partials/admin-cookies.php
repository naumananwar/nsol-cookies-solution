<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template variables passed via include scope
?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Manage Cookies', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<div class="nsol-card">
		<div class="nsol-card-header">
			<h2><?php esc_html_e( 'Add / Edit Cookie', 'nsol-cookies-solution' ); ?></h2>
		</div>
		<form id="nsol-cookie-form" class="nsol-form">
			<input type="hidden" name="id" id="cookie-id" value="">
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label for="cookie-name"><?php esc_html_e( 'Cookie Name *', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="cookie-name" name="name" class="nsol-input" required>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="cookie-category"><?php esc_html_e( 'Category *', 'nsol-cookies-solution' ); ?></label>
					<select id="cookie-category" name="category_id" class="nsol-select" required>
						<option value=""><?php esc_html_e( 'Select Category', 'nsol-cookies-solution' ); ?></option>
						<?php foreach ( $categories as $cat ) : ?>
						<option value="<?php echo esc_attr( $cat->id ); ?>"><?php echo esc_html( $cat->name ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label for="cookie-type"><?php esc_html_e( 'Type', 'nsol-cookies-solution' ); ?></label>
					<select id="cookie-type" name="type" class="nsol-select">
						<option value="http">HTTP</option>
						<option value="local_storage">Local Storage</option>
						<option value="session_storage">Session Storage</option>
						<option value="pixel">Pixel/Tracker</option>
						<option value="beacon">Beacon</option>
					</select>
				</div>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-6">
					<label for="cookie-provider"><?php esc_html_e( 'Provider', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="cookie-provider" name="provider" class="nsol-input" placeholder="e.g. Google Analytics">
				</div>
				<div class="nsol-form-group nsol-col-6">
					<label for="cookie-domain"><?php esc_html_e( 'Domain', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="cookie-domain" name="domain" class="nsol-input" placeholder="e.g. .example.com">
				</div>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-6">
					<label for="cookie-duration"><?php esc_html_e( 'Duration', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="cookie-duration" name="duration" class="nsol-input" placeholder="e.g. 2 years, Session">
				</div>
				<div class="nsol-form-group nsol-col-6">
					<div class="nsol-checkbox-group">
						<label class="nsol-checkbox-label">
							<input type="checkbox" name="is_third_party" id="cookie-third-party" value="1">
							<?php esc_html_e( 'Third Party', 'nsol-cookies-solution' ); ?>
						</label>
						<label class="nsol-checkbox-label">
							<input type="checkbox" name="is_session" id="cookie-session" value="1">
							<?php esc_html_e( 'Session Cookie', 'nsol-cookies-solution' ); ?>
						</label>
						<label class="nsol-checkbox-label">
							<input type="checkbox" name="sensitive" id="cookie-sensitive" value="1">
							<?php esc_html_e( 'Sensitive', 'nsol-cookies-solution' ); ?>
						</label>
					</div>
				</div>
			</div>
			<div class="nsol-form-group">
				<label for="cookie-description"><?php esc_html_e( 'Description / Purpose', 'nsol-cookies-solution' ); ?></label>
				<textarea id="cookie-description" name="description" class="nsol-textarea" rows="3" placeholder="<?php esc_attr_e( 'Describe the purpose of this cookie...', 'nsol-cookies-solution' ); ?>"></textarea>
			</div>
			<div class="nsol-form-actions">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Cookie', 'nsol-cookies-solution' ); ?></button>
				<button type="button" id="nsol-cancel-cookie" class="button" style="display:none"><?php esc_html_e( 'Cancel', 'nsol-cookies-solution' ); ?></button>
			</div>
		</form>
	</div>

	<div class="nsol-card">
		<h2><?php esc_html_e( 'All Cookies', 'nsol-cookies-solution' ); ?></h2>
		<?php if ( ! empty( $cookies ) ) : ?>
		<table class="wp-list-table widefat fixed striped nsol-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Category', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Provider', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Domain', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Duration', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Type', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( '3rd Party', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'nsol-cookies-solution' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $cookies as $cookie ) : ?>
				<tr data-id="<?php echo esc_attr( $cookie->id ); ?>">
					<td><strong><?php echo esc_html( $cookie->name ); ?></strong></td>
					<td><?php echo esc_html( $cookie->category_name ); ?></td>
					<td><?php echo esc_html( $cookie->provider ); ?></td>
					<td><?php echo esc_html( $cookie->domain ); ?></td>
					<td><?php echo esc_html( $cookie->duration ); ?></td>
					<td><?php echo esc_html( $cookie->type ); ?></td>
					<td><?php echo $cookie->is_third_party ? '<span class="dashicons dashicons-yes nsol-yes"></span>' : '<span class="dashicons dashicons-no nsol-no"></span>'; ?></td>
					<td class="nsol-actions">
						<button class="button nsol-edit-cookie" data-id="<?php echo esc_attr( $cookie->id ); ?>" data-category-id="<?php echo esc_attr( $cookie->category_id ); ?>" data-name="<?php echo esc_attr( $cookie->name ); ?>" data-provider="<?php echo esc_attr( $cookie->provider ); ?>" data-domain="<?php echo esc_attr( $cookie->domain ); ?>" data-description="<?php echo esc_attr( $cookie->description ); ?>" data-duration="<?php echo esc_attr( $cookie->duration ); ?>" data-type="<?php echo esc_attr( $cookie->type ); ?>" data-third-party="<?php echo esc_attr( $cookie->is_third_party ); ?>" data-session="<?php echo esc_attr( $cookie->is_session ); ?>" data-sensitive="<?php echo esc_attr( $cookie->is_sensitive ); ?>"><?php esc_html_e( 'Edit', 'nsol-cookies-solution' ); ?></button>
						<button class="button nsol-delete-cookie" data-id="<?php echo esc_attr( $cookie->id ); ?>"><?php esc_html_e( 'Delete', 'nsol-cookies-solution' ); ?></button>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else : ?>
		<p class="nsol-empty-state"><?php esc_html_e( 'No cookies defined. Use the form above to add cookies or run the cookie scanner to auto-detect them.', 'nsol-cookies-solution' ); ?></p>
		<?php endif; ?>
	</div>
</div>
