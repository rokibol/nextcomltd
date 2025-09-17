<?php
class ControllerCompanyCompanyProfitOwnBuildingDevelopmentWithdrawHistory extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/company_profit_own_building_development_withdraw_history');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_profit_own_building_development');

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_withdraw_date_from'])) {
			$filter_withdraw_date_from = $this->request->get['filter_withdraw_date_from'];
		} else {
			$filter_withdraw_date_from = '';
		}

		if (isset($this->request->get['filter_withdraw_date_to'])) {
			$filter_withdraw_date_to = $this->request->get['filter_withdraw_date_to'];
		} else {
			$filter_withdraw_date_to = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'icrd.id';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'DESC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('company/company_profit_own_building_development_withdraw_history', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['company_to_branch_balance_transfers'] = array();

		$filter_data = array(
			'filter_withdraw_date_from' => $filter_withdraw_date_from,
			'filter_withdraw_date_to' => $filter_withdraw_date_to,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_withdraw_date_from'] = $filter_withdraw_date_from;
		$data['filter_withdraw_date_to'] = $filter_withdraw_date_to;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/company_profit_own_building_development');
		
		$company_withdraw_total = $this->model_company_company_profit_own_building_development->getTotalCompanyWithdraw($filter_data);
		$results = $this->model_company_company_profit_own_building_development->getCompanyWithdraws($filter_data);

		foreach ($results as $result) {
			$row_data = array(
				'id' 		=> $result['id'],
				'withdraw_amount'       => $result['withdraw_amount'],
				'withdraw_date'            => $result['withdraw_date']
			);
			
			$data['company_withdraws'][] = $row_data;
		}

		$url = '';
		$order_direction = '';

		if ($order == 'ASC') {
			$url .= '&order=DESC';
			$order_direction = 'A-Z';
		} else {
			$url .= '&order=ASC';
			$order_direction = 'Z-A';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_withdraw_amount'] = $this->url->link('company/company_profit_own_building_development_withdraw_history', 'user_token=' . $this->session->data['user_token'] . '&sort=icrd.withdraw_amount' . $url, true);
		$data['sort_withdraw_date'] = $this->url->link('company/company_profit_own_building_development_withdraw_history', 'user_token=' . $this->session->data['user_token'] . '&sort=icrd.withdraw_date' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $company_withdraw_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/company_profit_own_building_development_withdraw_history', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($company_withdraw_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($company_withdraw_total - $this->config->get('config_limit_admin'))) ? $company_withdraw_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $company_withdraw_total, ceil($company_withdraw_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/company_profit_own_building_development_withdraw_history_list', $data));
	}

	public function approve() {
		$this->load->language('company/company_profit_withdraw_history');

		$json = array();

		if (!$this->user->hasPermission('modify', 'company/company_profit_own_building_development_withdraw_history')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('company/company_profit_own_building_development');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_company_company_profit_own_building_development->approveWithdrawRequest_CompanyProfit($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
