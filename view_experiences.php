<?php
require_once 'config.php';

$db = Database::getInstance();

// Function to get weather emoji
function getWeatherEmoji($weather) {
    $weather_lower = strtolower($weather);
    
    if (strpos($weather_lower, 'sunny') !== false || strpos($weather_lower, 'clear') !== false) {
        return '☀️';
    } elseif (strpos($weather_lower, 'rain') !== false) {
        return '🌧️';
    } elseif (strpos($weather_lower, 'snow') !== false) {
        return '❄️';
    } elseif (strpos($weather_lower, 'cloud') !== false) {
        return '☁️';
    } elseif (strpos($weather_lower, 'storm') !== false || strpos($weather_lower, 'thunder') !== false) {
        return '⛈️';
    } elseif (strpos($weather_lower, 'fog') !== false) {
        return '🌫️';
    } elseif (strpos($weather_lower, 'wind') !== false) {
        return '💨';
    }
    
    return '🌤️'; // Default partly cloudy
}

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        if ($db->deleteExperience($id)) {
            $_SESSION['success_message'] = "Experience deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Failed to delete experience.";
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
    }
    header("Location: view_experiences.php");
    exit();
}

// Get all driving experiences with JOIN
$experiences = $db->getAllExperiences();
$total_km = array_sum(array_column($experiences, 'mileage'));

// Get success/error messages from session
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Experiences</title>
    <link rel="stylesheet" href="styles.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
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
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="add_experience.php">Add Experience</a></li>
                        <li><a href="view_experiences.php" class="active">View All</a></li>
                        <li><a href="statistics.php">Statistics</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <header class="card-header">
                <h2>All Driving Experiences</h2>
            </header>

            <?php if ($success_message): ?>
                <div class="alert alert-success" role="alert">
                    <span><?php echo sanitize($success_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error" role="alert">
                    <span><?php echo sanitize($error_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if (count($experiences) > 0): ?>
                <div class="alert alert-info" role="status">
                    <span><strong>Total Records:</strong> <?php echo count($experiences); ?> | 
                    <strong>Total Distance:</strong> <?php echo number_format($total_km); ?> km</span>
                </div>

                <div class="table-container">
                    <table id="experiencesTable" class="display responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Driver</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>Duration</th>
                                <th>Distance (km)</th>
                                <th>Route</th>
                                <th>Weather</th>
                                <th>Traffic</th>
                                <th>Road Type</th>
                                <th>Vehicle</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($experiences as $row): 
                                $anonymized_id = anonymizeId('experience', $row['id_experience']);
                            ?>
                                <tr>
                                    <td><?php echo sanitize($anonymized_id); ?></td>
                                    <td>
                                        <strong><?php echo sanitize($row['user_name']); ?></strong>
                                    </td>
                                    <td data-order="<?php echo $row['date']; ?>">
                                        <?php echo date('M d, Y', strtotime($row['date'])); ?>
                                    </td>
                                    <td>
                                        <?php echo date('g:i A', strtotime($row['starting_time'])); ?><br>
                                        <small style="color: var(--text-secondary);">
                                            <?php echo sanitize($row['time_of_day']); ?>
                                        </small>
                                    </td>
                                    <td><?php echo $row['duration']; ?></td>
                                    <td>
                                        <strong><?php echo number_format($row['mileage']); ?></strong>
                                    </td>
                                    <td>
                                        <?php echo sanitize($row['start_location']); ?>
                                        <br>
                                        <small style="color: var(--text-secondary);">→ 
                                        <?php echo sanitize($row['end_location']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">
                                            <?php echo getWeatherEmoji($row['weather']) . ' ' . sanitize($row['weather']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $row['traffic'] === 'Light' ? 'badge-success' : 
                                                ($row['traffic'] === 'Heavy' ? 'badge-warning' : 'badge-primary'); 
                                        ?>">
                                            <?php echo sanitize($row['traffic']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo sanitize($row['road_type']); ?></td>
                                    <td><?php echo sanitize($row['vehicle_type']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_experience.php?id=<?php echo $row['id_experience']; ?>" 
                                               class="btn btn-sm btn-primary" title="Edit">
                                                Edit
                                            </a>
                                            <a href="view_experiences.php?delete=<?php echo $row['id_experience']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this experience?');"
                                               title="Delete">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="btn-group">
                    <a href="add_experience.php" class="btn btn-success">
                        <span>+ Add New Experience</span>
                    </a>
                    <a href="statistics.php" class="btn btn-primary">
                        <span>View Statistics</span>
                    </a>
                </div>

            <?php else: ?>
                <div class="empty-state">
                    <h3>No Driving Experiences Yet</h3>
                    <p>Start tracking your supervised driving by adding your first experience!</p>
                    <br>
                    <a href="add_experience.php" class="btn btn-success">
                        <span>+ Add Your First Experience</span>
                    </a>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Supervised Driving Experience Tracker. Designed for learning and practice.</p>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            $('#experiencesTable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[2, 'desc']], // Sort by date descending
                columnDefs: [
                    { orderable: false, targets: [11] } // Disable sorting on Actions column
                ],
                language: {
                    search: "Filter records:",
                    lengthMenu: "Show _MENU_ entries per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ experiences",
                    infoEmpty: "No experiences found",
                    infoFiltered: "(filtered from _MAX_ total experiences)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
        });
    </script>
</body>
</html>
