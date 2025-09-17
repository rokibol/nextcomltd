<?php
class ControllerAccountForgotten extends Controller {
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

		$this->load->language('account/forgotten');

		$this->document->setTitle($this->language->get('heading_title'));

		if($mobile_session) {
			$data['data_post_url'] = $this->url->link('account/forgotten/reset_password_after_success_otp', 'mobile_session=1', true);
		} else {
			$data['data_post_url'] = $this->url->link('account/forgotten/reset_password_after_success_otp', '', true);
		}

		$data['mainstatus'] = $this->config->get('beetc_sms_status');
		$data['beetc_sms_reset_password_status'] = $this->config->get('beetc_sms_reset_password_status');

		$this->load->model('account/customer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_account_customer->editCode($this->request->post['email'], token(40));

			$this->session->data['success'] = $this->language->get('text_success');
			if($mobile_session) {
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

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
			'text' => $this->language->get('text_forgotten'),
			'href' => $this->url->link('account/forgotten', '', true)
		);

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/forgotten', 'mobile_session=1', true);
			$data['back'] = $this->url->link('account/login', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/forgotten', '', true);
			$data['back'] = $this->url->link('account/login', '', true);
		}

		if (isset($this->request->post['email'])) {
			$data['email'] = $this->request->post['email'];
		} else {
			$data['email'] = '';
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/forgotten', $data));
	}

	protected function validate() {
		if (!isset($this->request->post['email'])) {
			$this->error['warning'] = $this->language->get('error_email');
		} elseif (!$this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
			$this->error['warning'] = $this->language->get('error_email');
		}
		
		// Check if customer has been approved.
		$customer_info = $this->model_account_customer->getCustomerByEmail($this->request->post['email']);

		if ($customer_info && !$customer_info['status']) {
			$this->error['warning'] = $this->language->get('error_approved');
		}

		return !$this->error;
	}

	protected function validate_phone() {
		try {
			$this->load->language('account/forgotten');
			$this->load->model('account/customer');
			if (!isset($this->request->post['telephone'])) {
				$this->error['warning'] = $this->language->get('error_telephone');
			} elseif (!$this->model_account_customer->getTotalCustomersByPhone($this->request->post['telephone'])) {
				$this->error['warning'] = $this->language->get('error_telephone');
			}

			// Check if customer has been approved.
			$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);

			if ($customer_info && !$customer_info['status']) {
				$this->error['warning'] = $this->language->get('error_approved');
			}

			return !$this->error;
		} catch(Exception $e) {
			return false;
		}
	}

	public function sendotp() {
		$json=array();

		if($this->validate_phone())
		{
			$this->load->language('account/forgotten');
			$this->load->model('account/customer');
			$this->load->model('extension/beetcsms/beetcsmslog');

			$beetc_sms_reset_password_status = $this->config->get('beetc_sms_reset_password_status');
			$beetc_sms_reset_password_msg = $this->config->get('beetc_sms_reset_password_msg');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');
			if($beetc_sms_reset_password_status) {
				$successmsg = $beetc_sms_reset_password_msg[$this->config->get('config_language_id')]['otp_msg'];
			} else {
				$successmsg = $this->language->get('text_success');
			}

			//$customer_info = $this->model_account_customer->getCustomer($this->customer->getId());
			$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);

			if(empty($customer_info['telephone'])){
				$json['status'] = 'FAILED_VALIDATION';
				$json['error'] = $this->language->get('error_telephone');
			} else {
				$telephone = $customer_info['telephone'];

				if(empty($json['error'])){
					$otpcode = rand(100000, 999999);
					
					$find = array(
						'{code}'
					);

					$replace = array(
						'code' => $otpcode
					);

					$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $successmsg))));
					$mobilemessage = str_replace(' ',' ',$mobilemessage);

					if(!empty($mobilemessage)){
						$sms_data = array(
							'telephone' 	=> $telephone,
							'message' 		=> $mobilemessage,
						);

						$this->load->model('extension/beetcsms/beetcsms');
						$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

						$data_sms_log = array();
						$data_sms_log['telephone'] = $telephone;
						$data_sms_log['sms_details'] = $mobilemessage;
						$data_sms_log['cost'] = $beetc_sms_cost;
						
						$this->model_extension_beetcsms_beetcsmslog->save_reset_password_otp_log($data_sms_log);
					}
					$this->session->data['otpcode'] = $otpcode;
					$this->session->data['customernumber'] = $telephone;
					$this->session->data['otp_time'] = date('y-m-d h:i:s');
					
					$number = $telephone;
					$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
					$json['tele'] = $mask_number;
					$json['otpcode'] = $otpcode;
					$json['success'] = $this->language->get('text_success_otp');
				}
			}
		}
		else
		{
			$json['status'] = 'FAILED_VALIDATION';
			$json['error'] = 'Invalid telephone!';
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function verify_otp() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		$json=array();
		$otp_time = $this->session->data['otp_time'];
		$time_now = date('y-m-d h:i:s');
		$diff = strtotime($time_now) - strtotime($otp_time);
		$this->load->language('account/forgotten');
		$this->load->language('account/withdraw_mobile_banking');
		{
			$this->load->model('account/customer');

			$beetc_sms_reset_password_status = $this->config->get('beetc_sms_reset_password_status');
			$beetc_sms_reset_password_msg = $this->config->get('beetc_sms_reset_password_msg');
			if($beetc_sms_reset_password_status){
				$successmsg = $beetc_sms_reset_password_msg[$this->config->get('config_language_id')]['otp_msg'];
			} else {
				$errormsg = $this->language->get('entry_errormsg');
			}

			$otpcode = $this->session->data['otpcode'];
			
			if(empty($this->request->post['otp'])){
				$json['error'] = $this->language->get('entry_errormsg');
			} elseif($otpcode != $this->request->post['otp']){
				$beetc_sms_invalid_reset_otp_error_msg = 'OTP Not matched!';
				if($beetc_sms_invalid_reset_otp_error_msg) {
					$json['error'] = $beetc_sms_invalid_reset_otp_error_msg;
				} else {
					$json['error'] = $this->language->get('entry_errormsg');
				}
			} else {
				$json['success'] = $successmsg;
				$this->model_account_customer->editCodeByOTP($this->request->post['email'], token(40));
				if($mobile_session) {
					$json['data_post_url'] = $this->url->link('account/forgotten/reset_password_after_success_otp', 'mobile_session=1', true);
				} else {
					$json['data_post_url'] = $this->url->link('account/forgotten/reset_password_after_success_otp', '', true);
				}
			}
		}

		$this->response->setOutput(json_encode($json));
	}

	public function reset_password_after_success_otp() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}
		$json = array();
		$this->load->model('account/customer');
		$verified_telephone = $this->request->post['telephone'];
		$customer_info = $this->model_account_customer->getCustomerByPhone($verified_telephone);
		$customer_id = $customer_info['customer_id'];
		$token = token(40);
		$this->model_account_customer->editCodeByOTP($customer_id, $token);

		if($mobile_session) {
			$redirect_link = $this->url->link('account/reset', 'code='.$token.'&mobile_session=1', true);
		} else {
			$redirect_link = $this->url->link('account/reset', 'code='.$token, true);
		}

		$json['redirect_link'] = $redirect_link;
		$this->response->setOutput(json_encode($json));
	}

	public function resendotp(){
		
		$json=array();

		if($this->validate_phone())
		{
			$this->load->language('account/forgotten');
			$this->load->model('account/customer');
			$this->load->model('extension/beetcsms/beetcsmslog');

			$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
			$telephone = $customer_info['telephone'];

			$beetc_sms_reset_password_status = $this->config->get('beetc_sms_reset_password_status');
			$beetc_sms_reset_password_msg = $this->config->get('beetc_sms_reset_password_msg');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');
			if($beetc_sms_reset_password_status) {
				$successmsg = $beetc_sms_reset_password_msg[$this->config->get('config_language_id')]['otp_msg'];
			} else {
				$successmsg = $this->language->get('text_success');
			}

			$otpcode = rand(100000,999999);
					
			$find = array(
				'{code}'
			);

			$replace = array(
				'code' => $otpcode
			);

			$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $successmsg))));
			$mobilemessage = str_replace(' ',' ',$mobilemessage);

			if(!empty($mobilemessage)){
				$sms_data = array(
					'telephone' 	=> $telephone,
					'message' 		=> $mobilemessage
				);

				$this->load->model('extension/beetcsms/beetcsms');
				$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

				$data_sms_log = array();
				$data_sms_log['telephone'] = $telephone;
				$data_sms_log['sms_details'] = $mobilemessage;
				$data_sms_log['cost'] = $beetc_sms_cost;
				
				$this->model_extension_beetcsms_beetcsmslog->save_reset_password_otp_log($data_sms_log);
			}

			$this->session->data['otpcode'] = $otpcode;
			$this->session->data['customernumber'] = $telephone;
			$this->session->data['otp_time'] = date('y-m-d h:i:s');
			
			$number = $telephone;
			$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
			$json['tele'] = $mask_number;
			$json['otpcode'] = $otpcode;
			$json['success'] = $this->language->get('text_success_otp');
		}
		else
		{
			$json['status'] = 'FAILED_VALIDATION';
			$json['error'] = 'Invalid telephone!';
		}

		$this->response->setOutput(json_encode($json));
	}
}
