<?php
class ControllerApiCustomerTransactionHistory extends Controller {
	public function index() {
        $data = array();
        $customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
            $this->load->model('account/customer_transaction');
            $this->load->model('account/shooper');

            $transaction_history = $this->model_account_customer_transaction->getTransactionHistory($this->request->post['customer_id']);

            if ($transaction_history) {
                foreach($transaction_history as $index => $history) {
                    $data[] = array(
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
        }

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}
}