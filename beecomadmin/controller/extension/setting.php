<?php
class Controllerextensionsetting extends Controller {
 
	private $error = array();

	public function index() {
		$this->load->language('extension/setting');

		$this->document->setTitle($this->language->get('heading_title1'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			$this->model_setting_setting->editSetting('beetc_sms', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('extension/setting', 'user_token=' . $this->session->data['user_token'] , true));
		}

		$data['heading_title'] = $this->language->get('heading_title');

		$data['text_edit'] = $this->language->get('text_edit');
		$data['text_enabled'] = $this->language->get('text_enabled');
		$data['text_disabled'] = $this->language->get('text_disabled');
		$data['text_yes'] = $this->language->get('text_yes');
		$data['text_no'] = $this->language->get('text_no');
	
		$data['tab_setting'] = $this->language->get('tab_setting');
		$data['tab_customer_registrtion'] = $this->language->get('tab_customer_registrtion');
		$data['tab_shopper_registrtion'] = $this->language->get('tab_shopper_registrtion');
		$data['tab_status'] = $this->language->get('tab_status');
		$data['tab_affiliate'] = $this->language->get('tab_affiliate');
		$data['tab_admin'] = $this->language->get('tab_admin');
		$data['tab_otpverification'] = $this->language->get('tab_otpverification');
		$data['tab_loginwithotp'] = $this->language->get('tab_loginwithotp');
		$data['tab_welcome_msg'] = $this->language->get('tab_welcome_msg');

		$data['entry_url'] = $this->language->get('entry_url');
		$data['entry_status'] = $this->language->get('entry_status');
		$data['entry_registrtion'] = $this->language->get('entry_registrtion');
		$data['entry_registrtiondis'] = $this->language->get('entry_registrtiondis');
		$data['entry_shopper_registrtion'] = $this->language->get('entry_shopper_registrtion');
		$data['entry_shopper_registrtion_disapproval'] = $this->language->get('entry_shopper_registrtion_disapproval');
		$data['entry_approve'] = $this->language->get('entry_approve');
		$data['entry_affiliate_approval'] = $this->language->get('entry_affiliate_approval');
		$data['entry_affiliate_disapproval'] = $this->language->get('entry_affiliate_disapproval');
		$data['entry_forgot_password'] = $this->language->get('entry_forgot_password');
		$data['entry_ssl'] = $this->language->get('entry_ssl');
		$data['entry_customer'] = $this->language->get('entry_customer');
		$data['entry_order'] = $this->language->get('entry_order');
		$data['entry_customerregistrtion'] = $this->language->get('entry_customerregistrtion');
		$data['entry_adminaffiliate'] = $this->language->get('entry_adminaffiliate');
		$data['entry_otpverification'] = $this->language->get('entry_otpverification');
		$data['entry_otpmsg'] = $this->language->get('entry_otpmsg');
		$data['entry_verifypage'] = $this->language->get('entry_verifypage');
		$data['entry_title'] = $this->language->get('entry_title');
		$data['entry_descriptiontop'] = $this->language->get('entry_descriptiontop');
		$data['entry_descriptionbottom'] = $this->language->get('entry_descriptionbottom');
		$data['entry_labelotp'] = $this->language->get('entry_labelotp');
		$data['entry_btnverify'] = $this->language->get('entry_btnverify');
		$data['entry_resend'] = $this->language->get('entry_resend');
		$data['entry_invalidotp'] = $this->language->get('entry_invalidotp');

		$data['entry_loginbtnstatus'] = $this->language->get('entry_loginbtnstatus');
		$data['entry_btntext'] = $this->language->get('entry_btntext');
		$data['entry_title'] = $this->language->get('entry_title');
		$data['entry_label'] = $this->language->get('entry_label');
		$data['entry_label2'] = $this->language->get('entry_label2');
		$data['entry_errormsg'] = $this->language->get('entry_errormsg');
		$data['entry_errornotmatchmsg'] = $this->language->get('entry_errornotmatchmsg');
		$data['entry_submitbtn'] = $this->language->get('entry_submitbtn');
		$data['entry_debug'] = $this->language->get('entry_debug');


		$data['button_save'] = $this->language->get('button_save');
		$data['button_stay'] = $this->language->get('button_stay');
		$data['button_cancel'] = $this->language->get('button_cancel');


		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}
		if (isset($this->error['error_keynotfound'])) {
				$data['error_keynotfound'] = $this->error['error_keynotfound'];
			} else {
				$data['error_keynotfound'] = '';
			}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] , true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/setting', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/setting', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] , true);

		$this->load->model('localisation/language');

		$data['languages'] = $this->model_localisation_language->getLanguages();

		$data['user_token'] = $this->session->data['user_token'];
		//$data['affiliates'] = $this->model_mail_affiliate->getAffiliates();
		
		if (isset($this->request->post['beetc_sms_method'])) {
			$data['beetc_sms_method'] = $this->request->post['beetc_sms_method'];
		} else {
			$data['beetc_sms_method'] = $this->config->get('beetc_sms_method');
		}
		
		if (isset($this->request->post['beetc_sms_debug'])) {
			$data['beetc_sms_debug'] = $this->request->post['beetc_sms_debug'];
		} else {
			$data['beetc_sms_debug'] = $this->config->get('beetc_sms_debug');
		}
		
		if (isset($this->request->post['beetc_sms_key'])) {
			$data['beetc_sms_key'] = $this->request->post['beetc_sms_key'];
		} else {
			$data['beetc_sms_key'] = $this->config->get('beetc_sms_key');
		}
		
		if (isset($this->request->post['beetc_sms_masterkey'])) {
			$data['beetc_sms_masterkey'] = $this->request->post['beetc_sms_masterkey'];
		} else {
			$data['beetc_sms_masterkey'] = $this->config->get('beetc_sms_masterkey');
		}
		
		if (isset($this->request->post['beetc_sms_secretkey'])) {
			$data['beetc_sms_secretkey'] = $this->request->post['beetc_sms_secretkey'];
		} else {
			$data['beetc_sms_secretkey'] = $this->config->get('beetc_sms_secretkey');
		}
		
		if (isset($this->request->post['beetc_sms_resendtime'])) {
			$data['beetc_sms_resendtime'] = $this->request->post['beetc_sms_resendtime'];
		} else {
			$data['beetc_sms_resendtime'] = $this->config->get('beetc_sms_resendtime');
		}
		
		if (isset($this->request->post['beetc_sms_telephone'])) {
			$data['beetc_sms_telephone'] = $this->request->post['beetc_sms_telephone'];
		} else {
			$data['beetc_sms_telephone'] = $this->config->get('beetc_sms_telephone');
		}
		
		if (isset($this->request->post['beetc_sms_url'])) {
			$data['beetc_sms_url'] = $this->request->post['beetc_sms_url'];
		} else {
			$data['beetc_sms_url'] = $this->config->get('beetc_sms_url');
		}
		
		if (isset($this->request->post['beetc_sms_customer_registrtion'])) {
			$data['beetc_sms_customer_registrtion'] = $this->request->post['beetc_sms_customer_registrtion'];
		} else {
			$data['beetc_sms_customer_registrtion'] = $this->config->get('beetc_sms_customer_registrtion');
		}

		if (isset($this->request->post['beetc_sms_registration_status'])) {
			$data['beetc_sms_registration_status'] = $this->request->post['beetc_sms_registration_status'];
		} else {
			$data['beetc_sms_registration_status'] = $this->config->get('beetc_sms_registration_status');
		}

		if (isset($this->request->post['beetc_sms_registrtion_otp_message'])) {
			$data['beetc_sms_registrtion_otp_message'] = $this->request->post['beetc_sms_registrtion_otp_message'];
		} else {
			$data['beetc_sms_registrtion_otp_message'] = $this->config->get('beetc_sms_registrtion_otp_message');
		}

		if (isset($this->request->post['beetc_sms_registrtion_approval'])) {
			$data['beetc_sms_registrtion_approval'] = $this->request->post['beetc_sms_registrtion_approval'];
		} else {
			$data['beetc_sms_registrtion_approval'] = $this->config->get('beetc_sms_registrtion_approval');
		}

		if (isset($this->request->post['beetc_sms_registrtion_disapproval'])) {
			$data['beetc_sms_registrtion_disapproval'] = $this->request->post['beetc_sms_registrtion_disapproval'];
		} else {
			$data['beetc_sms_registrtion_disapproval'] = $this->config->get('beetc_sms_registrtion_disapproval');
		}

		//Shopper
		if (isset($this->request->post['beetc_sms_shopper_registrtion'])) {
			$data['beetc_sms_shopper_registrtion'] = $this->request->post['beetc_sms_shopper_registrtion'];
		} else {
			$data['beetc_sms_shopper_registrtion'] = $this->config->get('beetc_sms_shopper_registrtion');
		}

		if (isset($this->request->post['beetc_sms_shopper_registration_status'])) {
			$data['beetc_sms_shopper_registration_status'] = $this->request->post['beetc_sms_shopper_registration_status'];
		} else {
			$data['beetc_sms_shopper_registration_status'] = $this->config->get('beetc_sms_shopper_registration_status');
		}

		if (isset($this->request->post['beetc_sms_shopper_registrtion_otp_message'])) {
			$data['beetc_sms_shopper_registrtion_otp_message'] = $this->request->post['beetc_sms_shopper_registrtion_otp_message'];
		} else {
			$data['beetc_sms_shopper_registrtion_otp_message'] = $this->config->get('beetc_sms_shopper_registrtion_otp_message');
		}

		if (isset($this->request->post['beetc_sms_shopper_registrtion_approval'])) {
			$data['beetc_sms_shopper_registrtion_approval'] = $this->request->post['beetc_sms_shopper_registrtion_approval'];
		} else {
			$data['beetc_sms_shopper_registrtion_approval'] = $this->config->get('beetc_sms_shopper_registrtion_approval');
		}

		if (isset($this->request->post['beetc_sms_shopper_registrtion_disapproval'])) {
			$data['beetc_sms_shopper_registrtion_disapproval'] = $this->request->post['beetc_sms_shopper_registrtion_disapproval'];
		} else {
			$data['beetc_sms_shopper_registrtion_disapproval'] = $this->config->get('beetc_sms_shopper_registrtion_disapproval');
		}

		if (isset($this->request->post['beetc_sms_shopper_reg_button_otpverify'])) {
			$data['beetc_sms_shopper_reg_button_otpverify'] = $this->request->post['beetc_sms_shopper_reg_button_otpverify'];
		} else {
			$data['beetc_sms_shopper_reg_button_otpverify'] = $this->config->get('beetc_sms_shopper_reg_button_otpverify');
		}

		if (isset($this->request->post['beetc_sms_shopper_reg_button_resend'])) {
			$data['beetc_sms_shopper_reg_button_resend'] = $this->request->post['beetc_sms_shopper_reg_button_resend'];
		} else {
			$data['beetc_sms_shopper_reg_button_resend'] = $this->config->get('beetc_sms_shopper_reg_button_resend');
		}
		//End shopper

		//beetc_sms_reg_button_otpverify
		if (isset($this->request->post['beetc_sms_reg_button_otpverify'])) {
			$data['beetc_sms_reg_button_otpverify'] = $this->request->post['beetc_sms_reg_button_otpverify'];
		} else {
			$data['beetc_sms_reg_button_otpverify'] = $this->config->get('beetc_sms_reg_button_otpverify');
		}

		if (isset($this->request->post['beetc_sms_reg_button_resend'])) {
			$data['beetc_sms_reg_button_resend'] = $this->request->post['beetc_sms_reg_button_resend'];
		} else {
			$data['beetc_sms_reg_button_resend'] = $this->config->get('beetc_sms_reg_button_resend');
		}

		if (isset($this->request->post['beetc_sms_forgotpassword_sms'])) {
			$data['beetc_sms_forgotpassword_sms'] = $this->request->post['beetc_sms_forgotpassword_sms'];
		} else {
			$data['beetc_sms_forgotpassword_sms'] = $this->config->get('beetc_sms_forgotpassword_sms');
		}
		
		if (isset($this->request->post['beetc_sms_orderstatus'])) {
			$data['beetc_sms_orderstatus'] = $this->request->post['beetc_sms_orderstatus'];
		} else {
			$data['beetc_sms_orderstatus'] = $this->config->get('beetc_sms_orderstatus');
		}
		//print_r($data['beetc_sms_orderstatus']);die();

		if (isset($this->request->post['beetc_sms_status'])) {
			$data['beetc_sms_status'] = $this->request->post['beetc_sms_status'];
		} else {
			$data['beetc_sms_status'] = $this->config->get('beetc_sms_status');
		}

		if (isset($this->request->post['beetc_sms_cost'])) {
			$data['beetc_sms_cost'] = $this->request->post['beetc_sms_cost'];
		} else {
			$data['beetc_sms_cost'] = $this->config->get('beetc_sms_cost');
		}

		if (isset($this->request->post['beetc_sms_otp_max_count'])) {
			$data['beetc_sms_otp_max_count'] = $this->request->post['beetc_sms_otp_max_count'];
		} else {
			$data['beetc_sms_otp_max_count'] = $this->config->get('beetc_sms_otp_max_count');
		}

		if (isset($this->request->post['beetc_sms_otp_max_count_time_limit'])) {
			$data['beetc_sms_otp_max_count_time_limit'] = $this->request->post['beetc_sms_otp_max_count_time_limit'];
		} else {
			$data['beetc_sms_otp_max_count_time_limit'] = $this->config->get('beetc_sms_otp_max_count_time_limit');
		}

		if (isset($this->request->post['beetc_sms_ssl'])) {
			$data['beetc_sms_ssl'] = $this->request->post['beetc_sms_ssl'];
		} else {
			$data['beetc_sms_ssl'] = $this->config->get('beetc_sms_ssl');
		}
		
		if (isset($this->request->post['beetc_sms_affiliate_approval'])) {
			$data['beetc_sms_affiliate_approval'] = $this->request->post['beetc_sms_affiliate_approval'];
		} else {
			$data['beetc_sms_affiliate_approval'] = $this->config->get('beetc_sms_affiliate_approval');
		}
		if (isset($this->request->post['beetc_sms_affiliate_disapproval'])) {
			$data['beetc_sms_affiliate_disapproval'] = $this->request->post['beetc_sms_affiliate_disapproval'];
		} else {
			$data['beetc_sms_affiliate_disapproval'] = $this->config->get('beetc_sms_affiliate_disapproval');
		}
		if (isset($this->request->post['beetc_sms_forgotpassword_affiliate'])) {
			$data['beetc_sms_forgotpassword_affiliate'] = $this->request->post['beetc_sms_forgotpassword_affiliate'];
		} else {
			$data['beetc_sms_forgotpassword_affiliate'] = $this->config->get('beetc_sms_forgotpassword_affiliate');
		}
		
		if (isset($this->request->post['beetc_sms_admin_customer'])) {
			$data['beetc_sms_admin_customer'] = $this->request->post['beetc_sms_admin_customer'];
		} else {
			$data['beetc_sms_admin_customer'] = $this->config->get('beetc_sms_admin_customer');
		}

		if (isset($this->request->post['beetc_sms_admin_order'])) {
			$data['beetc_sms_admin_order'] = $this->request->post['beetc_sms_admin_order'];
		} else {
			$data['beetc_sms_admin_order'] = $this->config->get('beetc_sms_admin_order');
		}

		if (isset($this->request->post['beetc_sms_admin_affiliate'])) {
			$data['beetc_sms_admin_affiliate'] = $this->request->post['beetc_sms_admin_affiliate'];
		} else {
			$data['beetc_sms_admin_affiliate'] = $this->config->get('beetc_sms_admin_affiliate');
		}

		if (isset($this->request->post['beetc_sms_admin_affiliate'])) {
			$data['beetc_sms_admin_affiliate'] = $this->request->post['beetc_sms_admin_affiliate'];
		} else {
			$data['beetc_sms_admin_affiliate'] = $this->config->get('beetc_sms_admin_affiliate');
		}

		if (isset($this->request->post['beetc_sms_otpverifystatus'])) {
			$data['beetc_sms_otpverifystatus'] = $this->request->post['beetc_sms_otpverifystatus'];
		} else {
			$data['beetc_sms_otpverifystatus'] = $this->config->get('beetc_sms_otpverifystatus');
		}

		if (isset($this->request->post['beetc_sms_otpmsg'])) {
			$data['beetc_sms_otpmsg'] = $this->request->post['beetc_sms_otpmsg'];
		} else {
			$data['beetc_sms_otpmsg'] = $this->config->get('beetc_sms_otpmsg');
		}

		if (isset($this->request->post['beetc_sms_otpverify'])) {
			$data['beetc_sms_otpverify'] = $this->request->post['beetc_sms_otpverify'];
		} else {
			$data['beetc_sms_otpverify'] = $this->config->get('beetc_sms_otpverify');
		}

		if (isset($this->request->post['beetc_sms_loginbtnstatus'])) {
			$data['beetc_sms_loginbtnstatus'] = $this->request->post['beetc_sms_loginbtnstatus'];
		} else {
			$data['beetc_sms_loginbtnstatus'] = $this->config->get('beetc_sms_loginbtnstatus');
		}

		if (isset($this->request->post['beetc_sms_loginotp'])) {
			$data['beetc_sms_loginotp'] = $this->request->post['beetc_sms_loginotp'];
		} else {
			$data['beetc_sms_loginotp'] = $this->config->get('beetc_sms_loginotp');
		}

		if (isset($this->request->post['beetc_sms_loginotpmsg'])) {
			$data['beetc_sms_loginotpmsg'] = $this->request->post['beetc_sms_loginotpmsg'];
		} else {
			$data['beetc_sms_loginotpmsg'] = $this->config->get('beetc_sms_loginotpmsg');
		}

		//beetc_sms_withdrawstatus
		if (isset($this->request->post['beetc_sms_withdrawstatus'])) {
			$data['beetc_sms_withdrawstatus'] = $this->request->post['beetc_sms_withdrawstatus'];
		} else {
			$data['beetc_sms_withdrawstatus'] = $this->config->get('beetc_sms_withdrawstatus');
		}

		//beetc_sms_otp_withdraw_msg
		if (isset($this->request->post['beetc_sms_otp_withdraw_msg'])) {
			$data['beetc_sms_otp_withdraw_msg'] = $this->request->post['beetc_sms_otp_withdraw_msg'];
		} else {
			$data['beetc_sms_otp_withdraw_msg'] = $this->config->get('beetc_sms_otp_withdraw_msg');
		}

		if (isset($this->request->post['beetc_sms_welcome_msg_status'])) {
			$data['beetc_sms_welcome_msg_status'] = $this->request->post['beetc_sms_welcome_msg_status'];
		} else {
			$data['beetc_sms_welcome_msg_status'] = $this->config->get('beetc_sms_welcome_msg_status');
		}

		if (isset($this->request->post['beetc_sms_welcome_msg'])) {
			$data['beetc_sms_welcome_msg'] = $this->request->post['beetc_sms_welcome_msg'];
		} else {
			$data['beetc_sms_welcome_msg'] = $this->config->get('beetc_sms_welcome_msg');
		}

		if (isset($this->request->post['beetc_sms_reset_password_status'])) {
			$data['beetc_sms_reset_password_status'] = $this->request->post['beetc_sms_reset_password_status'];
		} else {
			$data['beetc_sms_reset_password_status'] = $this->config->get('beetc_sms_reset_password_status');
		}

		if (isset($this->request->post['beetc_sms_reset_password_msg'])) {
			$data['beetc_sms_reset_password_msg'] = $this->request->post['beetc_sms_reset_password_msg'];
		} else {
			$data['beetc_sms_reset_password_msg'] = $this->config->get('beetc_sms_reset_password_msg');
		}

		$this->load->model('localisation/order_status');

		$data['order_statuses'] = $this->model_localisation_order_status->getOrderStatuses();
		
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/setting', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/setting')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}
		
		return !$this->error;
	}
}