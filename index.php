<?php
require_once 'config.php';

$db = Database::getInstance();

// Get statistics using PDO
$total_experiences = $db->getTotalExperiences();
$total_km = $db->getTotalKilometers();
$total_users = $db->getTotalUsers();
$recent_experiences = $db->getRecentExperiences(30);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervised Driving Experience - Home</title>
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
                <nav aria-label="Main navigation">
                    <ul>
                        <li><a href="index.php" class="active">Home</a></li>
                        <li><a href="add_experience.php">Add Experience</a></li>
                        <li><a href="view_experiences.php">View All</a></li>
                        <li><a href="statistics.php">Statistics</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <header class="card-header">
                <h2>Dashboard Overview</h2>
            </header>
            
            <div class="stats-grid">
                <article class="stat-card">
                    <div class="value"><?php echo $total_experiences; ?></div>
                    <div class="label">Total Experiences</div>
                </article>
                
                <article class="stat-card">
                    <div class="value"><?php echo number_format($total_km); ?> km</div>
                    <div class="label">Total Distance</div>
                </article>
                
                <article class="stat-card">
                    <div class="value"><?php echo $total_users; ?></div>
                    <div class="label">Active Users</div>
                </article>
                
                <article class="stat-card">
                    <div class="value"><?php echo $recent_experiences; ?></div>
                    <div class="label">Last 30 Days</div>
                </article>
            </div>
        </section>

        <section class="feature-grid">
            <article class="feature-card">
                <h3>Add New Experience</h3>
                <p>Record your driving session with details like weather, road type, traffic conditions, and more.</p>
                <a href="add_experience.php" class="btn btn-primary">+ Get Started</a>
            </article>
            
            <article class="feature-card">
                <h3>View All Records</h3>
                <p>Browse through all your driving experiences with comprehensive details and filtering options.</p>
                <a href="view_experiences.php" class="btn btn-primary">View Records</a>
            </article>
            
            <article class="feature-card">
                <h3>Statistics & Reports</h3>
                <p>Analyze your driving patterns with detailed statistics, charts, and summaries by various criteria.</p>
                <a href="statistics.php" class="btn btn-primary">View Stats</a>
            </article>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Supervised Driving Experience Tracker. Designed for learning and practice by RAMAZAN HUSEYNLI CS-23.</p>
        </div>
    </footer>
</body>
</html>
