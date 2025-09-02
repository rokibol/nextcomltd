<?php
class ModelCalculationsUnionCoOrdinatorIncomeRecord extends Model {
	public function addUnionCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_union_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
	}
}
