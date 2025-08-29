<?php
class ModelCalculationsCompanyGenerationIncomeRecord extends Model {
	public function addCompanyGenerationIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_company_generation_record` SET `customer_id` = '" . (int)$data['customer_id'] . "', `generation_level` = '" . (int)$data['generation_level'] . "', `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
