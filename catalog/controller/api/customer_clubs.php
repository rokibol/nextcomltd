<?php
class ControllerApiCustomerClubs extends Controller {
	public function index() {
		$club_table = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$club_table['error'] = 'Invalid token!';
		} else {
			$this->load->language('api/customer');

            $this->load->model('account/customer');
            if($customer_id != '' && $customer_id > 0) {
                $club_table = $this->model_account_customer->getClubList($customer_id);
            }
			
		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($club_table));
	}

    public function club_report()
	{
        $withdraw_report_table = array();
        $customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$withdraw_report_table['error'] = 'Invalid token!';
		} else {
            $club_tree_id = $this->request->post['club_tree_id'];
            
            $withdraw_report_table['customer_id'] = $customer_id;
            $withdraw_report_table['club_tree_id'] = $club_tree_id;
            
            if ($this->request->post['club_tree_id']) {
                $this->load->model('account/customer');
                
                $withdraw_report_table = $this->model_account_customer->getClubWithdrawReport($customer_id, $club_tree_id);
            } else {
                $withdraw_report_table['error'] = 'Need customer id and club tree id!';
            }
        }
        $this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($withdraw_report_table));
	}
}
