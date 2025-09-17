<?php
class ControllerCompanyBranchCronTransactions extends Controller {
	private $error = array();

	public function index() {
		$cron_token = $this->request->post['cron_token'];
		
		$stored_token = 'ShlkqKdmLljJoBvfKXc9dGLUK4pWOfZtSPucyojX7P0IZM8wEMfivbiBmzaTL9zOL3V8KZvRrYMAwSHcL7lM1iczDOLY9zY7mLmP9H3KkCr3pZHD71dBk3uFiWSX8sBXClZmZzxsE93j2eqeXizAAX70XgYHPsYsqE7pbmRr4MlqPKooMegoCVGWdjPCrC';
		$is_equal = strcmp($cron_token, $stored_token) == 0 ? 1 : 0;
		if($is_equal) {
			$this->ExecuteCronProcess();
		} else {
			$myfile = fopen("cronfraudadmin.txt", "a+");
			fwrite($myfile, "Fraud Cron Execution tried" . PHP_EOL);
			fclose($myfile);
		}
	}

	private function ExecuteCronProcess() {
		$this->load->model('company/branch_transactions');
		$this->load->model('company/branch');
		
		$company_branch_id = $this->request->post['shop_keeper_id'];
		$que_id = $this->request->post['que_id'];
		$customer_id = $this->request->post['customer_id'];
		$total_amount_inputed = $this->request->post['transaction_amount'];

		$btc_amount = 600;

		$divided = $total_amount_inputed / $btc_amount;

		$seperated_amounts = array();

		$reminder = $total_amount_inputed % $btc_amount;

		for($i = 1; $i <= floor($divided); $i++) {
			$seperated_amounts[] = $btc_amount;
		}

		$seperated_amounts[] = $reminder;
		$branch_name_info = $this->model_company_branch->getBranch($company_branch_id);
		$ref_customer_id = $branch_name_info['reference_customer_id'];

		foreach ($seperated_amounts as $each_amount) {
			if($each_amount > 0) {
				$data_array['company_branch_id'] = $company_branch_id;
				$data_array['customer_id'] = $customer_id;
				
				$data_array['transaction_amount'] = $each_amount;

				$transaction_id = $this->model_company_branch_transactions->addBranchTransactions($data_array);

				$this->model_company_branch_transactions->delayOneSec($data_array, $transaction_id);

				$data_array_ref['customer_id'] = $ref_customer_id;
				$this->model_company_branch_transactions->delayOneSec($data_array_ref, $transaction_id);

				$this->model_company_branch_transactions->waitOneSec($this->request->post, $transaction_id);
			}
		}

		//Remove data from the QUE
		$this->model_company_branch_transactions->removeTransactionQueById($que_id);
		$this->model_company_branch_transactions->removeTransactionCronQue();
	}
}
