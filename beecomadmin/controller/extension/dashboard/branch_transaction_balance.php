<?php
class ControllerExtensionDashboardBranchTransactionBalance extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/dashboard/branch_transaction_balance');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('dashboard_branch_transaction_balance', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true));
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/dashboard/branch_transaction_balance', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/dashboard/branch_transaction_balance', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true);

		if (isset($this->request->post['dashboard_branch_transaction_balance_width'])) {
			$data['dashboard_branch_transaction_balance_width'] = $this->request->post['dashboard_branch_transaction_balance_width'];
		} else {
			$data['dashboard_branch_transaction_balance_width'] = $this->config->get('dashboard_branch_transaction_balance_width');
		}

		$data['columns'] = array();
		
		for ($i = 3; $i <= 12; $i++) {
			$data['columns'][] = $i;
		}
				
		if (isset($this->request->post['dashboard_branch_transaction_balance_status'])) {
			$data['dashboard_branch_transaction_balance_status'] = $this->request->post['dashboard_branch_transaction_balance_status'];
		} else {
			$data['dashboard_branch_transaction_balance_status'] = $this->config->get('dashboard_branch_transaction_balance_status');
		}

		if (isset($this->request->post['dashboard_branch_transaction_balance_sort_order'])) {
			$data['dashboard_branch_transaction_balance_sort_order'] = $this->request->post['dashboard_branch_transaction_balance_sort_order'];
		} else {
			$data['dashboard_branch_transaction_balance_sort_order'] = $this->config->get('dashboard_branch_transaction_balance_sort_order');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/dashboard/branch_transaction_balance_form', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/dashboard/branch_transaction_balance')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
	
	public function dashboard() {
		$this->load->language('extension/dashboard/branch_transaction_balance');

		if(isset($this->session->data['user_branch_info']))
		{
			$branch_name_info = $this->session->data['user_branch_info'];
			$filter_company_branch_id = $branch_name_info['branch_id'];
		}
		else
		{
			$filter_company_branch_id = 0;
		}
		$sort = 'receive_method_name';

		$order = 'receive_method_name';

		$filter_data = array(
			'filter_company_branch_id' => $filter_company_branch_id,
			'sort'  => $sort,
			'order' => $order
		);

		$this->load->model('company/receive_method');
		$results = $this->model_company_receive_method->getReceiveMethods($filter_data);

		$data['receive_methods'] = $results;

		$data['user_token'] = $this->session->data['user_token'];
		$data['withdraw_link'] = $this->url->link('extension/dashboard/branch_transaction_balance', 'user_token=' . $this->session->data['user_token'], true);

		return $this->load->view('extension/dashboard/branch_transaction_balance', $data);
	}

	public function branch_transaction_balance_get_update()
	{
		$json = array();

		$branch_name_info = $this->session->data['user_branch_info'];
		$company_branch_id = $branch_name_info['branch_id'];

		if($company_branch_id > 0)
		{
			$json['company_branch_id'] = $company_branch_id;
			$json['is_branch_manager'] = true;
		}

		$this->load->model('company/branch');

		$balance = $this->model_company_branch->getBranchTransactionBalance($company_branch_id);

		$json['balance'] = ROUND($balance, 5);

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_from_company()
	{
		$json = array();

		$this->load->model('company/branch');

		$branch_name_info = $this->session->data['user_branch_info'];
		$company_branch_id = $branch_name_info['branch_id'];

		$withdraw_amount = $this->request->post['withdraw_amount'];

		$balance = $this->model_company_branch->getBranchTransactionBalance($company_branch_id);

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			$data['branch_id'] = $company_branch_id;
			$data['withdraw_amount'] = $withdraw_amount;

			$this->model_company_branch->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 5);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	//recharge_balance
	function recharge_balance()
	{
		$json = array();

		$this->load->model('company/branch');

		$branch_name_info = $this->session->data['user_branch_info'];
		$company_branch_id = $branch_name_info['branch_id'];

		$recharge_amount = $this->request->post['recharge_amount'];

		$balance = $this->model_company_branch->getBranchTransactionBalance($company_branch_id);

		if($recharge_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			$data['branch_id'] = $company_branch_id;
			$data['recharge_amount'] = $recharge_amount;
			$data['branch_user_id'] = $this->user->getId();

			$this->model_company_branch->addRechargeBranchBalance($data);
			$branch_balance = $this->model_company_branch->getBalance($company_branch_id);

			$json['success'] = 'Success';

			$json['Branch_New_Balance'] = ROUND($branch_balance, 5);
			$json['New_Balance'] = ROUND($balance - $recharge_amount, 5);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_bank_deposit()
	{
		$json = array();

		$this->load->model('company/branch');

		$branch_name_info = $this->session->data['user_branch_info'];
		$company_branch_id = $branch_name_info['branch_id'];

		$receive_method_id = $this->request->post['receive_method'];
		$withdraw_amount = $this->request->post['withdraw_amount'];

		$balance = $this->model_company_branch->getBranchTransactionBalance($company_branch_id);

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			$data['branch_id'] = $company_branch_id;
			$data['receive_method_id'] = $receive_method_id;
			$data['withdraw_amount'] = $withdraw_amount;

			$this->model_company_branch->addWithdrawBankDeposit($data);

			$json['success'] = 'Success';
			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 5);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
