<?php
class ControllerApiBranch extends Controller {
	public function index() {
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			$this->load->model('company/branch');

			$results = $this->model_company_branch->getBranches();
            $data = $results;
		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}
}
