<?php

namespace local_oa_locations;

use Exception;

defined('MOODLE_INTERNAL') || die();

class Helper
{
    protected static $name = 'local_oa_locations';
    protected static $key = 'siteconfig';

    public static $map_type = [
        'openstreetmap' => 'Open Street Map',
        'googlemap' => 'Google Maps',
    ];

    public static function getConfig()
    {
        $configs = get_config(self::$name);
        return json_decode($configs->{self::$key});
    }

    public static function setConfig($data)
    {
        return set_config(self::$key, json_encode($data), self::$name);
    }

    public static function getMapTypes()
    {
        $a = [];
        foreach (self::$map_type as $key => $value) {
            $a[] = ['key' => $value, 'value' => $key];
        }
        return $a;
    }

    public static function updateMarkerColor($data)
    {
        global $CFG;

        $file = __DIR__ . "/../assets/marker.svg";

        $svg = file_get_contents($file);

        if ($svg === false) {
            throw new Exception("Failed to read SVG file.");
        }

        // Replace the first fill attribute
        $updatedSvg = preg_replace('/fill="#[0-9a-fA-F]{3,6}"/', 'fill="' . $data['marker_color'] . '"', $svg, 1);

        if ($updatedSvg === null) {
            throw new Exception("Regex error during replacement.");
        }

        // Optionally save the updated SVG
        file_put_contents($file, $updatedSvg);
    }
}
