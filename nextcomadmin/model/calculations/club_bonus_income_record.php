<?php
class ModelCalculationsClubBonusIncomeRecord extends Model {
	public function addClubBonusIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_club_bonus_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
