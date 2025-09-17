<?php
class ControllerAccountWithdrawMobileBanking extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/withdraw_mobile_banking', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/withdraw_mobile_banking', '', true);

				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/withdraw_mobile_banking');

		$this->document->setTitle($this->language->get('heading_title'));

		$data['mainstatus'] = $this->config->get('beetc_sms_status');
		$data['beetc_sms_withdrawstatus'] = $this->config->get('beetc_sms_withdrawstatus');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/spinner.css');

		$data['customer_balance'] = $this->session->data['customer_balance'];

		if($mobile_session) {
			$data['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', 'mobile_session=1', true);
		} else {
			$data['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', '', true);
		}

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {

			$this->load->model('account/withdraw');

			$this->model_account_withdraw->addMobileBankingWithdrawRequest($this->customer->getId(), $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('account/account', '', true));
		}

		$this->load->model('account/withdraw');

		$this->load->model('account/customer_transaction');

		/*$total_last_30_days_total_point = $this->model_account_customer_transaction->getTransactionPointTotal($this->customer->getId());

		$data['is_eligible_for_withdraw'] = 0;
		if($total_last_30_days_total_point >= 10) {
			$data['is_eligible_for_withdraw'] = 1;
		}*/

		/*$this->load->model('account/upay_register');
		$my_upay_numbers = $this->model_account_upay_register->getMyValidUpayNumbers();

		$data['is_upay_number_available'] = count($my_upay_numbers) > 0 ? 1 : 0;

		$data['upay_numbers'] = $my_upay_numbers;*/

		$data['is_eligible_for_withdraw'] = 1;
		
		$withdraw_methods = $this->model_account_withdraw->getWithdrawMethod();

		$data['withdraw_methods'] = $withdraw_methods;

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_withdraw'),
			'href' => $this->url->link('account/withdraw', '', true)
		);

		if (isset($this->error['withdraw_amount'])) {
			$data['error_withdraw_amount'] = $this->error['withdraw_amount'];
		} else {
			$data['error_withdraw_amount'] = '';
		}

		if (isset($this->request->post['withdraw_amount'])) {
			$data['withdraw_amount'] = $this->request->post['withdraw_amount'];
		} else {
			$data['withdraw_amount'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/withdraw_mobile_banking', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/withdraw_mobile_banking', '', true);
		}
		
		if($mobile_session) {
			$data['back'] = $this->url->link('account/balance', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/balance', '', true);
		}

		if($mobile_session) {
			$data['back_to_home'] = $this->url->link('account/account', 'mobile_session=1', true);
		} else {
			$data['back_to_home'] = $this->url->link('account/account', '', true);
		}

		if($mobile_session) {
			$data['upay_add_link'] = $this->url->link('account/upay_register', 'mobile_session=1', true);
		} else {
			$data['upay_add_link'] = $this->url->link('account/upay_register', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/withdraw_mobile_banking', $data));
	}

	protected function validate() {
		$this->load->model('account/customer');
		$this->load->model('company/club_bonus_fund');
		$this->load->model('account/withdraw');
		$withdraw_amount_requested = $this->request->post['withdraw_amount'];
		if ((utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) > 6)) {
			$this->error['withdraw_amount'] = $this->language->get('error_withdraw_amount');
		}

		$is_withdraw_exists = $this->model_account_withdraw->isWithdrawExistsInSameNumber($this->request->post['method_number'], $this->request->post['withdraw_amount']);

		if(!$is_withdraw_exists) {
			$isWithdrawLimitExits = $this->model_account_withdraw->isWithdrawLimitExits($this->request->post['method_number'], $this->request->post['withdraw_amount']);
			if(!$isWithdrawLimitExits) {
				$generation_earning_total = $this->model_account_customer->getGenerationEarningTotal($this->customer->getId());
				$generation_earning_total = $generation_earning_total ? (float)$generation_earning_total : 0;

				$withdrawable_club_bonus = $this->model_company_club_bonus_fund->getCustomerWithdrawableFundBalance($this->customer->getId());

				$club_income = $this->model_account_customer->getClubIncome($this->customer->getId());

				$royalty_income = $this->model_account_customer->getCustomerRoyaltyIncome($this->customer->getId());

				$referral_income = $this->model_account_customer->getCustomerReferralIncome($this->customer->getId());

				$denied_amount = $this->model_account_customer->getDeniedReturnAmount($this->customer->getId());

				$total_income = $withdrawable_club_bonus + $generation_earning_total + $club_income + $royalty_income + $referral_income + $denied_amount;

				$withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($this->customer->getId());
				$withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($this->customer->getId());
				
				$total_withdrawed = 0;
				foreach($withdraw_history_mobile_banking as $withdraw_history) {
					$withdraw_amount = $withdraw_history['withdraw_amount'];
					$total_withdrawed += $withdraw_amount;
				}

				foreach($withdraw_history_branch as $withdraw_history) {
					$withdraw_amount = $withdraw_history['withdraw_amount'];
					$total_withdrawed += $withdraw_amount;
				}

				$available_balance = $total_income - $total_withdrawed;

				if((float)$withdraw_amount_requested > $available_balance){
					$this->error['withdraw_amount'] = $this->language->get('error_withdraw_amount');
				} else if((float)$withdraw_amount_requested < 55) {
					$this->error['withdraw_minimum_amount'] = $this->language->get('error_withdraw_minimum_amount');
				}
			}
		} else {
			$this->error['withdraw_amount'] = 'Same amount withdraw is not allowed in a day!';
		}

		return !$this->error;
	}

	function validate_before_send() {
		$json=array();

		$error_msg = '';

		$this->load->language('account/withdraw_mobile_banking');
		$this->load->model('account/customer');
		$this->load->model('company/club_bonus_fund');
		$this->load->model('account/withdraw');
		$withdraw_amount_requested = $this->request->post['withdraw_amount'];
		if ((utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) > 6)) {
			$error_msg = $this->language->get('error_withdraw_amount');
		}

		$is_withdraw_exists = $this->model_account_withdraw->isWithdrawExistsInSameNumber($this->request->post['method_number'], $this->request->post['withdraw_amount']);

		if(!$is_withdraw_exists) {
			$isWithdrawLimitExits = $this->model_account_withdraw->isWithdrawLimitExits($this->request->post['method_number'], $this->request->post['withdraw_amount']);
			if(!$isWithdrawLimitExits)
			{
				$generation_earning_total = $this->model_account_customer->getGenerationEarningTotal($this->customer->getId());
				$generation_earning_total = $generation_earning_total ? (float)$generation_earning_total : 0;

				$withdrawable_club_bonus = $this->model_company_club_bonus_fund->getCustomerWithdrawableFundBalance($this->customer->getId());

				$club_income = $this->model_account_customer->getClubIncome($this->customer->getId());

				$royalty_income = $this->model_account_customer->getCustomerRoyaltyIncome($this->customer->getId());

				$referral_income = $this->model_account_customer->getCustomerReferralIncome($this->customer->getId());

				$denied_amount = $this->model_account_customer->getDeniedReturnAmount($this->customer->getId());

				$total_income = $withdrawable_club_bonus + $generation_earning_total + $club_income + $royalty_income + $referral_income + $denied_amount;

				$withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($this->customer->getId());
				$withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($this->customer->getId());
				
				$total_withdrawed = 0;
				foreach($withdraw_history_mobile_banking as $withdraw_history) {
					$withdraw_amount = $withdraw_history['withdraw_amount'];
					$total_withdrawed += $withdraw_amount;
				}

				foreach($withdraw_history_branch as $withdraw_history) {
					$withdraw_amount = $withdraw_history['withdraw_amount'];
					$total_withdrawed += $withdraw_amount;
				}

				$available_balance = $total_income - $total_withdrawed;

				if((float)$withdraw_amount_requested > $available_balance){
					$error_msg = $this->language->get('error_withdraw_amount');
				} else if((float)$withdraw_amount_requested < 55) {
					$error_msg = $this->language->get('error_withdraw_minimum_amount');
				}
			} else {
				$error_msg = 'Maximum withdraw limit 50000 in a day for a number!';
			}
		} else {
			$error_msg = 'Same amount withdraw is not allowed in a day for a number!';
		}

		if($error_msg) {
			$json['status'] = 'FAILED_VALIDATION';
			$json['message'] = $error_msg;
		} else {
			$json['status'] = 'SUCCESS';
			$json['success'] = 'SUCCESS';
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function sendotp() {
		$json=array();

		if($this->validate())
		{
			$this->load->model('account/customer');
			$this->load->model('extension/beetcsms/beetcsmslog');
			$beetc_sms_withdrawstatus = $this->config->get('beetc_sms_withdrawstatus');
			$beetc_sms_otp_withdraw_msg = $this->config->get('beetc_sms_otp_withdraw_msg');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');
			if($beetc_sms_withdrawstatus){
				$successmsg = $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$successmsg = $this->language->get('text_success');
			}

			$customer_info = $this->model_account_customer->getCustomer($this->customer->getId());

			if(empty($customer_info['telephone'])){
				$json['error'] = $this->language->get('error_telephone');
			} else {
				$telephone = $customer_info['telephone'];

				if(empty($json['error'])){
					$otpcode = rand(100000,999999);
					
					$find = array(
						'{code}'
					);

					$replace = array(
						'code' => $otpcode
					);

					$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['otp_msg']))));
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
						
						$this->model_extension_beetcsms_beetcsmslog->save_withdraw_otp_log($data_sms_log);
					}

					$this->session->data['otpcode'] = $otpcode;
					$this->session->data['customernumber'] = $telephone;
					$this->session->data['otp_time'] = date('y-m-d h:i:s');
					
					$number = $telephone;
					$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
					$json['tele'] = $mask_number;
					$json['otpcode'] = $otpcode;
					$json['success'] = $successmsg;
				}
			}
		}
		else
		{
			$json['status'] = 'FAILED_VALIDATION';
			$json['message'] = 'Invalid amount!';
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function verify_otp() {
		$json=array();
		$otp_time = $this->session->data['otp_time'];
		$time_now = date('y-m-d h:i:s');
		$diff = strtotime($time_now) - strtotime($otp_time);
		
		$this->load->language('account/withdraw_mobile_banking');
		//if($diff <= 60)
		{
			$this->load->model('account/customer');

			$beetc_sms_withdrawstatus = $this->config->get('beetc_sms_withdrawstatus');
			$beetc_sms_otp_withdraw_msg = $this->config->get('beetc_sms_otp_withdraw_msg');
			if($beetc_sms_withdrawstatus){
				$successmsg = $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$errormsg = $this->language->get('entry_errormsg');
			}

			$otpcode =$this->session->data['otpcode'];
			
			if(empty($this->request->post['otp'])){
				$json['error'] = $this->language->get('entry_errormsg');
			} elseif($otpcode != $this->request->post['otp']){
				$beetc_sms_invalid_withdraw_otp_error_msg = $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['invalidotperrormsg'];
				if($beetc_sms_invalid_withdraw_otp_error_msg){
					$json['error'] = $beetc_sms_invalid_withdraw_otp_error_msg;
				} else {
					$json['error'] = $this->language->get('entry_errormsg');
				}
			} else {
				$json['success'] = $successmsg;
				$mobile_session = $this->request->get['mobile_session'];
				if($mobile_session) {
					$json['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', 'mobile_session=1', true);
				} else {
					$json['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', '', true);
				}
			}
		}

		$this->response->setOutput(json_encode($json));
	}

	public function resendotp(){
		
		$json=array();

		if($this->validate())
		{
			$this->load->language('account/withdraw_mobile_banking');
			$this->load->model('account/customer');
			$this->load->model('extension/beetcsms/beetcsmslog');
			$customer_info = $this->model_account_customer->getCustomer($this->customer->getId());
			$telephone = $customer_info['telephone'];

			$beetc_sms_withdrawstatus = $this->config->get('beetc_sms_withdrawstatus');
			$beetc_sms_otp_withdraw_msg = $this->config->get('beetc_sms_otp_withdraw_msg');
			$beetc_sms_cost = $this->config->get('beetc_sms_cost');
			if($beetc_sms_withdrawstatus){
				$successmsg = $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['successmsg'];
			} else {
				$successmsg = $this->language->get('entry_successmsg');
			}

			$otpcode = rand(100000,999999);
					
			$find = array(
				'{code}'
			);

			$replace = array(
				'code' => $otpcode
			);

			$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, $beetc_sms_otp_withdraw_msg[$this->config->get('config_language_id')]['otp_msg']))));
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
				
				$this->model_extension_beetcsms_beetcsmslog->save_withdraw_otp_log($data_sms_log);
			}
			$this->session->data['otpcode'] = $otpcode;
			$this->session->data['customernumber'] = $telephone;
			$this->session->data['otp_time'] = date('y-m-d h:i:s');
			
			$number = $telephone;
			$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
			$json['tele'] = $mask_number;
			$json['otpcode'] = $otpcode;
			$json['success'] = $successmsg;
		}
		else
		{
			$json['status'] = 'FAILED_VALIDATION';
			$json['message'] = 'Invalid amount!';
		}

		$this->response->setOutput(json_encode($json));
	}

	public function withdraw_mobile_banking_after_success_otp() {
		$json = array();
		$mobile_session = $this->request->get['mobile_session'];
		$this->load->language('account/withdraw_mobile_banking');
		
		if ($this->validate()) {

			$this->load->model('account/withdraw');

			$this->model_account_withdraw->addMobileBankingWithdrawRequest($this->customer->getId(), $this->request->post);

			$json['status'] = 'Success';
			if($mobile_session) {
				$json['redirect'] = $this->url->link('account/account', 'mobile_session=1', true);
			} else {
				$json['redirect'] = $this->url->link('account/account', '', true);
			}
		}
		else
		{
			$json['status'] = 'Failed';
			//$json['message'] = 'Invalid Amount!';

			if (isset($this->error['withdraw_amount'])) {
				$json['message'] = $this->error['withdraw_amount'];
			} else {
				$json['message'] = '';
			}

			if (isset($this->error['withdraw_minimum_amount'])) {
				$json['message'] = $this->error['withdraw_minimum_amount'];
			} else {
				$json['message'] = '';
			}
		}
		

		$this->response->setOutput(json_encode($json));
	}
}