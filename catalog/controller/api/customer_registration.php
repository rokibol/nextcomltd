<?php
class ControllerApiCustomerRegistration extends Controller {
	public function index() {
		$json = array();
		
		$this->load->model('localisation/country');
		$json['countries'] = $this->model_localisation_country->getCountries();
		
		if ($this->config->get('config_account_id')) {
			$this->load->model('catalog/information');

			$information_info = $this->model_catalog_information->getInformation($this->config->get('config_account_id'));
			
			if ($information_info) {
				$json['text_agree_title'] = $information_info['title'];
				$json['text_agree'] = $information_info['description'];
			} else {
				$json['text_agree_title'] = '';
				$json['text_agree'] = '';
			}
		} else {
			$json['text_agree_title'] = '';
			$json['text_agree'] = '';
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function register_account() {
		$json = array();
		$this->load->model('account/customer');

		if ((utf8_strlen(trim($this->request->post['country_id'])) < 1) || (utf8_strlen(trim($this->request->post['country_id'])) > 32)) {
			$json['error']['country_id'] = $this->language->get('error_country_id');
		}

		if ((utf8_strlen(trim($this->request->post['reference'])) < 1) || (utf8_strlen(trim($this->request->post['reference'])) > 32)) {
			$json['error']['reference_id'] = $this->language->get('error_reference_id');
		}

		if ((utf8_strlen(trim($this->request->post['firstname'])) < 1) || (utf8_strlen(trim($this->request->post['firstname'])) > 32)) {
			$json['error']['firstname'] = $this->language->get('error_firstname');
		}

		if ((utf8_strlen(trim($this->request->post['lastname'])) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 32)) {
			$json['error']['lastname'] = $this->language->get('error_lastname');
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

		$mainstatus = $this->config->get('beetc_sms_status');
		$otpverifystatus = $this->config->get('beetc_sms_otpverifystatus');
		if($mainstatus == 1 && $otpverifystatus == 1){
			if ($this->model_account_customer->getTotalCustomersByPhone($this->request->post['telephone'])) {
				$json['error']['warning'] = $this->language->get('error_telephoneexists');
			}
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
			$customer_id = $this->model_account_customer->addCustomer($this->request->post);
			// Clear any previous login attempts for unregistered accounts.
			$this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

			$json['success'] = 'Customer registered!';

			$beetc_sms_welcome_msg_status = $this->config->get('beetc_sms_welcome_msg_status');
			if($beetc_sms_welcome_msg_status == 1)
			{
				//Send Welcome sms.

				$find = array(
					'{code}'
				);
				
				$replace = array(
					'code' => $customer_id
				);

				$msg = $this->config->get('beetc_sms_welcome_msg');
				$mobilemessage = $msg[$this->config->get('config_language_id')]['otp_msg'];

				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

					$json['SMS'] = 'SMS Sent';
				}
			}
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
