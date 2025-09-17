<?php
class ModelCalculationsDistrictCoOrdinatorIncomeRecord extends Model {
	public function addDistrictCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_district_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}

	public function getDistrictCoOrdinators()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator CO WHERE CO.co_ordinator_category_id =  3";
		
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function addCoOrdinatorIncomeDistribution_District($data) {
		if($data) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_income_distribution_district_source` SET `co_ordinator_id` = '".(int)$data['co_ordinator_id']."', `income_amount` = '" . (float)$data['income_amount'] . "', `date_added` = NOW(), `tracking_number` = " . $this->db->escape($data['tracking_number']));
		}
	}

	public function addCoOrdinatorIncomeDistribution_DistrictFromSource($tracking_number) {
		if($tracking_number) {
			$sql = "
				UPDATE " . DB_PREFIX . "co_ordinator_income_distribution_district
				INNER JOIN " . DB_PREFIX . "co_ordinator_income_distribution_district_source ON (" . DB_PREFIX . "co_ordinator_income_distribution_district.co_ordinator_id = " . DB_PREFIX . "co_ordinator_income_distribution_district_source.co_ordinator_id AND " . DB_PREFIX . "co_ordinator_income_distribution_district_source.tracking_number = ".$tracking_number.")
				SET " . DB_PREFIX . "co_ordinator_income_distribution_district.income_amount = (" . DB_PREFIX . "co_ordinator_income_distribution_district.income_amount + " . DB_PREFIX . "co_ordinator_income_distribution_district_source.income_amount), " . DB_PREFIX . "co_ordinator_income_distribution_district.date_added = NOW()
			";
			$this->db->query($sql);
		}
	}

	public function deleteCoOrdinatorIncomeDistribution_DistrictSourceTracked($tracking_number) {
		if($tracking_number) {
			$tracking_number_delete_sql = "DELETE FROM " . DB_PREFIX . "co_ordinator_income_distribution_district_source WHERE tracking_number = " . $tracking_number;
			$this->db->query($tracking_number_delete_sql);
		}
	}
}
