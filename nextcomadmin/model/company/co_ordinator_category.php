<?php
class ModelCompanyCoOrdinatorCategory extends Model {
	public function getCoOrdinatorCategories($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator_category";
		
		$query = $this->db->query($sql);

		return $query->rows;
	}
}