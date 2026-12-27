<?php
/**
 * [app_tabs]: vertical tabs that cycle through the Appliance World apps.
 * Edit the wording and images here. CSS: "App tabs" in style.css. Script: end of functions.js.
 *
 * 'image' is the media library slug (the same on Local and live, unlike IDs).
 * A tab whose image isn't in the library shows "Screen to follow".
 */

function hannington_app_tabs_data() {
	return array(
		array(
			'title'  => 'Stock and reordering',
			'text'   => 'One list shows what’s selling, what’s running low and what’s already on order.',
			'points' => array( 'Supplier stock levels checked for you', 'Days of cover worked out per product', 'Purchase orders built from the same screen' ),
			'image'  => 'app-stock',
			'alt'    => 'Stock list with days of cover, units on order and recent sales',
		),
		array(
			'title'  => 'Automatic pricing',
			'text'   => 'Prices follow rules you set, matching competitors without dropping below your minimum margin.',
			'points' => array( 'Competitor prices checked daily', 'Big changes wait for approval', 'Price runs can be rolled back' ),
			'image'  => 'app-pricing',
			'alt'    => 'Price decisions for each product, with the target price and cheapest competitor',
		),
		array(
			'title'  => 'Quotes',
			'text'   => 'Website enquiries arrive as quotes, ready for the sales team to check and send.',
			'points' => array( 'Suggests products that fit the request', 'Shows margin and delivery dates as you build', 'Creates a PDF for the customer' ),
			'image'  => 'app-quotes',
			'alt'    => 'Quote builder with products, stock, margin and totals',
		),
		array(
			'title'  => 'Delivery dates',
			'text'   => 'Customers pick from dates that can actually be delivered, based on postcode, stock and product.',
			'points' => array( 'Built into the basket', 'Zones, days and cut-off times set by staff', 'Days can be blocked when vans are full' ),
			'image'  => 'appliance_world_basket_shipping_options',
			'alt'    => 'Delivery options with a postcode check and a choice of dates',
		),
		array(
			'title'  => 'Reporting',
			'text'   => 'Sales, profit and cash flow in one place, connected to the accounts.',
			'points' => array( 'Sales by brand, product type and channel', 'Profit on every order', 'Profit and loss, month by month' ),
			'image'  => 'app-reporting',
			'alt'    => 'Sales report with units sold by product type over six months',
		),
	);
}

function hannington_app_tabs() {
	static $count = 0;
	$uid     = 'app-tabs-' . ++$count;
	$items   = '';
	$screens = '';

	foreach ( hannington_app_tabs_data() as $i => $tab ) {
		$active = 0 === $i ? ' is-active' : '';
		$points = '';
		foreach ( $tab['points'] as $point ) {
			$points .= '<li>' . esc_html( $point ) . '</li>';
		}

		$items .= sprintf(
			'<div class="app-tabs__item%1$s"><h3><button type="button" aria-expanded="%2$s" aria-controls="%3$s">%4$s</button></h3><div class="app-tabs__panel" id="%3$s"><div><p>%5$s</p><ul>%6$s</ul></div></div></div>',
			$active,
			$active ? 'true' : 'false',
			esc_attr( "$uid-$i" ),
			esc_html( $tab['title'] ),
			esc_html( $tab['text'] ),
			$points
		);

		$image = get_posts( array( 'post_type' => 'attachment', 'name' => $tab['image'], 'posts_per_page' => 1 ) );
		$class = 'app-tabs__screen' . $active;
		$screens .= $image
			? wp_get_attachment_image( $image[0]->ID, 'full', false, array( 'class' => $class, 'alt' => $tab['alt'], 'sizes' => '(min-width:782px) 600px, 90vw' ) )
			: '<p class="' . esc_attr( $class ) . '">Screen to follow</p>';
	}

	return '<div class="app-tabs"><div class="app-tabs__list">' . $items . '</div><div class="app-tabs__media"><div class="app-tabs__screens is-style-video-frame">' . $screens . '</div><p class="app-tabs__note">Screens show sample data.</p></div></div>';
}
add_shortcode( 'app_tabs', 'hannington_app_tabs' );
