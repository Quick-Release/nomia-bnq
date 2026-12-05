<?php

/**
 * Plugin Name: GQ Design style scope
 * Description: The Frontend wraps its content in gqd-content, so the editor keeps GQ Design's canvas-wide reset.
 */

declare(strict_types=1);

add_filter('getquick_design_style_scope', static fn(): string => 'canvas');
