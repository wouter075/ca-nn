<!DOCTYPE html>
<head>
    <!-- font import-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <title>CCA</title>
    <!--style sheet-->
    <style type="text/css">
        * {
            font-family: Open Sans;
        }
        .city {
            background-color: #D9D9D9;
            text-transform: uppercase;
            font-weight: bold;
            color: #00594F;
        }
        .day {
            font-weight: bold;
        }
        .address {
            font-variation-settings: "wdth" 75;
        }
        @media print {
            .page, .page-break { break-after: page; }
        }
    </style>
</head>
<body>

<table>
<?php
    // Fetch and display meetings grouped by region and sub-region
    // Made by Wouter
    $raw_input = file_get_contents('https://ca-nn.nl/wp-admin/admin-ajax.php?action=meetings');
    $json = json_decode($raw_input);

    // Max meetings per page
    $max_meeting = 24;

    $days_of_week = array(
        "zo", "ma", "di", "wo", "do", "vr", "za"
    );
    $sub_region = [];

    // sub_region
    foreach ($json as $meeting) {
        if (array_key_exists('sub_region', (array) $meeting)) {
            // checks if sub_region isn't in array
            if (!in_array($meeting->sub_region, $sub_region)) {
                $sub_region[] = $meeting->sub_region;
            }
        }
    }

    // count meetings per sub_region
    $sub_region_count = [];
    foreach ($sub_region as $region) {
        $count = 0;
        foreach ($json as $meeting) {
            if (array_key_exists('sub_region', (array) $meeting)) {
                if ($meeting->sub_region == $region) {
                    $count++;
                }
            }
        }
        $sub_region_count[$region] = $count;
    }

    // shows each meeting per sub_region (city) as $region, sorted on day and time
    $current_meetings = 0;
    foreach ($sub_region as $region) {
        $current_meetings += $sub_region_count[$region];
        if ($current_meetings > $max_meeting) {

            echo '</tr></table> ' . $current_meetings . "<hr>";
            echo "<div class='page-break'></div><table><tr>";
            $current_meetings = $sub_region_count[$region];
        }
?>
        <tr>
            <td colspan="5" class="city"><?= $region ?>&nbsp;(<?= $sub_region_count[$region] ?>)</td>
        </tr>
<?php
        foreach ($json as $meeting) {
            if (array_key_exists('sub_region', (array) $meeting)) {
                if ($meeting->sub_region == $region) {
                    //takes streetname from formatted address
                    $street = explode(",", $meeting->formatted_address)[0];

                    //checks if name of location (for example the name of a building) exists, else echos nothing
                    if (array_key_exists('location', (array) $meeting)) {
                        $location = "(" . $meeting->location . ")";
                    } else {
                        $location = "";
                    }

                    //checks if a phone number exists, else echos nothing
                    if (array_key_exists('phone', (array) $meeting)) {
                        $phone = "+31" . $meeting->phone;
                    } else {
                        $phone = "";
                    }
                    ?>
        <tr>
            <td class="day"><?= $days_of_week[$meeting->day] ?></td>
            <td class="address"><?= $street . ' ' . $location ?></td>
            <td><?= $meeting->name ?></td>
            <td><?= $phone ?></td>
            <td><?= $meeting->time . "-" . $meeting->end_time ?></td>
        </tr>
<?php
                }
            }
        }
    }
?>
</table>
</body>
</html>
