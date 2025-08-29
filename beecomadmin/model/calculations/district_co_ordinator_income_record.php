<?php
class ModelCalculationsDistrictCoOrdinatorIncomeRecord extends Model {
	public function addDistrictCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_district_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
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

	public function addCoOrdinatorWithdraw_District($data) {
		$withdraw_amount_calculated = (float)$data['withdraw_amount'] - (((float)$data['withdraw_amount'] * 5 ) / 100);
		$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_income_withdraw_district` SET `co_ordinator_id` = '".(int)$data['co_ordinator_id']."', `withdraw_amount` = '" . (float)$data['withdraw_amount'] . "',`withdraw_amount_calculated` = '" . $withdraw_amount_calculated . "', `date_added` = NOW(), approved_status = 0, approved_by = 0, approved_status_date = NOW()");
	}

	public function getBalance($co_ordinator_id) {
		$sum_sql = '
		SELECT SUM(amount) AS balance FROM
		(
			SELECT SUM(income_amount) AS amount FROM ' . DB_PREFIX . 'co_ordinator_income_distribution_district WHERE co_ordinator_id = '.$co_ordinator_id.'
			UNION 
			SELECT (0 - SUM(withdraw_amount)) AS amount FROM ' . DB_PREFIX . 'co_ordinator_income_withdraw_district WHERE co_ordinator_id = '.$co_ordinator_id.' AND (approved_status = 0 OR approved_status = 1)
			) AS income_record
		';

		$query_result = $this->db->query($sum_sql);
		return $query_result->row['balance'];
	}

	public function getCoOrdinatorWithdraw_District($data) {
		$sql = "SELECT co_oiwc.id, co_oiwc.co_ordinator_id, co_oiwc.withdraw_amount, co_oiwc.withdraw_amount_calculated, co_oiwc.date_added, co_oiwc.approved_status, co_oiwc.approved_by, co_oiwc.approved_status_date,
		CO.co_ordinator_category_id, CO.co_ordinator_name, CO.phone FROM " . DB_PREFIX . "co_ordinator_income_withdraw_district co_oiwc INNER JOIN " . DB_PREFIX . "co_ordinator CO ON co_oiwc.co_ordinator_id = CO.co_ordinator_id WHERE co_oiwc.approved_status = 0 ";

		if (!empty($data['filter_co_ordinator_id'])) {
			$sql .= " AND co_oiwc.co_ordinator_id = '" . $this->db->escape($data['filter_co_ordinator_id']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(co_oiwc.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND co_oiwc.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		$sort_data = array(
			'co_oiwc.withdraw_amount',
			'co_oiwc.date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY co_oiwc.date_added";
		}

		if (isset($data['order']) && ($data['order'] == 'ASC')) {
			$sql .= " ASC";
		} else {
			$sql .= " DESC ";
		}

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}
		
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getTotalWithdrawRequest($data) {
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "co_ordinator_income_withdraw_district co_oiwc  WHERE co_oiwc.approved_status = 0 ";

		if (!empty($data['filter_co_ordinator_id'])) {
			$sql .= " AND co_oiwc.co_ordinator_id = '" . $this->db->escape($data['filter_co_ordinator_id']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(co_oiwc.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND co_oiwc.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		$sort_data = array(
			'co_oiwc.withdraw_amount',
			'co_oiwc.date_added'
		);

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function approve($data) {
		$sql = "UPDATE " . DB_PREFIX . "co_ordinator_income_withdraw_district SET approved_status = 1, approved_by = " . $data['logged_user_id'] . ", approved_status_date = NOW() WHERE id = " . $data['id'];
		$this->db->query($sql);
	}

	public function deny($data) {
		$sql = "UPDATE " . DB_PREFIX . "co_ordinator_income_withdraw_district SET approved_status = 2, approved_by = " . $data['logged_user_id'] . ", approved_status_date = NOW() WHERE id = " . $data['id'];
		$this->db->query($sql);
	}
}
