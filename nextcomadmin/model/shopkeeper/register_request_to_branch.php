<?php
class ModelShopkeeperRegisterRequestToBranch extends Model {
	public function addRegisterRequest($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_register_request SET shop_name = '" . $data['shop_name'] . "', owner_name = '" . $data['owner_name'] . "', mobile_number = '" . $data['mobile_number'] . "', nid_number = '" . $data['nid_number'] . "', requested_branch_id = '" . (int)$data['requested_branch_id'] . "', co_ordinator_id = '" . (int)$data['co_ordinator_id'] . "', calculation_type_id = '".(int)$data['calculation_type_id']."', calculation_amount = '".(float)$data['calculation_amount']."', created_by = '', created_date = '', is_deleted = 0");

		$shop_keeper_id = $this->db->getLastId();

		return $shop_keeper_id;
	}

	public function editRegisterRequest($shop_keeper_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_name = '" . $data['shop_name'] . "', owner_name = '" . $data['owner_name'] . "', mobile_number = '" . $data['mobile_number'] . "', nid_number = '" . $data['nid_number'] . "', requested_branch_id = '" . (int)$data['requested_branch_id'] . "', co_ordinator_id = '" . (int)$data['co_ordinator_id'] . "', calculation_type_id = '".(int)$data['calculation_type_id']."', calculation_amount = '".(float)$data['calculation_amount']."', updated_by = '', updated_date = '' WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}

	public function deleteRegisterRequest($shop_keeper_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET is_deleted = 1 WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}

	public function changeReference($shopkeeperid, $reference_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET reference_customer_id = '" . (int)$reference_id . "' WHERE shop_keeper_id = '" . (int)$shopkeeperid . "'");
	}

	public function changeIntroducer($shopkeeperid, $introducer_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET introducer_customer_id = '" . (int)$introducer_id . "' WHERE shop_keeper_id = '" . (int)$shopkeeperid . "'");
	}

	public function getRegisterRequest($shop_keeper_id) {
		$query = $this->db->query("
			SELECT
				SKRR.shop_keeper_id, SKRR.reference_customer_id, SKRR.shop_name, SKRR.owner_name, SKRR.mobile_number, SKRR.nid_number, SKRR.requested_branch_id, B.branch_name, SKRR.co_ordinator_id, CO.co_ordinator_name, SKRR.calculation_type_id, CT.calculation_type, SKRR.calculation_amount, SKRR.created_by, SKRR.created_date, SKRR.updated_by, SKRR.updated_date,
				SKRR.firstname, SKRR.lastname, SKRR.email, SKRR.mobile_number,
				IFNULL(SKCM.customer_id, 0) AS is_approved
			FROM " . DB_PREFIX . "shop_keeper_register_request SKRR 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = SKRR.requested_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = SKRR.co_ordinator_id AND (CO.is_deleted IS NULL OR CO.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "calculation_types CT ON CT.calculation_type_id = SKRR.calculation_type_id
			LEFT JOIN " . DB_PREFIX . "shop_keeper_customer_mapping SKCM ON SKCM.shop_keeper_id = SKRR.shop_keeper_id 
			WHERE SKRR.shop_keeper_id = '".(int)$shop_keeper_id."' AND (SKRR.is_deleted <> 1)
		");

		return $query->row;
	}

	public function approve_request($shop_keeper_id, $calculation_type_id, $calculation_amount)
	{
		$calculation_update_query = "UPDATE " . DB_PREFIX . "shop_keeper_register_request SET calculation_type_id = ".$calculation_type_id.", calculation_amount = ".$calculation_amount.", is_approved = 1 WHERE shop_keeper_id = " . $shop_keeper_id;
		$this->db->query($calculation_update_query);

		$customer_insert_query = "
		INSERT INTO " . DB_PREFIX . "customer (reference_id, customer_group_id, store_id, language_id, firstname, lastname, email, telephone, fax, password, salt, newsletter, address_id, custom_field, ip, status, safe, date_added)
		SELECT reference_customer_id, 3, 0, 1, firstname, lastname, email, mobile_number, '', password, salt, 0, 0, '[]', '::1', 1, 0, CURRENT_TIMESTAMP() FROM " . DB_PREFIX . "shop_keeper_register_request WHERE " . DB_PREFIX . "shop_keeper_register_request.shop_keeper_id = ".$shop_keeper_id."
		";

		$customer_id = $this->db->query($customer_insert_query);

		$customer_id = $this->db->getLastId();

		$mapping_insert_query = "INSERT INTO " . DB_PREFIX . "shop_keeper_customer_mapping (shop_keeper_id, customer_id) VALUES (".$shop_keeper_id.", ".$customer_id.")";
		$mapping_id = $this->db->query($mapping_insert_query);
		return $mapping_id;
	}

	public function changeBranchRequest($shop_keeper_id, $requested_branch_id) {
		$update_query = "UPDATE " . DB_PREFIX . "shop_keeper_register_request SET requested_branch_id = ".$requested_branch_id." WHERE shop_keeper_id = " . $shop_keeper_id;
		$this->db->query($update_query);
	}

	public function getRegisterRequestToBranchs($data = array()) {
		$sql = "
			SELECT 
				skrr.shop_keeper_id, 
				skrr.reference_customer_id,
				skrr.introducer_customer_id,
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
				skrr.is_approved,
				skrr.created_by, 
				skrr.created_date, 
				skrr.updated_by, 
				skrr.updated_date
			FROM " . DB_PREFIX . "shop_keeper_register_request skrr 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skrr.requested_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = skrr.co_ordinator_id AND (CO.is_deleted IS NULL OR CO.is_deleted != 1)
			WHERE (skrr.is_deleted <> 1)
		";

		if (!empty($data['filter_shopper_id'])) {
			$sql .= " AND skrr.shop_keeper_id = '" . $this->db->escape($data['filter_shopper_id']) . "'";
		}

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

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND skrr.is_approved = " . $this->db->escape($data['filter_is_approved']) . "";
		} else {
			$sql .= " AND (skrr.is_approved IS NULL OR skrr.is_approved = 0)";
		}

		$sort_data = array(
			'skrr.shop_keeper_id',
			'skrr.shop_name',
			'skrr.owner_name',
			'skrr.mobile_number',
			'B.branch_name',
			'CO.co_ordinator_name'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY skrr.shop_keeper_id";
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

	public function getCustomerIdByShopkepperId($shop_keeper_id)
	{
		$sql = "SELECT id, shop_keeper_id, customer_id FROM " . DB_PREFIX . "shop_keeper_customer_mapping WHERE shop_keeper_id = " . $shop_keeper_id;

		$query = $this->db->query($sql);
		
		if(count($query->row) > 0) {
			return $query->row['customer_id'];
		} else {
			return 0;
		}
	}

	public function getTotalRegisterRequestToBranch($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_keeper_register_request skrr WHERE is_deleted <> 1";

		if (!empty($data['filter_shopper_id'])) {
			$sql .= " AND skrr.shop_keeper_id = " . $this->db->escape($data['filter_shopper_id']) . "";
		}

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

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND skrr.is_approved = " . $this->db->escape($data['filter_is_approved']) . "";
		} else {
			$sql .= " AND (skrr.is_approved IS NULL OR skrr.is_approved = 0)";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}