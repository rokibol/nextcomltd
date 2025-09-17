<?php
class ControllerCompanyCompanyProfitTrainingDepartment extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/dashboard/company_profit_training_department');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('dashboard_company_profit_training_department', $this->request->post);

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
			'href' => $this->url->link('extension/dashboard/company_profit_training_department', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/dashboard/company_profit_training_department', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true);

		if (isset($this->request->post['dashboard_company_profit_training_department_width'])) {
			$data['dashboard_company_profit_training_department_width'] = $this->request->post['dashboard_company_profit_training_department_width'];
		} else {
			$data['dashboard_company_profit_training_department_width'] = $this->config->get('dashboard_company_profit_training_department_width');
		}

		$data['columns'] = array();
		
		for ($i = 3; $i <= 12; $i++) {
			$data['columns'][] = $i;
		}
				
		if (isset($this->request->post['dashboard_company_profit_training_department_status'])) {
			$data['dashboard_company_profit_training_department_status'] = $this->request->post['dashboard_company_profit_training_department_status'];
		} else {
			$data['dashboard_company_profit_training_department_status'] = $this->config->get('dashboard_company_profit_training_department_status');
		}

		if (isset($this->request->post['dashboard_company_profit_training_department_sort_order'])) {
			$data['dashboard_company_profit_training_department_sort_order'] = $this->request->post['dashboard_company_profit_training_department_sort_order'];
		} else {
			$data['dashboard_company_profit_training_department_sort_order'] = $this->config->get('dashboard_company_profit_training_department_sort_order');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/dashboard/company_profit_training_department_form', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/dashboard/company_profit_training_department')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	public function dashboard() {
		$this->load->language('extension/dashboard/company_profit_training_department');

		$data['user_token'] = $this->session->data['user_token'];
		$data['income_history_link'] = $this->url->link('company/company_profit_training_department_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link'] = $this->url->link('company/company_profit_training_department_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		return $this->load->view('extension/dashboard/company_profit_training_department', $data);
	}

	public function company_profit_training_department_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_training_department');

		$balance = $this->model_company_company_profit_training_department->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_training_department_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_training_department');
		
		$balance = $this->model_company_company_profit_training_department->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_training_department->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
