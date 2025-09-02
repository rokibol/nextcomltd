<?php
class ControllerShopkeeperBalanceRequest extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('shopkeeper/balance_request');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_request_to_branch');
		
		$this->getList();
	}

	public function add() {
		$this->load->language('shopkeeper/balance_request');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_request_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_balance_request_to_branch->addBalanceRequest($this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_request', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch');
		$this->load->language('shopkeeper/balance_request');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_request_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_balance_request_to_branch->editBalanceRequest($this->request->get['shop_keeper_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('shopkeeper/balance_request_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_request_to_branch');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $shop_keeper_id) {
				$this->model_shopkeeper_balance_request_to_branch->deleteBalanceRequest($shop_keeper_id);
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

			$this->response->redirect($this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		$branch_name_info = $this->session->data['user_branch_info'];
		$filter_branch_name_id = $branch_name_info['branch_id'];

		if (isset($this->request->get['filter_requested_amount'])) {
			$filter_requested_amount = $this->request->get['filter_requested_amount'];
		} else {
			$filter_requested_amount = '';
		}

		if (isset($this->request->get['filter_requested_date'])) {
			$filter_requested_date = $this->request->get['filter_requested_date'];
		} else {
			$filter_requested_date = '';
		}

		if (isset($this->request->get['filter_shop_keeper_id'])) {
			$filter_shop_keeper_id = $this->request->get['filter_shop_keeper_id'];
		} else {
			$filter_shop_keeper_id = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'skbr.branch_name';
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
			'href' => $this->url->link('shopkeeper/balance_request', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('shopkeeper/balance_request/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('shopkeeper/balance_request/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['user_token'] = $this->session->data['user_token'];

		$data['balance_request_to_branchs'] = array();

		$filter_data = array(
			'filter_branch_id' => $filter_branch_name_id,
			'filter_requested_amount' => $filter_requested_amount,
			'filter_requested_date' => $filter_requested_date,
			'filter_shop_keeper_id' => $filter_shop_keeper_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_branch_id'] = $filter_branch_name_id;
		$data['filter_requested_amount'] = $filter_requested_amount;
		$data['filter_requested_date'] = $filter_requested_date;
		$data['filter_shop_keeper_id'] = $filter_shop_keeper_id;

		$this->load->model('company/branch');
		$this->load->model('shopkeeper/shopkeeper');
		
		if($filter_branch_name_id > 0)
		{
			$branch_info = $this->model_company_branch->getBranch($filter_branch_name_id);
			
			$data['filter_branch_name'] = $branch_info['branch_name'];
		}

		if($filter_shop_keeper_id > 0)
		{
			$shop_keeper_info = $this->model_shopkeeper_shopkeeper->getShopkeeper($filter_shop_keeper_id);
			$data['filter_shop_name'] = $shop_keeper_info['shop_name'];
		}
			
		$balance_request_to_branch_total = $this->model_shopkeeper_balance_request_to_branch->getTotalBalanceRequestToBranch($filter_data);
		$results = $this->model_shopkeeper_balance_request_to_branch->getBalanceRequestToBranchs($filter_data);

		foreach ($results as $result) {
			$data['balance_request_to_branchs'][] = array(
				'id' => $result['id'],
				'company_branch_id' => $result['company_branch_id'],
				'branch_name' => $result['branch_name'],
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name' => $result['shop_name'],
				'requested_amount'               => $result['requested_amount'],
				'requested_date'               => $result['requested_date'],
				'edit'               => $this->url->link('shopkeeper/balance_request_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&id=' . $result['id'] . $url, true)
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

		$data['sort_branch_name'] = $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_requested_amount'] = $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skbr.requested_amount' . $url, true);
		$data['sort_requested_date'] = $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skbr.requested_date' . $url, true);
		$data['sort_shop_name'] = $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.shop_name' . $url, true);
		
		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $balance_request_to_branch_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($balance_request_to_branch_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($balance_request_to_branch_total - $this->config->get('config_limit_admin'))) ? $balance_request_to_branch_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $balance_request_to_branch_total, ceil($balance_request_to_branch_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_request_list', $data));
	}

	protected function getForm() {
		$user_branch_info = $this->session->data['user_branch_info'];
		$branch_id = $user_branch_info['branch_id'];

		$data['text_form'] = !isset($this->request->get['shop_keeper_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['shop_keeper_id'] = isset($this->request->get['shop_keeper_id']) ? $this->request->get['shop_keeper_id'] : 0;

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['shop_name'])) {
			$data['error_shop_name'] = $this->error['shop_name'];
		} else {
			$data['error_shop_name'] = array();
		}

		$data['branch_id'] = $branch_id;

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
			'href' => $this->url->link('shopkeeper/balance_request', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['shop_keeper_id'])) {
			$data['action'] = $this->url->link('shopkeeper/balance_request/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('shopkeeper/balance_request/edit', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $this->request->get['shop_keeper_id'] . $url, true);
		}

		$this->load->model('shopkeeper/balance_request_to_branch');

		$data['cancel'] = $this->url->link('shopkeeper/balance_request', 'user_token=' . $this->session->data['user_token'] . $url, true);
		
		/*if (isset($this->request->get['shop_keeper_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$balance_request_info = $this->model_shopkeeper_balance_request_to_branch->getBalanceRequest($this->request->get['shop_keeper_id']);
		}*/

		if (isset($this->request->post['shop_name'])) {
			$data['shop_name'] = $this->request->post['shop_name'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['shop_name'] = $balance_request_info['shop_name'];
		} else {
			$data['shop_name'] = '';
		}

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_request_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'shopkeeper/balance_request')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['shop_keeper_id']) < 1) || (utf8_strlen($this->request->post['shop_keeper_id']) > 64)) {
			$this->error['shop_name'] = $this->language->get('error_shop_name');
		}

		if ((utf8_strlen($this->request->post['requested_amount']) < 1) || (utf8_strlen($this->request->post['requested_amount']) > 64)) {
			$this->error['requested_amount'] = $this->language->get('error_requested_amount');
		}

		if ((utf8_strlen($this->request->post['requested_date']) < 1) || (utf8_strlen($this->request->post['requested_date']) > 64)) {
			$this->error['requested_date'] = $this->language->get('error_requested_date');
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'catalog/attribute_group')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		/*$this->load->model('catalog/attribute');

		foreach ($this->request->post['selected'] as $attribute_group_id) {
			$attribute_total = $this->model_catalog_attribute->getTotalAttributesByAttributeGroupId($attribute_group_id);

			if ($attribute_total) {
				$this->error['warning'] = sprintf($this->language->get('error_attribute'), $attribute_total);
			}
		}*/

		return !$this->error;
	}

}
