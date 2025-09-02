<?php
class ModelCalculationsIncentiveGenerationIncomeRecord extends Model {
	public function addIncentiveGenerationIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_incentive_generation_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
