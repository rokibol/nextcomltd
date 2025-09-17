<?php
class ModelCompanyCompanyToBranchBalanceTransfer extends Model {
	public function addCompanyToBranchBalanceTransfer($data) {
		$user_id = $this->user->getId();
		$this->db->query("INSERT INTO " . DB_PREFIX . "company_to_branch_balance_transfer SET company_branch_id = '" . $data['company_branch_id'] . "', transfer_amount = '" . $data['transfer_amount'] . "', transfer_date = '" . $data['transfer_date'] . "', created_by = '".$user_id."', created_date = '', is_deleted = 0");

		$balance_transfer_id = $this->db->getLastId();

		return $balance_transfer_id;
	}

	public function editCompanyToBranchBalanceTransfer($balance_transfer_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "company_to_branch_balance_transfer SET company_branch_id = '" . $data['company_branch_id'] . "', transfer_amount = '" . $data['transfer_amount'] . "', transfer_date = '" . $data['transfer_date'] . "', updated_by = '', updated_date = '' WHERE ctbbt_id = '" . (int)$balance_transfer_id . "'");
	}

	public function deleteCompanyToBranchBalanceTransfer($balance_transfer_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "company_to_branch_balance_transfer SET is_deleted = 1 WHERE btcbr_id = '" . (int)$balance_transfer_id . "'");
	}

	public function getCompanyToBranchBalanceTransfer($balance_transfer_id) {
		$query = $this->db->query("SELECT ctbbt_id, company_branch_id, transfer_amount, DATE(transfer_date) AS transfer_date, created_by, created_date, updated_by, updated_date FROM " . DB_PREFIX . "company_to_branch_balance_transfer WHERE ctbbt_id = '" . (int)$balance_transfer_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getCompanyToBranchBalanceTransfersSum($data = array()) {
		$sql = "
			SELECT
				SUM(bt.transfer_amount) AS total_amount
			FROM " . DB_PREFIX . "company_to_branch_balance_transfer bt 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = bt.company_branch_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = bt.created_by 
		";
		$sql .= " WHERE (bt.is_deleted <> 1 OR bt.is_deleted IS NULL)";

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND bt.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND bt.created_by = " . $this->db->escape($data['filter_user_id']) . "";
		}

		if (!empty($data['filter_transfer_amount'])) {
			$sql .= " AND bt.transfer_amount = " . $this->db->escape($data['filter_transfer_amount']);
		}

		if (!empty($data['filter_transfer_date'])) {
			$sql .= " AND DATE(bt.transfer_date) = DATE('" . $this->db->escape($data['filter_transfer_date']) . "')";
		}

		if (!empty($data['filter_transfer_from_date']) && !empty($data['filter_transfer_to_date'])) {
			$sql .= " AND DATE(bt.transfer_date) BETWEEN DATE('" . $this->db->escape($data['filter_transfer_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_transfer_to_date']) . "') ";
		}

		$sort_data = array(
			'B.branch_name',
			'bt.transfer_amount',
			'bt.transfer_date'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY bt.ctbbt_id";
		}

		if (isset($data['order']) && ($data['order'] == 'ASC')) {
			$sql .= " ASC";
		} else {
			$sql .= " DESC";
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

	public function getCompanyToBranchBalanceTransfers($data = array()) {
		$sql = "
			SELECT
				bt.ctbbt_id, 
				bt.company_branch_id, 
				B.branch_name,
				bt.transfer_amount, 
				DATE(bt.transfer_date) AS transfer_date, 
				bt.created_by, 
				bt.created_date, 
				bt.updated_by, 
				bt.updated_date, 
				u.firstname,
				u.lastname,
				bt.is_deleted
			FROM " . DB_PREFIX . "company_to_branch_balance_transfer bt 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = bt.company_branch_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = bt.created_by 
		";
		$sql .= " WHERE (bt.is_deleted <> 1 OR bt.is_deleted IS NULL)";

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND bt.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND bt.created_by = " . $this->db->escape($data['filter_user_id']) . "";
		}

		if (!empty($data['filter_transfer_amount'])) {
			$sql .= " AND bt.transfer_amount = " . $this->db->escape($data['filter_transfer_amount']);
		}

		if (!empty($data['filter_transfer_date'])) {
			$sql .= " AND DATE(bt.transfer_date) = DATE('" . $this->db->escape($data['filter_transfer_date']) . "')";
		}

		if (!empty($data['filter_transfer_from_date']) && !empty($data['filter_transfer_to_date'])) {
			$sql .= " AND DATE(bt.transfer_date) BETWEEN DATE('" . $this->db->escape($data['filter_transfer_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_transfer_to_date']) . "') ";
		}

		$sort_data = array(
			'B.branch_name',
			'bt.transfer_amount',
			'bt.transfer_date'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY bt.ctbbt_id";
		}

		if (isset($data['order']) && ($data['order'] == 'ASC')) {
			$sql .= " ASC";
		} else {
			$sql .= " DESC";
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

	public function getTotalCompanyToBranchBalanceTransfers($data = array()) {
		$sql = "SELECT COUNT(bt.ctbbt_id) AS total FROM " . DB_PREFIX . "company_to_branch_balance_transfer bt WHERE (bt.is_deleted <> 1)";

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND bt.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		if (!empty($data['filter_transfer_date'])) {
			$sql .= " AND DATE(bt.transfer_date) = DATE(" . $this->db->escape($data['filter_transfer_date']) . ")";
		}

		if (!empty($data['filter_transfer_from_date']) && !empty($data['filter_transfer_to_date'])) {
			$sql .= " AND DATE(bt.transfer_date) BETWEEN DATE('" . $this->db->escape($data['filter_transfer_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_transfer_to_date']) . "') ";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND bt.created_by = " . $this->db->escape($data['filter_user_id']) . "";
		}

		if (!empty($data['filter_transfer_amount'])) {
			$sql .= " AND bt.transfer_amount = " . $this->db->escape($data['filter_transfer_amount']);
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}