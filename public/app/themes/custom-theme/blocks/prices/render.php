<?php
/**
 * Tarifs — front-end markup (mirror of edit.js, classes in classes.js).
 * The button links to the phone number (Réglages > Coordonnées) unless a token (#chat, #email) or a URL is set.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Inner blocks HTML (wpg/price).
 *
 * @package WPGutenberg
 */

$layout      = $attributes['layout'] ?? 'cards';
$is_rows     = 'rows' === $layout;
$show_header = ! empty( $attributes['showHeader'] );
$title       = $attributes['title'] ?? '';
$intro       = $attributes['intro'] ?? '';
$note        = $attributes['note'] ?? '';
$button_text = $attributes['buttonText'] ?? '';
$button_link = $attributes['buttonUrl'] ?? '';
$button_url  = wpg_link_url( $button_link ?: '#appeler' ); // Tokens #appeler / #chat / #email (Coordonnées) or a URL.
$button_icon = \WPGutenberg\Core\ContactLinks::TOKENS[ $button_link ?: '#appeler' ] ?? ''; // Icon of the token, none for a URL.

$classes = match ( $layout ) {
	'list' => array(
		'section' => 'wpg-prices pb-section-lg',
		'stack'   => 'container flex flex-col gap-5.5 lg:gap-8',
		'list'    => 'm-0 grid list-none gap-3.5 p-0 lg:grid-cols-2 lg:gap-4.5',
	),
	// One category of the Tarifs page: several blocks follow each other, hence the shorter bottom padding.
	'rows' => array(
		'section' => 'wpg-prices pb-10 lg:pb-14',
		'stack'   => 'container flex flex-col gap-4 lg:gap-5',
		'list'    => 'm-0 grid list-none gap-2.5 p-0 lg:gap-3',
	),
	default => array(
		'section' => 'wpg-prices pb-section-lg',
		'stack'   => 'container flex flex-col gap-6 lg:gap-9',
		'list'    => 'm-0 grid list-none gap-3.5 p-0 sm:grid-cols-2 lg:grid-cols-4 lg:gap-4.5',
	),
};
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $classes['section'] ) ); // phpcs:ignore ?>>
	<div class="<?php echo esc_attr( $classes['stack'] ); ?>">
		<?php if ( $is_rows && $show_header && ( $title || $intro ) ) : ?>
			<div class="flex flex-col gap-1 border-b-2 border-bordeaux pb-3">
				<?php if ( $title ) : ?>
					<h2 class="flex items-center gap-2.5 text-lg leading-tight font-extrabold tracking-[-0.01em] text-bordeaux lg:text-xl">
						<?php echo wpg_icon( 'star', 'size-5 flex-none text-gold-dark' ); // phpcs:ignore -- escaped by the helper. ?>
						<span><?php echo wp_kses_post( $title ); ?></span>
					</h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="text-md text-ink-soft"><?php echo wp_kses_post( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php elseif ( $show_header && ( $title || $intro ) ) : ?>
			<div class="grid gap-2.5 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:items-end lg:gap-10">
				<?php if ( $title ) : ?>
					<h2 class="script text-[3.25rem] text-bordeaux lg:text-[4.25rem]"><?php echo wp_kses_post( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<p class="max-w-[35rem] lg:justify-self-end"><?php echo wp_kses_post( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<ul class="<?php echo esc_attr( $classes['list'] ); ?>" role="list">
			<?php echo $content; // phpcs:ignore -- inner blocks. ?>
		</ul>

		<?php if ( $note || $button_text ) : ?>
			<div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
				<?php if ( $note ) : ?>
					<p class="text-sm font-semibold text-gold-dark"><?php echo wp_kses_post( $note ); ?></p>
				<?php endif; ?>
				<?php if ( $button_text ) : ?>
					<a class="btn btn--primary btn--block-mobile text-cream max-lg:px-2.5 max-lg:text-md lg:ml-auto" href="<?php echo esc_url( $button_url ); ?>">
						<?php echo $button_icon ? wpg_icon( $button_icon ) : ''; // phpcs:ignore -- escaped by the helper. ?>
						<span><?php echo wp_kses_post( $button_text ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
