<?php
include_once '../config/db.php';

class OrderController
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createOrder($service_id, $customer_name, $email)
    {
        $query = "CALL sp_create_order(:service_id, :customer_name, :email)";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $service_id = htmlspecialchars(strip_tags($service_id));
        $customer_name = htmlspecialchars(strip_tags($customer_name));
        $email = htmlspecialchars(strip_tags($email));

        $stmt->bindParam(':service_id', $service_id);
        $stmt->bindParam(':customer_name', $customer_name);
        $stmt->bindParam(':email', $email);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
