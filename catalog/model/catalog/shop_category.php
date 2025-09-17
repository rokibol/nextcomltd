<?php
class ModelCatalogShopCategory extends Model {
	public function getCategory($category_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "category c LEFT JOIN " . DB_PREFIX . "category_description cd ON (c.category_id = cd.category_id) LEFT JOIN " . DB_PREFIX . "category_to_store c2s ON (c.category_id = c2s.category_id) WHERE c.category_id = '" . (int)$category_id . "' AND cd.language_id = '" . (int)$this->config->get('config_language_id') . "' AND c2s.store_id = '" . (int)$this->config->get('config_store_id') . "' AND c.status = '1'");

		return $query->row;
	}

	public function getCategories($parent_id = 0) {
		$sql = "
		WITH RECURSIVE
		shop_categories_tree AS (
			SELECT
				c.shop_category_id,
				scd.name,
				c.parent_id
			FROM
			" . DB_PREFIX . "shop_category c
			INNER JOIN " . DB_PREFIX . "shop_category_description scd ON scd.shop_category_id = c.shop_category_id AND scd.language_id = ".(int)$this->config->get('config_language_id')."
			WHERE
				parent_id = 0
			UNION ALL
			SELECT
				cs.shop_category_id,
				CONCAT(ct.name , ' 	&#129154; ', scd.name),
				cs.parent_id
			FROM
			" . DB_PREFIX . "shop_category cs
			INNER JOIN " . DB_PREFIX . "shop_category_description scd ON scd.shop_category_id = cs.shop_category_id AND scd.language_id = ".(int)$this->config->get('config_language_id')."
			JOIN shop_categories_tree ct ON cs.parent_id = ct.shop_category_id
			
		)
		SELECT
		*
		FROM
		shop_categories_tree 
		";
		$query = $this->db->query($sql);

		return $query->rows;
	}

}