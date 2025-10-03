<?php

# Adds admin link to Site Administration

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $page_title = 'Manage Locations Map Markers'; //get_string('manage_locations', 'local_oa_locations');

    $ADMIN->add('root', new admin_externalpage(
        'oa_locations_manage',
        $page_title,
        new moodle_url('/local/oa_locations/manage.php'),
        'local/oa_locations:manage'
    ));
}
