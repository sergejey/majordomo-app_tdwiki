<?php

$dictionary = array(
	'APP_TDWIKI_JS_REQUIRED' => 'Для работы этой страницы необходим JavaScript',
	'APP_TDWIKI_REF' => 'Номер',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
