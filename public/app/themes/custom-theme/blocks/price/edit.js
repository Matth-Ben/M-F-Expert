/**
 * Tarif — editor view. Same markup & classes as render.php.
 */
import { __ } from '@wordpress/i18n';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import Icon from '../_shared/icon';
import { IconControl } from '../_shared/controls';
import { CLASSES } from './classes';
import metadata from './block.json';

export default function Edit({ attributes, setAttributes, context, isSelected }) {
	const { icon, price, pricePrefix, name, description, duration, showClock } = attributes;
	const classes = CLASSES[context['wpg/pricesLayout']] ?? CLASSES.cards;
	const Heading = context['wpg/pricesHeader'] === false ? 'h2' : 'h3';
	const blockProps = useBlockProps({ className: classes.item });

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Price', 'wp-gutenberg')}>
					{classes.icon && (
						<IconControl
							value={icon}
							icons={metadata.attributes.icon.enum}
							onChange={(value) => setAttributes({ icon: value })}
						/>
					)}
					<ToggleControl
						__nextHasNoMarginBottom
						label={__('Show a clock before the duration', 'wp-gutenberg')}
						help={__(
							'For a time (« ~ 20 min »), not for « Sur mesure » or « Par jour ».',
							'wp-gutenberg',
						)}
						checked={showClock}
						onChange={(value) => setAttributes({ showClock: value })}
					/>
				</PanelBody>
			</InspectorControls>

			<li {...blockProps}>
				{classes.icon && (
					<span className={classes.icon}>
						<Icon name={icon} className='size-6.5' />
					</span>
				)}
				<div className={classes.text}>
					<RichText
						tagName={Heading}
						className={classes.name}
						value={name}
						onChange={(value) => setAttributes({ name: value })}
						placeholder={__('Service name…', 'wp-gutenberg')}
						allowedFormats={[]}
					/>
					<RichText
						tagName='p'
						className={classes.description}
						value={description}
						onChange={(value) => setAttributes({ description: value })}
						placeholder={__('Short description…', 'wp-gutenberg')}
						allowedFormats={['core/bold', 'core/italic']}
					/>
				</div>
				{/* Optional fields: shown when filled, or while the row is selected to fill them. */}
				{(duration || isSelected) && (
					<p className={classes.duration}>
						{showClock && <Icon name='clock' className='size-4.5 flex-none' />}
						<RichText
							tagName='span'
							value={duration}
							onChange={(value) => setAttributes({ duration: value })}
							placeholder={__('Duration (optional)…', 'wp-gutenberg')}
							allowedFormats={[]}
						/>
					</p>
				)}
				<p className={classes.price}>
					{(pricePrefix || isSelected) && (
						<RichText
							tagName='span'
							className={classes.prefix}
							value={pricePrefix}
							onChange={(value) => setAttributes({ pricePrefix: value })}
							placeholder={__('From (optional)', 'wp-gutenberg')}
							allowedFormats={[]}
						/>
					)}{' '}
					<RichText
						tagName='span'
						value={price}
						onChange={(value) => setAttributes({ price: value })}
						placeholder={__('Price…', 'wp-gutenberg')}
						allowedFormats={[]}
					/>
				</p>
			</li>
		</>
	);
}
