<?php

function my_acf_init() {
    $optionFields = get_fields('option');
	acf_update_setting('google_api_key', $optionFields['google_map_api_key']);
}

add_action('init', 'my_acf_init');