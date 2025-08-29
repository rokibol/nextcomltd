<?php
class ControllerApiShopperArea extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();

		if (!$customer_id) {
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/shopkeeper_transaction');
			$this->load->model('account/shooper');

			$shopper_id = $this->request->post['shopper_id'];

			if ((utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_shopper_id');
			}
			
			if(!$json['error']) {
				$area_info = $this->model_account_shooper->getShopperAreaByShopperId($shopper_id);
				$json['shopper_area'] = $area_info;
			}
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function update_area() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();

		if (!$customer_id) {
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/shopkeeper_transaction');
			$this->load->model('account/shooper');

			$shopper_id = $this->request->post['shopper_id'];

			if ((utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['shopper_id'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_shopper_id');
			}

			if ((utf8_strlen(html_entity_decode($this->request->post['shopper_area_zone_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['shopper_area_zone_id'], ENT_QUOTES, 'UTF-8')) > 40)) {
				$json['error'][] = $this->language->get('error_shopper_area_zone_id');
			}
			
			if(!$json['error']) {
				$this->model_account_shooper->updateShopAreaZone($shopper_id, $this->request->post);
				$json['status'] = "Successfully updated shopper area!";
			}
		}
		
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
