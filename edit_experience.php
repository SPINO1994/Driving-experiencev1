<?php
require_once 'config.php';

$db = Database::getInstance();
$success_message = '';
$error_message = '';
$experience = null;

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_experiences.php");
    exit();
}

$id = intval($_GET['id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $experience = new DrivingExperience([
        'id_experience' => $id,
        'date' => $_POST['date'] ?? '',
        'starting_time' => $_POST['starting_time'] ?? '',
        'end_time' => $_POST['end_time'] ?? '',
        'mileage' => $_POST['mileage'] ?? 0,
        'id_user' => $_POST['id_user'] ?? 0,
        'id_start_location' => $_POST['id_start_location'] ?? 0,
        'id_end_location' => $_POST['id_end_location'] ?? 0,
        'id_timeofday' => $_POST['id_timeofday'] ?? 0,
        'id_traffic' => $_POST['id_traffic'] ?? 0,
        'id_weather' => $_POST['id_weather'] ?? 0,
        'id_road_type' => $_POST['id_road_type'] ?? 0,
        'id_vehicle_type' => $_POST['id_vehicle_type'] ?? 0
    ]);
    
    // Validate
    $errors = $experience->validate();
    
    if (empty($errors)) {
        try {
            if ($db->updateExperience($experience)) {
                $_SESSION['success_message'] = "Experience updated successfully!";
                header("Location: view_experiences.php");
                exit();
            } else {
                $error_message = "Error updating driving experience.";
            }
        } catch (Exception $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
} else {
    // Load existing experience
    $experience = $db->getExperienceById($id);
    
    if (!$experience) {
        $_SESSION['error_message'] = "Experience not found.";
        header("Location: view_experiences.php");
        exit();
    }
}

// Fetch dropdown data using PDO
$users = $db->getAllUsers();
$locations = $db->getAllLocations();
$times_of_day = $db->getAllTimesOfDay();
$traffic_conditions = $db->getAllTrafficConditions();
$weather_conditions = $db->getAllWeatherConditions();
$road_types = $db->getAllRoadTypes();
$vehicle_types = $db->getAllVehicleTypes();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Driving Experience</title>
    <link rel="stylesheet" href="styles.css">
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
                <h2>Edit Driving Experience</h2>
            </header>

            <?php if ($success_message): ?>
                <div class="alert alert-success" role="alert">
                    <span><?php echo sanitize($success_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error" role="alert">
                    <span><?php echo $error_message; ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>
                <div class="form-grid">
                    <!-- User Selection -->
                    <div class="form-group">
                        <label for="id_user">
                            Driver <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_user" id="id_user" class="form-control" required aria-required="true">
                            <option value="">Select a driver</option>
                            <?php foreach($users as $user): ?>
                                <option value="<?php echo $user['id_user']; ?>" 
                                    <?php echo ($experience->getUserId() == $user['id_user']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($user['user_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="form-group">
                        <label for="date">
                            Date <span class="required" aria-label="required">*</span>
                        </label>
                        <input type="date" name="date" id="date" class="form-control" 
                               value="<?php echo sanitize($experience->getDate()); ?>" 
                               required max="<?php echo date('Y-m-d'); ?>" 
                               placeholder="Select date" aria-required="true">
                    </div>

                    <!-- Starting Time -->
                    <div class="form-group">
                        <label for="starting_time">
                            Starting Time <span class="required" aria-label="required">*</span>
                        </label>
                        <input type="time" name="starting_time" id="starting_time" class="form-control" 
                               value="<?php echo sanitize($experience->getStartingTime()); ?>"
                               required placeholder="HH:MM" aria-required="true">
                    </div>

                    <!-- End Time -->
                    <div class="form-group">
                        <label for="end_time">
                            End Time <span class="required" aria-label="required">*</span>
                        </label>
                        <input type="time" name="end_time" id="end_time" class="form-control" 
                               value="<?php echo sanitize($experience->getEndTime()); ?>"
                               required placeholder="HH:MM" aria-required="true">
                    </div>

                    <!-- Mileage -->
                    <div class="form-group">
                        <label for="mileage">
                            Distance (km) <span class="required" aria-label="required">*</span>
                        </label>
                        <input type="number" name="mileage" id="mileage" class="form-control" 
                               value="<?php echo $experience->getMileage(); ?>"
                               min="1" max="1000" step="1" placeholder="Enter kilometers driven" 
                               required aria-required="true">
                    </div>

                    <!-- Time of Day -->
                    <div class="form-group">
                        <label for="id_timeofday">
                            Time of Day <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_timeofday" id="id_timeofday" class="form-control" required aria-required="true">
                            <option value="">Select time of day</option>
                            <?php foreach($times_of_day as $time): ?>
                                <option value="<?php echo $time['id_timeofday']; ?>"
                                    <?php echo ($experience->getTimeOfDayId() == $time['id_timeofday']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($time['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Start Location -->
                    <div class="form-group">
                        <label for="id_start_location">
                            Starting Location <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_start_location" id="id_start_location" class="form-control" required aria-required="true">
                            <option value="">Select starting location</option>
                            <?php foreach($locations as $location): ?>
                                <option value="<?php echo $location['id_location']; ?>"
                                    <?php echo ($experience->getStartLocationId() == $location['id_location']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($location['location_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- End Location -->
                    <div class="form-group">
                        <label for="id_end_location">
                            Ending Location <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_end_location" id="id_end_location" class="form-control" required aria-required="true">
                            <option value="">Select ending location</option>
                            <?php foreach($locations as $location): ?>
                                <option value="<?php echo $location['id_location']; ?>"
                                    <?php echo ($experience->getEndLocationId() == $location['id_location']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($location['location_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Weather Conditions -->
                    <div class="form-group">
                        <label for="id_weather">
                            Weather <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_weather" id="id_weather" class="form-control" required aria-required="true">
                            <option value="">Select weather condition</option>
                            <?php foreach($weather_conditions as $weather): ?>
                                <option value="<?php echo $weather['id_weather']; ?>"
                                    <?php echo ($experience->getWeatherId() == $weather['id_weather']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($weather['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Traffic Conditions -->
                    <div class="form-group">
                        <label for="id_traffic">
                            Traffic <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_traffic" id="id_traffic" class="form-control" required aria-required="true">
                            <option value="">Select traffic level</option>
                            <?php foreach($traffic_conditions as $traffic): ?>
                                <option value="<?php echo $traffic['id_traffic']; ?>"
                                    <?php echo ($experience->getTrafficId() == $traffic['id_traffic']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($traffic['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Road Type -->
                    <div class="form-group">
                        <label for="id_road_type">
                            Road Type <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_road_type" id="id_road_type" class="form-control" required aria-required="true">
                            <option value="">Select road type</option>
                            <?php foreach($road_types as $road): ?>
                                <option value="<?php echo $road['id_road_type']; ?>"
                                    <?php echo ($experience->getRoadTypeId() == $road['id_road_type']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($road['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Vehicle Type -->
                    <div class="form-group">
                        <label for="id_vehicle_type">
                            Vehicle Type <span class="required" aria-label="required">*</span>
                        </label>
                        <select name="id_vehicle_type" id="id_vehicle_type" class="form-control" required aria-required="true">
                            <option value="">Select vehicle type</option>
                            <?php foreach($vehicle_types as $vehicle): ?>
                                <option value="<?php echo $vehicle['id_vehicle_type']; ?>"
                                    <?php echo ($experience->getVehicleTypeId() == $vehicle['id_vehicle_type']) ? 'selected' : ''; ?>>
                                    <?php echo sanitize($vehicle['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-success">
                        <span>Save Changes</span>
                    </button>
                    <a href="view_experiences.php" class="btn btn-primary">
                        <span>Cancel</span>
                    </a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Supervised Driving Experience Tracker. Designed for learning and practice.</p>
        </div>
    </footer>

    <script>
        // Auto-calculate duration when times are entered
        document.getElementById('starting_time').addEventListener('change', calculateDuration);
        document.getElementById('end_time').addEventListener('change', calculateDuration);

        function calculateDuration() {
            const start = document.getElementById('starting_time').value;
            const end = document.getElementById('end_time').value;
            
            if (start && end) {
                const startTime = new Date('2000-01-01 ' + start);
                const endTime = new Date('2000-01-01 ' + end);
                
                if (endTime <= startTime) {
                    alert('End time must be after starting time!');
                    document.getElementById('end_time').value = '';
                }
            }
        }
    </script>
</body>
</html>
