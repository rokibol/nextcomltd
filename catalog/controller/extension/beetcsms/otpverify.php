<?php
class ControllerExtensionbeetcsmsotpverify extends Controller {
	public function index() {
		$this->load->language('extension/beetcsms/otpverify');
		$this->load->model('extension/beetcsms/otpverify');
			$this->model_extension_beetcsms_otpverify->sendotp($this->customer->isLogged());
		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/account', '', true)
		);
        $data['accountlink']= $this->url->link('account/account', '', true);
		$headingtitle = $this->config->get('beetcsms_title');
		
		$labelotp = $this->config->get('beetcsms_labelotp');
		$data['otpstatus'] = $this->config->get('beetcsms_otpverifystatus');

		$beetcsmsotp=$this->config->get('beetcsms_otpverify');
		$data['descriptiontop']=strip_tags(html_entity_decode($beetcsmsotp[$this->config->get('config_language_id')]['descriptiontop']));

		$data['descriptionbottom'] = strip_tags(html_entity_decode($beetcsmsotp[$this->config->get('config_language_id')]['descriptionbottom']));
		
		if($beetcsmsotp){
			$data['heading_title'] = $beetcsmsotp[$this->config->get('config_language_id')]['title'];
		} else {
			$data['heading_title'] = $this->language->get('heading_title');
		}

		if($beetcsmsotp){
			$data['button_continue'] = $beetcsmsotp[$this->config->get('config_language_id')]['btnverify'];
		} else {
			$data['button_continue'] = $this->language->get('button_continue');
		}

		if($beetcsmsotp){
			$data['button_resend'] = $beetcsmsotp[$this->config->get('config_language_id')]['resendbtn'];
		} else {
			$data['button_resend'] = $this->language->get('button_resend');
		}

		if($beetcsmsotp){
			$data['text_otp'] = $beetcsmsotp[$this->config->get('config_language_id')]['labelotp'];
		} else {
			$data['text_otp'] = $this->language->get('text_otp');
		}

         $data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');
		
		$data['customer_id'] = $this->request->get['customer_id'];
		$this->response->setOutput($this->load->view('extension/beetcsms/otpverify', $data));
	}

	public function passunlock() {
		$this->load->language('extension/beetcsms/otpverify');
		$this->load->model('extension/beetcsms/otpverify');
		
		
		if (($this->request->server['REQUEST_METHOD'] == 'POST')) {
			$json = array();
			$customer_id = $this->customer->isLogged();

			$result = $this->model_extension_beetcsms_otpverify->getotp($customer_id);
			
			$beetcsmsotplogin = $this->config->get('beetcsms_loginotp');
			if($beetcsmsotplogin){
				$errormsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['errormsg'];
			} else {
				$errormsg = $this->language->get('error_otp');
			}
			
			if($beetcsmsotplogin){
				$successmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$successmsg = $this->language->get('text_success');
			}
			
			if($this->request->post['otpconfirm'] != $result['otp']) {
				$json['error'] = $errormsg;
			}
			if(empty($json['error'])) {
				
				$this->model_extension_beetcsms_otpverify->accountverify($customer_id,$this->request->post);
				
				$json['success'] = $successmsg;
				$json['redirect']= $this->url->link('account/success');
				
			}	
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function sendotp(){
		$this->load->language('extension/beetcsms/otpverify');
		$this->load->model('extension/beetcsms/otpverify');
		
		$customer_id = $this->request->get['customer_id'];

		$json = array();
		if (($this->request->server['REQUEST_METHOD'] == 'POST')) {

			if(empty($json['error'])) {

				$this->model_extension_beetcsms_otpverify->sendotp($this->customer->isLogged());
				
				$beetcsmsotplogin = $this->config->get('beetcsms_loginotp');
				if($beetcsmsotplogin){
					$successmsg = $beetcsmsotplogin[$this->config->get('config_language_id')]['successmsg'];
				} else {
					$successmsg = $this->language->get('text_otpsuccess');
				}
				
				$json['success'] = $successmsg;
			}	
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

}