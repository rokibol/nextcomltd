<?php
class ModelCompanyAreaZone extends Model {
	public function addAreaZone($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "area_zone SET area_zone_name = '" . $this->db->escape($data['area_zone_name']) . "', parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW(), date_added = NOW()");

		$area_zone_id = $this->db->getLastId();

		// MySQL Hierarchical Data Closure Table Pattern
		$level = 0;

		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "area_zone_path` WHERE is_deleted <> 1 AND area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY `level` ASC");

		foreach ($query->rows as $result) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "area_zone_path` SET `area_zone_id` = '" . (int)$area_zone_id . "', `path_id` = '" . (int)$result['path_id'] . "', `level` = '" . (int)$level . "'");

			$level++;
		}

		$this->db->query("INSERT INTO `" . DB_PREFIX . "area_zone_path` SET `area_zone_id` = '" . (int)$area_zone_id . "', `path_id` = '" . (int)$area_zone_id . "', `level` = '" . (int)$level . "'");

		return $area_zone_id;
	}

	public function editAreaZone($area_zone_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "area_zone SET area_zone_name = '" . $data['area_zone_name'] . "', parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW() WHERE area_zone_id = '" . (int)$area_zone_id . "'");

		// MySQL Hierarchical Data Closure Table Pattern
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "area_zone_path` WHERE is_deleted <> 1 AND path_id = '" . (int)$area_zone_id . "' ORDER BY level ASC");

		if ($query->rows) {
			foreach ($query->rows as $area_zone_path) {
				// Delete the path below the current one
				$this->db->query("UPDATE `" . DB_PREFIX . "area_zone_path` SET is_deleted = 1 WHERE area_zone_id = '" . (int)$area_zone_path['area_zone_id'] . "' AND level < '" . (int)$area_zone_path['level'] . "'");

				$path = array();

				// Get the nodes new parents
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "area_zone_path` WHERE is_deleted <> 1 AND area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Get whats left of the nodes current path
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "area_zone_path` WHERE is_deleted <> 1 AND area_zone_id = '" . (int)$area_zone_path['area_zone_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Combine the paths with a new level
				$level = 0;

				foreach ($path as $path_id) {
					$this->db->query("REPLACE INTO `" . DB_PREFIX . "area_zone_path` SET area_zone_id = '" . (int)$area_zone_path['area_zone_id'] . "', `path_id` = '" . (int)$path_id . "', level = '" . (int)$level . "'");

					$level++;
				}
			}
		} else {
			// Delete the path below the current one
			$this->db->query("UPDATE `" . DB_PREFIX . "area_zone_path` SET is_deleted = 1 WHERE area_zone_id = '" . (int)$area_zone_id . "'");

			// Fix for records with no paths
			$level = 0;

			$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "area_zone_path` WHERE is_deleted <> 1 AND area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

			foreach ($query->rows as $result) {
				$this->db->query("INSERT INTO `" . DB_PREFIX . "area_zone_path` SET area_zone_id = '" . (int)$area_zone_id . "', `path_id` = '" . (int)$result['path_id'] . "', level = '" . (int)$level . "'");

				$level++;
			}

			$this->db->query("REPLACE INTO `" . DB_PREFIX . "area_zone_path` SET area_zone_id = '" . (int)$area_zone_id . "', `path_id` = '" . (int)$area_zone_id . "', level = '" . (int)$level . "'");
		}

	}

	public function deleteAreaZone($area_zone_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "area_zone_path SET is_deleted = 1 WHERE area_zone_id = '" . (int)$area_zone_id . "'");

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "area_zone_path WHERE is_deleted <> 1 AND path_id = '" . (int)$area_zone_id . "'");

		foreach ($query->rows as $result) {
			$this->deleteAreaZone($result['area_zone_id']);
		}

		$this->db->query("UPDATE " . DB_PREFIX . "area_zone SET is_deleted = 1 WHERE area_zone_id = '" . (int)$area_zone_id . "'");
		
	}

	public function getAreaZone($area_zone_id) {
		$sql = "
		SELECT DISTINCT 
				*, 
				(
					SELECT 
						GROUP_CONCAT(c1.area_zone_name ORDER BY level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') 
					FROM " . DB_PREFIX . "area_zone_path cp 
					LEFT JOIN " . DB_PREFIX . "area_zone c1 ON (cp.path_id = c1.area_zone_id AND cp.area_zone_id != cp.path_id) 
					WHERE cp.area_zone_id = c.area_zone_id 
					GROUP BY cp.area_zone_id) AS path 
			FROM " . DB_PREFIX . "area_zone c 
			WHERE c.area_zone_id = '".$area_zone_id."' 
		";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getAreaZones($data = array()) {
		
		$sql = "
			SELECT * 
			FROM (
				SELECT 
					cp.area_zone_id AS area_zone_id, 
					GROUP_CONCAT(c2.area_zone_name ORDER BY cp.level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') AS area_zone_name, 
					c1.parent_id, 
					c1.sort_order 
				FROM " . DB_PREFIX . "area_zone_path cp 
				LEFT JOIN " . DB_PREFIX . "area_zone c1 ON (cp.area_zone_id = c1.area_zone_id) 
				LEFT JOIN " . DB_PREFIX . "area_zone c2 ON (cp.path_id = c2.area_zone_id)  
				WHERE c1.is_deleted <> 1 AND c2.is_deleted <> 1 
				GROUP BY cp.area_zone_id
			) AS ZoneFilter 
		";
		if (!empty($data['filter_name'])) {
			$sql .= " WHERE ZoneFilter.area_zone_name LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		$sql .= " GROUP BY ZoneFilter.area_zone_id";

		$sort_data = array(
			'area_zone_name',
			'sort_order'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY sort_order";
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

	public function getAreaZonePath($area_zone_id) {
		$query = $this->db->query("SELECT area_zone_id, path_id, level FROM " . DB_PREFIX . "area_zone_path WHERE is_deleted <> 1 AND area_zone_id = '" . (int)$area_zone_id . "'");

		return $query->rows;
	}
	
	public function getTotalAreaZones($data = array()) {

		$sql = "
			SELECT COUNT(*) AS total 
			FROM (
				SELECT 
					cp.area_zone_id AS area_zone_id, 
					GROUP_CONCAT(c2.area_zone_name ORDER BY cp.level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') AS area_zone_name, 
					c1.parent_id, 
					c1.sort_order 
				FROM " . DB_PREFIX . "area_zone_path cp 
				LEFT JOIN " . DB_PREFIX . "area_zone c1 ON (cp.area_zone_id = c1.area_zone_id) 
				LEFT JOIN " . DB_PREFIX . "area_zone c2 ON (cp.path_id = c2.area_zone_id)  
				WHERE c1.is_deleted <> 1 AND c2.is_deleted <> 1 
				GROUP BY cp.area_zone_id
			) AS ZoneFilter 
		";

		if (!empty($data['filter_name'])) {
			$sql .= " WHERE ZoneFilter.area_zone_name LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getShopperAreaZones() {
		$sql = "
			WITH RECURSIVE zone_hierarchy AS (
				SELECT shopper_area_zone_id as id, shopper_area_zone_name, parent_id, 1 AS level
				FROM btc_shopper_area_zone
				WHERE parent_id = 0
				UNION ALL
				SELECT c.shopper_area_zone_id as id, c.shopper_area_zone_name, c.parent_id, ch.level + 1
				FROM btc_shopper_area_zone c
				JOIN zone_hierarchy ch ON c.parent_id = ch.id
			)
			SELECT id, shopper_area_zone_name, parent_id, level
			FROM zone_hierarchy 
		";
		
		$query = $this->db->query($sql);
		
		return $query->rows;
	}
}