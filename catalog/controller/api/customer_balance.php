<?php
class ControllerApiCustomerBalance extends Controller {
	public function index() {
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer_balance');
            $this->load->model('account/withdraw');
            $this->load->model('account/customer');
            $this->load->model('company/club_bonus_fund');

            $total_point = $this->model_account_customer->getPointEarningTotal($customer_id);
            $temp_total_point = $this->model_account_customer->getCustomerTempPoint($customer_id);

            $data['total_point'] = $total_point + $temp_total_point;

            $withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($customer_id);
            $withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($customer_id);

            
            $data['withdraw_history_branch'] = $withdraw_history_branch;
            $data['withdraw_history_mobile_banking'] = $withdraw_history_mobile_banking;

            $generation_earning_total = $this->model_account_customer->getGenerationEarningTotal($customer_id);
            $generation_earning_total = $generation_earning_total ? (float)$generation_earning_total : 0;
            $data['generation_earning_total'] = $generation_earning_total;

            $withdrawable_club_bonus = $this->model_company_club_bonus_fund->getCustomerWithdrawableFundBalance($customer_id);
            $data['withdrawable_club_bonus'] = $withdrawable_club_bonus;

            $club_income = $this->model_account_customer->getClubIncome($customer_id);
            $data['club_income'] = number_format($club_income, 10);

            $royalty_income = $this->model_account_customer->getCustomerRoyaltyIncome($customer_id);
            $data['royalty_income'] = $royalty_income;

            $referral_income = $this->model_account_customer->getCustomerReferralIncome($customer_id);
            $data['referral_income'] = $referral_income;

            $denied_amount = $this->model_account_customer->getDeniedReturnAmount($customer_id);
            $data['denied_amount'] = $denied_amount;

            $total_income = $withdrawable_club_bonus + $generation_earning_total + $club_income + $royalty_income + $referral_income;// + $denied_amount;

            $total_withdrawed = 0;
            foreach($withdraw_history_mobile_banking as $withdraw_history) {
                if($withdraw_history['is_approved'] != 2) {
                    $withdraw_amount = $withdraw_history['withdraw_amount'];
                    $total_withdrawed += $withdraw_amount;
                }
            }

            foreach($withdraw_history_branch as $withdraw_history) {
                if($withdraw_history['is_approved'] != 2) {
                    $withdraw_amount = $withdraw_history['withdraw_amount'];
                    $total_withdrawed += $withdraw_amount;
                }
            }

            $balance = $total_income - $total_withdrawed;

            $data['total_income'] = $total_income;
            $data['total_withdrawed'] = $total_withdrawed;
            $data['balance'] = $balance < 0 ? '(' . substr($balance, 1) . ')' : $balance;
		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

    public function withdraw_history_branch() {
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer_balance');
            $this->load->model('account/withdraw');
            $this->load->model('account/customer');
            $this->load->model('company/club_bonus_fund');

            $withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($customer_id);
            
            $data['withdraw_history_branch'] = $withdraw_history_branch;
            
		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

    public function withdraw_history_mobile() {
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer_balance');
            $this->load->model('account/withdraw');
            $this->load->model('account/customer');
            $this->load->model('company/club_bonus_fund');

            $withdraw_history_mobile = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($customer_id);
            
            $data['withdraw_history_mobile'] = $withdraw_history_mobile;
            
		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

    public function deny_branch_withdraw() {
		$json = array();
        $customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
            $this->load->model('account/withdraw');

            $withdraw_id = $this->request->post['withdraw_id'];
            $status = $this->model_account_withdraw->denyWithdrawRequest_Branch($withdraw_id, $customer_id);
            if($status) {
                $json['status'] = "SUCCESS";
            } else {
                $json['status'] = "FAILED";
            }
            $this->response->addHeader('Content-type: text/json');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->addHeader('Access-Control-Allow-Origin: *');
            $this->response->setOutput(json_encode($json));
        }
	}
}
