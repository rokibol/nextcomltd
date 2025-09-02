<?php
class ModelCompanyBranchToCompanyBalanceReceive extends Model {
	public function addBranchToCompanyBalanceReceive($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "branch_to_company_balance_receive SET company_branch_id = '" . $data['company_branch_id'] . "', receive_amount = '" . $data['receive_amount'] . "', receive_date = '" . $data['receive_date'] . "', receive_method_id = '" . (int)$data['receive_method_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$balance_receive_id = $this->db->getLastId();

		return $balance_receive_id;
	}

	public function editBranchToCompanyBalanceReceive($balance_receive_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch_to_company_balance_receive SET company_branch_id = '" . $data['company_branch_id'] . "', receive_amount = '" . $data['receive_amount'] . "', receive_date = '" . $data['receive_date'] . "', receive_method_id = '" . (int)$data['receive_method_id'] . "', updated_by = '', updated_date = '' WHERE btcbr_id = '" . (int)$balance_receive_id . "'");
	}

	public function deleteBranchToCompanyBalanceReceive($balance_receive_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch_to_company_balance_receive SET is_deleted = 1 WHERE btcbr_id = '" . (int)$balance_receive_id . "'");
	}

	public function getBranchToCompanyBalanceReceive($balance_receive_id) {
		$query = $this->db->query("SELECT btcbr_id, company_branch_id, receive_amount, DATE(receive_date) AS receive_date, receive_method_id, created_by, created_date, updated_by, updated_date FROM " . DB_PREFIX . "branch_to_company_balance_receive WHERE btcbr_id = '" . (int)$balance_receive_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getBranchToCompanyBalanceReceives($data = array()) {
		$sql = "
			SELECT
				br.btcbr_id, 
				br.company_branch_id, 
				B.branch_name,
				br.receive_amount, 
				DATE(br.receive_date) AS receive_date, 
				br.receive_method_id, 
				RM.receive_method_name,
				br.created_by, 
				br.created_date, 
				br.updated_by, 
				br.updated_date, 
				br.is_deleted
			FROM " . DB_PREFIX . "branch_to_company_balance_receive br 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = br.company_branch_id 
			LEFT JOIN " . DB_PREFIX . "receive_method RM ON RM.receive_method_id = br.receive_method_id
		";
		$sql .= " WHERE (br.is_deleted <> 1 OR br.is_deleted IS NULL)";

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND br.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		if (!empty($data['filter_receive_amount'])) {
			$sql .= " AND br.receive_amount = " . $this->db->escape($data['filter_receive_amount']);
		}

		if (!empty($data['filter_receive_date'])) {
			$sql .= " AND DATE(br.receive_date) = DATE(" . $this->db->escape($data['filter_receive_date']) . ")";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND br.receive_method_id = " . $this->db->escape($data['filter_receive_method_id']) . "";
		}

		$sort_data = array(
			'B.branch_name',
			'br.receive_amount',
			'br.receive_date',
			'RM.receive_method_name'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY B.branch_name";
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

	public function getTotalBranchToCompanyBalanceReceives($data = array()) {
		$sql = "SELECT COUNT(br.btcbr_id) AS total FROM " . DB_PREFIX . "branch_to_company_balance_receive br WHERE (br.is_deleted <> 1)";

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND br.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		if (!empty($data['filter_receive_date'])) {
			$sql .= " AND DATE(br.receive_date) = DATE(" . $this->db->escape($data['filter_receive_date']) . ")";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND br.receive_method_id = " . $this->db->escape($data['filter_receive_method_id']) . "";
		}

		if (!empty($data['filter_receive_amount'])) {
			$sql .= " AND br.receive_amount = " . $this->db->escape($data['filter_receive_amount']);
		}

		/*$sort_data = array(
			'B.branch_name',
			'br.receive_amount',
			'br.receive_date',
			'br.receive_method'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY B.branch_name";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
		}*/

		/*if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}*/

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}