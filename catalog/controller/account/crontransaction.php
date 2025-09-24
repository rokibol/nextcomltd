<?php
class ControllerAccountCronTransaction extends Controller {
	public function index() {
		$cron_token = $this->request->post['cron_token'];
		$stored_token = 'Vq3LWCvuwvZ8oqKaMchJ938xuUDBSRawwuLFamK4CxHiZDikEzWRG0GASIuj17SxeIjbodCMaLs7DZUlgK1FZmjIG5rX5D027V0QVDVcR0u74CAImgA7IVcBTMJW1dE7lAld9uD1AGfgVZApe71x7ToipL7EHrkoI1vrfBbVpdPeiIcPs9uFMrYwjBKrw70r7WiGeeca6R8lme7CtvcKAKQ3lapFaxhf41ff9EpgxidaoVRGHHtYEhwYjubfAIeZMw6xsJMRSrhuBg3vE0zpf8GTRXhgP6KecZwAKVTmq3DMzKS6xjEGgobOx9Pr2UwaZBKBWDbCCaQ2UoEmWS1syfLsxX6ouojoPvRF4Oq7lv89gY5S2EB5o6rO874DUYIm2jYiSZKgUWKRZhP2hGVyFgIAErcyPzxUAD1QAeKqZxCjKxisbzVVtGHbocab3MGRYxBeBIIQsw6DroA7ZqYS4WkALB0AtjjMjSd';
		$is_equal = strcmp($cron_token, $stored_token) == 0 ? 1 : 0;
		
		if($is_equal) {
			$cron_transaction_active = $this->config->get('config_cron_transaction_control');
			
			if($cron_transaction_active) {
				$this->ExecuteCronProcess();
			} else {
				$myfile = fopen("cron_desabled.txt", "a+");
				fwrite($myfile, "Cron Execution tried but disabled" . PHP_EOL);
				fclose($myfile);
			}
		} else {
			$myfile = fopen("cronfraud.txt", "a+");
			fwrite($myfile, "Fraud Cron Execution tried" . PHP_EOL);
			fclose($myfile);
		}
	}

	private function ExecuteCronProcess() {
		try {
			
			$this->load->model('account/shopkeeper_transaction');
			$this->load->model('account/shooper');
			//Check Cron Transaction Que data. If there has data in que then skip the cron task.
			$isCronQueExists = $this->model_account_shopkeeper_transaction->isExistsTransactionInCronQue();
			
			if(!$isCronQueExists) {
				$que_data = $this->model_account_shopkeeper_transaction->getTransactionQueData();
				

				if($que_data) {
					if($que_data['is_branch_transaction'] == 1) {
						$this->ProcessBranchTransaction($que_data);
					} else {
						$this->ProcessShopperTransaction($que_data);
					}
				}
			}
		} catch(Exception $e) {
			//
		}
	}

	private function ProcessBranchTransaction($que_data) {
		//Add que data in cron transaction
		$this->model_account_shopkeeper_transaction->addTransactionToCronQue($que_data['shop_keeper_id'], $que_data['customer_id'], $que_data['transaction_amount']);

		$this->load->model('company/branch_transactions');
		$this->load->model('company/branch');
		
		$company_branch_id = $que_data['shop_keeper_id'];
		$que_id = $que_data['id'];
		$customer_id = $que_data['customer_id'];
		$total_amount_inputed = $que_data['transaction_amount'];

		$after_transaction_data_array['customer_id'] = $que_data['customer_id'];
    
		$after_transaction_data_array['transaction_amount'] = $total_amount_inputed;

		$after_transaction_data_array['company_branch_id'] = $company_branch_id;

		$btc_amount = 500;

		$divided = $total_amount_inputed / $btc_amount;

		$seperated_amounts = array();

		$reminder = $total_amount_inputed % $btc_amount;

		for($i = 1; $i <= floor($divided); $i++) {
			$seperated_amounts[] = $btc_amount;
		}

		$seperated_amounts[] = $reminder;
		$branch_name_info = $this->model_company_branch->getBranch($company_branch_id);
		$ref_customer_id = $branch_name_info['reference_customer_id'];

		$after_transaction_data_array['reference_customer_id'] = $ref_customer_id;

		foreach ($seperated_amounts as $each_amount) {
			if($each_amount > 0) {
				$data_array['company_branch_id'] = $company_branch_id;
				$data_array['customer_id'] = $customer_id;
				
				$data_array['transaction_amount'] = $each_amount;

				$transaction_id = $this->model_company_branch_transactions->addBranchTransactions($data_array);

				$this->model_company_branch_transactions->delayOneSec($data_array, $transaction_id);

				//This bellow lines are not necessary for BEE Community.
				//$data_array_ref['customer_id'] = $ref_customer_id;
				//$this->model_company_branch_transactions->delayOneSec($data_array_ref, $transaction_id);
			}
		}

		//After execution of this method, the trigger will run for generation earning calculation
		$this->model_company_branch_transactions->afterAddBranchTransaction($branch_name_info, $after_transaction_data_array);

		//Remove data from the QUE
		$this->model_company_branch_transactions->removeTransactionQueById($que_id);
		$this->model_company_branch_transactions->removeTransactionCronQue();

		$cron_transaction_active = $this->config->get('config_cron_transaction_control');
		if($cron_transaction_active) {
			$isExistsTrQue = $this->model_account_shopkeeper_transaction->isExistsTransactionQue();
			if($isExistsTrQue) {
				$this->ExecuteCronProcess();
			}
		}
	}

	private function ProcessShopperTransaction($que_data) {
	    try {
    		//Add que data in cron transaction
    		$this->model_account_shopkeeper_transaction->addTransactionToCronQue($que_data['shop_keeper_id'], $que_data['customer_id'], $que_data['transaction_amount']);
    
    		$shopper_id = $que_data['shop_keeper_id'];
    		$shooper_info = $this->model_account_shooper->getShooper($shopper_id);
    		
    		$total_amount_inputed = $que_data['transaction_amount'];

			$after_transaction_data_array['customer_code'] = $que_data['customer_id'];
    
			$after_transaction_data_array['transaction_amount'] = $total_amount_inputed;

			$after_transaction_data_array['calculation_amount'] = $total_amount_inputed;

			$after_transaction_data_array['shopper_id'] = $shopper_id;
    		//Enter the raw transaction record.
    		$this->model_account_shopkeeper_transaction->addShopKeeperRawTransaction($shooper_info['shop_keeper_id'], $que_data['customer_id'], $total_amount_inputed);
    
    		$reference_customer_id = $shooper_info['reference_customer_id'];

			$after_transaction_data_array['reference_customer_id'] = $reference_customer_id;
    
    		$calculation_type_id = $shooper_info['calculation_type_id'];
			$is_percent_input_error = 0;
    		if($calculation_type_id == 1) //Percent Type Calculation
    		{
    			$calculation_percent = $shooper_info['calculation_amount'];
				if($calculation_percent < 100) {
					$total_profit_calculated_amount = (($total_amount_inputed) * $calculation_percent) / 100;
					$record_transaction = $total_profit_calculated_amount;
		
					$btc_amount = (500 * 100) / $calculation_percent;
					
					if($btc_amount > 0) {
						$divided = $total_amount_inputed / $btc_amount;
			
						$seperated_amounts = array();
			
						$reminder = $total_amount_inputed % $btc_amount;
			
						for($i = 1; $i <= floor($divided); $i++) {
							$seperated_amounts[] = $btc_amount;
						}
						
						if($reminder > 0) {
							$seperated_amounts[] = $reminder;
						}
					} else {
						$is_percent_input_error = 1;
					}
				} else {
					$is_percent_input_error = 1;
				}
    		}
    		else
    		{
    			$record_transaction = $total_amount_inputed;
    
    			$btc_amount = 500;
    
    			$divided = $record_transaction / $btc_amount;
    
    			$seperated_amounts = array();
    
    			$reminder = $record_transaction % $btc_amount;
    
    			for($i = 1; $i <= floor($divided); $i++) {
    				$seperated_amounts[] = $btc_amount;
    			}
    			
    			if($reminder > 0) {
    				$seperated_amounts[] = $reminder;
    			}
    		}

    		if($record_transaction >= 500) {

				if(count($seperated_amounts) >= 50) {
					$myfile = fopen("count_timer_club.txt", "a+");
					fwrite($myfile, "Start:" . date('Y-m-d H:i:s') . PHP_EOL);
					fclose($myfile);
				}
    			
    			foreach ($seperated_amounts as $each_amount) {
    
    				$data_array['customer_code'] = $que_data['customer_id'];
    
    				$data_array['transaction_amount'] = $each_amount;
    				$data_array['calculation_amount'] = $each_amount;
    				$data_array['shopper_id'] = $shopper_id;
    				$data_array['reference_customer_id'] = $reference_customer_id;
					
    				$transaction_id = $this->model_account_shopkeeper_transaction->addShopkeeperTransaction($shooper_info, $data_array);
    
    				$this->model_account_shopkeeper_transaction->delayOneSec($shopper_id, $data_array, $transaction_id);
					
					//This bellow lines are not necessary for BEE Community.
    				//$data_array_ref['customer_code'] = $reference_customer_id;
    				//$this->model_account_shopkeeper_transaction->delayOneSec($shopper_id, $data_array_ref, $transaction_id);
    				
    				//$this->model_account_shopkeeper_transaction->waitOneSec($shopper_id, 0, $transaction_id);
    			}

				if(count($seperated_amounts) >= 50) {
					$myfile = fopen("count_timer_club.txt", "a+");
					fwrite($myfile, "End:" . date('Y-m-d H:i:s') . PHP_EOL);
					fclose($myfile);
				}
				
				//After execution of this method, the trigger will run for generation earning calculation
				$this->model_account_shopkeeper_transaction->afterAddShopkeeperTransaction($shooper_info, $after_transaction_data_array);
				
    		} else {
				
				if(!$is_percent_input_error) {
					$data_array['customer_code'] = $que_data['customer_id'];
		
					$data_array['transaction_amount'] = $total_amount_inputed;
		
					$data_array['calculation_amount'] = $total_amount_inputed;
					
					$data_array['reference_customer_id'] = $reference_customer_id;
		
					$data_array['shopper_id'] = $shopper_id;
		
					$transaction_id = $this->model_account_shopkeeper_transaction->addShopkeeperTransaction($shooper_info, $data_array);

					$this->model_account_shopkeeper_transaction->delayOneSec($shopper_id, $data_array, $transaction_id);
		
					//This bellow lines are not necessary for BEE Community.
					//$data_array_ref['customer_code'] = $reference_customer_id;
					//$this->model_account_shopkeeper_transaction->delayOneSec($shopper_id, $data_array_ref, $transaction_id);
					
					//$this->model_account_shopkeeper_transaction->waitOneSec($shopper_id, 0, $transaction_id);
					//After execution of this method, the trigger will run for generation earning calculation
					$this->model_account_shopkeeper_transaction->afterAddShopkeeperTransaction($shooper_info, $after_transaction_data_array);
				}
    		}

    		//Remove data from the QUE
    		$this->model_account_shopkeeper_transaction->removeTransactionQueById($que_data['id']);
    		$this->model_account_shopkeeper_transaction->removeTransactionCronQue();
    
    		$cron_transaction_active = $this->config->get('config_cron_transaction_control');
    		if($cron_transaction_active) {
    			$isExistsTrQue = $this->model_account_shopkeeper_transaction->isExistsTransactionQue();
    			if($isExistsTrQue) {
    				$this->ExecuteCronProcess();
    			}
    		}
	    } catch (Exception $e) {
            $myfile = fopen("Exception_cron.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
	}
}