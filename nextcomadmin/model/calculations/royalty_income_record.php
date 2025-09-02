<?php
class ModelCalculationsRoyaltyIncomeRecord extends Model {
	public function addRoyaltyIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_royalty_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
