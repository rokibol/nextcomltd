<?php
class ControllerExtensionTmdsmsVerifyTelephone extends Controller {
 private $s3Images;

 public function __construct($registry) {
    parent::__construct($registry);

    $this->load->model('setting/setting');

    if ($this->model_setting_setting->getSettingValue('module_aws_s3bucket_status')) {
        $this->load->library('s3images/s3images');
        $this->s3Images = new S3images\S3images();
    }
  }
	private $error = array();
	public function index() {
		$this->load->language('extension/tmdsms/verifytelephone');
		$this->load->model('extension/tmdsms/otpverify');
		$this->load->model('account/customer');
		
		$this->document->setTitle($this->language->get('heading_title'));
		
		$data['mainstatus'] = $this->config->get('tmdsms_status');
		$data['resendtime'] = $this->config->get('tmdsms_resendtime');
		$data['otpverifystatus'] = $this->config->get('tmdsms_otpverifystatus');
		
		$route = $this->request->get['route'];
		//$route1 = 'checkout/checkout';
		
		if($route == 'account/login'){
			$data['loginotpstatus'] = true;
		}else if($route == 'checkout/login'){
			$data['loginotpstatus'] = true;
		}
		
		$customer_info = $this->model_account_customer->getCustomer($this->customer->getId());
		if (isset($this->request->post['telephone'])) {
			$data['telephone'] = $this->request->post['telephone'];
		} elseif (!empty($customer_info)) {
			$data['telephone'] = $customer_info['telephone'];
		} else {
			$data['telephone'] = '';
		}
	 
			
		return $this->load->view('extension/tmdsms/verifytelephone', $data);
	}
	
	public function chkphonenumber() {
	
		$json=array();
		$this->load->model('account/customer');
		$this->load->language('extension/tmdsms/verifytelephone');
	
		$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
		if($tmdsmsotplogin){
			$successmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
		} else {
			$successmsg = $this->language->get('text_success');
		}
		
		$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
		if(empty($this->request->post['telephone'])){
			$json['error'] = $this->language->get('error_telephone');
		} elseif(!empty($customer_info['telephone']) == $this->request->post['telephone']) {
			$json['error']= $this->language->get('error_existstelephone');
		} else {
			if(empty($json['error'])){
				$otpcode = rand(100000,999999);
				
				$find = array(
					'{code}'
				);

				$this->load->model('tool/image');
				$replace = array(
					'code' => $otpcode
				);

				$mobilemessage=str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $this->config->get('tmdsms_otpmsg')))));
				$mobilemessage=str_replace(' ',' ',$mobilemessage);

				if(!empty($mobilemessage)){
					$sms_data = array(
						'telephone' 	=> $this->request->post['telephone'],
						'message' 		=> $mobilemessage,
					);

					$this->load->model('extension/tmdsms/tmdsms');
					$this->model_extension_tmdsms_tmdsms->sendSms($sms_data);
				}
				
				$this->session->data['otpcode']=$otpcode;
				
				$number = $this->request->post['telephone'];
				$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
				$json['tele'] = $mask_number;
				$json['success']= $successmsg;
				
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
	
	public function addotp() {
		$json=array();

		$this->load->model('account/customer');

		$this->load->language('extension/tmdsms/verifytelephone');

		$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
		if($tmdsmsotplogin){
			$errormsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];
		} else {
			$errormsg = $this->language->get('entry_errormsg');
		}

		if($tmdsmsotplogin){
			$invalidmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['invalidotperrormsg'];
		} else {
			$invalidmsg = $this->language->get('entry_invaliderrormsg');
		}

		if($tmdsmsotplogin){
			$successmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
		} else {
			$successmsg = $this->language->get('text_success');
		}
	
		$otpcode =$this->session->data['otpcode'];
		
		if(empty($this->request->post['otp'])){
			$json['error'] = $errormsg;
		} elseif($otpcode != $this->request->post['otp']){
			$json['error'] = $invalidmsg;
		} else {
			if($this->customer->isLogged()){
				$this->model_account_customer->addnewphone($this->request->post);
			} else {
				$this->session->data['customernumber']=$this->request->post['telephone'];
			}
			$json['success'] = $successmsg;
		}
		
		
		
		$this->response->setOutput(json_encode($json));
	}

	public function resendotp(){
		$this->load->language('extension/tmdsms/verifytelephone');
		$this->load->model('account/customer');
		$json=array();

		$otpcode = rand(100000,999999);
		$this->session->data['otpcode']=$otpcode;
		
		$find = array(
			'{code}'
		);

		$replace = array(
			'code' => $otpcode
		);

		$mobilemessage=str_replace(' ','',urlencode(trim(str_replace($find, $replace, $this->config->get('tmdsms_otpmsg')))));
		$mobilemessage=str_replace(' ',' ',$mobilemessage);

		if(!empty($mobilemessage)){
			$sms_data = array(
				'telephone' 	=> $this->request->post['telephone'],
				'message' 		=> $mobilemessage,
			);

			$this->load->model('extension/tmdsms/tmdsms');
			$this->model_extension_tmdsms_tmdsms->sendSms($sms_data);
		}
		
		$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
		if($tmdsmsotplogin){
			$json['success'] = $tmdsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
		} else {
			$json['success'] = $this->language->get('entry_otpresendmsg');
		}
		
		$this->response->setOutput(json_encode($json));
	}
	
	public function loginchkphonenumber() {
		$json=array();
			$this->load->model('account/customer');

			$this->load->language('extension/tmdsms/tmd_otplogin');

			$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
			
			if($tmdsmsotplogin){
				$errormsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['errormsg'];
			} else {
				$errormsg = $this->language->get('entry_errormsg');
			}
			
			if($tmdsmsotplogin){
				$successmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$successmsg = $this->language->get('text_success');
			}

			$errornotmatch = $tmdsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];

			if(empty($this->request->post['telephone'])){
				
				$json['error'] = $errormsg;
			} else {
				$customer_info = $this->model_account_customer->getCustomerByPhone($this->request->post['telephone']);
					
					if(!$customer_info) {
						$json['error']= $errornotmatch;						
					} else {
						$this->session->data['tmdcustomerid']=$customer_info['customer_id'];
						
						$json['success']= $successmsg;
							
							$otpcode = rand(100000,999999);
							$this->session->data['otpcode']=$otpcode;
							
							$number = $this->request->post['telephone'];
							$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
							$json['tele'] = $mask_number;
							
							$find = array(
								'{code}'
							);

							$this->load->model('tool/image');
							$replace = array(
								'code' => $otpcode
							);

							$mobilemessage=str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $this->config->get('tmdsms_otpmsg')))));
							$mobilemessage=str_replace(' ',' ',$mobilemessage);

							if(!empty($mobilemessage)){
								$sms_data = array(
									'telephone' 	=> $this->request->post['telephone'],
									'message' 		=> $mobilemessage,
								);

								$this->load->model('extension/tmdsms/tmdsms');
								$this->model_extension_tmdsms_tmdsms->sendSms($sms_data);
							}
							
					}
			}
			
		$this->response->setOutput(json_encode($json));
	}
	
	public function loginaddotp() {
		$json=array();
			
			$this->load->model('account/customer');

			$this->load->language('extension/tmdsms/tmd_otplogin');

			$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
			if($tmdsmsotplogin){
				$errormsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['errornotmatch'];
			} else {
				$errormsg = $this->language->get('entry_errormsg');
			}

			if($tmdsmsotplogin){
				$invalidmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['invalidotperrormsg'];
			} else {
				$invalidmsg = $this->language->get('entry_invaliderrormsg');
			}

			if(empty($this->request->post['otp'])){
				
				$json['error'] = $errormsg;
			} else {		
				
				$otpcode = $this->session->data['otpcode'];
				
				if($otpcode!=$this->request->post['otp']) {
					$json['error'] = $invalidmsg;
					
				} else {	
					$this->session->data['optvarifystatus']=true;
					
					$tmdsmsotplogin = $this->config->get('tmdsms_loginotp');
					if($tmdsmsotplogin){
						$successmsg = $tmdsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
					} else {
						$successmsg = $this->language->get('text_success');
					}
					
					$json['success'] = $successmsg;
					
					$customer_info = $this->model_account_customer->getCustomer($this->session->data['tmdcustomerid']);
				
					$this->customer->login($customer_info['email'],'',1);
					$this->model_account_customer->addLoginAttempt($customer_info['email']);
					
					$data['accounturl'] = $this->url->link('account/account', '', true);
						if(isset($this->request->get['route'])){
						 $this->session->data['pageroute']=$this->request->get['route'];
						} else{
						 $this->session->data['pageroute']='';
						}
						
					if (isset($this->request->post['redirect']) && $this->request->post['redirect'] != $this->url->link('account/logout', '', true) && (strpos($this->request->post['redirect'], $this->config->get('config_url')) !== false || strpos($this->request->post['redirect'], $this->config->get('config_ssl')) !== false)) {
						
						$json['redirect']=str_replace('&amp;', '&', $this->request->post['redirect']);
					} else {
						
						if($this->session->data['pageroute']=='checkout/checkout'){
						$json['redirect']=$this->url->link('checkout/checkout', '', true);
						} else{
						$json['redirect']=$this->url->link('account/account', '', true);
						}
					}
				}
			}
		$this->response->setOutput(json_encode($json));
	}
}