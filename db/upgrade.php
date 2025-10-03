<?php

# db interaction on plugin upgrade

function xmldb_local_oa_locations_upgrade($oldversion)
{
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2025092803) {
        // Define table school_locations
        $table = new xmldb_table('school_locations');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('latitude', XMLDB_TYPE_NUMBER, '10,6', null, XMLDB_NOTNULL, null, null);
        $table->add_field('longitude', XMLDB_TYPE_NUMBER, '10,6', null, XMLDB_NOTNULL, null, null);
        $table->add_field('address', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Create table if it doesn't exist
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Save upgrade point
        upgrade_plugin_savepoint(true, 2025092803, 'local', 'oa_locations');
    }

    if ($oldversion < 2025092804) {
        // Define table school_locations
        $table = new xmldb_table('oa_settings');

        // Adding fields to table school_locations
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('plugin_name', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
        $table->add_field('config', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table school_locations
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('codeunique', XMLDB_KEY_UNIQUE, ['plugin_name']);

        // Conditionally launch create table for school_locations
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Savepoint reached
        upgrade_plugin_savepoint(true, 2025092804, 'local', 'oa_locations');
    }
}
