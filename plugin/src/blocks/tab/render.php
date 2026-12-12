<?php
/**
 * Server render for featherlite/tab.
 *
 * Outputs an unprocessed panel. The parent Tabs block adds the ids, ARIA
 * attributes and hidden state, and removes data-fl-tab, so nested tabs are
 * never picked up by an outer Tabs block.
 *
 * @package FeatherliteBlocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

printf(
	'<div %1$s data-fl-tab>%2$s</div>',
	get_block_wrapper_attributes( array( 'role' => 'tabpanel' ) ), // phpcs:ignore WordPress.Security.EscapeOutput
	$content // phpcs:ignore WordPress.Security.EscapeOutput -- rendered blocks.
);
