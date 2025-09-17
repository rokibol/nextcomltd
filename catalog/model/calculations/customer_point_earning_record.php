<?php
class ModelCalculationsCustomerPointEarningRecord extends Model {
	public function addCustomerPointEarningRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_point_earning_record` SET `customer_id` = '" . $data['customer_id'] . "', `earning_point` = '" . (float)$data['earning_point'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
