<?php
class ModelCompanyCalculationType extends Model {
	public function getCalculationTypes($data = array()) {
		$sql = "SELECT calculation_type_id, calculation_type FROM " . DB_PREFIX . "calculation_types";

		$query = $this->db->query($sql);

		return $query->rows;
	}
}