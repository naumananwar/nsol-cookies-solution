<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div class="wrap nsol-cookies-admin">
	<h1><?php esc_html_e( 'Cookie Categories', 'nsol-cookies-solution' ); ?></h1>

	<div class="nsol-notice-area"></div>

	<div class="nsol-card">
		<div class="nsol-card-header">
			<h2><?php esc_html_e( 'Add / Edit Category', 'nsol-cookies-solution' ); ?></h2>
		</div>
		<form id="nsol-category-form" class="nsol-form">
			<input type="hidden" name="id" id="category-id" value="">
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-6">
					<label for="category-name"><?php esc_html_e( 'Name *', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="category-name" name="name" class="nsol-input" required>
				</div>
				<div class="nsol-form-group nsol-col-6">
					<label for="category-slug"><?php esc_html_e( 'Slug *', 'nsol-cookies-solution' ); ?></label>
					<input type="text" id="category-slug" name="slug" class="nsol-input" required>
				</div>
			</div>
			<div class="nsol-form-group">
				<label for="category-description"><?php esc_html_e( 'Description', 'nsol-cookies-solution' ); ?></label>
				<textarea id="category-description" name="description" class="nsol-textarea" rows="3"></textarea>
			</div>
			<div class="nsol-form-row">
				<div class="nsol-form-group nsol-col-4">
					<label for="category-priority"><?php esc_html_e( 'Priority', 'nsol-cookies-solution' ); ?></label>
					<input type="number" id="category-priority" name="priority" class="nsol-input" value="10" min="0">
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label">
						<input type="checkbox" name="is_required" id="category-required" value="1">
						<?php esc_html_e( 'Required (cannot be disabled)', 'nsol-cookies-solution' ); ?>
					</label>
				</div>
				<div class="nsol-form-group nsol-col-4">
					<label class="nsol-checkbox-label">
						<input type="checkbox" name="is_active" id="category-active" value="1" checked>
						<?php esc_html_e( 'Active', 'nsol-cookies-solution' ); ?>
					</label>
				</div>
			</div>
			<div class="nsol-form-group">
				<label for="category-scripts"><?php esc_html_e( 'Scripts to block (JSON)', 'nsol-cookies-solution' ); ?></label>
				<textarea id="category-scripts" name="scripts" class="nsol-textarea nsol-code-textarea" rows="4" placeholder='["google-analytics.com/analytics.js","facebook.net/fbevents.js"]'></textarea>
				<p class="nsol-help"><?php esc_html_e( 'Enter script URLs or patterns to block until consent is given for this category.', 'nsol-cookies-solution' ); ?></p>
			</div>
			<div class="nsol-form-actions">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Save Category', 'nsol-cookies-solution' ); ?></button>
				<button type="button" id="nsol-cancel-category" class="button" style="display:none"><?php esc_html_e( 'Cancel', 'nsol-cookies-solution' ); ?></button>
			</div>
		</form>
	</div>

	<div class="nsol-card">
		<h2><?php esc_html_e( 'Categories', 'nsol-cookies-solution' ); ?></h2>
		<?php if ( ! empty( $categories ) ) : ?>
		<table class="wp-list-table widefat fixed striped nsol-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Name', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Slug', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Required', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Active', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Priority', 'nsol-cookies-solution' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'nsol-cookies-solution' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $categories as $cat ) : ?>
				<tr data-id="<?php echo esc_attr( $cat->id ); ?>">
					<td><?php echo esc_html( $cat->name ); ?></td>
					<td><?php echo esc_html( $cat->slug ); ?></td>
					<td><?php echo $cat->is_required ? '<span class="dashicons dashicons-yes nsol-yes"></span>' : '<span class="dashicons dashicons-no nsol-no"></span>'; ?></td>
					<td><?php echo $cat->is_active ? '<span class="dashicons dashicons-yes nsol-yes"></span>' : '<span class="dashicons dashicons-no nsol-no"></span>'; ?></td>
					<td><?php echo esc_html( $cat->priority ); ?></td>
					<td class="nsol-actions">
						<button class="button nsol-edit-category" data-id="<?php echo esc_attr( $cat->id ); ?>" data-name="<?php echo esc_attr( $cat->name ); ?>" data-slug="<?php echo esc_attr( $cat->slug ); ?>" data-description="<?php echo esc_attr( $cat->description ); ?>" data-priority="<?php echo esc_attr( $cat->priority ); ?>" data-required="<?php echo esc_attr( $cat->is_required ); ?>" data-active="<?php echo esc_attr( $cat->is_active ); ?>" data-scripts="<?php echo esc_attr( $cat->scripts ); ?>"><?php esc_html_e( 'Edit', 'nsol-cookies-solution' ); ?></button>
						<button class="button nsol-delete-category" data-id="<?php echo esc_attr( $cat->id ); ?>"><?php esc_html_e( 'Delete', 'nsol-cookies-solution' ); ?></button>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php else : ?>
		<p class="nsol-empty-state"><?php esc_html_e( 'No categories defined. Add your first category above.', 'nsol-cookies-solution' ); ?></p>
		<?php endif; ?>
	</div>
</div>
