<?php

# Admin page to manage markers

use local_oa_locations\Helper;
use local_oa_locations\SchoolLocation;

require_once('../../config.php');
require_login();

$context = context_system::instance();
require_capability('local/oa_locations:manage', $context);

// get plugin config
$config = Helper::getConfig();

//var_dump($config);

$PAGE->set_url(new moodle_url('/local/oa_locations/manage.php'));
$PAGE->set_context($context);
$PAGE->set_title(get_string('pluginname', 'local_oa_locations'));
$PAGE->set_heading(get_string('pluginname', 'local_oa_locations'));
$PAGE->set_pagelayout('admin');

$PAGE->requires->css(new moodle_url('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'));
$PAGE->requires->css(new moodle_url("{$CFG->wwwroot}/local/oa_locations/assets/OA.1.0.2.css"));

// Load JS for AJAX
$PAGE->requires->js(new moodle_url('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'), true);
$PAGE->requires->js(new moodle_url('https://maps.googleapis.com/maps/api/js', [
    'key' => $config->gmap_api_key,
    //'callback' => 'initMap',
    'loading' => 'async'
]), true);
$PAGE->requires->js(new moodle_url("https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"));
$PAGE->requires->js(new moodle_url("{$CFG->wwwroot}/local/oa_locations/assets/OA.1.0.2.js"));

echo $OUTPUT->header();

$context = [
    'heading' => get_string('pluginname', 'local_oa_locations'),
    'description' => 'This is where you can manage your academy locations.',
    'markers' => json_encode(array_values(SchoolLocation::all())),
    'map_types' => json_encode(Helper::getMapTypes()),
    'config' => json_encode(Helper::getConfig()),
    'marker_path' => "{$CFG->wwwroot}/local/oa_locations/assets/",
];

echo $OUTPUT->render_from_template('local_oa_locations/manage', $context);

echo $OUTPUT->footer();
