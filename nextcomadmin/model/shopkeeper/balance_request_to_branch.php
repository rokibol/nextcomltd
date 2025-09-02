<?php
class ModelShopkeeperBalanceRequestToBranch extends Model {
	public function addBalanceRequest($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_balance_request SET company_branch_id = '" . $data['company_branch_id'] . "', requested_amount = '" . $data['requested_amount'] . "', requested_date = '" . $data['requested_date'] . "', shop_keeper_id = '" . $data['shop_keeper_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$id = $this->db->getLastId();

		return $id;
	}

	/*public function editRegisterRequest($shop_keeper_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_name = '" . $data['shop_name'] . "', owner_name = '" . $data['owner_name'] . "', mobile_number = '" . $data['mobile_number'] . "', nid_number = '" . $data['nid_number'] . "', requested_branch_id = '" . (int)$data['requested_branch_id'] . "', co_ordinator_id = '" . (int)$data['co_ordinator_id'] . "', calculation_type_id = '".(int)$data['calculation_type_id']."', calculation_amount = '".(int)$data['calculation_amount']."', updated_by = '', updated_date = '' WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}

	public function deleteRegisterRequest($shop_keeper_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET is_deleted = 1 WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}*/

	public function getBalanceRequest($balance_request_id) {
		$query = $this->db->query("
			SELECT
				skbr.id,
				skbr.company_branch_id, 
				B.branch_name,
				skbr.requested_amount, 
				skbr.requested_date, 
				skbr.shop_keeper_id, 
				skrr.shop_name,
				skbr.created_by, 
				skbr.created_date, 
				skbr.updated_by, 
				skbr.updated_date, 
				skbr.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_request skbr
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbr.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbr.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			WHERE (skbr.is_deleted IS NULL OR skbr.is_deleted != 1)
			AND skbr.id = 1
		");

		return $query->row;
	}

	public function getBalanceRequestToBranchs($data = array()) {
		$sql = "
			SELECT
				skbr.id,
				skbr.company_branch_id, 
				B.branch_name,
				skbr.requested_amount, 
				DATE(skbr.requested_date) AS requested_date, 
				skbr.shop_keeper_id, 
				skrr.shop_name,
				skbr.created_by, 
				skbr.created_date, 
				skbr.updated_by, 
				skbr.updated_date, 
				skbr.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_request skbr
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbr.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbr.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			WHERE (skbr.is_deleted IS NULL OR skbr.is_deleted != 1)
		";

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbr.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		}

		if (!empty($data['filter_requested_amount'])) {
			$sql .= " AND skbr.requested_amount =" . $this->db->escape($data['filter_requested_amount']) . "";
		}

		if (!empty($data['filter_requested_date'])) {
			$sql .= " AND DATE(skbr.requested_date) = DATE('" . $this->db->escape($data['filter_requested_date']) . "')";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbr.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		$sort_data = array(
			'B.branch_name',
			'skbr.requested_amount',
			'skbr.requested_date',
			'skrr.shop_name'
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

	public function getTotalBalanceRequestToBranch($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_keeper_balance_request skbr WHERE is_deleted <> 1";
		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbr.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		}

		if (!empty($data['filter_requested_amount'])) {
			$sql .= " AND skbr.requested_amount =" . $this->db->escape($data['filter_requested_amount']) . "";
		}

		if (!empty($data['filter_requested_date'])) {
			$sql .= " AND skbr.requested_date LIKE '%" . $this->db->escape($data['filter_requested_date']) . "%'";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbr.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}