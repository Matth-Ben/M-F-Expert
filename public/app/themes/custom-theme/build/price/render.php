<?php
/**
 * Tarif — front-end markup (mirror of edit.js, classes in classes.js).
 * Name level: h3 under the section header, h2 when the section has no header.
 * Layout `rows` (Tarifs page): no icon, duration and price in their own columns.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var WP_Block             $block      Block instance.
 *
 * @package WPGutenberg
 */

$layout  = $block->context['wpg/pricesLayout'] ?? 'cards';
$heading = ( $block->context['wpg/pricesHeader'] ?? true ) ? 'h3' : 'h2';

$base = array(
	'item'     => 'grid grid-cols-[3.5rem_minmax(0,1fr)] items-center gap-x-3 gap-y-3.5 rounded-card bg-cream p-5.5',
	'icon'     => 'icon-dot col-start-1 row-start-1 size-14 bg-bordeaux text-cream',
	'text'     => 'col-span-2 row-start-2 flex flex-col gap-2',
	'duration' => 'col-span-2 row-start-3 flex items-center gap-2 text-sm font-semibold text-ink-soft',
	'price'    => 'col-start-2 row-start-1 justify-self-end rounded-full bg-bordeaux px-4 py-2 text-sm leading-[1.7] font-extrabold text-cream',
	'prefix'   => 'font-semibold',
);

$classes = match ( $layout ) {
	'list' => array(
		'item'        => $base['item'] . ' lg:grid-cols-[3.5rem_minmax(0,1fr)_auto] lg:gap-x-5 lg:px-7 lg:py-6.5',
		'icon'        => $base['icon'],
		'text'        => $base['text'] . ' lg:col-span-1 lg:col-start-2 lg:row-start-1 lg:gap-0',
		'name'        => 'card-title lg:text-[1.25rem]',
		'description' => 'text-md leading-normal lg:text-note',
		'duration'    => $base['duration'] . ' lg:col-span-1 lg:col-start-2 lg:row-start-2',
		'price'       => $base['price'] . ' lg:col-start-3',
		'prefix'      => $base['prefix'],
	),
	'rows' => array(
		'item'        => 'grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-3 rounded-card bg-cream px-5.5 py-4.5 lg:grid-cols-[minmax(0,1fr)_13rem_9.5rem] lg:gap-x-6 lg:px-7 lg:py-5',
		'icon'        => null,
		'text'        => 'col-span-2 flex flex-col gap-1 lg:col-span-1',
		'name'        => 'card-title',
		'description' => 'text-md leading-normal',
		'duration'    => 'flex items-center gap-2 text-note font-semibold text-ink-soft lg:self-stretch lg:border-l lg:border-field/40 lg:pl-6',
		'price'       => 'col-start-2 justify-self-end text-right text-3xl leading-none font-extrabold tracking-[-0.02em] text-bordeaux lg:col-start-3',
		'prefix'      => 'mb-1 block text-xs font-semibold tracking-normal text-ink-soft',
	),
	default => array(
		'item'        => $base['item'] . ' content-start lg:gap-y-5 lg:p-7',
		'icon'        => $base['icon'],
		'text'        => $base['text'] . ' lg:gap-2.5',
		'name'        => 'card-title',
		'description' => 'text-md leading-normal',
		'duration'    => $base['duration'],
		'price'       => $base['price'],
		'prefix'      => $base['prefix'],
	),
};

$duration = $attributes['duration'] ?? '';
$prefix   = $attributes['pricePrefix'] ?? '';
?>
<li <?php echo get_block_wrapper_attributes( array( 'class' => $classes['item'] ) ); // phpcs:ignore ?>>
	<?php if ( $classes['icon'] ) : ?>
		<span class="<?php echo esc_attr( $classes['icon'] ); ?>">
			<?php echo wpg_icon( $attributes['icon'] ?? 'check', 'size-6.5' ); // phpcs:ignore -- escaped by the helper. ?>
		</span>
	<?php endif; ?>
	<div class="<?php echo esc_attr( $classes['text'] ); ?>">
		<?php if ( ! empty( $attributes['name'] ) ) : ?>
			<<?php echo $heading; // phpcs:ignore -- fixed value. ?> class="<?php echo esc_attr( $classes['name'] ); ?>"><?php echo wp_kses_post( $attributes['name'] ); ?></<?php echo $heading; // phpcs:ignore ?>>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['description'] ) ) : ?>
			<p class="<?php echo esc_attr( $classes['description'] ); ?>"><?php echo wp_kses_post( $attributes['description'] ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $duration ) : ?>
		<p class="<?php echo esc_attr( $classes['duration'] ); ?>">
			<?php echo ! empty( $attributes['showClock'] ) ? wpg_icon( 'clock', 'size-4.5 flex-none' ) : ''; // phpcs:ignore -- escaped by the helper. ?>
			<span><span class="sr-only"><?php esc_html_e( 'Duration:', 'wp-gutenberg' ); ?> </span><?php echo wp_kses_post( $duration ); ?></span>
		</p>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['price'] ) ) : ?>
		<p class="<?php echo esc_attr( $classes['price'] ); ?>">
			<?php if ( $prefix ) : ?>
				<span class="<?php echo esc_attr( $classes['prefix'] ); ?>"><?php echo wp_kses_post( $prefix ); ?></span>
			<?php endif; ?>
			<?php echo wp_kses_post( $attributes['price'] ); ?>
		</p>
	<?php endif; ?>
</li>
