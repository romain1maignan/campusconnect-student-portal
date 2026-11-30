<?php
// calendar.php
require_once 'config/database.php';

$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Get events for the month
$start_date = "$year-$month-01";
$end_date = date('Y-m-t', strtotime($start_date));

$events = $conn->query("
    SELECT * FROM events
    WHERE event_date BETWEEN '$start_date' AND '$end_date'
    ORDER BY event_date
");
?>
<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="row align-items-center">
                    <div class="col-4">
                        <a href="?month=<?php echo $month-1; ?>&year=<?php echo $year; ?>" 
                           class="btn btn-light btn-sm">&larr; Previous</a>
                    </div>
                    <div class="col-4 text-center">
                        <h4 class="mb-0"><?php echo date('F Y', strtotime("$year-$month-01")); ?></h4>
                    </div>
                    <div class="col-4 text-end">
                        <a href="?month=<?php echo $month+1; ?>&year=<?php echo $year; ?>" 
                           class="btn btn-light btn-sm">Next &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered calendar-table">
                    <thead>
                        <tr>
                            <th>Sun</th>
                            <th>Mon</th>
                            <th>Tue</th>
                            <th>Wed</th>
                            <th>Thu</th>
                            <th>Fri</th>
                            <th>Sat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $first_day = mktime(0,0,0,$month,1,$year);
                        $day_of_week = date('w', $first_day);
                        $days_in_month = date('t', $first_day);
                        
                        // Organize events by date
                        $events_by_date = [];
                        while($event = $events->fetch_assoc()) {
                            $date = $event['event_date'];
                            if(!isset($events_by_date[$date])) {
                                $events_by_date[$date] = [];
                            }
                            $events_by_date[$date][] = $event;
                        }
                        
                        $current_day = 1;
                        $week = 0;
                        
                        while($current_day <= $days_in_month) {
                            echo "<tr>";
                            
                            for($i = 0; $i < 7; $i++) {
                                if(($week == 0 && $i < $day_of_week) || $current_day > $days_in_month) {
                                    echo "<td>&nbsp;</td>";
                                } else {
                                    $date = sprintf("%04d-%02d-%02d", $year, $month, $current_day);
                                    $has_events = isset($events_by_date[$date]);
                                    
                                    echo "<td class='" . ($has_events ? 'event-day' : '') . "'>";
                                    echo "<div class='calendar-day'>$current_day</div>";
                                    
                                    if($has_events) {
                                        echo "<div class='event-list'>";
                                        foreach($events_by_date[$date] as $event) {
                                            echo "<div class='event-item'>";
                                            echo "<a href='event_details.php?id=" . $event['event_id'] . "'>";
                                            echo $event['title'];
                                            echo "</a>";
                                            echo "</div>";
                                        }
                                        echo "</div>";
                                    }
                                    
                                    echo "</td>";
                                    $current_day++;
                                }
                            }
                            
                            echo "</tr>";
                            $week++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.calendar-table td {
    height: 100px;
    vertical-align: top;
    padding: 5px;
}
.calendar-day {
    font-weight: bold;
    margin-bottom: 5px;
}
.event-day {
    background-color: #f0f8ff;
}
.event-item {
    font-size: 0.8em;
    background-color: #007bff;
    color: white;
    border-radius: 3px;
    padding: 2px 5px;
    margin: 2px 0;
    cursor: pointer;
}
.event-item a {
    color: white;
    text-decoration: none;
}
</style>

<?php include 'includes/footer.php'; ?>