<?php

use local_oa_locations\Helper;
use local_oa_locations\SchoolLocation;

require_once('../../config.php');
require_login();
require_sesskey(); // CSRF protection

$context = context_system::instance();
require_capability('local/oa_locations:manage', $context);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    return json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
}

global $DB;

$action = required_param('action', PARAM_ALPHANUMEXT);
$data = optional_param_array('data', [], PARAM_RAW);

switch ($action) {
    case 'load_locations':
        return print json_encode(['status' => 'success', 'data' => SchoolLocation::all()]);

    case 'create_location':
        $id = SchoolLocation::create($data);
        return print json_encode([
            'status' => 'success',
            'id' => $id,
            'markers' => array_values(SchoolLocation::all()),
        ]);

    case 'update_location':
        $out = ['status' => 'error', 'message' => 'Failed to update location'];
        if (SchoolLocation::update($data)) {
            $out = ['status' => 'success', 'message' => 'Location updated', 'markers' => array_values(SchoolLocation::all())];
        }

        return print json_encode($out);

    case 'delete_location':
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if ($id > 0) {
            SchoolLocation::delete($id);
            return print json_encode([
                'status' => 'success',
                'message' => 'Location deleted',
                'markers' => array_values(SchoolLocation::all()),
            ]);
        } else {
            http_response_code(400);
            return print json_encode(['status' => 'error', 'message' => 'Invalid ID']);
        }

    case 'update_config':
        $out = ['status' => 'error', 'message' => 'Failed to update configuration'];

        if (Helper::setConfig($data)) {
            //update marker color
            Helper::updateMarkerColor($data);

            $out = ['status' => 'success', 'message' => 'Configuration updated', 'config' => Helper::getConfig()];
        }

        return print json_encode($out);

    default:
        http_response_code(400);
        return print json_encode(['status' => 'error', 'message' => 'Unknown action']);
}
