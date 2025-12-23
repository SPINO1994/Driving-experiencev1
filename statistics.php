<?php
require_once 'config.php';

$pdo = getDBConnection();

// Get statistics by weather using PDO
$weather_stats_stmt = $pdo->query("
    SELECT wc.label, COUNT(*) as count, SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN Weather_Conditions wc ON de.id_weather = wc.id_weather
    GROUP BY wc.label
    ORDER BY count DESC
");
$weather_stats = $weather_stats_stmt->fetchAll();

// Get statistics by traffic
$traffic_stats_stmt = $pdo->query("
    SELECT tc.label, COUNT(*) as count, SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN Traffic_Conditions tc ON de.id_traffic = tc.id_traffic
    GROUP BY tc.label
    ORDER BY count DESC
");
$traffic_stats = $traffic_stats_stmt->fetchAll();

// Get statistics by road type
$road_stats_stmt = $pdo->query("
    SELECT rt.label, COUNT(*) as count, SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN Road_Types rt ON de.id_road_type = rt.id_road_type
    GROUP BY rt.label
    ORDER BY count DESC
");
$road_stats = $road_stats_stmt->fetchAll();

// Get statistics by vehicle type
$vehicle_stats_stmt = $pdo->query("
    SELECT vt.label, COUNT(*) as count, SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN Vehicle_Type vt ON de.id_vehicle_type = vt.id_vehicle_type
    GROUP BY vt.label
    ORDER BY count DESC
");
$vehicle_stats = $vehicle_stats_stmt->fetchAll();

// Get statistics by time of day
$time_stats_stmt = $pdo->query("
    SELECT tod.label, COUNT(*) as count, SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN Time_Of_Day tod ON de.id_timeofday = tod.id_timeofday
    GROUP BY tod.label
    ORDER BY count DESC
");
$time_stats = $time_stats_stmt->fetchAll();

// Get statistics by user
$user_stats_stmt = $pdo->query("
    SELECT u.user_name, COUNT(*) as count, SUM(de.mileage) as total_km,
           AVG(de.mileage) as avg_km
    FROM Driving_Experience de
    JOIN users u ON de.id_user = u.id_user
    GROUP BY u.user_name
    ORDER BY total_km DESC
");
$user_stats = $user_stats_stmt->fetchAll();

// Get monthly statistics (last 12 months)
$monthly_stats_stmt = $pdo->query("
    SELECT 
        DATE_FORMAT(date, '%Y-%m') as month,
        DATE_FORMAT(date, '%b %Y') as month_label,
        COUNT(*) as count,
        SUM(mileage) as total_km
    FROM Driving_Experience
    WHERE date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month DESC
");
$monthly_stats = $monthly_stats_stmt->fetchAll();

// Get most popular routes
$route_stats_stmt = $pdo->query("
    SELECT 
        sl.location_name as start_loc,
        el.location_name as end_loc,
        COUNT(*) as count,
        SUM(de.mileage) as total_km
    FROM Driving_Experience de
    JOIN location sl ON de.id_start_location = sl.id_location
    JOIN location el ON de.id_end_location = el.id_location
    GROUP BY sl.location_name, el.location_name
    ORDER BY count DESC
    LIMIT 10
");
$route_stats = $route_stats_stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics & Reports</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="header-content">
                <div class="logo">
                    <div>
                        <h1>Driving Experience Tracker</h1>
                        <p>Manage your supervised driving journey</p>
                    </div>
                </div>
                <nav aria-label="Main navigation">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="add_experience.php">Add Experience</a></li>
                        <li><a href="view_experiences.php">View All</a></li>
                        <li><a href="statistics.php" class="active">Statistics</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- User Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Driver Performance</h2>
            </header>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Total Trips</th>
                            <th>Total Distance</th>
                            <th>Average Distance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($user_stats as $row): ?>
                            <tr>
                                <td><strong><?php echo sanitize($row['user_name']); ?></strong></td>
                                <td><?php echo $row['count']; ?> trips</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                                <td><?php echo number_format($row['avg_km'], 1); ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Monthly Trends -->
        <?php if (count($monthly_stats) > 0): ?>
        <section class="card">
            <header class="card-header">
                <h2>Monthly Activity (Last 12 Months)</h2>
            </header>
            <div style="max-width: 800px; margin: 0 auto;">
                <canvas id="monthlyChart"></canvas>
            </div>
            <br>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Number of Trips</th>
                            <th>Total Distance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($monthly_stats as $row): ?>
                            <tr>
                                <td><strong><?php echo $row['month_label']; ?></strong></td>
                                <td><?php echo $row['count']; ?> trips</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <?php endif; ?>

        <!-- Weather Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Weather Conditions Analysis</h2>
            </header>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
                <div style="max-width: 400px; margin: 0 auto;">
                    <canvas id="weatherChart"></canvas>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Weather</th>
                                <th>Trips</th>
                                <th>Distance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($weather_stats as $row): ?>
                                <tr>
                                    <td><strong><?php echo sanitize($row['label']); ?></strong></td>
                                    <td><?php echo $row['count']; ?></td>
                                    <td><?php echo number_format($row['total_km']); ?> km</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Traffic Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Traffic Conditions Analysis</h2>
            </header>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
                <div style="max-width: 400px; margin: 0 auto;">
                    <canvas id="trafficChart"></canvas>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Traffic Level</th>
                                <th>Trips</th>
                                <th>Distance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($traffic_stats as $row): ?>
                                <tr>
                                    <td><strong><?php echo sanitize($row['label']); ?></strong></td>
                                    <td><?php echo $row['count']; ?></td>
                                    <td><?php echo number_format($row['total_km']); ?> km</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Road Type Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Road Type Distribution</h2>
            </header>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Road Type</th>
                            <th>Number of Trips</th>
                            <th>Total Distance</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_trips = array_sum(array_column($road_stats, 'count'));
                        foreach($road_stats as $row): 
                            $percentage = ($total_trips > 0) ? ($row['count'] / $total_trips * 100) : 0;
                        ?>
                            <tr>
                                <td><strong><?php echo sanitize($row['label']); ?></strong></td>
                                <td><?php echo $row['count']; ?> trips</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <div style="flex-grow: 1; background: #e2e8f0; height: 20px; border-radius: 10px; overflow: hidden;">
                                            <div style="background: var(--primary-color); height: 100%; width: <?php echo $percentage; ?>%;"></div>
                                        </div>
                                        <span><?php echo number_format($percentage, 1); ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Vehicle Type Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Vehicle Type Usage</h2>
            </header>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle Type</th>
                            <th>Number of Trips</th>
                            <th>Total Distance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($vehicle_stats as $row): ?>
                            <tr>
                                <td><strong><?php echo sanitize($row['label']); ?></strong></td>
                                <td><?php echo $row['count']; ?> trips</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Time of Day Statistics -->
        <section class="card">
            <header class="card-header">
                <h2>Time of Day Preference</h2>
            </header>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Time Period</th>
                            <th>Number of Trips</th>
                            <th>Total Distance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($time_stats as $row): ?>
                            <tr>
                                <td><strong><?php echo sanitize($row['label']); ?></strong></td>
                                <td><?php echo $row['count']; ?> trips</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Popular Routes -->
        <section class="card">
            <header class="card-header">
                <h2>Most Popular Routes</h2>
            </header>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Route</th>
                            <th>Times Driven</th>
                            <th>Total Distance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($route_stats as $row): ?>
                            <tr>
                                <td>
                                    <strong><?php echo sanitize($row['start_loc']); ?></strong>
                                    <br>
                                    <small style="color: var(--text-secondary);">→ <?php echo sanitize($row['end_loc']); ?></small>
                                </td>
                                <td><?php echo $row['count']; ?> times</td>
                                <td><?php echo number_format($row['total_km']); ?> km</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="btn-group">
            <a href="add_experience.php" class="btn btn-success">
                <span>+ Add New Experience</span>
            </a>
            <a href="view_experiences.php" class="btn btn-primary">
                <span>View All Records</span>
            </a>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Supervised Driving Experience Tracker. Designed for learning and practice.</p>
        </div>
    </footer>

    <script>
        // Weather Chart
        <?php 
        $weather_labels = array_column($weather_stats, 'label');
        $weather_data = array_column($weather_stats, 'count');
        ?>
        const weatherCtx = document.getElementById('weatherChart').getContext('2d');
        new Chart(weatherCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($weather_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($weather_data); ?>,
                    backgroundColor: [
                        '#2563eb',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Traffic Chart
        <?php 
        $traffic_labels = array_column($traffic_stats, 'label');
        $traffic_data = array_column($traffic_stats, 'count');
        ?>
        const trafficCtx = document.getElementById('trafficChart').getContext('2d');
        new Chart(trafficCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($traffic_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($traffic_data); ?>,
                    backgroundColor: [
                        '#10b981',
                        '#2563eb',
                        '#f59e0b'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Monthly Chart
        <?php 
        if (count($monthly_stats) > 0) {
            $monthly_labels = array_reverse(array_column($monthly_stats, 'month_label'));
            $monthly_data = array_reverse(array_column($monthly_stats, 'count'));
        ?>
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($monthly_labels); ?>,
                datasets: [{
                    label: 'Number of Trips',
                    data: <?php echo json_encode($monthly_data); ?>,
                    backgroundColor: '#2563eb',
                    borderColor: '#1e40af',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        <?php } ?>
    </script>
</body>
</html>
