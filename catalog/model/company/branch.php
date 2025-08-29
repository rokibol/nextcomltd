<?php
class ModelCompanyBranch extends Model {
	public function addBranch($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "branch SET branch_name = '" . $data['branch_name'] . "', branch_owner = '" . $data['branch_owner'] . "', owner_picture = '" . $data['owner_picture'] . "', owner_phone = '" . $data['owner_phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$branch_id = $this->db->getLastId();

		return $branch_id;
	}

	public function editBranch($branch_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch SET branch_name = '" . $data['branch_name'] . "', branch_owner = '" . $data['branch_owner'] . "', owner_picture = '" . $data['owner_picture'] . "', owner_phone = '" . $data['owner_phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', updated_by = '', updated_date = '' WHERE branch_id = '" . (int)$branch_id . "'");
	}

	public function deleteBranch($branch_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch SET is_deleted = 1 WHERE branch_id = '" . (int)$branch_id . "'");
	}

	public function getBranch($branch_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "branch WHERE branch_id = '" . (int)$branch_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getBranchByUser($user_id)
	{
		$query_sql = "
		SELECT * FROM (
			SELECT 0 AS branch_id, 'BEECOM' AS branch_name
			UNION ALL
			SELECT B.branch_id, B.branch_name FROM btc_branch_users BU  INNER JOIN btc_branch B ON B.branch_id = BU.branch_id  WHERE BU.user_id = ".$user_id."
			) AS UserBranch ORDER BY branch_id DESC LIMIT 0, 1
		";
		$query = $this->db->query($query_sql);
		return $query->row;
	}

	public function getBranches($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "branch br WHERE (br.is_deleted <> 1)";

		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND br.branch_id = '" . $this->db->escape($data['filter_branch_id']) . "'";
		} else {
			$sql .= " AND br.branch_id != 49 ";
		}

		if (!empty($data['filter_branch_owner'])) {
			$sql .= " AND br.branch_owner LIKE '%" . $this->db->escape($data['filter_branch_owner']) . "%'";
		}

		if (!empty($data['filter_owner_phone'])) {
			$sql .= " AND br.owner_phone LIKE '%" . $this->db->escape($data['filter_owner_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
			//$geo_zone_path_sql = "SELECT IFNULL(GROUP_CONCAT(path_id SEPARATOR ','), 0) AS path_ids FROM btc_area_zone_path WHERE area_zone_id = " . $filter_geo_zone_id;
			
			$geo_zone_path_sql = "
			SELECT 
			IFNULL(GROUP_CONCAT(area_zone_id SEPARATOR ','), 0) AS path_ids
			FROM (
				SELECT area_zone_id FROM " . DB_PREFIX . "area_zone_path WHERE path_id = ".$filter_geo_zone_id."  GROUP BY area_zone_id ORDER BY area_zone_id ASC
			) AS zone_path
			";

			$geo_zone_path_result = $this->db->query($geo_zone_path_sql);
			if($geo_zone_path_result)
			{
				$geo_zone_path_ids = $geo_zone_path_result->row['path_ids'];
			}
			
			$sql .= " AND br.geo_zone_id IN (" . $geo_zone_path_ids . ")";
		}

		$sort_data = array(
			'br.branch_name',
			'br.branch_owner',
			'br.owner_phone'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY br.branch_name";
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

	public function getTotalBranches($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "branch br WHERE is_deleted <> 1";
		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_branch_owner'])) {
			$sql .= " AND br.branch_owner LIKE '%" . $this->db->escape($data['filter_branch_owner']) . "%'";
		}

		if (!empty($data['filter_owner_phone'])) {
			$sql .= " AND br.owner_phone LIKE '%" . $this->db->escape($data['filter_owner_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
			//$geo_zone_path_sql = "SELECT IFNULL(GROUP_CONCAT(path_id SEPARATOR ','), 0) AS path_ids FROM btc_area_zone_path WHERE area_zone_id = " . $filter_geo_zone_id;
			
			$geo_zone_path_sql = "
			SELECT 
			IFNULL(GROUP_CONCAT(area_zone_id SEPARATOR ','), 0) AS path_ids
			FROM (
				SELECT area_zone_id FROM btc_area_zone_path WHERE path_id = ".$filter_geo_zone_id."  GROUP BY area_zone_id ORDER BY area_zone_id ASC
			) AS zone_path
			";

			$geo_zone_path_result = $this->db->query($geo_zone_path_sql);
			if($geo_zone_path_result)
			{
				$geo_zone_path_ids = $geo_zone_path_result->row['path_ids'];
			}
			
			$sql .= " AND br.geo_zone_id IN (" . $geo_zone_path_ids . ")";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getBranchUsers($branch_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}

		if ($limit < 1) {
			$limit = 10;
		}

		$query_sql = "
			SELECT 
				BU.branch_user_id, 
				BU.branch_id, 
				BU.user_id, 
				U.username,
				U.firstname,
				U.lastname,
				U.email,
				U.image,
				BU.created_by, 
				BU.created_date, 
				BU.updated_by, 
				BU.updated_date
			FROM " . DB_PREFIX . "branch_users BU 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = BU.branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "user U ON U.user_id = BU.user_id
			WHERE BU.branch_id = $branch_id AND (BU.is_deleted IS NULL OR BU.is_deleted != 1)
			ORDER BY BU.created_date DESC
			LIMIT ".(int)$start.", ".(int)$limit."
		";
		//$query = $this->db->query("SELECT oh.date_added, os.name AS status, oh.comment, oh.notify FROM " . DB_PREFIX . "order_history oh LEFT JOIN " . DB_PREFIX . "order_status os ON oh.order_status_id = os.order_status_id WHERE oh.order_id = '" . (int)$order_id . "' AND os.language_id = '" . (int)$this->config->get('config_language_id') . "' ORDER BY oh.date_added DESC LIMIT " . (int)$start . "," . (int)$limit);
		$query = $this->db->query($query_sql);

		return $query->rows;
	}

	public function getTotalBranchUsers($branch_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "branch_users BU WHERE BU.branch_id = '" . (int)$branch_id . "' AND (BU.is_deleted IS NULL OR BU.is_deleted != 1)");

		return $query->row['total'];
	}
}