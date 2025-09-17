<?php
class ModelCompanyCompanyToAdminBalanceTransfer extends Model {
	public function addCompanyToAdminBalanceTransfer($data) {
		$user_id = $this->user->getId();
		$this->db->query("INSERT INTO " . DB_PREFIX . "company_to_admin_balance_transfer SET admin_id = '" . $data['company_admin_id'] . "', transfer_amount = '" . $data['transfer_amount'] . "', transfer_date = '" . $data['transfer_date'] . "', created_by = '".$user_id."', created_date = NOW(), is_deleted = 0");

		$balance_transfer_id = $this->db->getLastId();

		return $balance_transfer_id;
	}

	public function editCompanyToAdminBalanceTransfer($balance_transfer_id, $data) {
		$user_id = $this->user->getId();
		$this->db->query("UPDATE " . DB_PREFIX . "company_to_admin_balance_transfer SET admin_id = '" . $data['company_admin_id'] . "', transfer_amount = '" . $data['transfer_amount'] . "', transfer_date = '" . $data['transfer_date'] . "', updated_by = '".$user_id."', updated_date = NOW() WHERE id = '" . (int)$balance_transfer_id . "'");
	}

	public function deleteCompanyToAdminBalanceTransfer($balance_transfer_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "company_to_admin_balance_transfer SET is_deleted = 1 WHERE id = '" . (int)$balance_transfer_id . "'");
	}

	public function getCompanyToAdminBalanceTransfer($balance_transfer_id) {
		$query = $this->db->query("SELECT id, admin_id, transfer_amount, DATE(transfer_date) AS transfer_date, created_by, created_date, updated_by, updated_date FROM " . DB_PREFIX . "company_to_admin_balance_transfer WHERE id = '" . (int)$balance_transfer_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getCompanyToAdminBalanceTransfersSum($data = array()) {
		$sql = "
			SELECT
				SUM(bt.transfer_amount) AS total_amount
			FROM " . DB_PREFIX . "company_to_admin_balance_transfer bt 
			LEFT JOIN " . DB_PREFIX . "user B ON B.user_id = bt.admin_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = bt.created_by 
		";
		$sql .= " WHERE (bt.is_deleted <> 1 OR bt.is_deleted IS NULL)";

		if (!empty($data['filter_admin_id'])) {
			$sql .= " AND bt.admin_id = " . $this->db->escape($data['filter_admin_id']) . "";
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
			$sql .= " ORDER BY bt.id";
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

	public function getCompanyToAdminBalanceTransfers($data = array()) {
		$sql = "
			SELECT
				bt.id, 
				bt.admin_id, 
				CONCAT(B.firstname , ' ' , B.lastname) AS admin_name,
				bt.transfer_amount, 
				DATE(bt.transfer_date) AS transfer_date, 
				bt.created_by, 
				bt.created_date, 
				bt.updated_by, 
				bt.updated_date, 
				u.firstname,
				u.lastname,
				bt.is_deleted
			FROM " . DB_PREFIX . "company_to_admin_balance_transfer bt 
			LEFT JOIN " . DB_PREFIX . "user B ON B.user_id = bt.admin_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = bt.created_by 
		";
		$sql .= " WHERE (bt.is_deleted <> 1 OR bt.is_deleted IS NULL)";

		if (!empty($data['filter_company_admin_id'])) {
			$sql .= " AND bt.admin_id = " . $this->db->escape($data['filter_company_admin_id']) . "";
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
			'B.admin_name',
			'bt.transfer_amount',
			'bt.transfer_date'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY bt.id";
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

	public function getTotalCompanyToAdminBalanceTransfers($data = array()) {
		$sql = "SELECT COUNT(bt.id) AS total FROM " . DB_PREFIX . "company_to_admin_balance_transfer bt WHERE (bt.is_deleted <> 1)";

		if (!empty($data['filter_admin_id'])) {
			$sql .= " AND bt.admin_id = " . $this->db->escape($data['filter_admin_id']) . "";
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

	public function getBalance($company_admin_id) {
		$sql = "
			SELECT SUM(transfer_amount) AS balance FROM (
				SELECT SUM(transfer_amount) AS transfer_amount FROM `btc_company_to_admin_balance_transfer` WHERE admin_id = '".$this->db->escape($company_admin_id)."'
				UNION ALL 
				SELECT 0 - SUM(transfer_amount) AS transfer_amount FROM `btc_company_to_branch_balance_transfer` WHERE created_by = '".$this->db->escape($company_admin_id)."'
				UNION ALL 
				SELECT 0 - SUM(transfer_amount) AS transfer_amount FROM `btc_shop_keeper_balance_transfer` WHERE created_by = '".$this->db->escape($company_admin_id)."'
			) AS admin_balance 
		";
		$query = $this->db->query($sql);

		return $query->row['balance'];
	}

	public function getAllAdminBalance() {
		$sql = "
			SELECT user_id, CONCAT(firstname, ' ', lastname) AS admin_user, admin_balance_report.balance FROM (
				SELECT user_id, firstname, lastname FROM `btc_user` WHERE `btc_user`.user_group_id IN (2,3)
			) AS admin_users 
			LEFT JOIN (
			SELECT admin_id, SUM(transfer_amount) AS balance FROM (
				SELECT admin_id, SUM(transfer_amount) AS transfer_amount FROM `btc_company_to_admin_balance_transfer` GROUP BY admin_id
				UNION ALL
				SELECT created_by AS user_id, 0 - SUM(transfer_amount) AS transfer_amount FROM `btc_company_to_branch_balance_transfer` WHERE created_by IN (SELECT user_id FROM `btc_user` WHERE `btc_user`.user_group_id IN (2,3)) GROUP BY created_by
				UNION ALL
				SELECT created_by AS user_id, 0 - SUM(transfer_amount) AS transfer_amount FROM `btc_shop_keeper_balance_transfer` WHERE created_by IN (SELECT user_id FROM `btc_user` WHERE `btc_user`.user_group_id IN (2,3))
				GROUP BY created_by)
				AS admin_balance GROUP BY admin_id
			) AS admin_balance_report ON admin_users.user_id = admin_balance_report.admin_id
		";
		$query = $this->db->query($sql);

		return $query->rows;
	}
}