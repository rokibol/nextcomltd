<?php
class ControllerExtensionbeetcsmsbeetcotplogin extends Controller {
  	private $error = array();

	public function index() {
		$this->load->model('account/customer');

		$this->load->language('extension/beetcsms/tmd_otplogin');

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
			'text' => $this->language->get('text_login'),
			'href' => $this->url->link('account/login', '', true)
		);

		if (isset($this->session->data['error'])) {
			$data['error_warning'] = $this->session->data['error'];

			unset($this->session->data['error']);
		} elseif (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}


		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		/*30 05 2019 */

		$data['mainstatus'] = $this->config->get('beetcsms_status');
		$data['loginotpstatus'] = $this->config->get('beetcsms_loginbtnstatus');

		$beetcsmsotplogin = $this->config->get('beetcsms_loginotp');
		
		if($beetcsmsotplogin){
			$data['entry_loginotp'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['loginbtntext'];
		} else {
			$data['entry_loginotp'] = $this->language->get('entry_loginotp');
		}

		if($beetcsmsotplogin){
			$data['entry_logintitle'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['logintitle'];
		} else {
			$data['entry_logintitle'] = $this->language->get('entry_logintitle');
		}

		if($beetcsmsotplogin){
			$data['entry_loginlabel'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['label'];
		} else {
			$data['entry_loginlabel'] = $this->language->get('entry_loginlabel');
		}

		if($beetcsmsotplogin){
			$data['entry_label2'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['label2'];
		} else {
			$data['entry_label2'] = $this->language->get('entry_label2');
		}

		if($beetcsmsotplogin){
			$data['entry_errormsg'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['errormsg'];
		} else {
			$data['entry_errormsg'] = $this->language->get('entry_errormsg');
		}

		if($beetcsmsotplogin){
			$data['entry_submitbtn'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['submitbtntext'];
		} else {
			$data['entry_submitbtn'] = $this->language->get('entry_submitbtn');
		}
		
		if($beetcsmsotplogin){
			$data['entry_resendotp'] = $beetcsmsotplogin[$this->config->get('config_language_id')]['resendotp'];
		} else {
			$data['entry_resendotp'] = $this->language->get('entry_resendotp');
		}

		return $this->load->view('extension/beetcsms/tmd_otplogin', $data);
	}

	public function chkphonenumber() {
		$json=array();
			$this->load->model('account/customer');

			$this->load->language('extension/beetcsms/tmd_otplogin');

			$beetcsmsotplogin = $this->config->get('beetc_sms_loginbtnstatus');
			$beetc_sms_loginotp = $this->config->get('beetc_sms_loginotp');
			
			if($beetcsmsotplogin){
				$errormsg = $beetc_sms_loginotp[$this->config->get('config_language_id')]['errormsg'];
			} else {
				$errormsg = $this->language->get('entry_errormsg');
			}
			
			if($beetcsmsotplogin){
				$successmsg = $beetc_sms_loginotp[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$successmsg = 'OTP Sending success';
			}

			//$errornotmatch = $beetcsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];

			if(empty($this->request->post['telephone'])){
				
				$json['error'] = $errormsg;
			} else {
				$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
					
				if(!$customer_info) {
					$json['error']= 'This telephone is not registered!';
				} else {
					$this->session->data['beetc_customerid']=$customer_info['customer_id'];
					
					$json['success']= $successmsg;
						
					$otp = rand(100000,999999);
					$this->session->data['otpcode']=$otp;
					$number = $this->request->post['telephone'];
					$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
					$json['tele'] = $mask_number;
					
					$this->sendsms();
				}
			}
			
		$this->response->setOutput(json_encode($json));
	}

	public function addotp() {
		$json=array();
			
		$this->load->model('account/customer');

		$this->load->language('extension/beetcsms/beetc_otplogin');

		$beetc_sms_loginbtnstatus = $this->config->get('beetc_sms_loginbtnstatus');
		$beetcsmsotplogin = $this->config->get('beetc_sms_loginotp');
		if($beetc_sms_loginbtnstatus){
			$errormsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];
		} else {
			$errormsg = $this->language->get('entry_errormsg');
		}

		if($beetc_sms_loginbtnstatus){
			$invalidmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['invalidotperrormsg'];
		} else {
			$invalidmsg = $this->language->get('entry_invaliderrormsg');
		}

		if(empty($this->request->post['otp'])){
			$json['error'] = $errormsg;
		} else {		
			
			$otpcode = $this->session->data['otpcode'];
			
			if($otpcode != $this->request->post['otp']) {
				$json['error'] = $invalidmsg;
				
			} else {	
				$this->session->data['optvarifystatus'] = true;
				
				$beetcsmsotplogin = $this->config->get('beetc_sms_loginotp');
				if($beetcsmsotplogin){
					$successmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
				} else {
					$successmsg = 'OTP Matched....!';
				}
				
				$json['success']=$successmsg;
				
				$customer_info = $this->model_account_customer->getCustomer($this->session->data['beetc_customerid']);
			
				if (!$this->customer->login($customer_info['email'], '' , 1)) {
					$this->model_account_customer->addLoginAttempt($customer_info['email']);
				} else {
					$this->model_account_customer->deleteLoginAttempts($customer_info['email']);
				}
				
				$data['accounturl'] = $this->url->link('account/account', '', true);

				if(isset($this->request->get['route'])){
					$this->session->data['pageroute']=$this->request->get['route'];
				} else{
					$this->session->data['pageroute']='';
				}
					
				if (isset($this->request->post['redirect']) && $this->request->post['redirect'] != $this->url->link('account/logout', '', true) && (strpos($this->request->post['redirect'], $this->config->get('config_url')) !== false || strpos($this->request->post['redirect'], $this->config->get('config_ssl')) !== false)) {
					$json['redirect'] = str_replace('&amp;', '&', $this->request->post['redirect']);
				} else {
					if($this->session->data['pageroute']=='checkout/checkout') {
						$json['redirect']=$this->url->link('checkout/checkout', '', true);
					} else {
						$json['redirect']=$this->url->link('account/account', '', true);
					}
				}
			}
		}

		$this->response->setOutput(json_encode($json));
	}
	
	public function resendotp() {
		$this->load->model('account/customer');
		$json=array();
		
		if(empty($this->request->post['telephone'])) {
			$json['error'] = $this->language->get('error_telephone');
		} else {
			
			$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);

			if(!$customer_info) {
				$json['error']= 'This telephone is not registered!';
			}

			if(empty($json['error'])) {

				$otpcode = rand(100000, 999999);
				
				$this->session->data['otpcode'] = $otpcode;
				$this->session->data['beetc_customerid'] = $customer_info['customer_id'];
				$number = $this->request->post['telephone'];
				$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
				$json['tele'] = $mask_number;
				$json['success'] = 'Success';
				$this->sendsms();
			}
		}
		$this->response->setOutput(json_encode($json));
	}
	
	public function sendsms() {
		
		if($this->config->get('beetc_sms_loginbtnstatus'))
		{
			if(isset($this->request->post['telephone'])) {
				$otpcode = $this->session->data['otpcode'];
				$find = array(
					'{code}'
				);
				
				$this->load->model('tool/image');
				$replace = array(
					'code' => $otpcode
				);
						
				$mobilemessage=str_replace('+',' ',(trim(str_replace($find, $replace, $this->config->get('beetc_sms_loginotpmsg')))));
				$mobilemessage=str_replace(' ',' ',$mobilemessage);
				
				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/beetcsms/beetcsms');
					$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);
				}
			}	
		}
	}
}
