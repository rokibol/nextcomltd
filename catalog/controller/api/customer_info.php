<?php
class ControllerApiCustomerInfo extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();

		if (!$customer_id) {
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->language('api/customer');

			// Customer
			
			$this->load->model('account/customer');

			$customer_info = $this->model_account_customer->getCustomer($customer_id);

			$is_club_member = $this->model_account_customer->IsClubMember($customer_id);
			
			$json['IsClubMember'] = $is_club_member;

			$rank_info = $this->model_account_customer->getCustomerRank($customer_id);

			$json['RankInfo'] = $rank_info;

			$json['customer'] = $customer_info;
			
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function edit_info() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			
			if ((utf8_strlen($this->request->post['firstname']) < 1) || (utf8_strlen(trim($this->request->post['firstname'])) > 32)) {
				$json['error'][] = $this->language->get('error_firstname');
			}

			if ((utf8_strlen($this->request->post['lastname']) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 32)) {
				$json['error'][] = $this->language->get('error_lastname');
			}

			if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
				$json['error'][] = $this->language->get('error_email');
			}

			if ((utf8_strlen($this->request->post['telephone']) < 1) || (utf8_strlen(trim($this->request->post['telephone'])) > 11)) {
				$json['error'][] = $this->language->get('error_telephone');
			}

			//Update fields.
			//firstname
			//lastname
			//email
			//telephone
			//customer_identification_number
			//nominee_identification_number
			//nominee_name
			//nominee_relation
			$this->load->model('account/customer');
			
			$is_email_exists_for_another_customer = $this->model_account_customer->emailExistsForAnotherCustomer($customer_id, $this->request->post['email']);
			if($is_email_exists_for_another_customer) {
				$json['error'][] = 'Email or phone number already exists for another customer!';
			}

			if( !$json['error'] ) {
				$this->model_account_customer->editCustomer($customer_id, $this->request->post);
				$json['success'] = 'Customer edited successfully!';
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function change_password() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			if ((utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) < 4) || (utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_password');
			}

			if ($this->request->post['confirm'] != $this->request->post['password']) {
				$json['error'][] = 'Password and confirm password does not matched!';
			}

			if(!$json['error']) {
				$this->load->model('account/customer');
				$this->model_account_customer->editPasswordById($customer_id, $this->request->post['password']);
				$json['success'] = 'Password changed successfully!';
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
