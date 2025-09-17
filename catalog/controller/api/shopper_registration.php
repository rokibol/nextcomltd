<?php
class ControllerApiShopperRegistration extends Controller {
	public function index() {
		$json = array();
		
		$this->load->model('company/calculation_type');
		$calculation_types = $this->model_company_calculation_type->getCalculationTypes();
		$json['calculation_types'] = $calculation_types;

		$this->load->model('localisation/country');
		$json['countries'] = $this->model_localisation_country->getCountries();
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function shoparea() {
		$json = array();
		
		$this->load->model('account/shooper');

		if (isset($this->request->post['parent_id'])) {
			$filter_parent_id = $this->request->post['parent_id'];
		} else {
			$filter_parent_id = 0;
		}

		$results = $this->model_account_shooper->getShopArea($filter_parent_id);

		foreach ($results as $result) {
			$json[] = array(
				'shopper_area_zone_id' => $result['shopper_area_zone_id'],
				'parent_id' => $result['parent_id'],
				'shopper_area_zone_name'       => strip_tags(html_entity_decode($result['shopper_area_zone_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function register_account() {
		$json = array();
		$this->load->model('account/customer');
		$this->load->model('account/shooper');

		if ((utf8_strlen(trim($this->request->post['country_id'])) < 1) || (utf8_strlen(trim($this->request->post['country_id'])) > 32)) {
			$json['error']['country_id'] = $this->language->get('error_country_id');
		}

		if ((utf8_strlen(trim($this->request->post['reference_customer_id'])) < 1) || (utf8_strlen(trim($this->request->post['reference_customer_id'])) > 32)) {
			$json['error']['reference_customer_id'] = $this->language->get('error_reference_customer_id');
		}

		if ((utf8_strlen(trim($this->request->post['introducer_customer_id'])) < 1) || (utf8_strlen(trim($this->request->post['introducer_customer_id'])) > 32)) {
			$json['error']['introducer_customer_id'] = $this->language->get('error_introducer_customer_id');
		}

		if ((utf8_strlen(trim($this->request->post['company_branch_id'])) < 1) || (utf8_strlen(trim($this->request->post['company_branch_id'])) > 32)) {
			$json['error']['company_branch_id'] = $this->language->get('error_company_branch_id');
		}

		if ((utf8_strlen(trim($this->request->post['shop_name'])) < 1) || (utf8_strlen(trim($this->request->post['shop_name'])) > 32)) {
			$json['error']['shop_name'] = $this->language->get('error_shop_name');
		}

		if ((utf8_strlen(trim($this->request->post['owner_name'])) < 1) || (utf8_strlen(trim($this->request->post['owner_name'])) > 32)) {
			$json['error']['owner_name'] = $this->language->get('error_owner_name');
		}

		if ((int)$this->request->post['hidden_shop_area_id'] <= 0) {
			$json['error']['hidden_shop_area_id'] = $this->language->get('error_hidden_shop_area_id');
		}

		if ((int)$this->request->post['calculation_type_id'] <= 0) {
			$json['error']['calculation_type_id'] = $this->language->get('error_calculation_type_id');
		}

		if((int)$this->request->post['calculation_type_id'] == 1) {
			if ((int)$this->request->post['calculation_amount'] <= 0 || (int)$this->request->post['calculation_amount'] > 99) {
				$json['error']['calculation_amount'] = $this->language->get('error_calculation_amount');
			}
		}

		if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
			$json['error']['email'] = $this->language->get('error_email');
		}

		if ($this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
			$json['error']['warning'] = $this->language->get('error_exists');
		}

		if ((utf8_strlen($this->request->post['telephone']) < 3) || (utf8_strlen($this->request->post['telephone']) > 32)) {
			$json['error']['telephone'] = $this->language->get('error_telephone');
		}

		if ((utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) < 4) || (utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) > 40)) {
			$json['error']['password'] = $this->language->get('error_password');
		}

		if ($this->request->post['confirm'] != $this->request->post['password']) {
			$json['error']['confirm'] = $this->language->get('error_confirm');
		}

		if (!isset($this->request->post['agree'])) {
			$json['error']['agree'] = $this->language->get('error_agree');
		}

		if(!$json['error']) {
			$this->model_account_shooper->addShooper($this->request->post);
			
			$json['success'] = 'Shopper registered!';
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
