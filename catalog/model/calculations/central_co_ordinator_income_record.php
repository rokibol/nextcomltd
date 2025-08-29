<?php
class ModelCalculationsCentralCoOrdinatorIncomeRecord extends Model {
	public function addCentralCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_central_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}

	public function getCentralCoOrdinators()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator CO WHERE CO.co_ordinator_category_id =  1";
		
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function addCoOrdinatorIncomeDistribution_Central($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_income_distribution_central` SET `co_ordinator_id` = '".(int)$data['co_ordinator_id']."', `income_amount` = '" . (float)$data['income_amount'] . "', `date_added` = NOW()");
	}
}
