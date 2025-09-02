<?php
class ModelShopkeeperShopkeeper extends Model {
	public function getShopkeeper($shop_keeper_id) {
		$query = $this->db->query("
			SELECT
				SKRR.shop_keeper_id, SKRR.shop_name, SKRR.owner_name, SKRR.mobile_number, SKRR.nid_number, SKRR.requested_branch_id, B.branch_name, SKRR.co_ordinator_id, CO.co_ordinator_name, SKRR.calculation_type_id, SKRR.calculation_amount, SKRR.created_by, SKRR.created_date, SKRR.updated_by, SKRR.updated_date
			FROM " . DB_PREFIX . "shop_keeper_register_request SKRR 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = SKRR.requested_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = SKRR.co_ordinator_id AND (CO.is_deleted IS NULL OR CO.is_deleted != 1)
			WHERE SKRR.shop_keeper_id = '".(int)$shop_keeper_id."' AND (SKRR.is_deleted <> 1)
		");

		return $query->row;
	}

	public function getShopKeepers($data = array()) {
		$sql = "
			SELECT 
				skrr.shop_keeper_id, 
				skrr.shop_name, 
				skrr.owner_name, 
				skrr.mobile_number, 
				skrr.nid_number, 
				skrr.requested_branch_id, 
				B.branch_name,
				skrr.co_ordinator_id, 
				CO.co_ordinator_name,
				skrr.calculation_type_id, 
				skrr.calculation_amount, 
				skrr.created_by, 
				skrr.created_date, 
				skrr.updated_by, 
				skrr.updated_date
			FROM " . DB_PREFIX . "shop_keeper_register_request skrr 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skrr.requested_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = skrr.co_ordinator_id AND (CO.is_deleted IS NULL OR CO.is_deleted != 1)
			WHERE (skrr.is_deleted <> 1)
		";

		if (!empty($data['filter_shop_name'])) {
			$sql .= " AND skrr.shop_name LIKE '%" . $this->db->escape($data['filter_shop_name']) . "%'";
		}

		if (!empty($data['filter_shop_owner_name'])) {
			$sql .= " AND skrr.owner_name LIKE '%" . $this->db->escape($data['filter_shop_owner_name']) . "%'";
		}

		if (!empty($data['filter_owner_mobile_number'])) {
			$sql .= " AND skrr.mobile_number LIKE '%" . $this->db->escape($data['filter_owner_mobile_number']) . "%'";
		}

		if (!empty($data['filter_requested_branch_id'])) {
			$sql .= " AND skrr.requested_branch_id = " . $this->db->escape($data['filter_requested_branch_id']) . "";
		}

		if (!empty($data['filter_co_ordinator_id'])) {
			$sql .= " AND skrr.co_ordinator_id = " . $this->db->escape($data['filter_co_ordinator_id']) . "";
		}

		$sort_data = array(
			'skrr.shop_name',
			'skrr.owner_name',
			'skrr.mobile_number',
			'B.branch_name',
			'CO.co_ordinator_name'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY skrr.shop_name";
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
}