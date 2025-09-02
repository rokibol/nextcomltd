<?php
class ControllerExtensionDashboardAdminBalance extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('extension/dashboard/admin_balance');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_setting_setting->editSetting('dashboard_admin_balance', $this->request->post);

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
			'href' => $this->url->link('extension/dashboard/admin_balance', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['action'] = $this->url->link('extension/dashboard/admin_balance', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=dashboard', true);

		if (isset($this->request->post['dashboard_admin_balance_width'])) {
			$data['dashboard_admin_balance_width'] = $this->request->post['dashboard_admin_balance_width'];
		} else {
			$data['dashboard_admin_balance_width'] = $this->config->get('dashboard_admin_balance_width');
		}

		$data['columns'] = array();
		
		for ($i = 3; $i <= 12; $i++) {
			$data['columns'][] = $i;
		}
				
		if (isset($this->request->post['dashboard_admin_balance_status'])) {
			$data['dashboard_admin_balance_status'] = $this->request->post['dashboard_admin_balance_status'];
		} else {
			$data['dashboard_admin_balance_status'] = $this->config->get('dashboard_admin_balance_status');
		}

		if (isset($this->request->post['dashboard_admin_balance_sort_order'])) {
			$data['dashboard_admin_balance_sort_order'] = $this->request->post['dashboard_admin_balance_sort_order'];
		} else {
			$data['dashboard_admin_balance_sort_order'] = $this->config->get('dashboard_admin_balance_sort_order');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/dashboard/admin_balance_form', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/dashboard/admin_balance')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
		
	public function dashboard() {
		$this->load->language('extension/dashboard/admin_balance');

		$data['user_token'] = $this->session->data['user_token'];

		return $this->load->view('extension/dashboard/admin_balance_info', $data);
	}

	public function admin_balance_get_update()
	{
		$json = array();
		$user_id = $this->user->getId();
		
		if($user_id > 0)
		{
			$json['user_id'] = $user_id;
			$json['is_admin_user'] = true;
		}

		$this->load->model('company/company_to_admin_balance_transfer');

		$balance = $this->model_company_company_to_admin_balance_transfer->getBalance($user_id);

		$json['balance'] = ROUND($balance, 5);

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
