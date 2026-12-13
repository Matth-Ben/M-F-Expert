<?php
// This file is generated. Do not modify it manually.
return array(
	'articles' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/articles',
		'version' => '1.0.0',
		'title' => 'Articles de conseils',
		'category' => 'wpg',
		'icon' => 'excerpt-view',
		'description' => 'Grille des derniers articles (conseils) : vignette, catégorie, titre, extrait et lien. Masqué tant qu’aucun article n’est publié.',
		'keywords' => array(
			'articles',
			'conseils',
			'blog',
			'actualités'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => ''
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Nos conseils'
			),
			'count' => array(
				'type' => 'number',
				'default' => 3
			),
			'categoryId' => array(
				'type' => 'number',
				'default' => 0
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'contact' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/contact',
		'version' => '1.0.0',
		'title' => 'Contact complet',
		'category' => 'wpg',
		'icon' => 'email-alt',
		'description' => 'Formulaire de contact, coordonnées du salon (Réglages > Coordonnées), accès au chat et carte d’accès.',
		'keywords' => array(
			'contact',
			'formulaire',
			'coordonnées',
			'carte',
			'adresse'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'formTitle' => array(
				'type' => 'string',
				'default' => 'Écrivez-nous'
			),
			'consent' => array(
				'type' => 'string',
				'default' => '[Mention RGPD à compléter : les informations saisies servent uniquement à répondre à votre demande.]'
			),
			'detailsTitle' => array(
				'type' => 'string',
				'default' => 'Nos coordonnées'
			),
			'chatTitle' => array(
				'type' => 'string',
				'default' => 'Une question rapide&nbsp;?'
			),
			'chatText' => array(
				'type' => 'string',
				'default' => 'Notre assistant répond à vos questions sur les prestations et les tarifs.'
			),
			'chatLabel' => array(
				'type' => 'string',
				'default' => 'Poser ma question'
			),
			'mapUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true,
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'cta' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/cta',
		'version' => '1.0.0',
		'title' => 'Appel à l\'action',
		'category' => 'wpg',
		'icon' => 'megaphone',
		'description' => 'Panneau crème d\'invitation : titre manuscrit, phrase d\'accroche et boutons (appeler, poser une question).',
		'keywords' => array(
			'contact',
			'appel',
			'boutons',
			'rencontrer'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Venez nous rencontrer&nbsp;!'
			),
			'text' => array(
				'type' => 'string',
				'default' => 'Les poux vous prennent la tête, pas de produits à acheter ni de longues heures à leur consacrer&nbsp;!'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'difference' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/difference',
		'version' => '1.0.0',
		'title' => 'Notre différence',
		'category' => 'wpg',
		'icon' => 'awards',
		'description' => 'Bandeau bordeaux : titre, encart encadré avec mot clé doré, bouton facultatif et quatre arguments en cartes.',
		'keywords' => array(
			'différence',
			'arguments',
			'protocole',
			'bandeau'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Notre différence'
			),
			'text' => array(
				'type' => 'string',
				'default' => '<strong>Le protocole :</strong> chaque famille reçoit des explications détaillées et un protocole à suivre à la maison après le traitement.'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'family' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/family',
		'version' => '1.0.0',
		'title' => 'Toute la famille',
		'category' => 'wpg',
		'icon' => 'groups',
		'description' => 'Bandeau crème : photo encadrée avec badge « NOUVEAU sur VIRIAT », surtitre, titre manuscrit, texte et liste à coches.',
		'keywords' => array(
			'famille',
			'photo',
			'badge',
			'coches'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'mediaId' => array(
				'type' => 'number'
			),
			'showBadge' => array(
				'type' => 'boolean',
				'default' => true
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Enfants et parents'
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Toute la famille'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'faq' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/faq',
		'version' => '1.0.0',
		'title' => 'Questions fréquentes',
		'category' => 'wpg',
		'icon' => 'editor-help',
		'description' => 'Deux colonnes : titre, texte et accès au chat, puis l’accordéon des questions (blocs Détails).',
		'keywords' => array(
			'faq',
			'questions',
			'accordéon',
			'conseils'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Conseils'
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Conseils &amp; FAQ'
			),
			'text' => array(
				'type' => 'string',
				'default' => 'Les réponses aux questions que vous vous posez.'
			),
			'chatLabel' => array(
				'type' => 'string',
				'default' => 'Une autre question ? Demandez au chat'
			),
			'chatLabelMobile' => array(
				'type' => 'string',
				'default' => 'Une autre question ? Le chat'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'feature' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/feature',
		'version' => '1.0.0',
		'title' => 'Argument inclus',
		'category' => 'wpg',
		'icon' => 'yes',
		'description' => 'Carte crème : icône, titre et texte (dans un bloc Inclus dans chaque prestation).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/included'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow',
					'calendar',
					'car',
					'chat',
					'check',
					'clock',
					'heart',
					'home',
					'mail',
					'phone',
					'pin',
					'plus',
					'quote',
					'search',
					'shield',
					'star',
					'users'
				),
				'default' => 'check'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/hero',
		'version' => '2.0.0',
		'title' => 'Hero',
		'category' => 'wpg',
		'icon' => 'cover-image',
		'description' => 'En-tête de page, toujours en haut. Accueil : logo-texte, signature, boutons et grand logo. Page intérieure : fil d\'Ariane, titre (titre de la page par défaut), filet et texte d\'introduction.',
		'keywords' => array(
			'header',
			'banner',
			'bannière',
			'en-tête',
			'fil d\'Ariane'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'variant' => array(
				'type' => 'string',
				'enum' => array(
					'page',
					'home'
				),
				'default' => 'page'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			),
			'subtitle' => array(
				'type' => 'string',
				'default' => 'Espace anti-poux'
			),
			'signature' => array(
				'type' => 'string',
				'default' => 'La solution en toute confiance'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'lock' => array(
				'type' => 'object',
				'default' => array(
					'move' => true,
					'remove' => true
				)
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true,
			'multiple' => false,
			'inserter' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'title' => 'Nos prestations',
				'text' => 'Texte d\'introduction de la page, en une ou deux phrases.'
			)
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'included' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/included',
		'version' => '1.0.0',
		'title' => 'Inclus dans chaque prestation',
		'category' => 'wpg',
		'icon' => 'yes-alt',
		'description' => 'Bandeau bordeaux : titre et cartes de réassurance (icône, titre, texte).',
		'keywords' => array(
			'inclus',
			'réassurance',
			'avantages',
			'arguments'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/feature'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Inclus dans chaque prestation'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'info-box' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/info-box',
		'version' => '1.0.0',
		'title' => 'Encart d’information',
		'category' => 'wpg',
		'icon' => 'info-outline',
		'description' => 'Encart crème d’information pratique : icône, titre et texte (ex. « Réserver et régler »).',
		'keywords' => array(
			'encart',
			'information',
			'réservation',
			'paiement'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'core/paragraph',
			'core/list'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow',
					'calendar',
					'car',
					'chat',
					'check',
					'clock',
					'heart',
					'home',
					'mail',
					'phone',
					'pin',
					'plus',
					'quote',
					'search',
					'shield',
					'star',
					'users'
				),
				'default' => 'calendar'
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Réserver et régler'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'price' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/price',
		'version' => '1.0.0',
		'title' => 'Tarif',
		'category' => 'wpg',
		'icon' => 'tag',
		'description' => 'Une ligne de tarif : icône, nom, description, durée et prix (dans un bloc Tarifs).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/prices'
		),
		'usesContext' => array(
			'wpg/pricesLayout',
			'wpg/pricesHeader'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow',
					'calendar',
					'car',
					'chat',
					'check',
					'clock',
					'heart',
					'home',
					'mail',
					'phone',
					'pin',
					'plus',
					'quote',
					'search',
					'shield',
					'star',
					'users'
				),
				'default' => 'check'
			),
			'price' => array(
				'type' => 'string',
				'default' => '[PRIX]'
			),
			'pricePrefix' => array(
				'type' => 'string',
				'default' => ''
			),
			'duration' => array(
				'type' => 'string',
				'default' => ''
			),
			'showClock' => array(
				'type' => 'boolean',
				'default' => true
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'prices' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/prices',
		'version' => '1.0.0',
		'title' => 'Tarifs',
		'category' => 'wpg',
		'icon' => 'money-alt',
		'description' => 'Grille de tarifs en cartes (accueil), en liste sur deux colonnes ou en lignes détaillées par catégorie (durée, prix « à partir de »), avec une mention et un bouton d’appel.',
		'keywords' => array(
			'tarifs',
			'prix',
			'grille',
			'prestations'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/price'
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'cards',
					'list',
					'rows'
				),
				'default' => 'cards'
			),
			'showHeader' => array(
				'type' => 'boolean',
				'default' => true
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Nos tarifs'
			),
			'intro' => array(
				'type' => 'string',
				'default' => 'Pas de produits à acheter, pas de longues heures à y consacrer : voici ce que comprend chaque prestation.'
			),
			'note' => array(
				'type' => 'string',
				'default' => '[Grille tarifaire à intégrer]'
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => 'Appelez-nous pour en savoir plus'
			),
			'buttonUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'providesContext' => array(
			'wpg/pricesLayout' => 'layout',
			'wpg/pricesHeader' => 'showHeader'
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'quote-band' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/quote-band',
		'version' => '1.0.0',
		'title' => 'Citation en bandeau',
		'category' => 'wpg',
		'icon' => 'format-quote',
		'description' => 'Bandeau bordeaux pleine largeur : surtitre, phrase forte en citation et signature manuscrite.',
		'keywords' => array(
			'citation',
			'bandeau',
			'phrase',
			'slogan'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Le protocole'
			),
			'quote' => array(
				'type' => 'string',
				'default' => 'Chaque famille reçoit des explications détaillées et un protocole à suivre à la maison après le traitement.'
			),
			'signature' => array(
				'type' => 'string',
				'default' => 'Une expertise douce et efficace pour toute la famille.'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'reassurance' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/reassurance',
		'version' => '1.0.0',
		'title' => 'Réassurance',
		'category' => 'wpg',
		'icon' => 'yes-alt',
		'description' => 'Bandeau crème de trois arguments courts avec coche. Placé juste sous le hero, il se colle à lui.',
		'keywords' => array(
			'arguments',
			'coches',
			'bandeau',
			'avantages'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'section' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/section',
		'version' => '1.0.0',
		'title' => 'Section',
		'category' => 'wpg',
		'icon' => 'align-wide',
		'description' => 'Conteneur pleine largeur : fond, espacements et largeur de contenu.',
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'width' => array(
				'type' => 'string',
				'enum' => array(
					'container',
					'narrow'
				),
				'default' => 'container'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'style' => array(
				'type' => 'object',
				'default' => array(
					'spacing' => array(
						'padding' => array(
							'top' => 'var:preset|spacing|md',
							'bottom' => 'var:preset|spacing|md'
						)
					)
				)
			)
		),
		'supports' => array(
			'html' => false,
			'inserter' => false,
			'align' => array(
				'full'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			),
			'spacing' => array(
				'padding' => array(
					'top',
					'bottom'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'service' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/service',
		'version' => '1.0.0',
		'title' => 'Carte de prestation',
		'category' => 'wpg',
		'icon' => 'id-alt',
		'description' => 'Carte bordeaux : icône, titre manuscrit, texte, points clés et lien (dans un bloc Prestations).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/services'
		),
		'usesContext' => array(
			'wpg/servicesLayout',
			'wpg/servicesHeader'
		),
		'allowedBlocks' => array(
			'core/paragraph',
			'core/list',
			'core/buttons'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow',
					'calendar',
					'car',
					'chat',
					'check',
					'clock',
					'heart',
					'home',
					'mail',
					'phone',
					'pin',
					'plus',
					'quote',
					'search',
					'shield',
					'star',
					'users'
				),
				'default' => 'search'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkText' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'service-family' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/service-family',
		'version' => '1.0.0',
		'title' => 'Carte « Toute la famille »',
		'category' => 'wpg',
		'icon' => 'groups',
		'description' => 'Carte claire avec icône, titre manuscrit, texte et badge « NOUVEAU sur VIRIAT » (dans un bloc Prestations). Pleine largeur en mise en page détaillée.',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/services'
		),
		'usesContext' => array(
			'wpg/servicesLayout',
			'wpg/servicesHeader'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'arrow',
					'calendar',
					'car',
					'chat',
					'check',
					'clock',
					'heart',
					'home',
					'mail',
					'phone',
					'pin',
					'plus',
					'quote',
					'search',
					'shield',
					'star',
					'users'
				),
				'default' => 'users'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			),
			'showBadge' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'services' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/services',
		'version' => '1.0.0',
		'title' => 'Prestations',
		'category' => 'wpg',
		'icon' => 'grid-view',
		'description' => 'En-tête (surtitre, titre, lien) et cartes de prestations : grille de trois cartes (accueil) ou cartes détaillées avec la carte famille en pleine largeur.',
		'keywords' => array(
			'prestations',
			'services',
			'offre',
			'cartes'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/service',
			'wpg/service-family'
		),
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'grid',
					'detailed'
				),
				'default' => 'grid'
			),
			'showHeader' => array(
				'type' => 'boolean',
				'default' => true
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => 'Ce que nous proposons'
			),
			'title' => array(
				'type' => 'string',
				'default' => 'Nos prestations'
			),
			'linkText' => array(
				'type' => 'string',
				'default' => 'Toutes nos prestations'
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'providesContext' => array(
			'wpg/servicesLayout' => 'layout',
			'wpg/servicesHeader' => 'showHeader'
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'stat' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/stat',
		'version' => '1.0.0',
		'title' => 'Chiffre',
		'category' => 'wpg',
		'icon' => 'editor-ol',
		'description' => 'Un chiffre clé (dans un bloc Chiffres clés).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/stats'
		),
		'attributes' => array(
			'value' => array(
				'type' => 'number',
				'default' => 0
			),
			'prefix' => array(
				'type' => 'string',
				'default' => ''
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'inserter' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'stats' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/stats',
		'version' => '1.0.0',
		'title' => 'Chiffres clés',
		'category' => 'wpg',
		'icon' => 'chart-bar',
		'description' => 'Grille de chiffres animés au scroll.',
		'keywords' => array(
			'chiffres',
			'nombres',
			'compteur',
			'stats'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/stat'
		),
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'inserter' => false,
			'align' => array(
				'full'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'step' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/step',
		'version' => '1.0.0',
		'title' => 'Étape',
		'category' => 'wpg',
		'icon' => 'marker',
		'description' => 'Une étape numérotée automatiquement (dans un bloc Méthode en étapes).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/steps'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'steps' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/steps',
		'version' => '1.0.0',
		'title' => 'Méthode en étapes',
		'category' => 'wpg',
		'icon' => 'editor-ol',
		'description' => 'Bandeau crème : titre, introduction et étapes numérotées reliées par un pointillé.',
		'keywords' => array(
			'étapes',
			'méthode',
			'processus',
			'numéros'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/step'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Notre méthode'
			),
			'intro' => array(
				'type' => 'string',
				'default' => 'Quatre étapes, du diagnostic au protocole à suivre à la maison.'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'tagline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/tagline',
		'version' => '1.0.0',
		'title' => 'Accroche',
		'category' => 'wpg',
		'icon' => 'format-quote',
		'description' => 'Phrase d\'accroche centrée sur trois lignes : grande phrase, texte en gras, signature manuscrite.',
		'keywords' => array(
			'accroche',
			'slogan',
			'phrase',
			'signature'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'hook' => array(
				'type' => 'string',
				'default' => 'Les poux vous prennent la tête,'
			),
			'text' => array(
				'type' => 'string',
				'default' => 'pas de produits à acheter ni de longues heures à leur consacrer&nbsp;!'
			),
			'signature' => array(
				'type' => 'string',
				'default' => 'Venez nous rencontrer&nbsp;!'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'team' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/team',
		'version' => '1.0.0',
		'title' => 'Équipe',
		'category' => 'wpg',
		'icon' => 'groups',
		'description' => 'Titre et cartes de présentation des membres de l’équipe (portrait, nom, rôle, présentation).',
		'keywords' => array(
			'équipe',
			'membres',
			'portrait',
			'personnes'
		),
		'textdomain' => 'wp-gutenberg',
		'allowedBlocks' => array(
			'wpg/team-member'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'default' => 'Votre équipe'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'team-member' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/team-member',
		'version' => '1.0.0',
		'title' => 'Membre de l’équipe',
		'category' => 'wpg',
		'icon' => 'admin-users',
		'description' => 'Portrait rond, nom, rôle et courte présentation (dans un bloc Équipe).',
		'textdomain' => 'wp-gutenberg',
		'parent' => array(
			'wpg/team'
		),
		'attributes' => array(
			'mediaId' => array(
				'type' => 'number'
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'role' => array(
				'type' => 'string',
				'default' => ''
			),
			'bio' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'text-media' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'wpg/text-media',
		'version' => '2.0.0',
		'title' => 'Texte + image',
		'category' => 'wpg',
		'icon' => 'align-pull-left',
		'description' => 'Présentation avec photo encadrée : surtitre, grand titre, textes, signature manuscrite et bouton. Photo à gauche ou à droite (au-dessus du texte sur mobile).',
		'keywords' => array(
			'media',
			'image',
			'texte',
			'bienvenue',
			'présentation'
		),
		'textdomain' => 'wp-gutenberg',
		'attributes' => array(
			'mediaId' => array(
				'type' => 'number'
			),
			'mediaPosition' => array(
				'type' => 'string',
				'enum' => array(
					'left',
					'right'
				),
				'default' => 'left'
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => ''
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'full'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			)
		),
		'example' => array(
			'attributes' => array(
				'eyebrow' => 'Bienvenue chez',
				'title' => 'M&amp;F Expert',
				'mediaPosition' => 'right'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
