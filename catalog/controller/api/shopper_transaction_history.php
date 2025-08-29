<?php
class ControllerApiShopperTransactionHistory extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();

		if (!$customer_id) {
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/shopkeeper_transaction');
			$this->load->model('account/shooper');

			$shopper_id = $this->request->post['shopper_id'];

			
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
