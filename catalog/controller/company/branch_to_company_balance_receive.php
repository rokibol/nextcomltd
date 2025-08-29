<?php
class ControllerCompanyBranchToCompanyBalanceReceive extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/branch_to_company_balance_receive');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_to_company_balance_receive');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/branch_to_company_balance_receive');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_to_company_balance_receive');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {

			$this->model_company_branch_to_company_balance_receive->addBranchToCompanyBalanceReceive($this->request->post);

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

			$this->response->redirect($this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch_to_company_balance_receive');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_to_company_balance_receive');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_branch_to_company_balance_receive->editBranchToCompanyBalanceReceive($this->request->get['btcbr_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/branch_to_company_balance_receive');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch_to_company_balance_receive');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $branch_to_company_balance_receive_id) {
				$this->model_company_branch_to_company_balance_receive->deleteBranchToCompanyBalanceReceive($branch_to_company_balance_receive_id);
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

			$this->response->redirect($this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_company_branch_id'])) {
			$filter_company_branch_id = $this->request->get['filter_company_branch_id'];
		} else {
			$filter_company_branch_id = '';
		}

		if (isset($this->request->get['filter_receive_amount'])) {
			$filter_receive_amount = $this->request->get['filter_receive_amount'];
		} else {
			$filter_receive_amount = '';
		}

		if (isset($this->request->get['filter_receive_date'])) {
			$filter_receive_date = $this->request->get['filter_receive_date'];
		} else {
			$filter_receive_date = '';
		}

		if (isset($this->request->get['filter_receive_method_id'])) {
			$filter_receive_method_id = $this->request->get['filter_receive_method_id'];
		} else {
			$filter_receive_method_id = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'B.branch_name';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.receive_amount';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.receive_date';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.receive_method';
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
			'href' => $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/branch_to_company_balance_receive/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/branch_to_company_balance_receive/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['branch_to_company_balance_receives'] = array();

		$filter_data = array(
			'filter_receive_date' => $filter_receive_date,
			'filter_receive_amount' => $filter_receive_amount,
			'filter_receive_method_id' => $filter_receive_method_id,
			'filter_company_branch_id' => $filter_company_branch_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_company_branch_id'] = $filter_company_branch_id;
		$data['filter_receive_date'] = $filter_receive_date;
		$data['filter_receive_amount'] = $filter_receive_amount;
		$data['filter_receive_method_id'] = $filter_receive_method_id;

		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/branch_to_company_balance_receive');
		
		$receive_method_total = $this->model_company_branch_to_company_balance_receive->getTotalBranchToCompanyBalanceReceives($filter_data);
		$results = $this->model_company_branch_to_company_balance_receive->getBranchToCompanyBalanceReceives($filter_data);

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		$this->load->model('company/receive_method');

		$company_receive_methods = $this->model_company_receive_method->getReceiveMethods();

		$data['receive_methods'] = $company_receive_methods;

		foreach ($results as $result) {
			$row_data = array(
				'btcbr_id' 		=> $result['btcbr_id'],
				'company_branch_id'       => $result['company_branch_id'],
				'branch_name'            => $result['branch_name'],
				'receive_amount'               => $result['receive_amount'],
				'receive_date'       => $result['receive_date'],
				'receive_method_id'       => $result['receive_method_id'],
				'receive_method_name'       => $result['receive_method_name'],
				'created_by'       => $result['created_by'],
				'created_date'       => $result['created_date'],
				'updated_by'       => $result['updated_by'],
				'updated_date'       => $result['updated_date'],
				'edit'               		=> $this->url->link('company/branch_to_company_balance_receive/edit', 'user_token=' . $this->session->data['user_token'] . '&btcbr_id=' . $result['btcbr_id'] . $url, true)
			);
			
			$data['branch_to_company_balance_receives'][] = $row_data;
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

		$data['sort_branch_name'] = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_receive_amount'] = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . '&sort=br.receive_amount' . $url, true);
		$data['sort_receive_date'] = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . '&sort=br.receive_date' . $url, true);
		$data['sort_receive_method'] = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . '&sort=RM.receive_method_name' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $receive_method_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($receive_method_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($receive_method_total - $this->config->get('config_limit_admin'))) ? $receive_method_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $receive_method_total, ceil($receive_method_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_to_company_balance_receive_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['btcbr_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['receive_method_id'])) {
			$data['error_receive_method_id'] = $this->error['receive_method_id'];
		} else {
			$data['error_receive_method_id'] = '';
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
			'href' => $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['btcbr_id'])) {
			$data['action'] = $this->url->link('company/branch_to_company_balance_receive/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/branch_to_company_balance_receive/edit', 'user_token=' . $this->session->data['user_token'] . '&btcbr_id=' . $this->request->get['btcbr_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$this->load->model('company/branch_to_company_balance_receive');

		if (isset($this->request->get['btcbr_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$btcbr_info = $this->model_company_branch_to_company_balance_receive->getBranchToCompanyBalanceReceive($this->request->get['btcbr_id']);
		}

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
		} elseif (isset($this->request->get['btcbr_id'])) {
			$data['company_branch_id'] = $btcbr_info['company_branch_id'];
		} else {
			$data['company_branch_id'] = '';
		}

		if (isset($this->request->post['receive_amount'])) {
			$data['receive_amount'] = $this->request->post['receive_amount'];
		} elseif (isset($this->request->get['btcbr_id'])) {
			$data['receive_amount'] = $btcbr_info['receive_amount'];
		} else {
			$data['receive_amount'] = '';
		}

		if (isset($this->request->post['receive_date'])) {
			$data['receive_date'] = $this->request->post['receive_date'];
		} elseif (isset($this->request->get['btcbr_id'])) {
			$data['receive_date'] = $btcbr_info['receive_date'];
		} else {
			$data['receive_date'] = '';
		}

		if (isset($this->request->post['receive_method_id'])) {
			$data['receive_method_id'] = $this->request->post['receive_method_id'];
		} elseif (isset($this->request->get['btcbr_id'])) {
			$data['receive_method_id'] = $btcbr_info['receive_method_id'];
		} else {
			$data['receive_method_id'] = '';
		}

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		$this->load->model('company/receive_method');

		$company_receive_methods = $this->model_company_receive_method->getReceiveMethods();

		$data['receive_methods'] = $company_receive_methods;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_to_company_balance_receive_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/branch_to_company_balance_receive')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['company_branch_id']) == 0)) {
			$this->error['company_branch_id'] = $this->language->get('error_company_branch_id');
		}

		if ((utf8_strlen($this->request->post['receive_amount']) < 1) || (utf8_strlen($this->request->post['receive_amount']) > 64)) {
			$this->error['receive_amount'] = $this->language->get('error_receive_amount');
		}
		
		if ((utf8_strlen($this->request->post['receive_date']) < 1) || (utf8_strlen($this->request->post['receive_date']) > 10)) {
			$this->error['receive_date'] = $this->language->get('error_receive_date');
		}
		if ((utf8_strlen($this->request->post['receive_method_id']) == '0')) {
			$this->error['receive_method_id'] = $this->language->get('error_receive_method_id');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'company/branch_to_company_balance_receive')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
