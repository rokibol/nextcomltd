<?php
class ModelCalculationsDivisionalCoOrdinatorIncomeRecord extends Model {
	public function addDivisionalCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_divisional_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}

	public function getDivisionalCoOrdinators()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator CO WHERE CO.co_ordinator_category_id =  2";
		
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function addCoOrdinatorIncomeDistribution_Division($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_income_distribution_division` SET `co_ordinator_id` = '".(int)$data['co_ordinator_id']."', `income_amount` = '" . (float)$data['income_amount'] . "', `date_added` = NOW()");
	}
}
