<?php

// inject css/js on header

use local_oa_locations\Helper;
use local_oa_locations\SchoolLocation;

function local_oa_locations_extend_navigation(global_navigation $nav)
{
    global $PAGE, $CFG;

    $PAGE->requires->css('/local/oa_locations/assets/styles.css');

    $config = Helper::getConfig();

    $keys = array_keys(Helper::$map_type);

    //var_dump($PAGE);

    if ($config->map_type == $keys[0]) { // OpenStreetMap
        $PAGE->requires->css(new moodle_url('https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'));
        $PAGE->requires->js(new moodle_url('https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'), true);
    } else { // Google Maps
        $PAGE->requires->js(new moodle_url("https://maps.googleapis.com/maps/api/js?key={$config->gmap_api_key}&loading=async&callback=initMap"), true);
    }

    // Skip if in admin context
    /*if ($PAGE->context->contextlevel === CONTEXT_SYSTEM && $PAGE->url->compare(new moodle_url('/admin/index.php'))) {
        return;
    }*/

    // Load assets only on non-admin, non-front pages
    /*if ($PAGE->pagetype !== 'site-index' && $PAGE->context->contextlevel !== CONTEXT_SYSTEM) {
        $PAGE->requires->css('/local/oa_locations/assets/styles.css');
        $PAGE->requires->js(new moodle_url("{$CFG->wwwroot}/local/oa_locations/assets/gmap.js"));
    }*/
}


function local_oa_locations_before_footer()
{
    global $CFG, $OUTPUT, $PAGE, $USER;

    // Only show on site front page
    if ($PAGE->pagetype !== 'site-index') {
        return;
    }

    // Optional: exclude admin users
    if (is_siteadmin($USER)) {
        return;
    }

    $config = Helper::getConfig();

    $keys = array_keys(Helper::$map_type);


    $context = [
        // because this is a free sample I placed texts directly here, i recommend to follow the Moodle's i18n best practices and use the get_string() function
        'presentation' => 'Find our nearest location to you!',
        'assets' => "{$CFG->wwwroot}/local/oa_locations/assets/",
        'is_openstreetmap' => ($config->map_type == $keys[0]),
        'is_googlemaps' => ($config->map_type == $keys[1]),
        'data' => json_encode([
            'markers' => array_values(SchoolLocation::all()),
            'config' => $config,
            'id_map' => 'oa_locations_map',
            'marker_path' => "{$CFG->wwwroot}/local/oa_locations/assets/",
        ]),
    ];


    // load the template
    echo $OUTPUT->render_from_template('local_oa_locations/footer', $context);
}
