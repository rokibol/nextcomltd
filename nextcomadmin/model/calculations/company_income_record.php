<?php
class ModelCalculationsCompanyIncomeRecord extends Model {
	public function addCompanyIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_company_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
