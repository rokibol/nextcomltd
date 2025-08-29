<?php
class ModelCalculationsShopperIntroducerIncomeRecord extends Model {
	public function addShopperIntroducerIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_shopper_introducer_customer_record` SET `introducer_customer_id` = '" . (int)$data['introducer_customer_id'] . "', `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}
}
