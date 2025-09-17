<?php
class ControllerAccountBalance extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/balance', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/balance', '', true);

				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/tablefixed.css');
		
		$this->load->language('account/balance');

		$this->document->setTitle($this->language->get('heading_title'));

		/*if ($this->request->server['REQUEST_METHOD'] == 'POST') {
			$this->load->model('account/customer');

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('account/account', '', true));
		}*/

		$this->load->model('account/customer_balance');
		$this->load->model('account/withdraw');
		$this->load->model('account/customer');
		$this->load->model('company/club_bonus_fund');

		/*$total_point = $this->model_account_customer->getPointEarningTotal($this->customer->getId());
		$temp_total_point = $this->model_account_customer->getCustomerTempPoint($this->customer->getId());

		$data['total_point'] = $total_point + $temp_total_point;*/

		/*$withdraw_history_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranch($this->customer->getId());
		$withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($this->customer->getId());

		
		$data['withdraw_history_branch'] = $withdraw_history_branch;
		$data['withdraw_history_mobile_banking'] = $withdraw_history_mobile_banking;*/

		$generation_earning_total = $this->model_account_customer->getGenerationEarningTotal($this->customer->getId());
		$generation_earning_total = $generation_earning_total ? (float)$generation_earning_total : 0;
		$data['generation_earning_total'] = $generation_earning_total;

		$withdrawable_club_bonus = $this->model_company_club_bonus_fund->getCustomerWithdrawableFundBalance($this->customer->getId());
		$data['withdrawable_club_bonus'] = $withdrawable_club_bonus;

		$club_income = $this->model_account_customer->getClubIncome($this->customer->getId());
		$data['club_income'] = number_format($club_income, 10);

		$royalty_income = $this->model_account_customer->getCustomerRoyaltyIncome($this->customer->getId());
		$data['royalty_income'] = $royalty_income;

		$referral_income = $this->model_account_customer->getCustomerReferralIncome($this->customer->getId());
		$data['referral_income'] = $referral_income;

		$denied_amount = $this->model_account_customer->getDeniedReturnAmount($this->customer->getId());
		$data['denied_amount'] = $denied_amount;

		$total_income = $withdrawable_club_bonus + $generation_earning_total + $club_income + $royalty_income + $referral_income;// + $denied_amount;

		$total_withdraw_branch = $this->model_account_withdraw->getWithdrawHistoryFromBranchSummery($this->customer->getId());
		$total_withdraw_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBankingSummery($this->customer->getId());

		$total_withdrawed = $total_withdraw_branch + $total_withdraw_mobile_banking;
		/*foreach($withdraw_history_mobile_banking as $withdraw_history) {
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
		}*/

		$balance = $total_income - $total_withdrawed;

		$data['total_income'] = round($total_income, 2);
		$data['total_withdrawed'] = round($total_withdrawed, 2);
		$data['balance'] = round($balance < 0 ? '(' . substr($balance, 1) . ')' : $balance, 2);

		$this->session->data['customer_balance'] = $balance;

		$data['withdraw_from_branch'] = $this->url->link('account/withdraw_from_branch', '', true);
		$data['withdraw_by_mobile_bank'] = $this->url->link('account/withdraw_mobile_banking', '', true);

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
			'text' => $this->language->get('text_balance'),
			'href' => $this->url->link('account/balance', '', true)
		);

		$data['back'] = $this->url->link('account/account', '', true);

		$data['team_point'] = $this->url->link('account/team_point', '', true);

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/balance', $data));
	}

	public function getGeneration()
	{
		$json = array();

		$this->load->model('account/customer');

		if (isset($this->request->get['parent']) && $this->request->get['parent'] != '#') {
			$customer_id = $this->request->get['parent'];
		
			$generation_data = $this->model_account_customer->getCustomerFirstGeneration($customer_id);
			
			foreach($generation_data as $generation)
			{
				$json[] = array(
					"id" => $generation['customer_id'],
					"text" => $generation['firstname'] . ' ' . $generation['lastname'],
					"icon" => "fa fa-folder icon-lg",
					"children" => true,
					"type" => "root"
				);
			}
		}
		else
		{
			$generation_data = $this->model_account_customer->getCustomerFirstGeneration($this->customer->getId());
			
			foreach($generation_data as $generation)
			{
				$json[] = array(
					"id" => $generation['customer_id'],
					"text" => $generation['firstname'] . ' ' . $generation['lastname'],
					"icon" => "fa fa-folder icon-lg",
					"children" => true,
					"type" => "root"
				);
			}
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	public function withdraw_mobile_banking_history()
	{
		if ($this->customer->isLogged()) {
			$json = array();

			$this->load->model('account/withdraw');
			$json = $withdraw_history_mobile_banking = $this->model_account_withdraw->getWithdrawHistoryMobileBanking($this->customer->getId());

			$this->response->addHeader('Content-type: text/json');
			$this->response->addHeader('Content-Type: application/json');
			$this->response->addHeader('Access-Control-Allow-Origin: *');
			$this->response->setOutput(json_encode($json));
		}
	}

	public function withdraw_agent_history()
	{
		if ($this->customer->isLogged()) {
			$json = array();

			$this->load->model('account/withdraw');
			$json = $withdraw_history_agent = $this->model_account_withdraw->getWithdrawHistoryFromBranchSummery($this->customer->getId());

			$this->response->addHeader('Content-type: text/json');
			$this->response->addHeader('Content-Type: application/json');
			$this->response->addHeader('Access-Control-Allow-Origin: *');
			$this->response->setOutput(json_encode($json));
		}
	}

	public function deny_branch_withdraw() {
		$json = array();
		$this->load->model('account/withdraw');
		$withdraw_id = $this->request->post['withdraw_id'];
		$status = $this->model_account_withdraw->denyWithdrawRequest_Branch($withdraw_id, $this->customer->getId());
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