/**
 * Classes per layout of the parent wpg/prices — mirror of render.php.
 * One markup for every layout (icon, text, duration, price — name read before price):
 * - cards / list: icon + price pill on the first row, text and duration below
 *   (desktop list: price at the end of the row);
 * - rows (Tarifs page): no icon, text | duration | price on one desktop row,
 *   text then duration + price on mobile.
 */
const BASE = {
	item: 'grid grid-cols-[3.5rem_minmax(0,1fr)] items-center gap-x-3 gap-y-3.5 rounded-card bg-cream p-5.5',
	icon: 'icon-dot col-start-1 row-start-1 size-14 bg-bordeaux text-cream',
	text: 'col-span-2 row-start-2 flex flex-col gap-2',
	duration: 'col-span-2 row-start-3 flex items-center gap-2 text-sm font-semibold text-ink-soft',
	price: 'col-start-2 row-start-1 justify-self-end rounded-full bg-bordeaux px-4 py-2 text-sm leading-[1.7] font-extrabold text-cream',
	prefix: 'font-semibold',
};

export const CLASSES = {
	cards: {
		item: `${BASE.item} content-start lg:gap-y-5 lg:p-7`,
		icon: BASE.icon,
		text: `${BASE.text} lg:gap-2.5`,
		name: 'card-title',
		description: 'text-md leading-normal',
		duration: BASE.duration,
		price: BASE.price,
		prefix: BASE.prefix,
	},
	list: {
		item: `${BASE.item} lg:grid-cols-[3.5rem_minmax(0,1fr)_auto] lg:gap-x-5 lg:px-7 lg:py-6.5`,
		icon: BASE.icon,
		text: `${BASE.text} lg:col-span-1 lg:col-start-2 lg:row-start-1 lg:gap-0`,
		name: 'card-title lg:text-[1.25rem]',
		description: 'text-md leading-normal lg:text-note',
		duration: `${BASE.duration} lg:col-span-1 lg:col-start-2 lg:row-start-2`,
		price: `${BASE.price} lg:col-start-3`,
		prefix: BASE.prefix,
	},
	rows: {
		item: 'grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-3 rounded-card bg-cream px-5.5 py-4.5 lg:grid-cols-[minmax(0,1fr)_13rem_9.5rem] lg:gap-x-6 lg:px-7 lg:py-5',
		icon: null,
		text: 'col-span-2 flex flex-col gap-1 lg:col-span-1',
		name: 'card-title',
		description: 'text-md leading-normal',
		duration: 'flex items-center gap-2 text-note font-semibold text-ink-soft lg:self-stretch lg:border-l lg:border-field/40 lg:pl-6',
		price: 'col-start-2 justify-self-end text-right text-3xl leading-none font-extrabold tracking-[-0.02em] text-bordeaux lg:col-start-3',
		prefix: 'mb-1 block text-xs font-semibold tracking-normal text-ink-soft',
	},
};
