<?php

require_once(__DIR__ . '/../../config.php');

global $CFG, $OUTPUT, $PAGE;

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/local/oa_locations/index.php');
$PAGE->set_title('School Locations');

/*
$PAGE->set_url() doesn't work for routing, but you can handle it becoming it more friendly using .htaccess e.g.:
    RewriteEngine On
    RewriteRule ^oa_locations$ /local/oa_locations/index.php [L]
*/

echo $OUTPUT->header();

$context = [
    'title' => 'School Locations',
    'assets' => "{$CFG->wwwroot}/local/oa_locations/assets/",
];

echo $OUTPUT->render_from_template('local_oa_locations/page', $context);
echo $OUTPUT->footer();
