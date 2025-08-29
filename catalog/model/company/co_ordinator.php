<?php
class ModelCompanyCoOrdinator extends Model {
	public function addCoOrdinator($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "co_ordinator SET co_ordinator_name = '" . $data['co_ordinator_name'] . "', address = '" . $data['address'] . "', picture = '" . $data['picture'] . "', phone = '" . $data['phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$co_ordinator_id = $this->db->getLastId();

		return $co_ordinator_id;
	}

	public function editCoOrdinator($co_ordinator_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "co_ordinator SET co_ordinator_name = '" . $data['co_ordinator_name'] . "', address = '" . $data['address'] . "', picture = '" . $data['picture'] . "', phone = '" . $data['phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', updated_by = '', updated_date = '' WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "'");
	}

	public function deleteCoOrdinator($co_ordinator_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "co_ordinator SET is_deleted = 1 WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "'");
	}

	public function getCoOrdinator($co_ordinator_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "co_ordinator WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getCoOrdinators($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator br WHERE (br.is_deleted <> 1)";

		if (!empty($data['filter_co_ordinator_name'])) {
			$sql .= " AND br.co_ordinator_name LIKE '%" . $this->db->escape($data['filter_co_ordinator_name']) . "%'";
		}

		if (!empty($data['filter_address'])) {
			$sql .= " AND br.address LIKE '%" . $this->db->escape($data['filter_address']) . "%'";
		}

		if (!empty($data['filter_phone'])) {
			$sql .= " AND br.phone LIKE '%" . $this->db->escape($data['filter_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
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
			'br.co_ordinator_name',
			'br.address',
			'br.phone'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY br.co_ordinator_name";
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

	public function getTotalCoOrdinators($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "co_ordinator co WHERE is_deleted <> 1";
		if (!empty($data['filter_co_ordinator_name'])) {
			$sql .= " AND co.co_ordinator_name LIKE '%" . $this->db->escape($data['filter_co_ordinator_name']) . "%'";
		}

		if (!empty($data['filter_address'])) {
			$sql .= " AND co.address LIKE '%" . $this->db->escape($data['filter_address']) . "%'";
		}

		if (!empty($data['filter_phone'])) {
			$sql .= " AND co.phone LIKE '%" . $this->db->escape($data['filter_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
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
			
			$sql .= " AND co.geo_zone_id IN (" . $geo_zone_path_ids . ")";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}