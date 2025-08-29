<?php
class ModelShopkeeperShopperAreaZone extends Model {
	public function addAreaZone($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "shopper_area_zone SET shopper_area_zone_name = '" . $this->db->escape($data['shopper_area_zone_name']) . "', parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW(), date_added = NOW()");

		$shopper_area_zone_id = $this->db->getLastId();

		// MySQL Hierarchical Data Closure Table Pattern
		$level = 0;

		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone_path` WHERE is_deleted <> 1 AND shopper_area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY `level` ASC");

		foreach ($query->rows as $result) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "shopper_area_zone_path` SET `shopper_area_zone_id` = '" . (int)$shopper_area_zone_id . "', `path_id` = '" . (int)$result['path_id'] . "', `level` = '" . (int)$level . "'");

			$level++;
		}

		$this->db->query("INSERT INTO `" . DB_PREFIX . "shopper_area_zone_path` SET `shopper_area_zone_id` = '" . (int)$shopper_area_zone_id . "', `path_id` = '" . (int)$shopper_area_zone_id . "', `level` = '" . (int)$level . "'");

		return $shopper_area_zone_id;
	}

	public function reArrangeAreaZone($data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shopper_area_zone SET parent_id = '" . (int)$data['parent_id'] . "', date_modified = NOW() WHERE shopper_area_zone_id = '" . (int)$data['id'] . "'");
	}

	public function editAreaZone($shopper_area_zone_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shopper_area_zone SET shopper_area_zone_name = '" . $data['shopper_area_zone_name'] . "', parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', date_modified = NOW() WHERE shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "'");

		// MySQL Hierarchical Data Closure Table Pattern
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone_path` WHERE is_deleted <> 1 AND path_id = '" . (int)$shopper_area_zone_id . "' ORDER BY level ASC");

		if ($query->rows) {
			foreach ($query->rows as $shopper_area_zone_path) {
				// Delete the path below the current one
				$this->db->query("UPDATE `" . DB_PREFIX . "shopper_area_zone_path` SET is_deleted = 1 WHERE shopper_area_zone_id = '" . (int)$shopper_area_zone_path['shopper_area_zone_id'] . "' AND level < '" . (int)$shopper_area_zone_path['level'] . "'");

				$path = array();

				// Get the nodes new parents
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone_path` WHERE is_deleted <> 1 AND shopper_area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Get whats left of the nodes current path
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone_path` WHERE is_deleted <> 1 AND shopper_area_zone_id = '" . (int)$shopper_area_zone_path['shopper_area_zone_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Combine the paths with a new level
				$level = 0;

				foreach ($path as $path_id) {
					$this->db->query("REPLACE INTO `" . DB_PREFIX . "shopper_area_zone_path` SET shopper_area_zone_id = '" . (int)$shopper_area_zone_path['shopper_area_zone_id'] . "', `path_id` = '" . (int)$path_id . "', level = '" . (int)$level . "'");

					$level++;
				}
			}
		} else {
			// Delete the path below the current one
			$this->db->query("UPDATE `" . DB_PREFIX . "shopper_area_zone_path` SET is_deleted = 1 WHERE shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "'");

			// Fix for records with no paths
			$level = 0;

			$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone_path` WHERE is_deleted <> 1 AND shopper_area_zone_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

			foreach ($query->rows as $result) {
				$this->db->query("INSERT INTO `" . DB_PREFIX . "shopper_area_zone_path` SET shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "', `path_id` = '" . (int)$result['path_id'] . "', level = '" . (int)$level . "'");

				$level++;
			}

			$this->db->query("REPLACE INTO `" . DB_PREFIX . "shopper_area_zone_path` SET shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "', `path_id` = '" . (int)$shopper_area_zone_id . "', level = '" . (int)$level . "'");
		}

	}

	public function deleteAreaZone($shopper_area_zone_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shopper_area_zone_path SET is_deleted = 1 WHERE shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "'");

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "shopper_area_zone_path WHERE is_deleted <> 1 AND path_id = '" . (int)$shopper_area_zone_id . "'");

		foreach ($query->rows as $result) {
			$this->deleteAreaZone($result['shopper_area_zone_id']);
		}

		$this->db->query("UPDATE " . DB_PREFIX . "shopper_area_zone SET is_deleted = 1 WHERE shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "'");
		
	}

	public function getAreaZone($shopper_area_zone_id) {
		$sql = "
		SELECT DISTINCT 
				*, 
				(
					SELECT 
						GROUP_CONCAT(c1.shopper_area_zone_name ORDER BY level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') 
					FROM " . DB_PREFIX . "shopper_area_zone_path cp 
					LEFT JOIN " . DB_PREFIX . "shopper_area_zone c1 ON (cp.path_id = c1.shopper_area_zone_id AND cp.shopper_area_zone_id != cp.path_id) 
					WHERE cp.shopper_area_zone_id = c.shopper_area_zone_id 
					GROUP BY cp.shopper_area_zone_id) AS path 
			FROM " . DB_PREFIX . "shopper_area_zone c 
			WHERE c.shopper_area_zone_id = '".$shopper_area_zone_id."' 
		";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getAreaZones($data = array()) {
		
		$sql = "
			WITH RECURSIVE
			shopper_area_zone_tree AS (
				SELECT
					shopper_area_zone_id,
					shopper_area_zone_name,
					parent_id,
					sort_order
				FROM
				" . DB_PREFIX . "shopper_area_zone
				WHERE
					parent_id = 0
				UNION ALL
				SELECT
					c.shopper_area_zone_id,
					CONCAT (ct.shopper_area_zone_name, ' > ', c.shopper_area_zone_name) AS shopper_area_zone_name,
					c.parent_id, 
					c.sort_order
				FROM
				" . DB_PREFIX . "shopper_area_zone c
					JOIN shopper_area_zone_tree ct ON c.parent_id = ct.shopper_area_zone_id
			)
			SELECT
			*
			FROM
			shopper_area_zone_tree 
		";
		if (!empty($data['filter_name'])) {
			$sql .= " WHERE shopper_area_zone_tree.shopper_area_zone_name LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		$sql .= " GROUP BY shopper_area_zone_tree.shopper_area_zone_id";

		$sort_data = array(
			'shopper_area_zone_name',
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

	public function getAreaZonePath($shopper_area_zone_id) {
		$query = $this->db->query("SELECT shopper_area_zone_id, path_id, level FROM " . DB_PREFIX . "shopper_area_zone_path WHERE is_deleted <> 1 AND shopper_area_zone_id = '" . (int)$shopper_area_zone_id . "'");

		return $query->rows;
	}
	
	public function getTotalAreaZones($data = array()) {

		$sql = "
			WITH RECURSIVE
			shopper_area_zone_tree AS (
				SELECT
					shopper_area_zone_id,
					shopper_area_zone_name,
					parent_id
				FROM
				" . DB_PREFIX . "shopper_area_zone
				WHERE
					parent_id = 0
				UNION ALL
				SELECT
					c.shopper_area_zone_id,
					CONCAT (ct.shopper_area_zone_name, ' > ', c.shopper_area_zone_name) AS shopper_area_zone_name,
					c.parent_id 
					
				FROM
				" . DB_PREFIX . "shopper_area_zone c
					JOIN shopper_area_zone_tree ct ON c.parent_id = ct.shopper_area_zone_id
			)
			SELECT
			COUNT(shopper_area_zone_id) AS total
			FROM
			shopper_area_zone_tree 
		";
		if (!empty($data['filter_name'])) {
			$sql .= " WHERE shopper_area_zone_tree.shopper_area_zone_name LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}