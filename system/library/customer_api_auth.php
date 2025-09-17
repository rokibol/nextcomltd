<?php
class CustomerApiAuth {
    private $db;
	
	public function __construct($registry) {
		$this->db = $registry->get('db');
	}

    public function getCustomerIdFromHeader() {
        // Get Authorization header
        $headers = function_exists('apache_request_headers') ? apache_request_headers() : [];

        $authHeader = '';
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $authHeader = $value;
                break;
            }
        }

        if (!$authHeader || stripos($authHeader, 'Bearer ') !== 0) {
            return false;
        }

        $token = trim(str_ireplace('Bearer', '', $authHeader));
        $token = $this->db->escape($token);

        $query = $this->db->query("SELECT * FROM customer_tokens WHERE token = '$token'");

        if ($query->num_rows) {
            return (int)$query->row['customer_id'];
        }

        return false;
    }

    public function generate($customer_id) {
        
        $token = bin2hex(random_bytes(32));

        $this->db->query("DELETE FROM customer_tokens WHERE customer_id = '" . (int)$customer_id . "'");
        $this->db->query("INSERT INTO customer_tokens SET token = '" . $this->db->escape($token) . "', customer_id = '" . (int)$customer_id . "', created_at = NOW()");

        return $token;
    }
	
    public function logout($token) {
        $this->db->query("DELETE FROM customer_tokens WHERE token = '" . $this->db->escape($token) . "'");
    }
}