<?php
class ModelCalculationsClubGenerationIncomeRecord extends Model {
	public function addClubGenerationIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_club_generation_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
