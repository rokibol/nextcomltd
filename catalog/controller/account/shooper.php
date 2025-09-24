<?php
class ControllerAccountShooper extends Controller {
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

		$this->load->language('account/shooper');

		$this->document->setTitle($this->language->get('heading_title'));

		$data['mainstatus'] = $this->config->get('beetc_sms_status');
		$data['beetc_sms_shopper_registration_status'] = $this->config->get('beetc_sms_shopper_registration_status');

		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment-with-locales.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');

		$this->document->addScript('catalog/view/javascript/select2.min.js');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/select2.min.css');

		$this->load->model('account/shooper');
		$this->load->model('account/customer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$customer_id = $this->model_account_shooper->addShooper($this->request->post);

			// Clear any previous login attempts for unregistered accounts.
			$this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

			$this->customer->login($this->request->post['email'], $this->request->post['password']);

			unset($this->session->data['guest']);

			if($mobile_session) {
				$this->response->redirect($this->url->link('account/success', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/success'));
			}
		}

		$data['beetc_sms_shopper_reg_button_otpverify'] = $this->config->get('beetc_sms_shopper_reg_button_otpverify');
		$data['beetc_sms_shopper_reg_button_resend'] = $this->config->get('beetc_sms_shopper_reg_button_resend');

		$this->load->model('company/calculation_type');
		$calculation_types = $this->model_company_calculation_type->getCalculationTypes();
		$data['calculation_types'] = $calculation_types;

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
			'text' => $this->language->get('text_shooper'),
			'href' => $this->url->link('account/shooper', '', true)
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

		if (isset($this->error['reference_customer_id'])) {
			$data['error_reference_customer_id'] = $this->error['reference_customer_id'];
		} else {
			$data['error_reference_customer_id'] = '';
		}

		if (isset($this->error['introducer_customer_id'])) {
			$data['error_introducer_customer_id'] = $this->error['introducer_customer_id'];
		} else {
			$data['error_introducer_customer_id'] = '';
		}

		if (isset($this->error['company_branch_id'])) {
			$data['error_company_branch_id'] = $this->error['company_branch_id'];
		} else {
			$data['error_company_branch_id'] = '';
		}

		if (isset($this->error['shop_name'])) {
			$data['error_shop_name'] = $this->error['shop_name'];
		} else {
			$data['error_shop_name'] = '';
		}

		if (isset($this->error['owner_name'])) {
			$data['error_owner_name'] = $this->error['owner_name'];
		} else {
			$data['error_owner_name'] = '';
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

		//hidden_shop_area_id
		if (isset($this->error['hidden_shop_area_id'])) {
			$data['error_hidden_shop_area_id'] = $this->error['hidden_shop_area_id'];
		} else {
			$data['error_hidden_shop_area_id'] = '';
		}

		if (isset($this->error['calculation_type_id'])) {
			$data['error_calculation_type_id'] = $this->error['calculation_type_id'];
		} else {
			$data['error_calculation_type_id'] = '';
		}

		if (isset($this->error['calculation_amount'])) {
			$data['error_calculation_amount'] = $this->error['calculation_amount'];
		} else {
			$data['error_calculation_amount'] = '';
		}

		if (isset($this->error['telephone'])) {
			$data['error_telephone'] = $this->error['telephone'];
		} else {
			$data['error_telephone'] = '';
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

		if($mobile_session) {
			$data['action'] = $this->url->link('account/shooper', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/shooper', '', true);
		}

		if (isset($this->request->post['reference_customer_id'])) {
			$data['reference_customer_id'] = $this->request->post['reference_customer_id'];
		} else {
			$data['reference_customer_id'] = '';
		}

		if (isset($this->request->post['introducer_customer_id'])) {
			$data['introducer_customer_id'] = $this->request->post['introducer_customer_id'];
		} else {
			$data['introducer_customer_id'] = '';
		}

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
		} else {
			$data['company_branch_id'] = '';
		}

		if (isset($this->request->post['shop_name'])) {
			$data['shop_name'] = $this->request->post['shop_name'];
		} else {
			$data['shop_name'] = '';
		}

		if (isset($this->request->post['owner_name'])) {
			$data['owner_name'] = $this->request->post['owner_name'];
		} else {
			$data['owner_name'] = '';
		}

		if (isset($this->request->post['nid_number'])) {
			$data['nid_number'] = $this->request->post['nid_number'];
		} else {
			$data['nid_number'] = '';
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

		if (isset($this->request->post['calculation_type_id'])) {
			$data['calculation_type_id'] = $this->request->post['calculation_type_id'];
		} else {
			$data['calculation_type_id'] = '0';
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

		$this->response->setOutput($this->load->view('account/shooper', $data));
	}

	public function chkphonenumber() {
		$json=array();
		$this->load->model('account/shooper');
		$this->load->language('account/edit');
		
		$shopper_info = $this->model_account_shooper->getShopperByTelephone($this->request->post['telephone']);
		
		if(empty($this->request->post['telephone'])){
			$json['error'] = $this->language->get('error_telephone');
		} elseif(!empty($shopper_info['mobile_number']) == $this->request->post['telephone']) {
			$json['error']= $this->language->get('error_existstelephone');
		} else {
			if(empty($json['error'])){
				$otpcode = rand(100000, 999999);
				
				$find = array(
					'{code}'
				);

				$this->load->model('tool/image');
				$replace = array(
					'code' => $otpcode
				);

				$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $this->config->get('beetc_sms_shopper_registrtion_otp_message')))));
				$mobilemessage = str_replace(' ',' ',$mobilemessage);

				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);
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
		$errormsg = $this->language->get('entry_errormsg');
		$invalidmsg = $this->language->get('entry_invaliderrormsg');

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
			$json['error'] = $errormsg;
		} elseif($otpcode != $this->request->post['otp']){
			$json['error'] = $invalidmsg;
		} else {
			$this->session->data['customernumber']=$this->request->post['telephone'];
			$json['success'] = $this->language->get('text_success');
		}

		$this->response->setOutput(json_encode($json));
	}

	public function resendotp() {
		$this->load->language('account/register');
		$this->load->model('account/shooper');
		$json=array();

		$shopper_info = $this->model_account_shooper->getShopperByTelephone($this->request->post['telephone']);
		
		if(empty($this->request->post['telephone'])) {
			$json['error'] = $this->language->get('error_telephone');
		} elseif(!empty($shopper_info['mobile_number']) == $this->request->post['telephone']) {
			$json['error']= $this->language->get('error_existstelephone');
		} else {
			if(empty($json['error'])) {

				$otpcode = rand(100000, 999999);
				
				$this->session->data['otpcode'] = $otpcode;
				
				$find = array(
					'{code}'
				);

				
				$replace = array(
					'code' => $otpcode
				);

				$mobilemessage = str_replace(' ','',urlencode(trim(str_replace($find, $replace, $this->config->get('beetc_sms_shopper_registrtion_otp_message')))));
				$mobilemessage = str_replace(' ',' ',$mobilemessage);
				$number = $this->request->post['telephone'];
				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $number,
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

					$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
					$json['tele'] = $mask_number;
					$json['otpcode'] = $otpcode;
					$json['success'] = 'Success';
				}
			}
		}
		$this->response->setOutput(json_encode($json));
	}

	private function validate() {
		$this->load->model('account/customer');

		$reference_id = $this->request->post['reference_customer_id'];

		$customer_info = $this->model_account_customer->getCustomer($reference_id);

		if(!($customer_info && $customer_info['customer_id'] == $reference_id))
		{
			$this->error['reference_customer_id'] = $this->language->get('error_reference_customer_id');
		}

		$introducer_id = $this->request->post['introducer_customer_id'];

		$introducer_customer_info = $this->model_account_customer->getCustomer($introducer_id);

		if(!($introducer_customer_info && $introducer_customer_info['customer_id'] == $introducer_id))
		{
			$this->error['introducer_customer_id'] = $this->language->get('error_introducer_customer_id');
		}

		if ($this->request->post['company_branch_id'] < 1) {
			$this->error['company_branch_id'] = $this->language->get('error_company_branch_id');
		}

		if ((utf8_strlen(trim($this->request->post['shop_name'])) < 1) || (utf8_strlen(trim($this->request->post['shop_name'])) > 64)) {
			$this->error['shop_name'] = $this->language->get('error_shop_name');
		}

		if ((utf8_strlen(trim($this->request->post['owner_name'])) < 1) || (utf8_strlen(trim($this->request->post['owner_name'])) > 64)) {
			$this->error['owner_name'] = $this->language->get('error_owner_name');
		}

		//hidden_shop_area_id
		if ((int)$this->request->post['hidden_shop_area_id'] <= 0) {
			$this->error['hidden_shop_area_id'] = $this->language->get('error_hidden_shop_area_id');
		}

		if ((int)$this->request->post['calculation_type_id'] <= 0) {
			$this->error['calculation_type_id'] = $this->language->get('error_calculation_type_id');
		}

		if((int)$this->request->post['calculation_type_id'] == 1) {
			if ((int)$this->request->post['calculation_amount'] <= 0 || (int)$this->request->post['calculation_amount'] > 99) {
				$this->error['calculation_amount'] = $this->language->get('error_calculation_amount');
			}
		}
		
		/*if ((utf8_strlen(trim($this->request->post['firstname'])) < 1) || (utf8_strlen(trim($this->request->post['firstname'])) > 64)) {
			$this->error['firstname'] = $this->language->get('error_firstname');
		}

		if ((utf8_strlen(trim($this->request->post['lastname'])) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 64)) {
			$this->error['lastname'] = $this->language->get('error_lastname');
		}*/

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

		if ((utf8_strlen($this->request->post['telephone']) < 3) || (utf8_strlen($this->request->post['telephone']) > 32)) {
			$this->error['telephone'] = $this->language->get('error_telephone');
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

	public function shoparea() {
		$json = array();
		
		$this->load->model('account/shooper');

		if (isset($this->request->post['filter_parent_id'])) {
			$filter_parent_id = $this->request->post['filter_parent_id'];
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
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function shopcategory() {
		$json = array();
		
		$this->load->model('account/shooper');

		if (isset($this->request->post['filter_parent_id'])) {
			$filter_parent_id = $this->request->post['filter_parent_id'];
		} else {
			$filter_parent_id = 0;
		}

		$results = $this->model_account_shooper->getShopCategory($filter_parent_id);

		foreach ($results as $result) {
			$json[] = array(
				'shop_category_id' => $result['shop_category_id'],
				'parent_id' => $result['parent_id'],
				'name'       => strip_tags(html_entity_decode($result['name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function create_account() {
		$json = array();

		$this->load->model('account/customer');
		$this->load->model('account/shooper');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$shopper_id = $this->model_account_shooper->addShooper($this->request->post);

			// Clear any previous login attempts for unregistered accounts.
			$this->model_account_customer->deleteLoginAttempts($this->request->post['email']);

			$this->customer->login($this->request->post['email'], $this->request->post['password']);

			unset($this->session->data['guest']);

			/*$customer_id = $this->model_account_customer->addCustomer($this->request->post);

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
			}*/

			$redirect_to_account = $this->url->link('account/success_shopper', 'shopper_id=' . $shopper_id, true);

			if($shopper_id > 0)
			{
				$json['status'] = 'SUCCESS';
				$json['redirect'] = $redirect_to_account;
				$json['shopper_id'] = $shopper_id;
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