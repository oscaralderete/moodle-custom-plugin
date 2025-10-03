<?php

namespace local_oa_locations;

defined('MOODLE_INTERNAL') || die();

class SchoolLocation
{
    private static $table = 'school_locations';

    public static function all()
    {
        global $DB;
        $records = $DB->get_records(self::$table);
        return array_map(function ($loc) {
            return [
                'id' => $loc->id,
                'name' => $loc->name,
                'latitude' => $loc->latitude,
                'longitude' => $loc->longitude,
                'description' => $loc->description,
                'address' => $loc->address,
            ];
        }, $records);
    }

    public static function allAlt()
    {
        global $DB;
        // Calculate the timestamp for one month ago (Unix timestamp, as used in Moodle)
        $oneMonthAgo = strtotime('-1 month');

        // Filter records created in the past month using get_records_select
        $records = $DB->get_records_select(
            self::$table,                           // $table
            //'timecreated > :timecreated',           // $select (WHERE clause fragment)
            'id > 300',           // $select (WHERE 
            ['timecreated' => $oneMonthAgo],        // $params (named parameter binding)
            'timecreated DESC',                     // $sort (optional: newest first)
            '*'                                     // $fields (all columns)
        );

        return array_map(function ($loc) {
            return [
                'id' => $loc->id,
                'name' => $loc->name,
                'latitude' => $loc->latitude,
                'longitude' => $loc->longitude,
                'description' => $loc->description,
                'address' => $loc->address,
            ];
        }, $records);
    }

    public static function create($data)
    {
        global $DB;
        $record = (object)[
            'name' => $data['name'] ?? '',
            'description' => $data['description'] ?? null,
            'latitude' => $data['latitude'] ?? 0.0,
            'longitude' => $data['longitude'] ?? 0.0,
            'address' => $data['address'] ?? null,
            'timecreated' => time(),
            'timemodified' => time()
        ];
        return $DB->insert_record(self::$table, $record);
    }

    public static function update($data)
    {
        global $DB;
        $record = (object)[
            'id' => $data['id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'address' => $data['address'],
            'timemodified' => time()
        ];
        return $DB->update_record(self::$table, $record);
    }

    public static function delete($id)
    {
        global $DB;
        return $DB->delete_records(self::$table, ['id' => $id]);
    }
}
