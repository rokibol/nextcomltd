<?php
class ControllerCustomerWithdrawRequestFromBranch extends Controller {
	public function index() {
		$this->getList();
	}

	public function getList() {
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
			$filter_branch_id = $filter_requested_branch_id;
			$data['is_branch_manager'] = true;
		}
		else
		{
			if (isset($this->request->get['filter_branch_id'])) {
				$filter_branch_id = $this->request->get['filter_branch_id'];
			} else {
				$filter_branch_id = '';
			}
			$data['is_branch_manager'] = false;
		}

		$this->load->language('customer/withdraw_request_from_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$filter_withdraw_amount = $this->request->get['filter_withdraw_amount'];
		} else {
			$filter_withdraw_amount = '';
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$filter_withdraw_date = $this->request->get['filter_withdraw_date'];
		} else {
			$filter_withdraw_date = '';
		}

		if (isset($this->request->get['filter_withdraw_phone_number'])) {
			$filter_withdraw_phone_number = $this->request->get['filter_withdraw_phone_number'];
		} else {
			$filter_withdraw_phone_number = '';
		}

		$url = '';

		if (isset($this->request->get['filter_branch_id'])) {
			$url .= '&filter_branch_id=' . urlencode(html_entity_decode($this->request->get['filter_branch_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$url .= '&filter_withdraw_date=' . $this->request->get['filter_withdraw_date'];
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdraw_phone_number'])) {
			$url .= '&filter_withdraw_phone_number=' . $this->request->get['filter_withdraw_phone_number'];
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
			'href' => $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'], true)
		);

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'B.branch_name';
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

		$filter_data = array(
			'filter_branch_id' => $filter_branch_id,
			'filter_created_date' => $filter_withdraw_date,
			'filter_customer_id' => $filter_customer_id,
			'filter_withdraw_amount' => $filter_withdraw_amount,
			'filter_withdraw_phone_number' => $filter_withdraw_phone_number,
			'filter_is_approved' => 0,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);
		
		$data['filter_branch_id'] = $filter_branch_id;
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		$data['filter_withdraw_phone_number'] = $filter_withdraw_phone_number;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('customer/withdraw_request');

		$this->load->model('company/branch');

		$branches = $this->model_company_branch->getBranches();

		$data['branches'] = $branches;

		$results = $this->model_customer_withdraw_request->getWithdrawRequestFromBranch($filter_data);

		$total_withdraw_row = $this->model_customer_withdraw_request->getTotalWithdrawRequestFromBranch($filter_data);

		$total_withdraw = $total_withdraw_row['total'];
		$total_withdraw_amount = $total_withdraw_row['total_amount'];
		$total_withdrawable_amount = $total_withdraw_row['total_withdrawable_amount'];

		foreach ($results as $result) {
			$data['withdraw_requests'][] = array(
				'withdraw_id' 		=> $result['withdraw_id'],
				'customer_id'           => $result['customer_id'],
				'customer_name'           => $result['customer_name'],
				'withdraw_amount'           => $result['withdraw_amount'],
				'phone_number'           => $result['phone_number'],
				'withdrawable'           => $result['withdrawable'],
				'service_charge'           => $result['service_charge'],
				'branch_id'           => $result['branch_id'],
				'withdraw_date'      => $result['created_date'],
				'branch_name'   => $result['branch_name']
			);
		}

		$data['withdrawable_total'] = round($total_withdrawable_amount, 2);

		$url = '';

		if (isset($this->request->get['filter_branch_id'])) {
			$url .= '&filter_branch_id=' . urlencode(html_entity_decode($this->request->get['filter_branch_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdraw_phone_number'])) {
			$url .= '&filter_withdraw_phone_number=' . $this->request->get['filter_withdraw_phone_number'];
		}

		if (isset($this->request->get['filter_quantity'])) {
			$url .= '&filter_quantity=' . $this->request->get['filter_quantity'];
		}

		if (isset($this->request->get['filter_status'])) {
			$url .= '&filter_status=' . $this->request->get['filter_status'];
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&withdraw_id=DESC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_customer_id'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.customer_id' . $url, true);
		$data['sort_withdraw_id'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_id' . $url, true);
		$data['sort_withdraw_amount'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_amount' . $url, true);
		$data['sort_withdrawable'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdrawable' . $url, true);
		$data['sort_service_charge'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.service_charge' . $url, true);
		$data['sort_withdraw_date'] = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.created_date' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_branch_id'])) {
			$url .= '&filter_branch_id=' . urlencode(html_entity_decode($this->request->get['filter_branch_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdraw_phone_number'])) {
			$url .= '&filter_withdraw_phone_number=' . $this->request->get['filter_withdraw_phone_number'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $total_withdraw;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_withdraw) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_withdraw - $this->config->get('config_limit_admin'))) ? $total_withdraw : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_withdraw, ceil($total_withdraw / $this->config->get('config_limit_admin')));

		$data['filter_branch_id'] = $filter_branch_id;
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		$data['filter_withdraw_date'] = $filter_withdraw_date;
		$data['filter_withdraw_phone_number'] = $filter_withdraw_phone_number;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$data['approved_selected_action'] = $this->url->link('customer/withdraw_request_from_branch/approve_multiple', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$this->response->setOutput($this->load->view('customer/withdraw_request_from_branch_list', $data));
	}

	public function approve_multiple() {
		if(($this->request->server['REQUEST_METHOD'] == 'POST'))
		{
			if (!$this->user->hasPermission('modify', 'customer/withdraw_request_from_branch')) {
				$data['error'] = $this->language->get('error_permission');
			} else {
				$this->load->model('customer/withdraw_request');
				if(isset($this->request->post['selected']))
				{
					foreach ($this->request->post['selected'] as $withdraw_id) {
						$user_id = $this->user->getId();

						$this->model_customer_withdraw_request->approveWithdrawRequest_Branch($withdraw_id, $user_id);
					}
				}
			}
		}
		$this->response->redirect($this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'], true));
	}

	public function approve() {
		$this->load->language('customer/withdraw_request_from_branch');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_from_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->approveWithdrawRequest_Branch($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function deny() {
		$this->load->language('customer/withdraw_request_from_branch');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_from_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->denyWithdrawRequest_Branch($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
