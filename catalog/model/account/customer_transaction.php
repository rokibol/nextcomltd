<?php
class ModelAccountCustomerTransaction extends Model {
	public function getTransactionHistory($customer_id, $shop_keeper_id = 0, $is_all = 0) {
		$transaction_sql = "SELECT 
				KT.customer_id,
				KT.shop_keeper_id,
                RR.shop_name,
				KT.shopping_amount,
				KT.transaction_amount,
				KT.transaction_date,
				KT.earned_point 
			FROM " . DB_PREFIX . "shop_keeper_transactions KT 
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request RR ON RR.shop_keeper_id = KT.shop_keeper_id
			WHERE (KT.is_deleted != NULL OR KT.is_deleted = 0) ";
		$transaction_sql .= " AND KT.customer_id = " . (int)$customer_id;
		if($shop_keeper_id > 0) {
			$transaction_sql .= " AND KT.shop_keeper_id = " . $shop_keeper_id;
		}
		$transaction_sql .= " ORDER BY KT.transaction_date DESC ";
		if($is_all == 0) {
			$transaction_sql .= " LIMIT 0, 20";
		}
		
		$query = $this->db->query($transaction_sql);

		return $query->rows;
	}

	public function getTransactionPointTotal($customer_id) {
		$sql = "SELECT SUM(earned_point) AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions WHERE customer_id = ".$customer_id." AND transaction_date BETWEEN NOW() - INTERVAL 30 DAY AND NOW()";
		$query = $this->db->query($sql);

		if ($query->num_rows) {
			return $query->row['total_point'];
		} else {
			return 0;
		}
	}
}