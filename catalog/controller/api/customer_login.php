<?php
class ControllerApiCustomerLogin extends Controller {
    private $error = array();

    public function index() {
        $this->load->language('api/login');
        $this->load->language('account/login');

        $json = [];

        $this->load->model('account/customer');

        $post = $this->request->post;

        if (!isset($post['email']) || !isset($post['password'])) {
            $json['error'] = 'Email and password are required';
        } else {
            $customer_info = $this->model_account_customer->getCustomerByEmail($post['email']);

            if ($customer_info && $this->validate()) {
                
                $token = $this->customer_api_auth->generate($customer_info['customer_id']);
                // Login success
                $json['success'] = 'Customer login successful';
                $json['token'] = $token;
                $json['customer'] = [
                    'customer_id' => $customer_info['customer_id'],
                    'customer_group_id' => $customer_info['customer_group_id'],
                    'firstname'   => $customer_info['firstname'],
                    'lastname'    => $customer_info['lastname'],
                    'email'       => $customer_info['email'],
                ];
            } else {
                $json['error'] = $this->error;
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    protected function validate() {
		// Check how many login attempts have been made.
		$login_user_name_value = $this->request->post['email'];

		if (!filter_var($login_user_name_value, FILTER_VALIDATE_EMAIL)) {
			$login_user_name_value = $login_user_name_value . '@gmail.com';
		}
		
		$login_info = $this->model_account_customer->getLoginAttempts($login_user_name_value);

		if ($login_info && ($login_info['total'] >= $this->config->get('config_login_attempts')) && strtotime('-1 hour') < strtotime($login_info['date_modified'])) {
			$this->error['warning'] = $this->language->get('error_attempts');
		}

		// Check if customer has been approved.
		$customer_info = $this->model_account_customer->getCustomerByEmail($login_user_name_value);

		if ($customer_info && !$customer_info['status']) {
			$this->error['warning'] = $this->language->get('error_approved');
		}

		if (!$this->error) {
			if (!$this->customer->login($login_user_name_value, $this->request->post['password'])) {
				$this->error['warning'] = $this->language->get('error_login');

				$this->model_account_customer->addLoginAttempt($login_user_name_value);
			} else {
				$this->model_account_customer->deleteLoginAttempts($login_user_name_value);
			}
		}

		return !$this->error;
	}
}