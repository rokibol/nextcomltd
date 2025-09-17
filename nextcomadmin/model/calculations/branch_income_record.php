<?php
class ModelCalculationsBranchIncomeRecord extends Model {
	public function addBranchIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_branch_record` SET `branch_id` = '" . (int)$data['branch_id'] . "', `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
