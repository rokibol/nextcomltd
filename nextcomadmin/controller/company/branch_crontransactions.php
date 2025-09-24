<?php
class ControllerCompanyBranchCronTransactions extends Controller {
	private $error = array();

	public function index() {
		$cron_token = $this->request->post['cron_token'];
		
		$stored_token = 'Vq3LWCvuwvZ8oqKaMchJ938xuUDBSRawwuLFamK4CxHiZDikEzWRG0GASIuj17SxeIjbodCMaLs7DZUlgK1FZmjIG5rX5D027V0QVDVcR0u74CAImgA7IVcBTMJW1dE7lAld9uD1AGfgVZApe71x7ToipL7EHrkoI1vrfBbVpdPeiIcPs9uFMrYwjBKrw70r7WiGeeca6R8lme7CtvcKAKQ3lapFaxhf41ff9EpgxidaoVRGHHtYEhwYjubfAIeZMw6xsJMRSrhuBg3vE0zpf8GTRXhgP6KecZwAKVTmq3DMzKS6xjEGgobOx9Pr2UwaZBKBWDbCCaQ2UoEmWS1syfLsxX6ouojoPvRF4Oq7lv89gY5S2EB5o6rO874DUYIm2jYiSZKgUWKRZhP2hGVyFgIAErcyPzxUAD1QAeKqZxCjKxisbzVVtGHbocab3MGRYxBeBIIQsw6DroA7ZqYS4WkALB0AtjjMjSd';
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
