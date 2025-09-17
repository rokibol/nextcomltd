<?php
class ControllerCompanyBranchTransactions extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/branch_transactions');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_transactions');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/branch_transactions');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addScript('view/javascript/select2.min.js');
		$this->document->addStyle('view/stylesheet/select2.min.css');

		$this->load->model('company/branch_transactions');
		$this->load->model('company/branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {

			//addTransactionToQue($shop_keeper_id, $customer_id, $transaction_amount);
			$branch_id = $this->request->post['company_branch_id'];
			$customer_id = $this->request->post['customer_id'];
			$total_amount_inputed = (float)$this->request->post['transaction_amount'];

			$this->model_company_branch_transactions->addTransactionToQue($branch_id, $customer_id, $total_amount_inputed, $this->session->data['user_token']);

			/*$btc_amount = 600;

			$divided = $total_amount_inputed / $btc_amount;

			$seperated_amounts = array();

			$reminder = $total_amount_inputed % $btc_amount;

			for($i = 1; $i <= floor($divided); $i++) {
				$seperated_amounts[] = $btc_amount;
			}

			$seperated_amounts[] = $reminder;
			$branch_name_info = $this->model_company_branch->getBranch($this->request->post['company_branch_id']);
			$ref_customer_id = $branch_name_info['reference_customer_id'];

			foreach ($seperated_amounts as $each_amount) {

				$data_array['company_branch_id'] = $this->request->post['company_branch_id'];
				$data_array['customer_id'] = $this->request->post['customer_id'];
				
				$data_array['transaction_amount'] = $each_amount;

				$transaction_id = $this->model_company_branch_transactions->addBranchTransactions($data_array);

				$this->model_company_branch_transactions->delayOneSec($data_array, $transaction_id);

				$data_array_ref['customer_id'] = $ref_customer_id;
				$this->model_company_branch_transactions->delayOneSec($data_array_ref, $transaction_id);

				$this->model_company_branch_transactions->waitOneSec($this->request->post, $transaction_id);
			}*/

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch_transactions');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_transactions');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_branch_transactions->editBranchTransactions($this->request->get['transaction_id'], $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/branch_transactions');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_transactions');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $transaction_id) {
				$this->model_company_branch_transactions->deleteBranchTransactions($transaction_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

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

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_transaction_date'])) {
			$filter_transaction_date = $this->request->get['filter_transaction_date'];
		} else {
			$filter_transaction_date = '';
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

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'BT.transaction_date';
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
			'href' => $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/branch_transactions/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/branch_transactions/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['branch_transactions'] = array();

		$filter_data = array(
			'filter_customer_id' => $filter_customer_id,
			'filter_transaction_date' => $filter_transaction_date,
			'filter_company_branch_id' => $filter_company_branch_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_transaction_date'] = $filter_transaction_date;
		$data['filter_company_branch_id'] = $filter_company_branch_id;

		$data['user_token'] = $this->session->data['user_token'];
		
		$branch_transaction_total = $this->model_company_branch_transactions->getTotalBranchTransactions($filter_data);
		$results = $this->model_company_branch_transactions->getBranchTransactions($filter_data);

		foreach ($results as $result) {
			$data['branch_transactions'][] = array(
				'transaction_id' 		=> $result['transaction_id'],
				'customer_id'           => $result['customer_id'],
				'transaction_amount'           => $result['transaction_amount'],
				'transaction_date'      => $result['transaction_date'],
				'branch_name'   => $result['branch_name'],
				'edit'               	=> $this->url->link('company/branch_transactions/edit', 'user_token=' . $this->session->data['user_token'] . '&transaction_id=' . $result['transaction_id'] . $url, true)
			);
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		if (isset($this->request->post['selected'])) {
			$data['selected'] = (array)$this->request->post['selected'];
		} else {
			$data['selected'] = array();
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

		$data['sort_customer_id'] = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . '&sort=bt.customer_id' . $url, true);
		$data['sort_transaction_date'] = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . '&sort=bt.transaction_date' . $url, true);
		$data['sort_transaction_amount'] = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . '&sort=bt.transaction_amount' . $url, true);
		$data['sort_company_branch_name'] = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $branch_transaction_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($branch_transaction_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($branch_transaction_total - $this->config->get('config_limit_admin'))) ? $branch_transaction_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $branch_transaction_total, ceil($branch_transaction_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_transaction_list', $data));
	}

	protected function getForm() {
		$branch_name_info = $this->session->data['user_branch_info'];
		$filter_requested_branch_id = $branch_name_info['branch_id'];

		$data['text_form'] = !isset($this->request->get['transaction_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['company_branch_id'])) {
			$data['error_company_branch_id'] = $this->error['company_branch_id'];
		} else {
			$data['error_company_branch_id'] = array();
		}

		if (isset($this->error['customer_id'])) {
			$data['error_customer_id'] = $this->error['customer_id'];
		} else {
			$data['error_customer_id'] = array();
		}

		if (isset($this->error['transaction_amount'])) {
			$data['error_transaction_amount'] = $this->error['transaction_amount'];
		} else {
			$data['error_transaction_amount'] = array();
		}

		if (isset($this->error['invalid_amount'])) {
			$data['error_invalid_amount'] = $this->error['invalid_amount'];
		} else {
			$data['error_invalid_amount'] = array();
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
			'href' => $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['transaction_id'])) {
			$data['action'] = $this->url->link('company/branch_transactions/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/branch_transactions/edit', 'user_token=' . $this->session->data['user_token'] . '&transaction_id=' . $this->request->get['transaction_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['transaction_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$branch_transaction_info = $this->model_company_branch_transactions->getBranchTransaction($this->request->get['transaction_id']);
		}

		/*if (isset($this->request->post['branch_name'])) {
			$data['branch_name'] = $this->request->post['branch_name'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['branch_name'] = $receive_method_info['branch_name'];
		} else {
			$data['branch_name'] = '';
		}*/

		if($filter_requested_branch_id > 0)
		{
			$data['company_branch_id'] = $filter_requested_branch_id;
			$data['is_branch_manager'] = true;
		}
		else
		{
			if (isset($this->request->post['company_branch_id'])) {
				$data['company_branch_id'] = $this->request->post['company_branch_id'];
			} elseif (isset($this->request->get['transaction_id'])) {
				$data['company_branch_id'] = $branch_transaction_info['company_branch_id'];
			} else {
				$data['company_branch_id'] = '';
			}

			$data['is_branch_manager'] = false;
		}

		if (isset($this->request->post['customer_id'])) {
			$data['customer_id'] = $this->request->post['customer_id'];
		} elseif (isset($this->request->get['transaction_id'])) {
			$data['customer_id'] = $branch_transaction_info['customer_id'];
		} else {
			$data['customer_id'] = '';
		}

		if (isset($this->request->post['transaction_amount'])) {
			$data['transaction_amount'] = $this->request->post['transaction_amount'];
		} elseif (isset($this->request->get['transaction_id'])) {
			$data['transaction_amount'] = $branch_transaction_info['transaction_amount'];
		} else {
			$data['transaction_amount'] = '';
		}

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_transaction_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/branch_transactions')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['company_branch_id']) < 1) || (utf8_strlen($this->request->post['company_branch_id']) > 64)) {
			$this->error['company_branch_id'] = $this->language->get('error_company_branch_id');
		}

		if ((utf8_strlen($this->request->post['customer_id']) < 1) || (utf8_strlen($this->request->post['customer_id']) > 64)) {
			$this->error['customer_id'] = $this->language->get('error_customer_id');
		}

		if ((utf8_strlen($this->request->post['transaction_amount']) < 1) || (utf8_strlen($this->request->post['transaction_amount']) > 64)) {
			$this->error['transaction_amount'] = $this->language->get('error_transaction_amount');
		} else {
			$this->load->model('company/branch');
			$balance = $this->model_company_branch->getBalance($this->request->post['company_branch_id']);
			$amount = $this->request->post['transaction_amount'];
			if($amount <= 0 || $amount > $balance)
			{
				$this->error['invalid_amount'] = $this->language->get('error_invalid_amount');
			}
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'company/branch_transactions')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
