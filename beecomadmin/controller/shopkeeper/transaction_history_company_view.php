<?php
class ControllerShopKeeperTransactionHistoryCompanyView extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('shopkeeper/transaction_history_company_view');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/transaction_history');
		
		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_branch_name_id'])) {
			$filter_branch_name_id = $this->request->get['filter_branch_name_id'];
		} else {
			$filter_branch_name_id = '';
		}

		if (isset($this->request->get['filter_shop_keeper_id'])) {
			$filter_shop_keeper_id = $this->request->get['filter_shop_keeper_id'];
		} else {
			$filter_shop_keeper_id = '';
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_telephone'])) {
			$filter_telephone = $this->request->get['filter_telephone'];
		} else {
			$filter_telephone = '';
		}

		if (isset($this->request->get['filter_transaction_amount'])) {
			$filter_transaction_amount = $this->request->get['filter_transaction_amount'];
		} else {
			$filter_transaction_amount = '';
		}

		if (isset($this->request->get['filter_transaction_amount'])) {
			$filter_transaction_amount = $this->request->get['filter_transaction_amount'];
		} else {
			$filter_transaction_amount = '';
		}

		if (isset($this->request->get['filter_transaction_from_date'])) {
			$filter_transaction_from_date = $this->request->get['filter_transaction_from_date'];
		} else {
			$filter_transaction_from_date = '';
		}

		if (isset($this->request->get['filter_transaction_to_date'])) {
			$filter_transaction_to_date = $this->request->get['filter_transaction_to_date'];
		} else {
			$filter_transaction_to_date = '';
		}

		if (isset($this->request->get['filter_earned_point'])) {
			$filter_earned_point = $this->request->get['filter_earned_point'];
		} else {
			$filter_earned_point = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'SKT.transaction_date';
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
			'href' => $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['user_token'] = $this->session->data['user_token'];

		$data['transaction_history'] = array();

		$filter_data = array(
			'filter_branch_name_id' => $filter_branch_name_id,
			'filter_shop_keeper_id' => $filter_shop_keeper_id,
			'filter_customer_id' => $filter_customer_id,
			'filter_telephone' => $filter_telephone,
			'filter_transaction_amount' => $filter_transaction_amount,
			'filter_transaction_from_date' => $filter_transaction_from_date,
			'filter_transaction_to_date' => $filter_transaction_to_date,
			'filter_earned_point' => $filter_earned_point,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_branch_name_id'] = $filter_branch_name_id;
		$data['filter_shop_keeper_id'] = $filter_shop_keeper_id;
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_telephone'] = $filter_telephone;
		$data['filter_transaction_amount'] = $filter_transaction_amount;
		$data['filter_transaction_from_date'] = $filter_transaction_from_date;
		$data['filter_transaction_to_date'] = $filter_transaction_to_date;
		$data['filter_earned_point'] = $filter_earned_point;
		
		$this->load->model('company/branch');
		$this->load->model('shopkeeper/shopkeeper');
		
		if($filter_branch_name_id > 0)
		{
			$branch_info = $this->model_company_branch->getBranch($filter_branch_name_id);
			
			$data['filter_branch_name'] = $branch_info['branch_name'];
		}

		if($filter_shop_keeper_id > 0)
		{
			//$shop_keeper_info = $this->model_shopkeeper_shopkeeper->getShopkeeper($filter_shop_keeper_id);
			//$data['filter_shop_name'] = $shop_keeper_info['shop_name'];
		}
			
		$transaction_history_total = $this->model_shopkeeper_transaction_history->getTotalTransaction($filter_data);
		$results = $this->model_shopkeeper_transaction_history->getTransactionHistory($filter_data);

		foreach ($results as $result) {
			$data['shop_keeper_transactions'][] = array(
				'transaction_id' => $result['transaction_id'],
				'branch_id' => $result['branch_id'],
				'branch_name' => $result['branch_name'],
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name' => $result['shop_name'],
				'customer_id' => $result['customer_id'],
				'telephone' => $result['telephone'],
				'transaction_amount' => $result['transaction_amount'],
				'transaction_date' => $result['transaction_date'],
				'earned_point' => $result['earned_point']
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

		$transaction_id_order_direction = '';

		if ($order == 'ASC') {
			$transaction_id_order_direction = 'Z-A';
		} else {
			$transaction_id_order_direction = 'A-Z';
		}

		if (isset($this->request->get['filter_branch_name_id'])) {
			$url .= '&filter_branch_name_id='.$this->request->get['filter_branch_name_id'];
		}

		if (isset($this->request->get['filter_shop_keeper_id'])) {
			$url .= '&filter_shop_keeper_id='.$this->request->get['filter_shop_keeper_id'];
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id='.$this->request->get['filter_customer_id'];
		}

		if (isset($this->request->get['filter_telephone'])) {
			$url .= '&filter_telephone='.$this->request->get['filter_telephone'];
		}

		if (isset($this->request->get['filter_transaction_amount'])) {
			$url .= '&filter_transaction_amount='.$this->request->get['filter_transaction_amount'];
		}

		if (isset($this->request->get['filter_transaction_amount'])) {
			$url .= '&filter_transaction_amount='. $this->request->get['filter_transaction_amount'];
		}

		if (isset($this->request->get['filter_transaction_from_date'])) {
			$url .= '&filter_transaction_from_date='.$this->request->get['filter_transaction_from_date'];
		}

		if (isset($this->request->get['filter_transaction_to_date'])) {
			$url .= '&filter_transaction_to_date='.$this->request->get['filter_transaction_to_date'];
		}

		if (isset($this->request->get['filter_earned_point'])) {
			$url .= '&filter_earned_point='.$this->request->get['filter_earned_point'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort='.$this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order='.$this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_transaction_id'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKT.id' . $url, true);
		$data['sort_branch_name'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_shop_name'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKRR.shop_name' . $url, true);
		$data['sort_customer_id'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKT.customer_id' . $url, true);
		$data['sort_telephone'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=C.telephone' . $url, true);
		$data['sort_transaction_amount'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKT.transaction_amount' . $url, true);
		$data['sort_transaction_date'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKT.transaction_date' . $url, true);
		$data['sort_earned_point'] = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . '&sort=SKT.earned_point' . $url, true);
		
		$pagination = new Pagination();
		$pagination->total = $transaction_history_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($transaction_history_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($transaction_history_total - $this->config->get('config_limit_admin'))) ? $transaction_history_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $transaction_history_total, ceil($transaction_history_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;
		$data['transaction_id_order_direction'] = $transaction_id_order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/transaction_history_company_view_list', $data));
	}
}
