<?php
class ModelCalculationsBranchReferenceIncomeRecord extends Model {
	public function addBranchReferenceIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_branch_reference_customer_record` SET `reference_customer_id` = '" . (int)$data['reference_customer_id'] . "', `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
