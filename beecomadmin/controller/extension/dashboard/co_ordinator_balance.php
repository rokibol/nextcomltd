<?php
class ControllerExtensionDashboardCoOrdinatorBalance extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/dashboard/co_ordinator_balance');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('dashboard_co_ordinator_balance', $this->request->post);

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
			'href' => $this->url->link('extension/dashboard/co_ordinator_balance', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/dashboard/co_ordinator_balance', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true);

		if (isset($this->request->post['dashboard_co_ordinator_balance_width'])) {
			$data['dashboard_co_ordinator_balance_width'] = $this->request->post['dashboard_co_ordinator_balance_width'];
		} else {
			$data['dashboard_co_ordinator_balance_width'] = $this->config->get('dashboard_co_ordinator_balance_width');
		}

		$data['columns'] = array();
		
		for ($i = 3; $i <= 12; $i++) {
			$data['columns'][] = $i;
		}
				
		if (isset($this->request->post['dashboard_co_ordinator_balance_status'])) {
			$data['dashboard_co_ordinator_balance_status'] = $this->request->post['dashboard_co_ordinator_balance_status'];
		} else {
			$data['dashboard_co_ordinator_balance_status'] = $this->config->get('dashboard_co_ordinator_balance_status');
		}

		if (isset($this->request->post['dashboard_co_ordinator_balance_sort_order'])) {
			$data['dashboard_co_ordinator_balance_sort_order'] = $this->request->post['dashboard_co_ordinator_balance_sort_order'];
		} else {
			$data['dashboard_co_ordinator_balance_sort_order'] = $this->config->get('dashboard_co_ordinator_balance_sort_order');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/dashboard/co_ordinator_balance_form', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/dashboard/co_ordinator_balance')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
		
	public function dashboard() {
		$this->load->language('extension/dashboard/co_ordinator_balance');

		$data['user_token'] = $this->session->data['user_token'];

		return $this->load->view('extension/dashboard/co_ordinator_balance', $data);
	}

	public function co_ordinator_balance_get_update()
	{
		$json = array();

		$company_co_ordinator_user_id = $this->user->getId();

		$this->load->model('company/co_ordinator');
		$co_ordinator_info = $this->model_company_co_ordinator->getCoOrdinatorByLoggedUser($company_co_ordinator_user_id);
		if($co_ordinator_info) {
			$balance = $this->model_company_co_ordinator->getBalance($co_ordinator_info['co_ordinator_id'], $co_ordinator_info['co_ordinator_category_id']);

			$json['balance'] = ROUND($balance, 5);
		} else {
			$json['balance'] = 0;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_co_ordinator_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/co_ordinator');
		$co_ordinator_info = $this->model_company_co_ordinator->getCoOrdinatorByLoggedUser($company_co_ordinator_user_id);
		if($co_ordinator_info) {
			$balance = $this->model_company_co_ordinator->getBalance($co_ordinator_info['co_ordinator_id'], $co_ordinator_info['co_ordinator_category_id']);
		}

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			$data['co_ordinator_id'] = $co_ordinator_info['co_ordinator_id'];
			$data['co_ordinator_category_id'] = $co_ordinator_info['co_ordinator_category_id'];
			$data['withdraw_amount'] = $withdraw_amount;

			$this->model_company_co_ordinator->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 5);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
