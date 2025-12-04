<?php
include_once '../config/db.php';

class ServiceController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllServices() {
        $query = "CALL sp_get_all_services()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getServiceById($id) {
        $query = "CALL sp_get_service_by_id(:id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createService($title, $description, $price, $image_url) {
        $query = "CALL sp_create_service(:title, :description, :price, :image_url)";
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $title = htmlspecialchars(strip_tags($title));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $image_url = htmlspecialchars(strip_tags($image_url));

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image_url', $image_url);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateService($id, $title, $description, $price, $image_url) {
        $query = "CALL sp_update_service(:id, :title, :description, :price, :image_url)";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $id = htmlspecialchars(strip_tags($id));
        $title = htmlspecialchars(strip_tags($title));
        $description = htmlspecialchars(strip_tags($description));
        $price = htmlspecialchars(strip_tags($price));
        $image_url = htmlspecialchars(strip_tags($image_url));

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image_url', $image_url);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function deleteService($id) {
        $query = "CALL sp_delete_service(:id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
