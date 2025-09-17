<?php
class ModelCalculationsCustomerGenerationIncomeRecord extends Model {
	public function addCustomerGenerationIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_customer_generation_record` SET `customer_id` = '" . (int)$data['customer_id'] . "', `income_amount` = '".(float)$data['income_amount']."', `child_customer_id` = '" . (int)$data['child_customer_id'] . "', `created_date` = NOW(), `transaction_id` = '".(int)$data['shop_keeper_transaction_id']."'");
	}
}
