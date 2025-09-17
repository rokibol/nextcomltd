<?php
class ControllerAccountRegister extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if ($this->customer->isLogged()) {
			if($mobile_session) {
				$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/account', '', true));
			}
		}

		$this->load->language('account/register');

		$this->document->setTitle($this->language->get('heading_title'));

		$mainstatus = $this->config->get('beetc_sms_status');
		$beetc_sms_registration_status = $this->config->get('beetc_sms_registration_status');

		$data['mainstatus'] = $mainstatus;
		$data['beetc_sms_registration_status'] = $beetc_sms_registration_status;

		//$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		//$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment-with-locales.min.js');
		//$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		//$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');

		$this->load->model('account/customer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$customer_id = $this->model_account_customer->addCustomer($this->request->post);

			unset($this->session->data['otpcode']);
			unset($this->session->data['customernumber']);

			// Clear any previous login attempts for unregistered accounts.
			$this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

			$this->customer->login($this->request->post['email'], $this->request->post['password']);

			unset($this->session->data['guest']);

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
				}
			}

			//This SMS send is tightly coupled with sending the OTP Message.
			$beetc_sms_registration_status = $this->config->get('beetc_sms_registration_status');
			if($beetc_sms_registration_status == 1)
			{
				//Send approved sms.

				$find = array(
					'{code}'
				);
				
				$replace = array(
					'code' => $customer_id
				);

				$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $this->config->get('beetc_sms_registrtion_approval')))));
				$mobilemessage = str_replace(' ',' ',$mobilemessage);

				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);
				}
			}

			if($mobile_session) {
				$this->response->redirect($this->url->link('account/success', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/success'));
			}
		}

		$data['beetc_sms_reg_button_otpverify'] = $this->config->get('beetc_sms_reg_button_otpverify');
		$data['beetc_sms_reg_button_resend'] = $this->config->get('beetc_sms_reg_button_resend');

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/account', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_register'),
			'href' => $this->url->link('account/register', '', true)
		);

		if($mobile_session) {
			$data['text_account_already'] = sprintf($this->language->get('text_account_already'), $this->url->link('account/login', 'mobile_session=1', true));
		} else {
			$data['text_account_already'] = sprintf($this->language->get('text_account_already'), $this->url->link('account/login', '', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['country'])) {
			$data['error_country'] = $this->error['country'];
		} else {
			$data['error_country'] = '';
		}

		if (isset($this->error['firstname'])) {
			$data['error_firstname'] = $this->error['firstname'];
		} else {
			$data['error_firstname'] = '';
		}

		if (isset($this->error['lastname'])) {
			$data['error_lastname'] = $this->error['lastname'];
		} else {
			$data['error_lastname'] = '';
		}

		if (isset($this->error['email'])) {
			$data['error_email'] = $this->error['email'];
		} else {
			$data['error_email'] = '';
		}

		if (isset($this->error['telephone'])) {
			$data['error_telephone'] = $this->error['telephone'];
		} else {
			$data['error_telephone'] = '';
		}

		if (isset($this->error['custom_field'])) {
			$data['error_custom_field'] = $this->error['custom_field'];
		} else {
			$data['error_custom_field'] = array();
		}

		if (isset($this->error['password'])) {
			$data['error_password'] = $this->error['password'];
		} else {
			$data['error_password'] = '';
		}

		if (isset($this->error['confirm'])) {
			$data['error_confirm'] = $this->error['confirm'];
		} else {
			$data['error_confirm'] = '';
		}

		$this->load->model('localisation/country');

		$data['countries'] = $this->model_localisation_country->getCountries();

		if($mobile_session) {
			$data['action'] = $this->url->link('account/register', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/register', '', true);
		}

		$data['customer_groups'] = array();

		if (is_array($this->config->get('config_customer_group_display'))) {
			$this->load->model('account/customer_group');

			$customer_groups = $this->model_account_customer_group->getCustomerGroups();

			foreach ($customer_groups as $customer_group) {
				if (in_array($customer_group['customer_group_id'], $this->config->get('config_customer_group_display'))) {
					$data['customer_groups'][] = $customer_group;
				}
			}
		}

		if (isset($this->request->post['customer_group_id'])) {
			$data['customer_group_id'] = $this->request->post['customer_group_id'];
		} else {
			$data['customer_group_id'] = $this->config->get('config_customer_group_id');
		}

		if (isset($this->request->post['reference'])) {
			$data['reference'] = $this->request->post['reference'];
		} else {
			$data['reference'] = '';
		}

		if(isset($this->request->get['ref']) && ((int)$this->request->get['ref']) > 0) {
			$ref_customer_info = $this->model_account_customer->getCustomer((int)$this->request->get['ref']);
			if($ref_customer_info && $ref_customer_info['customer_id'] > 0) {
				$data['reference'] = $ref_customer_info['customer_id'];
				$data['reference_customer_name'] = $ref_customer_info['firstname'] . ' ' . $ref_customer_info['lastname'];
			}
		}

		if(isset($this->request->get['amp;ref']) && ((int)$this->request->get['amp;ref']) > 0) {
			$ref_customer_info = $this->model_account_customer->getCustomer((int)$this->request->get['amp;ref']);
			if($ref_customer_info && $ref_customer_info['customer_id'] > 0) {
				$data['reference'] = $ref_customer_info['customer_id'];
				$data['reference_customer_name'] = $ref_customer_info['firstname'] . ' ' . $ref_customer_info['lastname'];
			}
		}

		if (isset($this->request->post['firstname'])) {
			$data['firstname'] = $this->request->post['firstname'];
		} else {
			$data['firstname'] = '';
		}

		if (isset($this->request->post['lastname'])) {
			$data['lastname'] = $this->request->post['lastname'];
		} else {
			$data['lastname'] = '';
		}

		if (isset($this->request->post['email'])) {
			$data['email'] = $this->request->post['email'];
		} else {
			$data['email'] = '';
		}

		if (isset($this->request->post['telephone'])) {
			$data['telephone'] = $this->request->post['telephone'];
		} else {
			$data['telephone'] = '';
		}

		if (isset($this->request->post['country_id'])) {
			$data['country_id'] = (int)$this->request->post['country_id'];
		} else {
			//$data['country_id'] = $this->config->get('config_country_id');
			$data['country_id'] = 0;
		}

		// Custom Fields
		$data['custom_fields'] = array();
		
		$this->load->model('account/custom_field');
		
		$custom_fields = $this->model_account_custom_field->getCustomFields();
		
		foreach ($custom_fields as $custom_field) {
			if ($custom_field['location'] == 'account') {
				$data['custom_fields'][] = $custom_field;
			}
		}
		
		if (isset($this->request->post['custom_field']['account'])) {
			$data['register_custom_field'] = $this->request->post['custom_field']['account'];
		} else {
			$data['register_custom_field'] = array();
		}

		if (isset($this->request->post['password'])) {
			$data['password'] = $this->request->post['password'];
		} else {
			$data['password'] = '';
		}

		if (isset($this->request->post['confirm'])) {
			$data['confirm'] = $this->request->post['confirm'];
		} else {
			$data['confirm'] = '';
		}

		if (isset($this->request->post['newsletter'])) {
			$data['newsletter'] = $this->request->post['newsletter'];
		} else {
			$data['newsletter'] = '';
		}

		// Captcha
		if ($this->config->get('captcha_' . $this->config->get('config_captcha') . '_status') && in_array('register', (array)$this->config->get('config_captcha_page'))) {
			$data['captcha'] = $this->load->controller('extension/captcha/' . $this->config->get('config_captcha'), $this->error);
		} else {
			$data['captcha'] = '';
		}

		if ($this->config->get('config_account_id')) {
			$this->load->model('catalog/information');

			$information_info = $this->model_catalog_information->getInformation($this->config->get('config_account_id'));

			if ($information_info) {
				$data['text_agree'] = sprintf($this->language->get('text_agree'), $this->url->link('information/information/agree', 'information_id=' . $this->config->get('config_account_id'), true), $information_info['title']);
			} else {
				$data['text_agree'] = '';
			}
		} else {
			$data['text_agree'] = '';
		}

		if (isset($this->request->post['agree'])) {
			$data['agree'] = $this->request->post['agree'];
		} else {
			$data['agree'] = false;
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/register', $data));
	}

	private function validate() {
		if (isset($this->request->post['country_id']) && (int)$this->request->post['country_id'] <= 0) {
			$this->error['country'] = $this->language->get('error_country');
		}

		if ((utf8_strlen(trim($this->request->post['firstname'])) < 1) || (utf8_strlen(trim($this->request->post['firstname'])) > 32)) {
			$this->error['firstname'] = $this->language->get('error_firstname');
		}

		$name_splitted = $this->splitNameAdvanced($this->request->post['firstname']);
		$this->request->post['lastname'] = $name_splitted['last_name'];

		if ((utf8_strlen(trim($this->request->post['lastname'])) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 32)) {
			$this->error['lastname'] = $this->language->get('error_lastname');
		}

		if ((utf8_strlen($this->request->post['telephone']) < 3) || (utf8_strlen($this->request->post['telephone']) > 32)) {
			$this->error['telephone'] = $this->language->get('error_telephone');
		} else {
			$this->request->post['email'] = $this->request->post['telephone'] . '@gmail.com';
		}

		if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
			$this->error['email'] = $this->language->get('error_email');
		}

		if ($this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
			$this->error['warning'] = $this->language->get('error_exists');
		}

		$mainstatus = $this->config->get('beetc_sms_status');
		$otpverifystatus = $this->config->get('beetc_sms_otpverifystatus');
		if($mainstatus == 1 && $otpverifystatus == 1){
			if ($this->model_account_customer->getTotalCustomersByPhone($this->request->post['telephone'])) {
				$this->error['warning'] = $this->language->get('error_telephoneexists');
			}
			
			if (empty($this->session->data['customernumber'])) {
				$this->error['warning'] = 'Warning: Please Verify Your Number Then Register Your Account';
			}
			
			else if($this->session->data['customernumber']!=$this->request->post['telephone'])
			{
				$this->error['warning'] = 'Warning: Please Verify Your Number Then Register Your Account';
			}
		}

		$this->request->post['customer_group_id'] = "1";
		// Customer Group
		if (isset($this->request->post['customer_group_id']) && is_array($this->config->get('config_customer_group_display')) && in_array($this->request->post['customer_group_id'], $this->config->get('config_customer_group_display'))) {
			$customer_group_id = $this->request->post['customer_group_id'];
		} else {
			$customer_group_id = $this->config->get('config_customer_group_id');
		}

		if ((utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) < 4) || (utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) > 40)) {
			$this->error['password'] = $this->language->get('error_password');
		}

		if ($this->request->post['confirm'] != $this->request->post['password']) {
			$this->error['confirm'] = $this->language->get('error_confirm');
		}

		// Captcha
		if ($this->config->get('captcha_' . $this->config->get('config_captcha') . '_status') && in_array('register', (array)$this->config->get('config_captcha_page'))) {
			$captcha = $this->load->controller('extension/captcha/' . $this->config->get('config_captcha') . '/validate');

			if ($captcha) {
				$this->error['captcha'] = $captcha;
			}
		}

		// Agree to terms
		if ($this->config->get('config_account_id')) {
			$this->load->model('catalog/information');

			$information_info = $this->model_catalog_information->getInformation($this->config->get('config_account_id'));

			if ($information_info && !isset($this->request->post['agree'])) {
				$this->error['warning'] = sprintf($this->language->get('error_agree'), $information_info['title']);
			}
		}

		return !$this->error;
	}

	function splitNameAdvanced($fullName) {
		$fullName = trim($fullName);
		$nameParts = explode(' ', $fullName);
		$numParts = count($nameParts);
		
		$firstName = '';
		$lastName = '';
		
		if ($numParts == 0) {
			// Empty string
			return ['first_name' => '', 'last_name' => ''];
		} elseif ($numParts == 1) {
			// Single word name (e.g., "Prince", "Madonna")
			$firstName = $nameParts[0];
		} else {
			// Two or more words
			// The last word is the last name
			$lastName = array_pop($nameParts);
			// All other words are the first name (may include middle names)
			$firstName = implode(' ', $nameParts);
		}

		if($lastName == '') {
			$lastName = '.';
		}
		
		return [
			'first_name' => $firstName,
			'last_name' => $lastName
		];
	}

	public function chkphonenumber() {
		$json=array();
		$this->load->model('account/customer');
		$this->load->language('account/edit');
		
		$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
		
		if(empty($this->request->post['telephone'])){
			$json['error'] = $this->language->get('error_telephone');
		} elseif(!empty($customer_info['telephone']) == $this->request->post['telephone']) {
			$json['error']= $this->language->get('error_existstelephone');
		} else {
			$beetc_sms_otp_max_count = $this->config->get('beetc_sms_otp_max_count');
			$beetc_sms_otp_max_count_time_limit = $this->config->get('beetc_sms_otp_max_count_time_limit');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');

			$this->load->model('extension/beetcsms/beetcsmslog');
			$data_query = array();
			$data_query['telephone'] = $this->request->post['telephone'];
			$data_query['beetc_sms_otp_max_count_time_limit'] = $beetc_sms_otp_max_count_time_limit;
			$attempt_info = $this->model_extension_beetcsms_beetcsmslog->get_customer_registration_otp_attempts($data_query);

			$json['otp_count'] = $attempt_info['otp_count'];

			if((int)$attempt_info['otp_count'] >= (int)$beetc_sms_otp_max_count)
			{
				$last_attempt_time = new DateTime($attempt_info['last_attempt_time']);
				$minutesToAdd = $beetc_sms_otp_max_count_time_limit;
				$last_attempt_time->modify("+{$minutesToAdd} minutes");
				$time_now = new DateTime();
				$interval = $time_now->diff($last_attempt_time);
				
				$json['error'] = 'Please try again after '.$interval->format('%i minutes %s seconds').'!';
			}

			if(empty($json['error'])) {
				$otpcode = rand(100000, 999999);
				
				$find = array(
					'{code}'
				);

				$this->load->model('tool/image');
				$replace = array(
					'code' => $otpcode
				);

				$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $this->config->get('beetc_sms_registrtion_otp_message')))));
				$mobilemessage = str_replace(' ',' ',$mobilemessage);

				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);
					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

					$data_sms_log = array();
					$data_sms_log['telephone'] = $this->request->post['telephone'];
					$data_sms_log['sms_details'] = $mobilemessage;
					$data_sms_log['cost'] = $beetc_sms_cost;
					$data_sms_log['beetc_sms_otp_max_count_time_limit'] = $beetc_sms_otp_max_count_time_limit;

					$this->model_extension_beetcsms_beetcsmslog->save_customer_registration_otp_log($data_sms_log);
				}
				$this->session->data['otpcode'] = $otpcode;
				
				$number = $this->request->post['telephone'];
				$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
				$json['tele'] = $mask_number;
				$json['otpcode'] = $otpcode;
				$json['success'] = 'Success';
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function verify_otp() {
		$json=array();

		$this->load->model('account/customer');

		$this->load->language('account/register');

		/*$beetcsmsotplogin = $this->config->get('beetc_sms_loginotp');
		if($beetcsmsotplogin){
			$errormsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];
		} else {
			$errormsg = $this->language->get('entry_errormsg');
		}

		if($beetcsmsotplogin){
			$invalidmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['invalidotperrormsg'];
		} else {
			$invalidmsg = $this->language->get('entry_invaliderrormsg');
		}

		if($beetcsmsotplogin){
			$successmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
		} else {
			$successmsg = $this->language->get('text_success');
		}*/
	
		$otpcode =$this->session->data['otpcode'];
		
		if(empty($this->request->post['otp'])){
			$json['error'] = $this->language->get('entry_errormsg');
		} elseif($otpcode != $this->request->post['otp']){
			$json['error'] = $this->language->get('entry_errormsg');
		} else {
			$this->session->data['customernumber']=$this->request->post['telephone'];
			$json['success'] = $this->language->get('text_success');
		}

		$this->response->setOutput(json_encode($json));
	}

	public function resendotp() {
		$this->load->language('account/register');
		$this->load->model('account/customer');
		$json=array();

		$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
		
		if(empty($this->request->post['telephone'])) {
			$json['error'] = $this->language->get('error_telephone');
		} elseif(!empty($customer_info['telephone']) == $this->request->post['telephone']) {
			$json['error']= $this->language->get('error_existstelephone');
		} else {
			$beetc_sms_otp_max_count = $this->config->get('beetc_sms_otp_max_count');
			$beetc_sms_otp_max_count_time_limit = $this->config->get('beetc_sms_otp_max_count_time_limit');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');

			$this->load->model('extension/beetcsms/beetcsmslog');
			$data_query = array();
			$data_query['telephone'] = $this->request->post['telephone'];
			$data_query['beetc_sms_otp_max_count_time_limit'] = $beetc_sms_otp_max_count_time_limit;
			$attempt_info = $this->model_extension_beetcsms_beetcsmslog->get_customer_registration_otp_attempts($data_query);

			$json['otp_count'] = $attempt_info['otp_count'];

			if((int)$attempt_info['otp_count'] >= (int)$beetc_sms_otp_max_count)
			{
				$last_attempt_time = new DateTime($attempt_info['last_attempt_time']);
				$minutesToAdd = $beetc_sms_otp_max_count_time_limit;
				$last_attempt_time->modify("+{$minutesToAdd} minutes");
				$time_now = new DateTime();
				$interval = $time_now->diff($last_attempt_time);
				
				$json['error'] = 'Please try again after '.$interval->format('%i minutes %s seconds').'!';
			}

			if(empty($json['error'])) {

				$otpcode = rand(100000, 999999);
				
				$this->session->data['otpcode'] = $otpcode;
				
				$find = array(
					'{code}'
				);

				
				$replace = array(
					'code' => $otpcode
				);

				$mobilemessage = str_replace(' ','',urlencode(trim(str_replace($find, $replace, $this->config->get('beetc_sms_registrtion_otp_message')))));
				$mobilemessage = str_replace(' ',' ',$mobilemessage);
				$number = $this->request->post['telephone'];
				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $number,
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

					$data_sms_log = array();
					$data_sms_log['telephone'] = $this->request->post['telephone'];
					$data_sms_log['sms_details'] = $mobilemessage;
					$data_sms_log['cost'] = $beetc_sms_cost;
					$data_sms_log['beetc_sms_otp_max_count_time_limit'] = $beetc_sms_otp_max_count_time_limit;

					$this->model_extension_beetcsms_beetcsmslog->save_customer_registration_otp_log($data_sms_log);

					$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
					$json['tele'] = $mask_number;
					$json['otpcode'] = $otpcode;
					$json['success'] = 'Success';
				}
			}
		}
		$this->response->setOutput(json_encode($json));
	}

	public function customfield() {
		$json = array();

		$this->load->model('account/custom_field');

		// Customer Group
		if (isset($this->request->get['customer_group_id']) && is_array($this->config->get('config_customer_group_display')) && in_array($this->request->get['customer_group_id'], $this->config->get('config_customer_group_display'))) {
			$customer_group_id = $this->request->get['customer_group_id'];
		} else {
			$customer_group_id = $this->config->get('config_customer_group_id');
		}

		$custom_fields = $this->model_account_custom_field->getCustomFields($customer_group_id);

		foreach ($custom_fields as $custom_field) {
			$json[] = array(
				'custom_field_id' => $custom_field['custom_field_id'],
				'required'        => $custom_field['required']
			);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function find_reference() {
		$json = array();

		$this->load->model('account/customer');

		$reference_id = $this->request->get['reference_id'];

		$customer_info = $this->model_account_customer->getCustomer($reference_id);

		if($customer_info && $customer_info['customer_id'] == $reference_id)
		{
			$json['success'] = 'Valid Reference';
		}
		else
		{
			$json['error'] = 'Invalid Reference';
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function create_account() {
		$json = array();

		$this->load->model('account/customer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$customer_id = $this->model_account_customer->addCustomer($this->request->post);

			unset($this->session->data['otpcode']);
			unset($this->session->data['customernumber']);

			// Clear any previous login attempts for unregistered accounts.
			$this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

			$this->customer->login($this->request->post['email'], $this->request->post['password']);

			unset($this->session->data['guest']);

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
				}
			}

			$redirect_to_account = $this->url->link('account/success');

			if($customer_id > 0)
			{
				$json['status'] = 'SUCCESS';
				$json['redirect'] = $redirect_to_account;
			}
			else
			{
				$json['status'] = 'ERROR!';
			}
		} else {
			$json['status'] = 'ERROR!';
			$json['msg'] = $this->error;
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}