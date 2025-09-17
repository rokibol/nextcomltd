<?php
class ControllerAccountCustomerTransactionHistory extends Controller {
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
				$this->session->data['redirect'] = $this->url->link('account/customer_transaction_history', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/customer_transaction_history', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/customer_transaction_history');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/spinner.css');
		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_customer_transaction_history'),
			'href' => $this->url->link('account/customer_transaction_history', '', true)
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
			$data['action'] = $this->url->link('account/customer_transaction_history', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/customer_transaction_history', '', true);
		}
		if($mobile_session) {
			$data['back'] = $this->url->link('account/account', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/account', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/customer_transaction_history', $data));
	}

	public function transaction_history() {
		$json = array();

		$this->load->model('account/customer_transaction');
		$this->load->model('account/shooper');

		//$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

		$transaction_history = $this->model_account_customer_transaction->getTransactionHistory($this->customer->getId());

		if ($transaction_history) {
			foreach($transaction_history as $index => $history) {
				$json[] = array(
					'serial'	=> ($index + 1),
					'customer_id'        => $history['customer_id'],
					'shop_keeper_id'        => $history['shop_keeper_id'],
					'shop_name'        => $history['shop_name'],
					'shopping_amount'              => $history['shopping_amount'],
					'transaction_amount'              => $history['transaction_amount'],
					'transaction_date'        => $history['transaction_date'],
					'earned_point'        => $history['earned_point']
				);
			}
		}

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