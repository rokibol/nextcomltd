<?php
class ControllerApiCustomerTeam extends Controller {
	public function index() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer');

			if (isset($this->request->post['team_customer_id'])) {

				$team_customer_id = $this->request->post['team_customer_id'];

				$generation_data = $this->model_account_customer->getCustomerFirstGeneration($team_customer_id);
				
				foreach($generation_data as $generation)
				{
					$json[] = array(
						"id" => $generation['customer_id'],
						"text" => '(' . $generation['customer_id'] . ') ' . $generation['firstname'] . ' ' . $generation['lastname'] . ' (' . $generation['telephone'] . ')',
						"icon" => "fa fa-user icon-lg",
						"children" => true,
						"type" => "root"
					);
				}
			} else {
				$generation_data = $this->model_account_customer->getCustomerFirstGeneration($customer_id);
				
				foreach($generation_data as $generation)
				{
					$json[] = array(
						"id" => $generation['customer_id'],
						"text" => '(' . $generation['customer_id'] . ') ' . $generation['firstname'] . ' ' . $generation['lastname'] . ' (' . $generation['telephone'] . ')',
						"icon" => "fa fa-user icon-lg",
						"children" => true,
						"type" => "root"
					);
				}
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function team_summery() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer');

			$team_summery = $this->model_account_customer->getTeamSummery($customer_id);

			$json['team_leader_id'] = $customer_id;
			$json['team_summery'] = array();

			if ($team_summery) {
				foreach($team_summery as $summery) {
					$json['team_summery'][] = array(
						'team'        	=> $summery['team'],
						'total_member'  => $summery['total_member']
					);
				}
			}
		}

		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($json));
	}

	public function search_member() {
		$json = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
		
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';
		} else {
			$this->load->model('account/customer');

			$keywords = $this->request->post['keywords'];

			$generation_data = $this->model_account_customer->getTeamMemberBySearchKeywords($customer_id, $keywords);
			
			foreach($generation_data as $key => $generation)
			{
				if($key == 0) {
					$json[] = array(
						"id" => $generation['customer_id'],
						"parent" => "#",
						"text" => $generation['customer_name']
					);
				} else {
					if(($key + 1) == count($generation_data)) {
						$json[] = array(
							"id" => $generation['customer_id'],
							"parent" => $generation['reference_id'],
							"text" => $generation['customer_name'],
							"state" => array(
								"opened" => true,
								"selected" => true
							)
						);
					} else {
						$json[] = array(
							"id" => $generation['customer_id'],
							"parent" => $generation['reference_id'],
							"text" => $generation['customer_name']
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
