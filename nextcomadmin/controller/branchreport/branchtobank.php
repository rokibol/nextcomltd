<?php
class ControllerBranchReportBranchToBank extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('branchreport/branchtobank');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch');

		$this->getList();
	}

	protected function getList() {
		if(isset($this->session->data['user_branch_info']))
		{
			$branch_name_info = $this->session->data['user_branch_info'];
			$filter_requested_branch_id = $branch_name_info['branch_id'];
		}
		else
		{
			$filter_requested_branch_id = 0;
		}

		if($filter_requested_branch_id > 0)
		{
			$filter_company_branch_id = $filter_requested_branch_id;
			$data['is_branch_manager'] = true;
		}
		else
		{
			if (isset($this->request->get['filter_company_branch_id'])) {
				$filter_company_branch_id = $this->request->get['filter_company_branch_id'];
			} else {
				$filter_company_branch_id = '';
			}
			$data['is_branch_manager'] = false;
		}

        if (isset($this->request->get['filter_receive_method_id']))
		{
            $filter_receive_method_id = $this->request->get['filter_receive_method_id'];
		}
		else
		{
			$filter_receive_method_id = 0;
		}

		if (isset($this->request->get['filter_amount'])) {
			$filter_amount = $this->request->get['filter_amount'];
		} else {
			$filter_amount = '';
		}

		if (isset($this->request->get['filter_date_added'])) {
			$filter_date_added = $this->request->get['filter_date_added'];
		} else {
			$filter_date_added = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'withdraw_branch_to_bank_id';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'ASC';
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
			'href' => $this->url->link('branchreport/branchtobank', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['user_token'] = $this->session->data['user_token'];

		$data['withdraw_list'] = array();

		$filter_data = array(
			'filter_company_branch_id' => $filter_company_branch_id,
			'filter_receive_method_id' => $filter_receive_method_id,
			'filter_amount' => $filter_amount,
			'filter_date_added' => $filter_date_added,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_company_branch_id'] = $filter_company_branch_id;
		$data['filter_receive_method_id'] = $filter_receive_method_id;
		$data['filter_amount'] = $filter_amount;
		$data['filter_date_added'] = $filter_date_added;

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		$withdraw_total = $this->model_company_branch->getTotalWithdrawBranchToBank($filter_data);
		$withdraw_results = $this->model_company_branch->getWithdrawBranchToBank($filter_data);

		foreach ($withdraw_results as $result) {
			$data['withdraw_results'][] = array(
				'withdraw_branch_to_bank_id' => $result['withdraw_branch_to_bank_id'],
				'withdraw_branch_name' => $result['branch_name'],
                'receive_method_id' => $result['receive_method_id'],
				'receive_method_name' => $result['receive_method_name'],
				'branch_id' => $result['branch_id'],
				'withdraw_amount'               => $result['withdraw_amount'],
				'date_added'               => $result['date_added']
			);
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

		$data['sort_branch_name'] = $this->url->link('branchreport/branchtobank', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_withdraw_amount'] = $this->url->link('branchreport/branchtobank', 'user_token=' . $this->session->data['user_token'] . '&sort=wbfc.withdraw_amount' . $url, true);
		$data['sort_date_added'] = $this->url->link('branchreport/branchtobank', 'user_token=' . $this->session->data['user_token'] . '&sort=wbfc.date_added' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $withdraw_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($withdraw_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($withdraw_total - $this->config->get('config_limit_admin'))) ? $withdraw_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $withdraw_total, ceil($withdraw_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('branchreport/branchtobank', $data));
	}

	public function approveToBank()
	{
		$json = array();

		$withdraw_branch_from_company_id = $this->request->get['withdraw_branch_from_company_id'];

		$this->load->model('company/branch');

		$this->model_company_branch->ApproveWithdrawRecordToBank($withdraw_branch_from_company_id);

		$json['success'] = 'Success';

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

}
