<?php
/**
 * Class DrivingExperience
 */
class DrivingExperience {
    private $id_experience;
    private $date;
    private $starting_time;
    private $end_time;
    private $mileage;
    private $id_user;
    private $id_start_location;
    private $id_end_location;
    private $id_timeofday;
    private $id_traffic;
    private $id_weather;
    private $id_road_type;
    private $id_vehicle_type;

    // Constructor
    public function __construct($data = []) {
        if (!empty($data)) {
            $this->id_experience = $data['id_experience'] ?? null;
            $this->date = $data['date'] ?? null;
            $this->starting_time = $data['starting_time'] ?? null;
            $this->end_time = $data['end_time'] ?? null;
            $this->mileage = $data['mileage'] ?? 0;
            $this->id_user = $data['id_user'] ?? null;
            $this->id_start_location = $data['id_start_location'] ?? null;
            $this->id_end_location = $data['id_end_location'] ?? null;
            $this->id_timeofday = $data['id_timeofday'] ?? null;
            $this->id_traffic = $data['id_traffic'] ?? null;
            $this->id_weather = $data['id_weather'] ?? null;
            $this->id_road_type = $data['id_road_type'] ?? null;
            $this->id_vehicle_type = $data['id_vehicle_type'] ?? null;
        }
    }

    // Getters
    public function getId() { return $this->id_experience; }
    public function getDate() { return $this->date; }
    public function getStartingTime() { return $this->starting_time; }
    public function getEndTime() { return $this->end_time; }
    public function getMileage() { return $this->mileage; }
    public function getUserId() { return $this->id_user; }
    public function getStartLocationId() { return $this->id_start_location; }
    public function getEndLocationId() { return $this->id_end_location; }
    public function getTimeOfDayId() { return $this->id_timeofday; }
    public function getTrafficId() { return $this->id_traffic; }
    public function getWeatherId() { return $this->id_weather; }
    public function getRoadTypeId() { return $this->id_road_type; }
    public function getVehicleTypeId() { return $this->id_vehicle_type; }

    // Setters
    public function setDate($date) { $this->date = $date; }
    public function setStartingTime($time) { $this->starting_time = $time; }
    public function setEndTime($time) { $this->end_time = $time; }
    public function setMileage($mileage) { $this->mileage = intval($mileage); }
    public function setUserId($id) { $this->id_user = intval($id); }
    public function setStartLocationId($id) { $this->id_start_location = intval($id); }
    public function setEndLocationId($id) { $this->id_end_location = intval($id); }
    public function setTimeOfDayId($id) { $this->id_timeofday = intval($id); }
    public function setTrafficId($id) { $this->id_traffic = intval($id); }
    public function setWeatherId($id) { $this->id_weather = intval($id); }
    public function setRoadTypeId($id) { $this->id_road_type = intval($id); }
    public function setVehicleTypeId($id) { $this->id_vehicle_type = intval($id); }

    // Calculate duration
    public function getDuration() {
        if ($this->starting_time && $this->end_time) {
            $start = strtotime($this->starting_time);
            $end = strtotime($this->end_time);
            $diff = $end - $start;
            $hours = floor($diff / 3600);
            $minutes = floor(($diff % 3600) / 60);
            return sprintf("%02d:%02d", $hours, $minutes);
        }
        return "00:00";
    }

    // Validate data
    public function validate() {
        $errors = [];
        
        if (empty($this->date)) {
            $errors[] = "Date is required";
        }
        
        if (empty($this->starting_time)) {
            $errors[] = "Starting time is required";
        }
        
        if (empty($this->end_time)) {
            $errors[] = "End time is required";
        }
        
        if ($this->starting_time && $this->end_time && strtotime($this->end_time) <= strtotime($this->starting_time)) {
            $errors[] = "End time must be after starting time";
        }
        
        if ($this->mileage <= 0) {
            $errors[] = "Mileage must be greater than 0";
        }
        
        return $errors;
    }

    // Convert to array
    public function toArray() {
        return [
            'id_experience' => $this->id_experience,
            'date' => $this->date,
            'starting_time' => $this->starting_time,
            'end_time' => $this->end_time,
            'mileage' => $this->mileage,
            'id_user' => $this->id_user,
            'id_start_location' => $this->id_start_location,
            'id_end_location' => $this->id_end_location,
            'id_timeofday' => $this->id_timeofday,
            'id_traffic' => $this->id_traffic,
            'id_weather' => $this->id_weather,
            'id_road_type' => $this->id_road_type,
            'id_vehicle_type' => $this->id_vehicle_type
        ];
    }
}
