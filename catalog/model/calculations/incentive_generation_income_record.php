<?php
class ModelCalculationsIncentiveGenerationIncomeRecord extends Model {
	public function addIncentiveGenerationIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_incentive_generation_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
