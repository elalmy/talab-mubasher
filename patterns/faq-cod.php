<?php
/**
 * Title: Cash on delivery FAQ
 * Slug: talab-mubasher/faq-cod
 * Categories: talab-mubasher-conversion
 * Description: An interactive FAQ list built with the native core/details block, with no extra JavaScript.
 *
 * @package Talab_Mubasher
 */
?>
<!-- wp:group {"align":"full","anchor":"faq-cod","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="faq-cod" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:heading {"textAlign":"center","level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Frequently asked questions before ordering', 'talab-mubasher' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details {"showContent":true} -->
	<details class="wp-block-details" open>
		<summary><?php echo esc_html__( 'Can I check the shipment before paying the courier?', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Yes, you can open the parcel and check the product and quantity in front of the courier before paying.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'How long does delivery take?', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Orders arrive in major cities within 24 to 48 working hours, and in other regions within two to four working days after phone confirmation.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'Do I need a bank card to complete the order?', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'No. Just enter your name, phone number and address. Our team will call you to confirm the date, then you pay in cash on delivery.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details">
		<summary><?php echo esc_html__( 'How do I request an exchange or a return if needed?', 'talab-mubasher' ); ?></summary>
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Exchanges and returns are available within 14 days of delivery for a manufacturing defect or a difference in specifications. Contact us with your order number.', 'talab-mubasher' ); ?></p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
