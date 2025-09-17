<?php
class ControllerApiCustomerUpayRegistration extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/upay_register');
			
			$my_upay_numbers = $this->model_account_upay_register->getUpayNumbersByCustomerId($customer_id);
			$json['my_upay_numbers'] = $my_upay_numbers;
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function add_upay_number() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/upay_register');
			
			if ((utf8_strlen(html_entity_decode($this->request->post['upay_number'], ENT_QUOTES, 'UTF-8')) != 11)) {
				$json['error'] = $this->language->get('error_upay_number');
			} else if (!$this->isNumberStartWith01($this->request->post['upay_number'])) {
				$json['error'] = $this->language->get('error_upay_number');
			} else if ((utf8_strlen(html_entity_decode($this->request->post['upay_number'], ENT_QUOTES, 'UTF-8')) == 11)) {
				$is_validated = $this->validate_10_digit_number((int)$this->request->post['upay_number']);
				if(!$is_validated) {
					$json['error'] = $this->language->get('error_upay_number');
				} else {
					if($this->model_account_upay_register->isExistsNumberButDifferentCustomer($this->request->post['upay_number'])) {
						$upay_info = $this->model_account_upay_register->getInfoByNumber($this->request->post['upay_number']);

						if(count($upay_info) > 0) {
							$last_upay_info = $upay_info[0];
						}

						if($last_upay_info['status'] == '1') {
							$json['error'] = $this->language->get('error_upay_number_in_pending');
						} else if($last_upay_info['status'] == '2') {
							if($this->model_account_upay_register->isExistsNumber($this->request->post['upay_number'])) {
								$json['error'] = $this->language->get('error_upay_number');
							}
						}
					} else if($this->model_account_upay_register->isExistsNumber($this->request->post['upay_number'])) {
						$json['error'] = $this->language->get('error_upay_number');
					}
				}
			}

			if(!$json['error']) {
				$is_already_validated = $this->model_account_upay_register->addUpayNumber($this->request->post);

				if($is_already_validated) {
					$json['status'] = $this->language->get('text_success_already');
					
				} else {
					$json['status'] = $this->language->get('text_success');
				}
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	private function isNumberStartWith01($number) {
		if (substr($this->request->post['upay_number'], 0, 1) == '0' && substr($this->request->post['upay_number'], 0, 2) == '01') {
			return 1;
		} else {
			return 0;
		}
	}

	private function validate_10_digit_number($customer_code) {
		$is_validated = false;
		$check_1 = false; $check_2 = false; $check_3 = false; $check_4 = false; $check_5 = false;
		if(ctype_digit($customer_code)) {
			$check_1 = true;
		}

		if(preg_match('/^[0-9]+$/', $customer_code)) {
			$check_2 = true;
		}

		if(is_numeric($customer_code)) {
			$check_3 = true;
		}

		if(filter_var($customer_code, FILTER_VALIDATE_INT) !== false) {
			$check_4 = true;
		}

		if (strspn($customer_code, '0123456789') == strlen($customer_code)) {
			$check_5 = true;
		}

		$is_validated = $check_1 && $check_2 && $check_3 && $check_4 && $check_5;
		return $is_validated;
	}

	public function delete_upay_number_from_all_customer() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			if ((utf8_strlen(html_entity_decode($this->request->post['upay_number_del'], ENT_QUOTES, 'UTF-8')) != 11)) {
				$json['error'] = $this->language->get('error_upay_number');
			}

			if(!$json['error']) {
				$this->load->model('account/upay_register');
				$this->model_account_upay_register->deleteUpayNumberByCustomer($this->request->post['upay_number_del']);
				
				$json['status'] = "Success";
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function delete_upay_number_single_customer() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			if ((utf8_strlen(html_entity_decode($this->request->post['upay_number_id_del'], ENT_QUOTES, 'UTF-8')) != 11)) {
				$json['error'] = $this->language->get('error_upay_number_id');
			}

			if(!$json['error']) {
				$this->load->model('account/upay_register');
				$this->model_account_upay_register->deleteUpayNumberByCustomerID($this->request->post['upay_number_id_del']);
				
				$json['status'] = "Success";
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
