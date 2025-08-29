<?php
class ModelCompanyCompanyProfitSuperShopDevelopment extends Model {
	public function getCompanyProfits($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development icrd WHERE 1 = 1 ";

		if (!empty($data['filter_created_date_from']) && !empty($data['filter_created_date_to'])) {
			$sql .= " AND DATE(icrd.created_date) BETWEEN DATE('" . $data['filter_created_date_from'] ."') AND DATE('".$data['filter_created_date_to']."')";
		}

		$sort_data = array(
			'icrd.id',
			'icrd.created_date'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY icrd.id";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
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

	public function getTotalCompanyProfit($data = array()) {
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development icrd WHERE 1 = 1 ";

		if (!empty($data['filter_created_date_from']) && !empty($data['filter_created_date_to'])) {
			$sql .= " AND DATE(icrd.created_date) BETWEEN DATE('" . $data['filter_created_date_from'] ."') AND DATE('".$data['filter_created_date_to']."')";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getBalance() {
		$sql = "
			SELECT SUM(total) AS company_profit_total FROM (
				SELECT SUM(income_amount) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development
				UNION ALL
				SELECT 0 - SUM(withdraw_amount) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development_withdraw
			) AS company_profit
		";
		$query = $this->db->query($sql);

		return round((double)$query->row['company_profit_total'], 2);
	}

	public function addWithdrawAmountFromCompany($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_supershop_development_withdraw (withdraw_amount, withdraw_date) VALUES (" . $this->db->escape($data['withdraw_amount']) . ", NOW())");
	}

	public function getCompanyWithdraws($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development_withdraw icrd WHERE is_approved = 0 ";

		if (!empty($data['filter_withdraw_date_from']) && !empty($data['filter_withdraw_date_to'])) {
			$sql .= " AND DATE(icrd.withdraw_date) BETWEEN DATE('" . $data['filter_withdraw_date_from'] ."') AND DATE('".$data['filter_withdraw_date_to']."')";
		}

		$sort_data = array(
			'icrd.id',
			'icrd.withdraw_date'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY icrd.id";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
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

	public function getTotalCompanyWithdraw($data = array()) {
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development_withdraw icrd WHERE is_approved = 0 ";

		if (!empty($data['filter_withdraw_date_from']) && !empty($data['filter_withdraw_date_to'])) {
			$sql .= " AND DATE(icrd.withdraw_date) BETWEEN DATE('" . $data['filter_withdraw_date_from'] ."') AND DATE('".$data['filter_withdraw_date_to']."')";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function approveWithdrawRequest_CompanyProfit($withdraw_id, $user_id) {
		$sql = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_supershop_development_withdraw SET is_approved = 1, approved_by = ".$user_id.", approve_date = NOW() WHERE id = " . $withdraw_id;
		$this->db->query($sql);
	}
}