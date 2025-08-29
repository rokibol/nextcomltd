<?php
class ControllerApiWithdrawMobileBanking extends Controller {
	private $error = array();

	public function index() {
		$data = array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			
			$this->load->model('account/upay_register');
			$this->load->model('account/withdraw');
			$my_upay_numbers = $this->model_account_upay_register->getMyValidUpayNumbersByCustomerId($customer_id);

			$data['upay_numbers'] = $my_upay_numbers;
			
			$withdraw_methods = $this->model_account_withdraw->getWithdrawMethod();

			$data['withdraw_methods'] = $withdraw_methods;
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

	public function validate() {
		$data = array();
        $customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/withdraw');
            
			if ((utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['withdraw_amount'], ENT_QUOTES, 'UTF-8')) > 6)) {
				$data['error'][] = $this->language->get('error_withdraw_amount');
			}

			if ((utf8_strlen(html_entity_decode($this->request->post['withdraw_method_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['withdraw_method_id'], ENT_QUOTES, 'UTF-8')) > 11)) {
				$data['error'][] = $this->language->get('error_withdraw_method_id');
			}

			if ((utf8_strlen(html_entity_decode($this->request->post['method_number'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['method_number'], ENT_QUOTES, 'UTF-8')) > 11)) {
				$data['error'][] = $this->language->get('error_method_number');
			}

			$is_withdraw_exists = $this->model_account_withdraw->isWithdrawExistsInSameNumber($this->request->post['method_number'], $this->request->post['withdraw_amount']);
			if($is_withdraw_exists) {
				$data['error'][] = 'Same amount withdraw is not allowed in a day!';
			}

			$isWithdrawLimitExits = $this->model_account_withdraw->isWithdrawLimitExits($this->request->post['method_number'], $this->request->post['withdraw_amount']);
			if($isWithdrawLimitExits) {
				$data['error'][] = 'Your maximum limit exits!';
			}

			if( !$data['error'] ) {
				$status = $this->validate_amount($customer_id, $this->request->post['withdraw_amount']);
                if($status['status'] == 'SUCCESS') {
                    $data['success'] = 'Valid amount.';
                } else {
                    $data['error']['msg'] = $status['status'];
                }
            }
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

	private function validate_amount($customer_id, $withdraw_amount_requested) {
		$data = array();

		$this->load->model('account/customer');
		$this->load->model('company/club_bonus_fund');
		$this->load->model('account/withdraw');

		$generation_earning_total = $this->model_account_customer->getGenerationEarningTotal($customer_id);
		$generation_earning_total = $generation_earning_total ? (float)$generation_earning_total : 0;

		$withdrawable_club_bonus = $this->model_company_club_bonus_fund->getCustomerWithdrawableFundBalance($customer_id);

		$club_income = $this->model_account_customer->getClubIncome($customer_id);

		$royalty_income = $this->model_account_customer->getCustomerRoyaltyIncome($customer_id);

		$referral_income = $this->model_account_customer->getCustomerReferralIncome($customer_id);

		$denied_amount = $this->model_account_customer->getDeniedReturnAmount($customer_id);

		$total_income = $withdrawable_club_bonus + $generation_earning_total + $club_income + $royalty_income + $referral_income + $denied_amount;

		$withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($customer_id);
		$withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($customer_id);
		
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
			$data['status'] = $this->language->get('error_withdraw_amount');
		} else if((float)$withdraw_amount_requested < 55) {
			$data['status'] = $this->language->get('error_withdraw_minimum_amount');
		} else {
			$data['status'] = 'SUCCESS';
		}

		return $data;
	}

	public function sendotp() {
		$data=array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$status = $this->validate_amount($customer_id, $this->request->post['withdraw_amount']);
			
			if($status['status'] == 'SUCCESS')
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

				$customer_info = $this->model_account_customer->getCustomer($customer_id);

				if(empty($customer_info['telephone'])){
					$data['error'] = $this->language->get('error_telephone');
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
						$this->session->data['otp_time'] = time();
						
						$number = $telephone;
						$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
						$data['tele'] = $mask_number;
						$data['otpcode'] = $otpcode;
						$data['success'] = $successmsg;
					}
				}
			}
			else
			{
				$data['status'] = 'FAILED_VALIDATION';
				$data['message'] = $status['status'];
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

	public function verify_otp() {
		$json=array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$otp_time = $this->session->data['otp_time'];
			
			$diff = time() - $otp_time;
			$json['diff'] = $diff;
			$this->load->language('account/withdraw_mobile_banking');
			$this->session->data['otp_verification_status'] = "FAILED";

			if($diff <= 60)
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
					unset($this->session->data['otp_time']);
                    $this->session->data['otp_verification_status'] = "SUCCESS";
					if($mobile_session) {
						$json['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', 'mobile_session=1', true);
					} else {
						$json['data_post_url'] = $this->url->link('account/withdraw_mobile_banking/withdraw_mobile_banking_after_success_otp', '', true);
					}
				}
			} else {
                $json['error'] = 'OTP Timed out!';
                unset($this->session->data['otp_time']);
            }
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function resendotp(){
		$json = array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$status = $this->validate_amount($customer_id, $this->request->post['withdraw_amount']);
			
			if($status['status'] == 'SUCCESS') {
				
				$this->load->language('account/withdraw_mobile_banking');
				$this->load->model('account/customer');
				$this->load->model('extension/beetcsms/beetcsmslog');
				$customer_info = $this->model_account_customer->getCustomer($customer_id);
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
				$this->session->data['otp_time'] = time();
				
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
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function withdraw_mobile_banking_after_success_otp() {
		$json = array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			if($this->session->data['otp_verification_status'] == "SUCCESS") {
				$mobile_session = $this->request->get['mobile_session'];
				$this->load->language('account/withdraw_mobile_banking');
				
				if ($this->validate_amount($customer_id, $this->request->post['withdraw_amount'])) {

					$this->load->model('account/withdraw');

					$this->model_account_withdraw->addMobileBankingWithdrawRequest($customer_id, $this->request->post);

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
			} else {
				$json['status'] = 'Failed';
			}
			unset($this->session->data['otp_verification_status']);
		}		

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}