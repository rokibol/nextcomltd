<?php
class ControllerCompanyCompanyToBranchBalanceTransfer extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/company_to_branch_balance_transfer');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_to_branch_balance_transfer');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/company_to_branch_balance_transfer');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_to_branch_balance_transfer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {

			$this->model_company_company_to_branch_balance_transfer->addCompanyToBranchBalanceTransfer($this->request->post);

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

			$this->response->redirect($this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/company_to_branch_balance_transfer');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_to_branch_balance_transfer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_company_to_branch_balance_transfer->editCompanyToBranchBalanceTransfer($this->request->get['ctbbt_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/company_to_branch_balance_transfer');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_to_branch_balance_transfer');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $company_to_branch_balance_transfer_id) {
				$this->model_company_company_to_branch_balance_transfer->deleteCompanyToBranchBalanceTransfer($company_to_branch_balance_transfer_id);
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

			$this->response->redirect($this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_company_branch_id'])) {
			$filter_company_branch_id = $this->request->get['filter_company_branch_id'];
		} else {
			$filter_company_branch_id = '';
		}

		if (isset($this->request->get['filter_transfer_amount'])) {
			$filter_transfer_amount = $this->request->get['filter_transfer_amount'];
		} else {
			$filter_transfer_amount = '';
		}

		if (isset($this->request->get['filter_transfer_date'])) {
			$filter_transfer_date = $this->request->get['filter_transfer_date'];
		} else {
			$filter_transfer_date = '';
		}

		if (isset($this->request->get['filter_user_id'])) {
			$filter_user_id = $this->request->get['filter_user_id'];
		} else {
			$filter_user_id = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'B.branch_name';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.transfer_amount';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.transfer_date';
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
			'href' => $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/company_to_branch_balance_transfer/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/company_to_branch_balance_transfer/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['company_to_branch_balance_transfers'] = array();

		$filter_data = array(
			'filter_transfer_date' => $filter_transfer_date,
			'filter_transfer_amount' => $filter_transfer_amount,
			'filter_company_branch_id' => $filter_company_branch_id,
			'filter_user_id' => $filter_user_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_company_branch_id'] = $filter_company_branch_id;
		$data['filter_user_id'] = $filter_user_id;
		$data['filter_transfer_date'] = $filter_transfer_date;
		$data['filter_transfer_amount'] = $filter_transfer_amount;

		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/company_to_branch_balance_transfer');
		
		$transfer_method_total = $this->model_company_company_to_branch_balance_transfer->getTotalCompanyToBranchBalanceTransfers($filter_data);
		$results = $this->model_company_company_to_branch_balance_transfer->getCompanyToBranchBalanceTransfers($filter_data);

		$this->load->model('user/user');

		$userGroupIds = array(2, 3);
		
		$approval_users = $this->model_user_user->getUsersByGroups($userGroupIds);

		$data['approval_users'] = $approval_users;

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		foreach ($results as $result) {
			$row_data = array(
				'ctbbt_id' 		=> $result['ctbbt_id'],
				'company_branch_id'       => $result['company_branch_id'],
				'branch_name'            => $result['branch_name'],
				'transfer_amount'               => $result['transfer_amount'],
				'transfer_date'       => $result['transfer_date'],
				'created_by'       => $result['created_by'],
				'created_date'       => $result['created_date'],
				'updated_by'       => $result['updated_by'],
				'approved_by_user'       => $result['firstname'] . ' ' . $result['lastname'],
				'updated_date'       => $result['updated_date'],
				'edit'               		=> $this->url->link('company/company_to_branch_balance_transfer/edit', 'user_token=' . $this->session->data['user_token'] . '&ctbbt_id=' . $result['ctbbt_id'] . $url, true)
			);
			
			$data['company_to_branch_balance_transfers'][] = $row_data;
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

		$data['sort_branch_name'] = $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_transfer_amount'] = $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . '&sort=br.transfer_amount' . $url, true);
		$data['sort_transfer_date'] = $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . '&sort=br.transfer_date' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $transfer_method_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($transfer_method_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($transfer_method_total - $this->config->get('config_limit_admin'))) ? $transfer_method_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $transfer_method_total, ceil($transfer_method_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/company_to_branch_balance_transfer_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['ctbbt_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['transfer_amount'])) {
			$data['error_transfer_amount'] = $this->error['transfer_amount'];
		} else {
			$data['error_transfer_amount'] = array();
		}

		if (isset($this->error['invalid_amount'])) {
			$data['error_transfer_amount'] = $this->error['invalid_amount'];
		} else {
			$data['error_transfer_amount'] = array();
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
			'href' => $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['ctbbt_id'])) {
			$data['action'] = $this->url->link('company/company_to_branch_balance_transfer/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/company_to_branch_balance_transfer/edit', 'user_token=' . $this->session->data['user_token'] . '&ctbbt_id=' . $this->request->get['ctbbt_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$this->load->model('company/company_to_branch_balance_transfer');

		if (isset($this->request->get['ctbbt_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$btcbr_info = $this->model_company_company_to_branch_balance_transfer->getCompanyToBranchBalanceTransfer($this->request->get['ctbbt_id']);
		}

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
		} elseif (isset($this->request->get['ctbbt_id'])) {
			$data['company_branch_id'] = $btcbr_info['company_branch_id'];
		} else {
			$data['company_branch_id'] = '';
		}

		if (isset($this->request->post['transfer_amount'])) {
			$data['transfer_amount'] = $this->request->post['transfer_amount'];
		} elseif (isset($this->request->get['ctbbt_id'])) {
			$data['transfer_amount'] = $btcbr_info['transfer_amount'];
		} else {
			$data['transfer_amount'] = '';
		}

		if (isset($this->request->post['transfer_date'])) {
			$data['transfer_date'] = $this->request->post['transfer_date'];
		} elseif (isset($this->request->get['ctbbt_id'])) {
			$data['transfer_date'] = $btcbr_info['transfer_date'];
		} else {
			$data['transfer_date'] = '';
		}

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/company_to_branch_balance_transfer_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/company_to_branch_balance_transfer')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['company_branch_id']) == 0)) {
			$this->error['company_branch_id'] = $this->language->get('error_company_branch_id');
		}

		if ((utf8_strlen($this->request->post['transfer_amount']) < 1) || (utf8_strlen($this->request->post['transfer_amount']) > 64)) {
			$this->error['transfer_amount'] = $this->language->get('error_transfer_amount');
		}
		
		if ((utf8_strlen($this->request->post['transfer_date']) < 1) || (utf8_strlen($this->request->post['transfer_date']) > 10)) {
			$this->error['transfer_date'] = $this->language->get('error_transfer_date');
		}

		if ((utf8_strlen($this->request->post['company_branch_id']) > 1) || (utf8_strlen($this->request->post['company_branch_id']) < 64)) {
			$admin_id = $this->user->getId();
			$this->load->model('company/company_to_admin_balance_transfer');
			$admin_balance = $this->model_company_company_to_admin_balance_transfer->getBalance($admin_id);

			$transfer_amount = 0;
			if ((utf8_strlen($this->request->post['transfer_amount']) > 1) || (utf8_strlen($this->request->post['transfer_amount']) < 64)) {
				$transfer_amount = (float)$this->request->post['transfer_amount'];
			}
			
			if(!($transfer_amount > 0 && $transfer_amount <= $admin_balance))
			{
				$this->error['invalid_amount'] = "You don't have sufficient amount!";
			}
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'company/company_to_branch_balance_transfer')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
