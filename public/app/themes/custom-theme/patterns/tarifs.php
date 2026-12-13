<?php
/**
 * Title: Tarifs
 * Slug: wp-gutenberg/tarifs
 * Categories: featured
 * Block Types: core/post-content
 * Post Types: page
 * Description: Tarifs : prise de rendez-vous, grille en lignes par catégorie (durée, prix), inclus, appel à l'action.
 *
 * Grille d'après la maquette « Tarifs en lignes » de la cliente : un bloc Tarifs (mise en page « rows ») par catégorie.
 * Prix « XX € » à compléter avec M&F Expert.
 * `#email` / `#chat` : liens résolus depuis Réglages > Coordonnées (includes/Core/ContactLinks.php).
 *
 * @package WPGutenberg
 */

?>
<!-- wp:wpg/hero {"title":"Nos tarifs","text":"Une méthode douce, manuelle et mécanique, sans produits chimiques, adaptée à toute la famille."} /-->

<!-- wp:wpg/info-box {"icon":"mail","title":"Prendre rendez-vous"} -->
<!-- wp:paragraph -->
<p>Prise de rendez-vous temporairement par e-mail&nbsp;: <a href="mailto:mf.expert26@gmail.com"><strong>mf.expert26@gmail.com</strong></a> (ligne professionnelle bientôt disponible).</p>
<!-- /wp:paragraph -->
<!-- /wp:wpg/info-box -->

<!-- wp:wpg/prices {"layout":"rows","title":"Solution anti-poux — Diagnostic \u0026 traitement","intro":"","note":"","buttonText":""} -->
<!-- wp:wpg/price {"name":"Diagnostic \u0026 contrôle","description":"Vérification attentive du cuir chevelu (poux et lentes) et conseils personnalisés","duration":"~ 15-20 min","price":"XX\u00a0€"} /-->
<!-- wp:wpg/price {"name":"Séance anti-poux (cheveux courts / enfant)","description":"Traitement manuel \u0026 mécanique minutieux, respectueux du cuir chevelu","duration":"~ 1 h à 1 h 30","price":"XX\u00a0€"} /-->
<!-- wp:wpg/price {"name":"Séance anti-poux (cheveux longs / adulte)","description":"Traitement complet minutieux, élimination totale des poux et lentes","duration":"~ 1 h 30 à 2 h 30","price":"XX\u00a0€"} /-->
<!-- wp:wpg/price {"name":"Séance de contrôle (post-traitement)","description":"Vérification indispensable à 7-10 jours pour valider la fin du traitement","duration":"~ 20 min","price":"XX\u00a0€"} /-->
<!-- wp:wpg/price {"name":"Formule famille (à partir de 3 personnes)","description":"Prise en charge groupée pour enfants et parents lors d’un même passage","duration":"Sur mesure","showClock":false,"pricePrefix":"À partir de","price":"XX\u00a0€"} /-->
<!-- /wp:wpg/prices -->

<!-- wp:wpg/prices {"layout":"rows","title":"Protéger votre maison — Location de matériel","intro":"","note":"","buttonText":""} -->
<!-- wp:wpg/price {"name":"Location de matériel de nettoyage","description":"Matériel professionnel pour traiter l’environnement intérieur et éviter les récidives","duration":"Par jour (24 h)","showClock":false,"price":"XX\u00a0€"} /-->
<!-- wp:wpg/price {"name":"Forfait week-end complet","description":"Assainissement complet de la maison du vendredi au lundi","duration":"Forfait 48 h / 72 h","showClock":false,"price":"XX\u00a0€"} /-->
<!-- /wp:wpg/prices -->

<!-- wp:wpg/included -->
<!-- wp:wpg/feature {"icon":"shield","title":"Sans produits chimiques","text":"Une méthode manuelle et mécanique, douce pour le cuir chevelu."} /-->
<!-- wp:wpg/feature {"icon":"users","title":"Pour toute la famille","text":"Enfants et parents sont accueillis dans le même espace."} /-->
<!-- wp:wpg/feature {"icon":"heart","title":"Un protocole à la maison","text":"Des explications détaillées pour prolonger le résultat."} /-->
<!-- /wp:wpg/included -->

<!-- wp:wpg/cta {"title":"Écrivez-nous&nbsp;!","text":"Pour prendre rendez-vous ou pour toute question, écrivez-nous par e-mail. La prise de rendez-vous en ligne et la ligne professionnelle arrivent bientôt."} -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#email">Envoyer un e-mail</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#chat">Poser une question</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:wpg/cta -->
