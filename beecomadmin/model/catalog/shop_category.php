<?php
class ModelCatalogShopCategory extends Model {
	public function addShopCategory($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_category SET parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', status = '" . (int)$data['status'] . "', date_modified = NOW(), date_added = NOW()");

		$shop_category_id = $this->db->getLastId();

		if (isset($data['image'])) {
			$this->db->query("UPDATE " . DB_PREFIX . "shop_category SET image = '" . $this->db->escape($data['image']) . "' WHERE shop_category_id = '" . (int)$shop_category_id . "'");
		}

		foreach ($data['shop_category_description'] as $language_id => $value) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "shop_category_description SET shop_category_id = '" . (int)$shop_category_id . "', language_id = '" . (int)$language_id . "', name = '" . $this->db->escape($value['name']) . "', description = '" . $this->db->escape($value['description']) . "'");
		}

		// MySQL Hierarchical Data Closure Table Pattern
		$level = 0;

		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$data['parent_id'] . "' ORDER BY `level` ASC");

		foreach ($query->rows as $result) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "shop_category_path` SET `shop_category_id` = '" . (int)$shop_category_id . "', `path_id` = '" . (int)$result['path_id'] . "', `level` = '" . (int)$level . "'");

			$level++;
		}

		$this->db->query("INSERT INTO `" . DB_PREFIX . "shop_category_path` SET `shop_category_id` = '" . (int)$shop_category_id . "', `path_id` = '" . (int)$shop_category_id . "', `level` = '" . (int)$level . "'");

		$this->cache->delete('shop_category');

		return $shop_category_id;
	}

	public function editShopCategory($shop_category_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_category SET parent_id = '" . (int)$data['parent_id'] . "', sort_order = '" . (int)$data['sort_order'] . "', status = '" . (int)$data['status'] . "', date_modified = NOW() WHERE shop_category_id = '" . (int)$shop_category_id . "'");

		if (isset($data['image'])) {
			$this->db->query("UPDATE " . DB_PREFIX . "shop_category SET image = '" . $this->db->escape($data['image']) . "' WHERE shop_category_id = '" . (int)$shop_category_id . "'");
		}

		$this->db->query("DELETE FROM " . DB_PREFIX . "shop_category_description WHERE shop_category_id = '" . (int)$shop_category_id . "'");

		foreach ($data['shop_category_description'] as $language_id => $value) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "shop_category_description SET shop_category_id = '" . (int)$shop_category_id . "', language_id = '" . (int)$language_id . "', name = '" . $this->db->escape($value['name']) . "', description = '" . $this->db->escape($value['description']) . "'");
		}

		// MySQL Hierarchical Data Closure Table Pattern
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shop_category_path` WHERE path_id = '" . (int)$shop_category_id . "' ORDER BY level ASC");

		if ($query->rows) {
			foreach ($query->rows as $shop_category_path) {
				// Delete the path below the current one
				$this->db->query("DELETE FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$shop_category_path['shop_category_id'] . "' AND level < '" . (int)$shop_category_path['level'] . "'");

				$path = array();

				// Get the nodes new parents
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Get whats left of the nodes current path
				$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$shop_category_path['shop_category_id'] . "' ORDER BY level ASC");

				foreach ($query->rows as $result) {
					$path[] = $result['path_id'];
				}

				// Combine the paths with a new level
				$level = 0;

				foreach ($path as $path_id) {
					$this->db->query("REPLACE INTO `" . DB_PREFIX . "shop_category_path` SET shop_category_id = '" . (int)$shop_category_path['shop_category_id'] . "', `path_id` = '" . (int)$path_id . "', level = '" . (int)$level . "'");

					$level++;
				}
			}
		} else {
			// Delete the path below the current one
			$this->db->query("DELETE FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$shop_category_id . "'");

			// Fix for records with no paths
			$level = 0;

			$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shop_category_path` WHERE shop_category_id = '" . (int)$data['parent_id'] . "' ORDER BY level ASC");

			foreach ($query->rows as $result) {
				$this->db->query("INSERT INTO `" . DB_PREFIX . "shop_category_path` SET shop_category_id = '" . (int)$shop_category_id . "', `path_id` = '" . (int)$result['path_id'] . "', level = '" . (int)$level . "'");

				$level++;
			}

			$this->db->query("REPLACE INTO `" . DB_PREFIX . "shop_category_path` SET shop_category_id = '" . (int)$shop_category_id . "', `path_id` = '" . (int)$shop_category_id . "', level = '" . (int)$level . "'");
		}

		$this->cache->delete('shop_category');
	}

	public function deleteShopCategory($shop_category_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "shop_category_path WHERE shop_category_id = '" . (int)$shop_category_id . "'");

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "shop_category_path WHERE path_id = '" . (int)$shop_category_id . "'");

		foreach ($query->rows as $result) {
			$this->deleteShopCategory($result['shop_category_id']);
		}

		$this->db->query("DELETE FROM " . DB_PREFIX . "shop_category WHERE shop_category_id = '" . (int)$shop_category_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "shop_category_description WHERE shop_category_id = '" . (int)$shop_category_id . "'");
		
		$this->cache->delete('shop_category');
	}

	public function getShopCategory($shop_category_id) {
		$query = $this->db->query("SELECT DISTINCT *, (SELECT GROUP_CONCAT(cd1.name ORDER BY level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') FROM " . DB_PREFIX . "shop_category_path cp LEFT JOIN " . DB_PREFIX . "shop_category_description cd1 ON (cp.path_id = cd1.shop_category_id AND cp.shop_category_id != cp.path_id) WHERE cp.shop_category_id = c.shop_category_id AND cd1.language_id = '" . (int)$this->config->get('config_language_id') . "' GROUP BY cp.shop_category_id) AS path FROM " . DB_PREFIX . "shop_category c LEFT JOIN " . DB_PREFIX . "shop_category_description cd2 ON (c.shop_category_id = cd2.shop_category_id) WHERE c.shop_category_id = '" . (int)$shop_category_id . "' AND cd2.language_id = '" . (int)$this->config->get('config_language_id') . "'");
		
		return $query->row;
	}

	public function getCategories($data = array()) {
		$sql = "SELECT cp.shop_category_id AS shop_category_id, GROUP_CONCAT(cd1.name ORDER BY cp.level SEPARATOR '&nbsp;&nbsp;&gt;&nbsp;&nbsp;') AS name, c1.parent_id, c1.sort_order FROM " . DB_PREFIX . "shop_category_path cp LEFT JOIN " . DB_PREFIX . "shop_category c1 ON (cp.shop_category_id = c1.shop_category_id) LEFT JOIN " . DB_PREFIX . "shop_category c2 ON (cp.path_id = c2.shop_category_id) LEFT JOIN " . DB_PREFIX . "shop_category_description cd1 ON (cp.path_id = cd1.shop_category_id) LEFT JOIN " . DB_PREFIX . "shop_category_description cd2 ON (cp.shop_category_id = cd2.shop_category_id) WHERE cd1.language_id = '" . (int)$this->config->get('config_language_id') . "' AND cd2.language_id = '" . (int)$this->config->get('config_language_id') . "'";

		if (!empty($data['filter_name'])) {
			$sql .= " AND cd2.name LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		$sql .= " GROUP BY cp.shop_category_id";

		$sort_data = array(
			'name',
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

	public function getShopCategoryDescriptions($shop_category_id) {
		$shop_category_description_data = array();

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "shop_category_description WHERE shop_category_id = '" . (int)$shop_category_id . "'");

		foreach ($query->rows as $result) {
			$shop_category_description_data[$result['language_id']] = array(
				'name'             => $result['name'],
				'description'      => $result['description']
			);
		}

		return $shop_category_description_data;
	}
	
	public function getShopCategoryPath($shop_category_id) {
		$query = $this->db->query("SELECT shop_category_id, path_id, level FROM " . DB_PREFIX . "shop_category_path WHERE shop_category_id = '" . (int)$shop_category_id . "'");

		return $query->rows;
	}

	public function getTotalCategories() {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_category");

		return $query->row['total'];
	}
	
	public function getTotalCategoriesByLayoutId($layout_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_category_to_layout WHERE layout_id = '" . (int)$layout_id . "'");

		return $query->row['total'];
	}	
}