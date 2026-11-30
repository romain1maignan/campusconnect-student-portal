<?php
// ajax/mini_calendar.php
require_once '../config/database.php';

$current_month = date('n');
$current_year = date('Y');

// Get events count for each day
$events_count = $conn->query("
    SELECT DAY(event_date) as day, COUNT(*) as count
    FROM events
    WHERE MONTH(event_date) = $current_month AND YEAR(event_date) = $current_year
    GROUP BY DAY(event_date)
");

$events_by_day = [];
while($row = $events_count->fetch_assoc()) {
    $events_by_day[$row['day']] = $row['count'];
}

$first_day = mktime(0,0,0,$current_month,1,$current_year);
$day_of_week = date('w', $first_day);
$days_in_month = date('t', $first_day);

echo "<table class='table table-sm table-bordered'>";
echo "<thead><tr>";
$days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
foreach($days as $day) {
    echo "<th>$day</th>";
}
echo "</tr></thead><tbody>";

$current_day = 1;
$week = 0;

while($current_day <= $days_in_month) {
    echo "<tr>";
    for($i = 0; $i < 7; $i++) {
        if(($week == 0 && $i < $day_of_week) || $current_day > $days_in_month) {
            echo "<td>&nbsp;</td>";
        } else {
            $has_events = isset($events_by_day[$current_day]);
            $class = $has_events ? 'bg-primary text-white' : '';
            echo "<td class='text-center $class'>";
            echo $current_day;
            if($has_events) {
                echo "<br><small>" . $events_by_day[$current_day] . " event(s)</small>";
            }
            echo "</td>";
            $current_day++;
        }
    }
    echo "</tr>";
    $week++;
}

echo "</tbody></table>";
?>