<?php
global $wpdb;

$count       = isset( $attributes['count'] ) ? max( 1, (int) $attributes['count'] ) : 5;
$show_status = ! empty( $attributes['showStatus'] );

$repository = new \Leads\Repository\WpdbLeadRepository( $wpdb, 'leads' );
$leads      = $repository->latest( $count );

if ( ! $leads ) {
	return;
}
?>
<ul <?php echo get_block_wrapper_attributes(); ?>>
	<?php foreach ( $leads as $lead ) : ?>
		<li>
			<?php echo esc_html( $lead->name ); ?>
			<?php if ( $show_status ) : ?>
				<span class="leads-list__status"><?php echo esc_html( $lead->status_label() ); ?></span>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
