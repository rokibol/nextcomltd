<?php
class ControllerAccountShopkeeperTransactionHistory extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction_history', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction_history', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/shopkeeper_transaction_history');
		
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');
		$this->document->setTitle($this->language->get('heading_title'));

		/*if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->load->model('account/shopkeeper_transaction');

			$transaction_id = $this->model_account_shopkeeper_transaction->addShopkeeperTransaction($this->customer->getId(), $this->request->post);

			$this->model_account_shopkeeper_transaction->delayOneSec($this->customer->getId(), $this->request->post, $transaction_id);
			
			$this->model_account_shopkeeper_transaction->waitOneSec($this->customer->getId(), $this->request->post, $transaction_id);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('account/shopkeeper', '', true));
		}*/

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shopkeeper_transaction_history'),
			'href' => $this->url->link('account/shopkeeper_transaction_history', '', true)
		);

		if (isset($this->error['customer_id'])) {
			$data['error_customer_id'] = $this->error['customer_id'];
		} else {
			$data['error_customer_id'] = '';
		}

		if (isset($this->error['transaction_amount'])) {
			$data['error_transaction_amount'] = $this->error['transaction_amount'];
		} else {
			$data['error_transaction_amount'] = '';
		}

		if (isset($this->request->post['customer_code'])) {
			$data['customer_code'] = $this->request->post['customer_code'];
		} else {
			$data['customer_code'] = '';
		}

		if (isset($this->request->post['transaction_amount'])) {
			$data['transaction_amount'] = $this->request->post['transaction_amount'];
		} else {
			$data['transaction_amount'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/shopkeeper_transaction_history', 'mobile_session=1', true);
			$data['back'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/shopkeeper_transaction_history', '', true);
			$data['back'] = $this->url->link('account/shopkeeper', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shopkeeper_transaction_history', $data));
	}

	public function transaction_history() {
		$json = array();

		$this->load->model('account/shopkeeper_transaction');
		$this->load->model('account/shooper');

		$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());
		$customer_id = $this->request->post['filter_customer_id'];
		$page = $this->request->post['page'];
		$from_date = $this->request->post['from_date'];
		$to_date = $this->request->post['to_date'];

		$sort = 'id';
		$order = 'DESC';
		if((int)$page <= 0) {
			$page = 1;
		}

		$filter_data = array(
			'filter_shop_keeper_id'	  => $shooper_info['shop_keeper_id'],
			'filter_customer_id'	  => $customer_id,
			'filter_from_date'		=> $from_date,
			'filter_to_date'		=> $to_date,
			'sort'            => $sort,
			'order'           => $order,
			'start'           => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'           => $this->config->get('config_limit_admin')
		);

		$transaction_history = $this->model_account_shopkeeper_transaction->getTransactionHistory($filter_data);
		$transaction_history_total = $this->model_account_shopkeeper_transaction->getTransactionHistoryTotal($filter_data);
		$transaction_history_sum = $this->model_account_shopkeeper_transaction->getTransactionHistorySum($filter_data);
		
		$pagination = new Pagination();
		$pagination->total = $transaction_history_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('account/shopkeeper_transaction_history/transaction_history', 'page={page}', true);

		$json['pagination'] = $pagination->render();

		$json['results'] = sprintf($this->language->get('text_pagination'), ($transaction_history_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($transaction_history_total - $this->config->get('config_limit_admin'))) ? $transaction_history_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $transaction_history_total, ceil($transaction_history_total / $this->config->get('config_limit_admin')));

		$json['data'] = array();
		
		if ($transaction_history) {
			foreach($transaction_history as $index => $history) {
				$json['data'][] = array(
					'id' => $history['id'],
					'serial'	=> (($page-1) * (int)$this->config->get('config_limit_admin')) + ($index+1),
					'customer_id'        => $history['customer_id'],
					'transaction_amount'              => $history['transaction_amount'],
					'transaction_date'        => $history['transaction_date'],
					'earned_point'        => $history['earned_point']
				);
			}
		}

		$json['transaction_total'] = $transaction_history_sum;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	protected function validate() {
		$this->load->model('account/customer');
		$this->load->model('account/shooper');
		$customer_info = $this->model_account_customer->getCustomer($this->request->post['customer_code']);
		if(!$customer_info){
			$this->error['customer_id'] = $this->language->get('error_customer_id');
		}

		$available_balance = $this->model_account_shooper->getShooperBalance($this->customer->getId());
		$transaction_amount = $this->request->post['transaction_amount'];
		
		$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());
		
		$calculation_type_id = $shooper_info['calculation_type_id'];
		
		if($calculation_type_id == 1) //Percent Type Calculation
		{
			$calculation_percent = $shooper_info['calculation_amount'];
			$calculation_amount = ($transaction_amount * $calculation_percent) / 100;
		}
		else
		{
			//Fixed Type Calculation
			$calculation_amount = $transaction_amount;
		}
		
		$customer_point = $calculation_amount / 6;
		
		if($calculation_amount <= 0 || $calculation_amount > $available_balance)
		{
			$this->error['transaction_amount'] = $this->language->get('error_transaction_amount');
		}
		
		if ((utf8_strlen(html_entity_decode($this->request->post['transaction_amount'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['transaction_amount'], ENT_QUOTES, 'UTF-8')) > 6)) {
			$this->error['transaction_amount'] = $this->language->get('error_transaction_amount');
		}

		return !$this->error;
	}
}