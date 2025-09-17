<?php
class ModelCalculationsShopperCustomerIncomeRecord extends Model {
	public function addShopperCustomerIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_shopper_customer_record` SET `shopper_customer_id` = '" . (int)$data['shopper_customer_id'] . "', `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
