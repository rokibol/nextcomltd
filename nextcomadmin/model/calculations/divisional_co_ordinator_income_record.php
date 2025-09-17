<?php
class ModelCalculationsDivisionalCoOrdinatorIncomeRecord extends Model {
	public function addDivisionalCoOrdinatorIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_divisional_co_ordinator_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `created_date` = NOW()");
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

	public function addCoOrdinatorWithdraw_Division($data) {
		$withdraw_amount_calculated = (float)$data['withdraw_amount'] - (((float)$data['withdraw_amount'] * 5 ) / 100);
		$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_income_withdraw_division` SET `co_ordinator_id` = '".(int)$data['co_ordinator_id']."', `withdraw_amount` = '" . (float)$data['withdraw_amount'] . "', `withdraw_amount_calculated` = '" . $withdraw_amount_calculated . "', `date_added` = NOW(), approved_status = 0, approved_by = 0, approved_status_date = NOW()");
	}

	public function getBalance($co_ordinator_id) {
		$sum_sql = '
		SELECT SUM(amount) AS balance FROM
		(
			SELECT SUM(income_amount) AS amount FROM ' . DB_PREFIX . 'co_ordinator_income_distribution_division WHERE co_ordinator_id = '.$co_ordinator_id.'
			UNION 
			SELECT (0 - SUM(withdraw_amount)) AS amount FROM ' . DB_PREFIX . 'co_ordinator_income_withdraw_division WHERE co_ordinator_id = '.$co_ordinator_id.'
		) AS income_record
		';

		$query_result = $this->db->query($sum_sql);
		return $query_result->row['balance'];
	}

	public function getCoOrdinatorWithdraw_Division($data) {
		$sql = "SELECT co_oiwc.id, co_oiwc.co_ordinator_id, co_oiwc.withdraw_amount, co_oiwc.withdraw_amount_calculated, co_oiwc.date_added, co_oiwc.approved_status, co_oiwc.approved_by, co_oiwc.approved_status_date,
		CO.co_ordinator_category_id, CO.co_ordinator_name, CO.phone FROM " . DB_PREFIX . "co_ordinator_income_withdraw_division co_oiwc INNER JOIN " . DB_PREFIX . "co_ordinator CO ON co_oiwc.co_ordinator_id = CO.co_ordinator_id WHERE co_oiwc.approved_status = 0 ";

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
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "co_ordinator_income_withdraw_division co_oiwc  WHERE co_oiwc.approved_status = 0 ";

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
		$sql = "UPDATE " . DB_PREFIX . "co_ordinator_income_withdraw_division SET approved_status = 1, approved_by = " . $data['logged_user_id'] . ", approved_status_date = NOW() WHERE id = " . $data['id'];
		$this->db->query($sql);
	}

	public function deny($data) {
		$sql = "UPDATE " . DB_PREFIX . "co_ordinator_income_withdraw_division SET approved_status = 2, approved_by = " . $data['logged_user_id'] . ", approved_status_date = NOW() WHERE id = " . $data['id'];
		$this->db->query($sql);
	}
}
