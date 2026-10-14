<?php
define('THEME_DIR', get_stylesheet_directory());
define('THEME_URI', get_stylesheet_directory_uri());

// Unyson Framework đóng gói trong theme (thay cho plugin Unyson). Xem inc/unyson-loader.php
require_once THEME_DIR.'/inc/unyson-loader.php';

if(class_exists('ActionScheduler')) {
	require_once THEME_DIR.'/inc/action-scheduler-hooks.php';
}

require_once THEME_DIR.'/vendor/autoload.php';
require_once THEME_DIR.'/inc/class-theme.php';

\HomeViet\Theme::instance();