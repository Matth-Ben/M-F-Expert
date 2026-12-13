/**
 * Classes per layout — mirror of render.php.
 */
export const CLASSES = {
	cards: {
		section: 'wpg-prices pb-section-lg',
		stack: 'container flex flex-col gap-6 lg:gap-9',
		list: 'm-0 grid list-none gap-3.5 p-0 sm:grid-cols-2 lg:grid-cols-4 lg:gap-4.5',
	},
	list: {
		section: 'wpg-prices pb-section-lg',
		stack: 'container flex flex-col gap-5.5 lg:gap-8',
		list: 'm-0 grid list-none gap-3.5 p-0 lg:grid-cols-2 lg:gap-4.5',
	},
	// One category of the Tarifs page: several blocks follow each other, hence the shorter bottom padding.
	rows: {
		section: 'wpg-prices pb-10 lg:pb-14',
		stack: 'container flex flex-col gap-4 lg:gap-5',
		list: 'm-0 grid list-none gap-2.5 p-0 lg:gap-3',
	},
};

/** Category header of the `rows` layout (title with a star, rule below). */
export const ROWS_HEADER = {
	wrap: 'flex flex-col gap-1 border-b-2 border-bordeaux pb-3',
	title: 'flex items-center gap-2.5 text-lg leading-tight font-extrabold tracking-[-0.01em] text-bordeaux lg:text-xl',
	icon: 'size-5 flex-none text-gold-dark',
	intro: 'text-md text-ink-soft',
};
