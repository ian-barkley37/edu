<?php
require_once realpath(dirname(__FILE__)) . "/Action.class.php";

class CustomerCampaigns extends Action {

    public function __construct() {
        parent::__construct('customer_campaigns');
    }

    public function insertCampaign(int $customer_id, string $email_type) {
        $stmt = $this->pdo->prepare("INSERT INTO $this->table (customer_id, email_type) VALUES (:customer_id, :email_type)");
        return $stmt->execute( array(':customer_id' => $customer_id, ':email_type' => $email_type));
    }

    // You can add more methods as needed for querying and managing campaign data.

    public function getCustomersNotSentCampaign(string $email_type, int $limit = 10) {
        // Fetch a list of customer IDs who have already received the campaign
        $stmt = $this->pdo->prepare("SELECT customer_id FROM $this->table WHERE email_type = :email_type");
        $stmt->execute(array(':email_type' => $email_type));
        $sentCustomerIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // If there are no sent customer IDs, set a default value to avoid SQL error
        if (empty($sentCustomerIds)) {
            $sentCustomerIds = [0];
        }

        // Use the Customers class to fetch customers who have not been sent the campaign yet
        $customers = new Customers();

        // Directly injecting the $limit after ensuring it's an integer.
        // Note: Using intval() for added safety.
        $query = "SELECT * FROM customers WHERE id NOT IN (" . implode(',', $sentCustomerIds) . ") LIMIT " . intval($limit);

        return $customers->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}
