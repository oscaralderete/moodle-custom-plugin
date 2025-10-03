<?php

use local_oa_locations\Helper;

# Creates DB tables or set data there on install

defined('MOODLE_INTERNAL') || die();

/*
function xmldb_local_oa_locations_install()
{
    global $DB;

    $dbman = $DB->get_manager();

    // Define table school_locations
    $table = new xmldb_table('school_locations');

    // Add fields
    $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
    $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
    $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
    $table->add_field('latitude', XMLDB_TYPE_NUMBER, '10,6', null, XMLDB_NOTNULL, null, null);
    $table->add_field('longitude', XMLDB_TYPE_NUMBER, '10,6', null, XMLDB_NOTNULL, null, null);
    $table->add_field('address', XMLDB_TYPE_CHAR, '255', null, null, null, null);
    $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
    $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);

    // Add keys
    $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

    // Create table if it doesn't exist
    if (!$dbman->table_exists($table)) {
        $dbman->create_table($table);
    }
}
*/

function xmldb_local_oa_locations_install()
{
    global $CFG;

    $keys = array_keys(Helper::$map_type);
    $map_type = $keys[0];

    // Set default configuration values for the plugin
    $default_config = [
        'map_height' => 350,
        'marker_color' => '#12499B',
        'map_type' => $map_type,
        'gmap_api_key' => '',
        'version' => 1,
    ];
    set_config('siteconfig', json_encode($default_config), 'local_oa_locations');

    return true;
}
