<?php
class ControllerApiShopperTransactionIncome extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();

		if (!$customer_id) {
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/shopkeeper_transaction');

			if ((utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_shopper_id');
			}

			if(!$json['error']) {
				$transaction_income_total = $this->model_account_shopkeeper_transaction->getTransactionReferenceIncomeTotal($this->request->post['shopper_id'], $customer_id = 0);
				$json['transaction_income_total'] = $transaction_income_total;
			}

		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function transaction_income_history() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			if ((utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_shopper_id');
			}

			if(!$json['error']) {
				$this->load->model('account/shopkeeper_transaction');
				$transaction_income = $this->model_account_shopkeeper_transaction->getTransactionReferenceIncome($this->request->post['shopper_id'], $customer_id = 0);

				if ($transaction_income) {
					foreach($transaction_income as $index => $income) {
						$json[] = array(
							'serial'	=> ($index + 1),
							'customer_id'        => $income['customer_id'],
							'transaction_amount'              => $income['transaction_amount'],
							'transaction_date'        => $income['transaction_date'],
							'earned_point'        => $income['earned_point']
						);
					}
				}
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
