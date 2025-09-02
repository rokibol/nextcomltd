<?php
class ControllerShopkeeperBalanceReceiveToBranch extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('shopkeeper/balance_receive_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_receive_to_branch');
		
		$this->getList();
	}

	public function add() {
		$this->load->language('shopkeeper/balance_receive_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_receive_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_balance_receive_to_branch->addBalanceReceive($this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch');
		$this->load->language('shopkeeper/balance_receive_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_receive_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_balance_receive_to_branch->editBalanceReceive($this->request->get['balance_receive_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('shopkeeper/balance_receive_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_receive_to_branch');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $balance_receive_id) {
				$this->model_shopkeeper_balance_receive_to_branch->deleteBalanceReceive($balance_receive_id);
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

			$this->response->redirect($this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_branch_name_id'])) {
			$filter_branch_name_id = $this->request->get['filter_branch_name_id'];
		} else {
			$filter_branch_name_id = '';
		}

		if (isset($this->request->get['filter_received_amount'])) {
			$filter_received_amount = $this->request->get['filter_received_amount'];
		} else {
			$filter_received_amount = '';
		}

		if (isset($this->request->get['filter_received_date'])) {
			$filter_received_date = $this->request->get['filter_received_date'];
		} else {
			$filter_received_date = '';
		}

		if (isset($this->request->get['filter_received_method_id'])) {
			$filter_received_method_id = $this->request->get['filter_received_method_id'];
		} else {
			$filter_received_method_id = '';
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
			'href' => $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('shopkeeper/balance_receive_to_branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('shopkeeper/balance_receivet_to_branch/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['user_token'] = $this->session->data['user_token'];

		$data['balance_receive_to_branchs'] = array();

		$filter_data = array(
			'filter_branch_id' => $filter_branch_name_id,
			'filter_received_amount' => $filter_received_amount,
			'filter_received_date' => $filter_received_date,
			'filter_shop_keeper_id' => $filter_shop_keeper_id,
			'filter_received_method_id' => $filter_received_method_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_branch_id'] = $filter_branch_name_id;
		$data['filter_received_amount'] = $filter_received_amount;
		$data['filter_received_date'] = $filter_received_date;
		$data['filter_shop_keeper_id'] = $filter_shop_keeper_id;
		$data['filter_received_method_id'] = $filter_received_method_id;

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
			
		$balance_receive_to_branch_total = $this->model_shopkeeper_balance_receive_to_branch->getTotalBalanceReceiveToBranch($filter_data);
		$results = $this->model_shopkeeper_balance_receive_to_branch->getBalanceReceiveToBranchs($filter_data);

		foreach ($results as $result) {
			$data['balance_receive_to_branchs'][] = array(
				'balance_receive_id' => $result['balance_receive_id'],
				'company_branch_id' => $result['company_branch_id'],
				'branch_name' => $result['branch_name'],
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name' => $result['shop_name'],
				'receive_method_id' => $result['received_method_id'],
				'receive_method_name' => $result['receive_method_name'],
				'received_amount'               => $result['received_amount'],
				'received_date'               => $result['received_date'],
				'edit'               => $this->url->link('shopkeeper/balance_receive_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&id=' . $result['balance_receive_id'] . $url, true)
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

		$data['sort_branch_name'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_received_amount'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skbr.received_amount' . $url, true);
		$data['sort_received_date'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skbr.received_date' . $url, true);
		$data['sort_receive_method'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skbr.receive_method' . $url, true);
		$data['sort_shop_name'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.shop_name' . $url, true);
		
		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $balance_receive_to_branch_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($balance_receive_to_branch_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($balance_receive_to_branch_total - $this->config->get('config_limit_admin'))) ? $balance_receive_to_branch_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $balance_receive_to_branch_total, ceil($balance_receive_to_branch_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_receive_to_branch_list', $data));
	}

	protected function getForm() {
		
		$this->document->addStyle('view/stylesheet/select2.min.css');
		$this->document->addScript('view/javascript/select2.min.js');

		$data['text_form'] = !isset($this->request->get['balance_receive_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['balance_receive_id'] = isset($this->request->get['balance_receive_id']) ? $this->request->get['balance_receive_id'] : 0;

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['branch_name'])) {
			$data['error_branch_name'] = $this->error['branch_name'];
		} else {
			$data['error_branch_name'] = array();
		}

		if (isset($this->error['shop_name'])) {
			$data['error_shop_name'] = $this->error['shop_name'];
		} else {
			$data['error_shop_name'] = array();
		}

		if (isset($this->error['amount'])) {
			$data['error_amount'] = $this->error['amount'];
		} else {
			$data['error_amount'] = array();
		}

		if (isset($this->error['date'])) {
			$data['error_date'] = $this->error['date'];
		} else {
			$data['error_date'] = array();
		}

		if (isset($this->error['receive_method'])) {
			$data['error_receive_method'] = $this->error['receive_method'];
		} else {
			$data['error_receive_method'] = array();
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
			'href' => $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['balance_receive_id'])) {
			$data['action'] = $this->url->link('shopkeeper/balance_receive_to_branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('shopkeeper/balance_receive_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&balance_receive_id=' . $this->request->get['balance_receive_id'] . $url, true);
		}

		$this->load->model('shopkeeper/balance_receive_to_branch');

		$data['cancel'] = $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['balance_receive_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$balance_receive_info = $this->model_shopkeeper_balance_receive_to_branch->getBalanceReceive($this->request->get['balance_receive_id']);
		}

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['company_branch_id'] = $balance_receive_info['company_branch_id'];
		} else {
			$data['company_branch_id'] = '';
		}

		if (isset($this->request->post['shop_keeper_id'])) {
			$data['shop_keeper_id'] = $this->request->post['shop_keeper_id'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['shop_keeper_id'] = $balance_receive_info['shop_keeper_id'];
		} else {
			$data['shop_keeper_id'] = '';
		}

		if (isset($this->request->post['received_amount'])) {
			$data['received_amount'] = $this->request->post['received_amount'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['received_amount'] = $balance_receive_info['received_amount'];
		} else {
			$data['received_amount'] = '';
		}

		if (isset($this->request->post['received_date'])) {
			$data['received_date'] = $this->request->post['received_date'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['received_date'] = $balance_receive_info['received_date'];
		} else {
			$data['received_date'] = '';
		}

		if (isset($this->request->post['received_method_id'])) {
			$data['received_method_id'] = $this->request->post['received_method_id'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['received_method_id'] = $balance_receive_info['received_method_id'];
		} else {
			$data['received_method_id'] = '';
		}

		$this->load->model('company/branch');

		$branches = $this->model_company_branch->getBranches();

		$data['branches'] = $branches;

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
			$branch_id_search_column = array_column($branches, 'branch_id');
			$found_key = array_search($data['company_branch_id'], $branch_id_search_column);
			$found_branch = $branches[$found_key];
			$data['branch_name'] = $found_branch['branch_name'];
		} elseif (isset($this->request->get['balance_receive_id'])) {
			$data['company_branch_id'] = $balance_receive_info['company_branch_id'];
			$data['branch_name'] = $balance_receive_info['branch_name'];
		} else {
			$data['company_branch_id'] = '';
			$data['branch_name'] = '';
		}

		$this->load->model('shopkeeper/shopkeeper');
		$shopkeepers = $this->model_shopkeeper_shopkeeper->getShopKeepers();
		$data['shopkeepers'] = $shopkeepers;

		if (isset($this->request->post['shop_keeper_id'])) {
			$data['shop_keeper_id'] = $this->request->post['shop_keeper_id'];
			$shop_keeper_found = $this->findShopKeeper($shopkeepers, $data['shop_keeper_id']);
			$data['shop_name'] = $shop_keeper_found['shop_name'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['shop_keeper_id'] = $balance_receive_info['shop_keeper_id'];
			$shop_keeper_found = $this->findShopKeeper($shopkeepers, $data['shop_keeper_id']);
			$data['shop_name'] = $shop_keeper_found['shop_name'];
		} else {
			$data['shop_keeper_id'] = '';
			$data['shop_name'] = '';
		}

		$this->load->model('company/receive_method');
		$receive_methods = $this->model_company_receive_method->getReceiveMethods();
		$data['receive_methods'] = $receive_methods;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_receive_to_branch_form', $data));
	}

	protected function findShopKeeper($shop_keepers, $shop_keeper_id)
	{
		$sk_id_search_column = array_column($shop_keepers, 'shop_keeper_id');
		$found_key = array_search($shop_keeper_id, $sk_id_search_column);
		$found_sk = $shop_keepers[$found_key];

		return $found_sk;
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'shopkeeper/balance_receive_to_branch')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['company_branch_id']) < 1) || (utf8_strlen($this->request->post['company_branch_id']) > 64)) {
			$this->error['branch_name'] = $this->language->get('error_branch_name');
		}

		if ((utf8_strlen($this->request->post['received_amount']) < 1) || (utf8_strlen($this->request->post['received_amount']) > 64)) {
			$this->error['received_amount'] = $this->language->get('error_received_amount');
		}

		if ((utf8_strlen($this->request->post['received_date']) < 1) || (utf8_strlen($this->request->post['received_date']) > 64)) {
			$this->error['received_date'] = $this->language->get('error_received_date');
		}

		if ((utf8_strlen($this->request->post['receive_method_id']) < 1) || (utf8_strlen($this->request->post['receive_method_id']) > 64)) {
			$this->error['receive_method'] = $this->language->get('error_receive_method');
		}

		if ((utf8_strlen($this->request->post['shop_keeper_id']) < 1) || (utf8_strlen($this->request->post['shop_keeper_id']) > 64)) {
			$this->error['shop_name'] = $this->language->get('error_shop_name');
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'shopkeeper/balance_receive_to_branch')) {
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
