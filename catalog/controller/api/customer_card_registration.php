<?php
class ControllerApiCustomerCardRegistration extends Controller {
		public function add_registration() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/card_registration');

			$is_exists = $this->model_account_card_registration->isExistsCustomer($customer_id);
			if($is_exists) {
				$json['error'][] = $this->language->get('error_exists_card_registration');
			}

			if ((utf8_strlen($this->request->post['name']) < 4) || (utf8_strlen($this->request->post['name']) > 40)) {
				$json['error'][] = $this->language->get('error_name');
			}

			if ((utf8_strlen($this->request->post['mobile_number']) < 11) || (utf8_strlen($this->request->post['mobile_number']) > 12)) {
				$json['error'][] = $this->language->get('error_mobile_number');
			}

			if( !$json['error'] ) {
				$image = '';
				if(isset($this->request->files['image']) && is_array($this->request->files['image'])) {
					$image = $this->filemanager->save_file($this->request->files);
				}
				$this->request->post['customer_id'] = $customer_id;
				$this->model_account_card_registration->addCardRegistrationByAPI($this->request->post, $image);
				
				$json['success'] = 'Customer card registered successfully!';
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}
}
