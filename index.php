<?php
$raw_input = file_get_contents('https://ca-nn.nl/wp-admin/admin-ajax.php?action=meetings');

$json = json_decode($raw_input);
//print(count($json));

$regions = array();

// get all regions
foreach ($json as $row) {
    if (!in_array($row->region, $regions)) {
        // skip Online events
        if ($row->region != "Online") {
            array_push($regions, $row->region);
        }

    }
}
// sort al regions
sort($regions);

// all events per region
foreach ($regions as $region) {
    echo "<h1>" . $region . "</h1>";
    foreach ($json as $row) {
        // check if sub region exists
        if (array_key_exists('sub_region', (array) $row)) {
            if ($row->region == $region) {
                echo "[" . $row->sub_region . "] " . $row->name . "<br>";
            }
        }
    }
}