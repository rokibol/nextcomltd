<?php
class ControllerShopkeeperBalanceTransferFromCompany extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('shopkeeper/balance_transfer_from_company');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_transfer_from_branch');
		
		$this->getList();
	}

	public function add() {
		$this->load->language('shopkeeper/balance_transfer_from_company');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_transfer_from_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->request->post['shopper_branch_id'] = $this->request->post['company_branch_id'];
			$company_branch_id = 1;
			$this->request->post['company_branch_id'] = $company_branch_id;
			$this->request->post['company_to_shop_balance_transfer'] = 1;

			$this->model_shopkeeper_balance_transfer_from_branch->addBalanceTransfer($this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch');
		$this->load->language('shopkeeper/balance_transfer_from_company');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_transfer_from_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_balance_transfer_from_branch->editBalanceTransfer($this->request->get['balance_transfer_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('shopkeeper/balance_transfer_from_company');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/balance_transfer_from_branch');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $balance_transfer_id) {
				$this->model_shopkeeper_balance_transfer_from_branch->deleteBalanceTransfer($balance_transfer_id);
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

			$this->response->redirect($this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		//Fixed the BEECOM Official Branch ID.
		$filter_branch_name_id = 1;

		if (isset($this->request->get['filter_shop_keeper_id'])) {
			$filter_shop_keeper_id = $this->request->get['filter_shop_keeper_id'];
		} else {
			$filter_shop_keeper_id = '';
		}

		if (isset($this->request->get['filter_transfer_amount'])) {
			$filter_transfer_amount = $this->request->get['filter_transfer_amount'];
		} else {
			$filter_transfer_amount = '';
		}

		if (isset($this->request->get['filter_transfer_from_date'])) {
			$filter_transfer_from_date = $this->request->get['filter_transfer_from_date'];
		} else {
			$filter_transfer_from_date = '';
		}

		if (isset($this->request->get['filter_transfer_to_date'])) {
			$filter_transfer_to_date = $this->request->get['filter_transfer_to_date'];
		} else {
			$filter_transfer_to_date = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'skbt.balance_transfer_id';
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
			'href' => $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('shopkeeper/balance_transfer_from_company/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('shopkeeper/balance_transfer_from_company/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['user_token'] = $this->session->data['user_token'];

		$data['balance_transfer_from_branchs'] = array();

		$filter_data = array(
			'filter_branch_id' => $filter_branch_name_id,
			'filter_shop_keeper_id' => $filter_shop_keeper_id,
			'filter_transfer_amount' => $filter_transfer_amount,
			'filter_transfer_from_date' => $filter_transfer_from_date,
			'filter_transfer_to_date' => $filter_transfer_to_date,
			'filter_from_company' => 1,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_branch_id'] = $filter_branch_name_id;
		$data['filter_shop_keeper_id'] = $filter_shop_keeper_id;
		$data['filter_transfer_amount'] = $filter_transfer_amount;
		$data['filter_transfer_from_date'] = $filter_transfer_from_date;
		$data['filter_transfer_to_date'] = $filter_transfer_to_date;
		
		$this->load->model('company/branch');
		$this->load->model('shopkeeper/shopkeeper');
		
		/*if($filter_branch_name_id > 0)
		{
			$branch_info = $this->model_company_branch->getBranch($filter_branch_name_id);
			
			$data['filter_branch_name'] = $branch_info['branch_name'];
		}*/

		/*if($filter_shop_keeper_id > 0)
		{
			$shop_keeper_info = $this->model_shopkeeper_shopkeeper->getShopkeeper($filter_shop_keeper_id);
			$data['filter_shop_name'] = $shop_keeper_info['shop_name'];
		}*/
			
		$balance_transfer_from_branch_total = $this->model_shopkeeper_balance_transfer_from_branch->getTotalBalanceTransferFromBranch($filter_data);
		$results = $this->model_shopkeeper_balance_transfer_from_branch->getBalanceTransferFromBranchs($filter_data);

		foreach ($results as $result) {
			$data['balance_transfer_from_branchs'][] = array(
				'balance_transfer_id' => $result['balance_transfer_id'],
				'company_branch_id' => $result['company_branch_id'],
				'branch_name' => $result['branch_name'],
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name' => $result['shop_name'],
				'transfer_amount'               => $result['transfer_amount'],
				'transfer_date'               => $result['transfer_date'],
				'transfer_by'               => $result['transfer_by'],
				'edit'               => $this->url->link('shopkeeper/balance_transfer_from_company/edit', 'user_token=' . $this->session->data['user_token'] . '&id=' . $result['balance_transfer_id'] . $url, true)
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

		if (isset($this->request->get['filter_transfer_from_date'])) {
			$url .= '&filter_transfer_from_date=' . $this->request->get['filter_transfer_from_date'];
		}

		if (isset($this->request->get['filter_transfer_to_date'])) {
			$url .= '&filter_transfer_to_date=' . $this->request->get['filter_transfer_to_date'];
		}

		$transfer_id_order_direction = '';

		if ($order == 'ASC') {
			$url .= '&order=DESC';
			$transfer_id_order_direction = 'Z-A';
		} else {
			$url .= '&order=ASC';
			$transfer_id_order_direction = 'A-Z';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_balance_transfer_id'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=skbt.balance_transfer_id' . $url, true);
		$data['sort_branch_name'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_shopper_id'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=skbt.shop_keeper_id' . $url, true);
		$data['sort_shop_name'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.shop_name' . $url, true);
		$data['sort_transfer_amount'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=skbt.transfer_amount' . $url, true);
		$data['sort_transfer_date'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . '&sort=skbt.transfer_date' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_transfer_from_date'])) {
			$url .= '&filter_transfer_from_date=' . $this->request->get['filter_transfer_from_date'];
		}

		if (isset($this->request->get['filter_transfer_to_date'])) {
			$url .= '&filter_transfer_to_date=' . $this->request->get['filter_transfer_to_date'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $balance_transfer_from_branch_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($balance_transfer_from_branch_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($balance_transfer_from_branch_total - $this->config->get('config_limit_admin'))) ? $balance_transfer_from_branch_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $balance_transfer_from_branch_total, ceil($balance_transfer_from_branch_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;
		$data['transfer_id_order_direction'] = $transfer_id_order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_transfer_from_company_list', $data));
	}

	public function return_amount_to_company() {
		$json = array();
		$this->load->model('shopkeeper/balance_transfer_from_branch');
		$transferid = $this->request->post['transferid'];
		if($transferid) {
			$data = array(
				'transfer_id' => $transferid,
				'return_by_user_id' => $this->user->getId()
			);

			$this->model_shopkeeper_balance_transfer_from_branch->return_amount_to_company($data);
		}

		$json['status'] = "Success";

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	protected function getForm() {
		
		$this->document->addStyle('view/stylesheet/select2.min.css');
		$this->document->addScript('view/javascript/select2.min.js');

		$data['text_form'] = !isset($this->request->get['balance_transfer_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['balance_transfer_id'] = isset($this->request->get['balance_transfer_id']) ? $this->request->get['balance_transfer_id'] : 0;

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

		if (isset($this->error['invalid_amount'])) {
			$data['error_invalid_amount'] = $this->error['invalid_amount'];
		} else {
			$data['error_invalid_amount'] = array();
		}

		if (isset($this->error['shopper_id'])) {
			$data['error_shopper_id'] = $this->error['shopper_id'];
		} else {
			$data['error_shopper_id'] = array();
		}

		if (isset($this->error['date'])) {
			$data['error_date'] = $this->error['date'];
		} else {
			$data['error_date'] = array();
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
			'href' => $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['balance_transfer_id'])) {
			$data['action'] = $this->url->link('shopkeeper/balance_transfer_from_company/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('shopkeeper/balance_transfer_from_company/edit', 'user_token=' . $this->session->data['user_token'] . '&balance_transfer_id=' . $this->request->get['balance_transfer_id'] . $url, true);
		}

		$this->load->model('shopkeeper/balance_transfer_from_branch');

		$data['cancel'] = $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['balance_transfer_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$balance_transfer_info = $this->model_shopkeeper_balance_transfer_from_branch->getBalanceTransfer($this->request->get['balance_transfer_id']);
		}

		if (isset($this->request->post['company_branch_id'])) {
			$data['company_branch_id'] = $this->request->post['company_branch_id'];
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['company_branch_id'] = $balance_transfer_info['company_branch_id'];
		} else {
			$data['company_branch_id'] = '';
		}

		if (isset($this->request->post['shop_keeper_id'])) {
			$data['shop_keeper_id'] = $this->request->post['shop_keeper_id'];
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['shop_keeper_id'] = $balance_transfer_info['shop_keeper_id'];
		} else {
			$data['shop_keeper_id'] = '';
		}

		if (isset($this->request->post['transfer_amount'])) {
			$data['transfer_amount'] = $this->request->post['transfer_amount'];
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['transfer_amount'] = $balance_transfer_info['transfer_amount'];
		} else {
			$data['transfer_amount'] = '';
		}

		if (isset($this->request->post['shopper_id'])) {
			$data['shopper_id'] = $this->request->post['shopper_id'];
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['shopper_id'] = $balance_transfer_info['shopper_id'];
		} else {
			$data['shopper_id'] = '';
		}

		if (isset($this->request->post['transfer_date'])) {
			$data['transfer_date'] = $this->request->post['transfer_date'];
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['transfer_date'] = $balance_transfer_info['transfer_date'];
		} else {
			$data['transfer_date'] = '';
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
		} elseif (isset($this->request->get['balance_transfer_id'])) {
			$data['company_branch_id'] = $balance_transfer_info['company_branch_id'];
			$data['branch_name'] = $balance_transfer_info['branch_name'];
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
			$data['shop_keeper_id'] = $balance_transfer_info['shop_keeper_id'];
			$shop_keeper_found = $this->findShopKeeper($shopkeepers, $data['shop_keeper_id']);
			$data['shop_name'] = $shop_keeper_found['shop_name'];
		} else {
			$data['shop_keeper_id'] = '';
			$data['shop_name'] = '';
		}

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/balance_transfer_from_company_form', $data));
	}

	protected function findShopKeeper($shop_keepers, $shop_keeper_id)
	{
		$sk_id_search_column = array_column($shop_keepers, 'shop_keeper_id');
		$found_key = array_search($shop_keeper_id, $sk_id_search_column);
		$found_sk = $shop_keepers[$found_key];

		return $found_sk;
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'shopkeeper/balance_transfer_from_company')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['transfer_amount']) < 1) || (utf8_strlen($this->request->post['transfer_amount']) > 64)) {
			$this->error['transfer_amount'] = $this->language->get('error_transfer_amount');
		}

		if ((utf8_strlen($this->request->post['shop_keeper_id']) < 1) || (utf8_strlen($this->request->post['shop_keeper_id']) > 64)) {
			$this->error['shopper_id'] = $this->language->get('error_shopper_id');
		}

		if ((utf8_strlen($this->request->post['shop_keeper_id']) > 1) || (utf8_strlen($this->request->post['shop_keeper_id']) < 64)) {
			$this->load->model('shopkeeper/shopkeeper');
			$shopkeeper = $this->model_shopkeeper_shopkeeper->getShopkeeper($this->request->post['shop_keeper_id']);
			if(!($shopkeeper))
			{
				$this->error['shopper_id'] = $this->language->get('error_shopper_id');
			}
		}

		if ((utf8_strlen($this->request->post['transfer_date']) < 1) || (utf8_strlen($this->request->post['transfer_date']) > 64)) {
			$this->error['transfer_date'] = $this->language->get('error_transfer_date');
		}

		if ((utf8_strlen($this->request->post['shop_keeper_id']) > 1) || (utf8_strlen($this->request->post['shop_keeper_id']) < 64)) {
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
		if (!$this->user->hasPermission('modify', 'shopkeeper/balance_transfer_from_company')) {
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
