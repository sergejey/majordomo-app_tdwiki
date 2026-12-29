<?php

$dictionary = array(
	'APP_TDWIKI_JS_REQUIRED' => 'This page requires JavaScript to function properly',
	'APP_TDWIKI_REF' => 'Ref#',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
