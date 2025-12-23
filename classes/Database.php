<?php
/**
 * Class Database
 * Handles all database operations using PDO
 */
class Database {
    private $pdo;
    private static $instance = null;

    // Database configuration
    private const DB_HOST = 'mysql-ramazan.alwaysdata.net';
    private const DB_USER = 'ramazan_ramazan1';
    private const DB_PASS = 'Ramazan123';
    private const DB_NAME = 'ramazan_drivingexperiencerh';

    // Private constructor for singleton pattern
    private function __construct() {
        try {
            $dsn = "mysql:host=" . self::DB_HOST . ";dbname=" . self::DB_NAME . ";charset=utf8mb4";
            $this->pdo = new PDO($dsn, self::DB_USER, self::DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Get singleton instance
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Get PDO connection
    public function getConnection() {
        return $this->pdo;
    }

    // Insert driving experience
    public function insertExperience(DrivingExperience $experience) {
        $sql = "INSERT INTO Driving_Experience (date, starting_time, end_time, mileage, id_user, 
                id_start_location, id_end_location, id_timeofday, id_traffic, id_weather, 
                id_road_type, id_vehicle_type) 
                VALUES (:date, :starting_time, :end_time, :mileage, :id_user, 
                :id_start_location, :id_end_location, :id_timeofday, :id_traffic, :id_weather, 
                :id_road_type, :id_vehicle_type)";
        
        $stmt = $this->pdo->prepare($sql);
        $data = $experience->toArray();
        unset($data['id_experience']); // Remove ID for insert
        
        return $stmt->execute($data);
    }

    // Update driving experience
    public function updateExperience(DrivingExperience $experience) {
        $sql = "UPDATE Driving_Experience SET 
                date = :date, 
                starting_time = :starting_time, 
                end_time = :end_time, 
                mileage = :mileage, 
                id_user = :id_user, 
                id_start_location = :id_start_location, 
                id_end_location = :id_end_location, 
                id_timeofday = :id_timeofday, 
                id_traffic = :id_traffic, 
                id_weather = :id_weather, 
                id_road_type = :id_road_type, 
                id_vehicle_type = :id_vehicle_type
                WHERE id_experience = :id_experience";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($experience->toArray());
    }

    // Delete driving experience
    public function deleteExperience($id) {
        $sql = "DELETE FROM Driving_Experience WHERE id_experience = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Get all driving experiences with JOIN
    public function getAllExperiences() {
        $sql = "SELECT 
            de.id_experience,
            de.date,
            de.starting_time,
            de.end_time,
            de.mileage,
            u.user_name,
            sl.location_name as start_location,
            el.location_name as end_location,
            tod.label as time_of_day,
            tc.label as traffic,
            wc.label as weather,
            rt.label as road_type,
            vt.label as vehicle_type,
            TIMEDIFF(de.end_time, de.starting_time) as duration
        FROM Driving_Experience de
        JOIN users u ON de.id_user = u.id_user
        JOIN location sl ON de.id_start_location = sl.id_location
        JOIN location el ON de.id_end_location = el.id_location
        JOIN Time_Of_Day tod ON de.id_timeofday = tod.id_timeofday
        JOIN Traffic_Conditions tc ON de.id_traffic = tc.id_traffic
        JOIN Weather_Conditions wc ON de.id_weather = wc.id_weather
        JOIN Road_Types rt ON de.id_road_type = rt.id_road_type
        JOIN Vehicle_Type vt ON de.id_vehicle_type = vt.id_vehicle_type
        ORDER BY de.date DESC, de.starting_time DESC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get single experience by ID
    public function getExperienceById($id) {
        $sql = "SELECT * FROM Driving_Experience WHERE id_experience = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch();
        
        return $data ? new DrivingExperience($data) : null;
    }

    // Get all users
    public function getAllUsers() {
        $sql = "SELECT id_user, user_name FROM users ORDER BY user_name";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all locations
    public function getAllLocations() {
        $sql = "SELECT id_location, location_name FROM location ORDER BY location_name";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all times of day
    public function getAllTimesOfDay() {
        $sql = "SELECT id_timeofday, label FROM Time_Of_Day ORDER BY id_timeofday";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all traffic conditions
    public function getAllTrafficConditions() {
        $sql = "SELECT id_traffic, label FROM Traffic_Conditions ORDER BY id_traffic";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all weather conditions
    public function getAllWeatherConditions() {
        $sql = "SELECT id_weather, label FROM Weather_Conditions ORDER BY id_weather";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all road types
    public function getAllRoadTypes() {
        $sql = "SELECT id_road_type, label FROM Road_Types ORDER BY label";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get all vehicle types
    public function getAllVehicleTypes() {
        $sql = "SELECT id_vehicle_type, label FROM Vehicle_Type ORDER BY label";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Get statistics
    public function getTotalExperiences() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Driving_Experience");
        return $stmt->fetch()['total'];
    }

    public function getTotalKilometers() {
        $stmt = $this->pdo->query("SELECT SUM(mileage) as total_km FROM Driving_Experience");
        return $stmt->fetch()['total_km'] ?? 0;
    }

    public function getTotalUsers() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM users");
        return $stmt->fetch()['total'];
    }

    public function getRecentExperiences($days = 30) {
        $sql = "SELECT COUNT(*) as recent FROM Driving_Experience 
                WHERE date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch()['recent'];
    }
}
