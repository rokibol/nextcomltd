<?php
class ControllerApiTokenService extends Controller {

    public function generate($args) {
        $customer_id = $args[0];  // Extract passed parameter

        $this->load->model('account/customer');

        if (!$this->model_account_customer->getCustomer($customer_id)) {
            return false;
        }

        $token = bin2hex(random_bytes(32));

        $this->db->query("DELETE FROM customer_tokens WHERE customer_id = '" . (int)$customer_id . "'");
        $this->db->query("INSERT INTO customer_tokens SET token = '" . $this->db->escape($token) . "', customer_id = '" . (int)$customer_id . "', created_at = NOW()");

        return $token;
    }

    public function validate($token) {
        $query = $this->db->query("SELECT * FROM customer_tokens WHERE token = '" . $this->db->escape($token) . "'");

        if ($query->num_rows) {
            return $query->row['customer_id'];
        }

        return false;
    }

    public function validate_token() {
        if (!isset($this->request->server['HTTP_AUTHORIZATION'])) {
            $this->response->addHeader('HTTP/1.1 401 Unauthorized');
            $this->response->setOutput(json_encode(['error' => 'Authorization header missing']));
            return false;
        }

        $authHeader = $this->request->server['HTTP_AUTHORIZATION'];
        if (strpos($authHeader, 'Bearer ') !== 0) {
            $this->response->addHeader('HTTP/1.1 401 Unauthorized');
            $this->response->setOutput(json_encode(['error' => 'Invalid authorization format']));
            return false;
        }

        $token = substr($authHeader, 7); // Extract token
        $customer_id = $this->validate($token);

        if (!$customer_id) {
            $this->response->addHeader('HTTP/1.1 401 Unauthorized');
            $this->response->setOutput(json_encode(['error' => 'Invalid or expired token']));
            return false;
        }

        return $customer_id;
    }

    public function logout($token) {
        $this->db->query("DELETE FROM customer_tokens WHERE token = '" . $this->db->escape($token) . "'");
    }
}