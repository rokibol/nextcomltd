<?php
class ModelShopkeeperBalanceReceiveToBranch extends Model {
	public function addBalanceReceive($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_balance_receive SET company_branch_id = '" . $data['company_branch_id'] . "', received_amount = '" . $data['received_amount'] . "', received_date = '" . $data['received_date'] . "', received_method_id = '" . $data['receive_method_id'] . "', shop_keeper_id = '" . $data['shop_keeper_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$id = $this->db->getLastId();

		return $id;
	}

	/*public function editRegisterRequest($shop_keeper_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_name = '" . $data['shop_name'] . "', owner_name = '" . $data['owner_name'] . "', mobile_number = '" . $data['mobile_number'] . "', nid_number = '" . $data['nid_number'] . "', requested_branch_id = '" . (int)$data['requested_branch_id'] . "', co_ordinator_id = '" . (int)$data['co_ordinator_id'] . "', calculation_type_id = '".(int)$data['calculation_type_id']."', calculation_amount = '".(int)$data['calculation_amount']."', updated_by = '', updated_date = '' WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}

	public function deleteRegisterRequest($shop_keeper_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET is_deleted = 1 WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}*/

	public function getBalanceReceive($balance_receive_id) {
		$query = $this->db->query("
			SELECT
				skbr.balance_receive_id, 
				skbr.company_branch_id, 
				B.branch_name,
				skbr.received_amount, 
				skbr.received_date, 
				skbr.received_method_id, 
				skbr.shop_keeper_id,
				skrr.shop_name,
				skbr.created_by, 
				skbr.created_date, 
				skbr.updated_by, 
				skbr.updated_date, 
				skbr.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_receive skbr
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbr.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbr.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			WHERE (skbr.is_deleted IS NULL OR skbr.is_deleted != 1)
			AND skbr.balance_receive_id = ".$balance_receive_id."
		");

		return $query->row;
	}

	public function getBalanceReceiveToBranchs($data = array()) {
		$sql = "
			SELECT
				skbr.balance_receive_id, 
				skbr.company_branch_id, 
				B.branch_name,
				skbr.received_amount, 
				DATE(skbr.received_date) AS received_date, 
				skbr.received_method_id,
				rm.receive_method_name, 
				skbr.shop_keeper_id,
				skrr.shop_name,
				skbr.created_by, 
				skbr.created_date, 
				skbr.updated_by, 
				skbr.updated_date, 
				skbr.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_receive skbr
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbr.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbr.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "receive_method rm ON rm.receive_method_id = skbr.received_method_id 
			WHERE (skbr.is_deleted IS NULL OR skbr.is_deleted != 1)
		";

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbr.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		}

		if (!empty($data['filter_received_amount'])) {
			$sql .= " AND skbr.received_amount =" . $this->db->escape($data['filter_received_amount']) . "";
		}

		if (!empty($data['filter_received_date'])) {
			$sql .= " AND DATE(skbr.received_date) = DATE('" . $this->db->escape($data['filter_received_date']) . "')";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbr.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND skbr.receive_method_id = " . $this->db->escape($data['filter_receive_method_id']) . "";
		}

		$sort_data = array(
			'B.branch_name',
			'skbr.requested_amount',
			'skbr.requested_date',
			'skrr.shop_name',
			'rm.receive_method_name'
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

	public function getTotalBalanceReceiveToBranch($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_keeper_balance_request skbr WHERE is_deleted <> 1";
		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbr.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		}

		if (!empty($data['filter_received_amount'])) {
			$sql .= " AND skbr.received_amount =" . $this->db->escape($data['filter_received_amount']) . "";
		}

		if (!empty($data['filter_received_date'])) {
			$sql .= " AND DATE(skbr.received_date) = DATE('" . $this->db->escape($data['filter_received_date']) . "')";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbr.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND skbr.receive_method_id = " . $this->db->escape($data['filter_receive_method_id']) . "";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}