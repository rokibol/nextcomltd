<?php
class ModelAccountShopkeeperTransaction extends Model {
	public function addShopkeeperTransaction($shooper_info, $data) {

		$transaction_amount = 0;
		$earned_point = 0;
		$record_transaction = 0;
		
		$this->load->model('account/shooper');

		$transaction_amount = (float)$this->db->escape($data['transaction_amount']);
		$shopping_amount = (float)$this->db->escape($data['transaction_amount']);
		
		$calculation_type_id = $shooper_info['calculation_type_id'];
		if($calculation_type_id == 1) //Percent Type Calculation
		{
			$calculation_percent = $shooper_info['calculation_amount'];
			$total_profit_calculated_amount = (($transaction_amount) * $calculation_percent) / 100;
			$record_transaction = $total_profit_calculated_amount;
			$earned_point = $total_profit_calculated_amount / 5;
		}
		else
		{
			$earned_point = $transaction_amount / 5;
			$record_transaction = $transaction_amount;
		}

		//$shooper_info['reference_customer_id'];
		$others_amount = $earned_point * 0.2; //Others 0.20
		$reference_transaction_amount = ($others_amount * 20) / 100; // 20 % (Percent of others amount)

		$reference_earned_point = 0; //$reference_transaction_amount / 5;
		
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions SET shop_keeper_id = '" . $shooper_info['shop_keeper_id'] . "', customer_id = '" . $this->db->escape($data['customer_code']) . "', shopping_amount = '" . $shopping_amount . "', transaction_amount = '" . $record_transaction . "', previous_remain_amount = '', transaction_date = NOW(), earned_point = ".$earned_point.", is_deleted = 0");

		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_reference SET shop_keeper_id = '" . $shooper_info['shop_keeper_id'] . "', customer_id = '" . $shooper_info['reference_customer_id'] . "', transaction_amount = '" . $reference_transaction_amount . "', previous_remain_amount = '', transaction_date = NOW(), earned_point = ".$reference_earned_point.", is_deleted = 0, introducer_customer_id = " . $shooper_info['introducer_customer_id']);
		
		//Point summery insert or update
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $shooper_info['reference_customer_id'] . ", ".$reference_earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$reference_earned_point."");
		
		//Point summery insert or update
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $this->db->escape($data['customer_code']) . ", ".$earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$earned_point."");
		
		$transaction_id = $this->db->getLastId();

		$data['transaction_id'] = $transaction_id;

		return $transaction_id;
	}

	public function delayOneSec($shop_keeper_id, $data, $transaction_id) {
		usleep(100);
		return $transaction_id;
	}

	//waitOneSec
	public function waitOneSec($shop_keeper_id, $data, $transaction_id) {
		usleep(100);
		return $transaction_id;
	}

	public function afterAddShopkeeperTransaction($shooper_info, $data) {
		usleep(100);
	}

	public function getTransactionHistory($filter = array()) {
		$shop_keeper_id = $filter['filter_shop_keeper_id'];
		$customer_id = (int)$filter['filter_customer_id'];
		$filter_from_date = $filter['filter_from_date'];
		$filter_to_date = $filter['filter_to_date'];
		$sort = $filter['sort'];
		$start = $filter['start'];
		$limit = $filter['limit'];
		$order = $filter['order'];

		$transaction_sql = "SELECT 
				id,
				customer_id,
				transaction_amount,
				transaction_date,
				earned_point
			FROM " . DB_PREFIX . "shop_keeper_transactions WHERE (is_deleted != NULL OR is_deleted = 0) ";
		$transaction_sql .= " AND shop_keeper_id = " . (int)$shop_keeper_id;
		if($customer_id > 0) {
			$transaction_sql .= " AND customer_id = " . $customer_id;
		}
		if(isset($filter_from_date) && $filter_from_date != '' && isset($filter_to_date) && $filter_to_date != '') {
			$transaction_sql .= " AND DATE(transaction_date) BETWEEN DATE('".$this->db->escape($filter_from_date)."') AND DATE('".$this->db->escape($filter_to_date)."') ";
		}
		$transaction_sql .= " ORDER BY " . $sort . " " . $order;
		$transaction_sql .= " LIMIT " . $start . ", " . $limit;

		$query = $this->db->query($transaction_sql);

		return $query->rows;
	}

	public function getTransactionHistoryTotal($filter = array()) {
		$shop_keeper_id = $filter['filter_shop_keeper_id'];
		$customer_id = (int)$filter['filter_customer_id'];
		$filter_from_date = $filter['filter_from_date'];
		$filter_to_date = $filter['filter_to_date'];
		
		$transaction_sql = "SELECT 
				COUNT(id) AS total_history
			FROM " . DB_PREFIX . "shop_keeper_transactions WHERE (is_deleted != NULL OR is_deleted = 0) ";
		$transaction_sql .= " AND shop_keeper_id = " . (int)$shop_keeper_id;
		if($customer_id > 0) {
			$transaction_sql .= " AND customer_id = " . $customer_id;
		}
		if(isset($filter_from_date) && $filter_from_date != '' && isset($filter_to_date) && $filter_to_date != '') {
			$transaction_sql .= " AND DATE(transaction_date) BETWEEN DATE('".$this->db->escape($filter_from_date)."') AND DATE('".$this->db->escape($filter_to_date)."') ";
		}
		
		$query = $this->db->query($transaction_sql);

		if ($query->num_rows) {
			return $query->row['total_history'];
		} else {
			return 0;
		}
	}

	public function getTransactionHistorySum($filter = array()) {
		$shop_keeper_id = $filter['filter_shop_keeper_id'];
		$customer_id = (int)$filter['filter_customer_id'];
		$filter_from_date = $filter['filter_from_date'];
		$filter_to_date = $filter['filter_to_date'];
		
		$transaction_sql = "SELECT 
				IFNULL(SUM(transaction_amount), 0) AS transaction_total_amount
			FROM " . DB_PREFIX . "shop_keeper_transactions WHERE (is_deleted != NULL OR is_deleted = 0) ";
		$transaction_sql .= " AND shop_keeper_id = " . (int)$shop_keeper_id;
		if($customer_id > 0) {
			$transaction_sql .= " AND customer_id = " . $customer_id;
		}
		if(isset($filter_from_date) && $filter_from_date != '' && isset($filter_to_date) && $filter_to_date != '') {
			$transaction_sql .= " AND DATE(transaction_date) BETWEEN DATE('".$this->db->escape($filter_from_date)."') AND DATE('".$this->db->escape($filter_to_date)."') ";
		}
		
		$query = $this->db->query($transaction_sql);

		if ($query->num_rows) {
			return $query->row['transaction_total_amount'];
		} else {
			return 0;
		}
	}

	public function getTransactionIncome($shop_keeper_id, $customer_id, $is_all = 0) {
		$transaction_sql = "SELECT 
				customer_id,
				transaction_amount,
				transaction_date,
				earned_point
			FROM " . DB_PREFIX . "shop_keeper_transactions WHERE (is_deleted != NULL OR is_deleted = 0) ";
		$transaction_sql .= " AND shop_keeper_id = " . (int)$shop_keeper_id;
		if($customer_id > 0) {
			$transaction_sql .= " AND customer_id = " . $customer_id;
		}
		$transaction_sql .= " ORDER BY transaction_date DESC ";
		if($is_all == 0) {
			$transaction_sql .= " LIMIT 0, 20";
		}
		
		$query = $this->db->query($transaction_sql);

		return $query->rows;
	}

	public function getTransactionReferenceIncomeTotal($shop_keeper_id, $customer_id, $is_all = 0) {
		$sql = "
			SELECT SUM(total_amount) AS total_amount 
			FROM (
			SELECT 
				SUM(transaction_amount) AS total_amount 
			FROM " . DB_PREFIX . "shop_keeper_transactions_reference
			WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "' 
			GROUP BY shop_keeper_id
			UNION ALL 
			SELECT
				0 - SUM(transfer_amount) AS total_amount
			FROM " . DB_PREFIX . "shop_keeper_transaction_balance_transfer
			WHERE shop_keeper_id = " . (int)$shop_keeper_id . "
			GROUP BY shop_keeper_id
			) AS shop_keeper_total_balance
		";
		$query = $this->db->query($sql);

		if ($query->num_rows) {
			return $query->row['total_amount'];
		} else {
			return 0;
		}
	}

	public function addTransactionIncomeToShopkeeperAccount($shop_keeper_id, $amount)
	{
		if($shop_keeper_id != null && $shop_keeper_id > 0 && $amount != null && $amount > 0) {
			$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_transaction_balance_transfer (shop_keeper_id, transfer_amount, transfer_date, created_date, updated_date, is_deleted) VALUES ($shop_keeper_id, $amount, NOW(), NOW(), NOW(), 0)";
			$this->db->query($sql);
		}
	}

	public function getTransactionReferenceIncome($shop_keeper_id, $customer_id, $is_all = 0) {
		$transaction_sql = "SELECT 
				customer_id,
				transaction_amount,
				transaction_date,
				earned_point
			FROM " . DB_PREFIX . "shop_keeper_transactions_reference WHERE (is_deleted != NULL OR is_deleted = 0) ";
		$transaction_sql .= " AND shop_keeper_id = " . (int)$shop_keeper_id;
		if($customer_id > 0) {
			$transaction_sql .= " AND customer_id = " . $customer_id;
		}
		$transaction_sql .= " ORDER BY transaction_date DESC ";
		if($is_all == 0) {
			$transaction_sql .= " LIMIT 0, 20";
		}
		
		$query = $this->db->query($transaction_sql);

		return $query->rows;
	}

	public function addShopKeeperRawTransaction($shop_keeper_id, $customer_id, $shopping_amount_inputed) {
		$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_raw_transactions (shop_keeper_id, customer_id, shopping_amount_inputed, transaction_date) VALUES ($shop_keeper_id, $customer_id, $shopping_amount_inputed, NOW())";
		$this->db->query($sql);
	}

	public function addTransactionToQue($shop_keeper_id, $customer_id, $transaction_amount) {
		$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_transaction_que (shop_keeper_id, customer_id, transaction_amount, created_date) VALUES ($shop_keeper_id, $customer_id, $transaction_amount, NOW())";
		$this->db->query($sql);

		$transaction_que_id = $this->db->getLastId();

		return $transaction_que_id;
	}

	public function removeTransactionQue() {
		$sql = "DELETE FROM " . DB_PREFIX . "shop_keeper_transaction_que";
		$this->db->query($sql);
	}

	public function removeTransactionQueById($que_id) {
		$sql = "DELETE FROM " . DB_PREFIX . "shop_keeper_transaction_que WHERE id = " . $this->db->escape($que_id);
		$this->db->query($sql);
	}

	public function isExistsTransactionQue() {
		$sql = "SELECT COUNT(id) AS que_count FROM " . DB_PREFIX . "shop_keeper_transaction_que";
		$query = $this->db->query($sql);
		if((int)$query->row['que_count'] > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function isExistsTransactionInCronQue() {
		$sql = "SELECT COUNT(id) AS que_count FROM " . DB_PREFIX . "shop_keeper_transaction_cron_que";
		$query = $this->db->query($sql);
		if((int)$query->row['que_count'] > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function addTransactionToCronQue($shop_keeper_id, $customer_id, $transaction_amount) {
		$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_transaction_cron_que (shop_keeper_id, customer_id, transaction_amount, created_date) VALUES ($shop_keeper_id, $customer_id, $transaction_amount, NOW())";
		$this->db->query($sql);

		$transaction_que_id = $this->db->getLastId();

		return $transaction_que_id;
	}

	public function removeTransactionCronQue() {
		$sql = "DELETE FROM " . DB_PREFIX . "shop_keeper_transaction_cron_que";
		$this->db->query($sql);
	}

	public function getTransactionQueData() {
		$sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_transaction_que ORDER BY id ASC LIMIT 0, 1";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getTransactionQueDataCount() {
		$sql = "SELECT COUNT(id) AS que_count FROM " . DB_PREFIX . "shop_keeper_transaction_que";
		$query = $this->db->query($sql);
		return (int)$query->row['que_count'];
	}

	public function isTransactionOccuredInLast15Min($customer_id, $shopping_amount_inputed) {
		if($customer_id && (float)$shopping_amount_inputed > 0) {
			$sql = "SELECT COUNT(id) AS raw_count FROM " . DB_PREFIX . "shop_keeper_transaction_que WHERE customer_id = ".$this->db->escape($customer_id)." AND transaction_amount = ".$this->db->escape($shopping_amount_inputed)." AND created_date > DATE_SUB( NOW(), INTERVAL 15 MINUTE )";
			
			$query = $this->db->query($sql);
			if((int)$query->row['raw_count'] > 0) {
				return true;
			} else {
				$raw_sql = "SELECT COUNT(id) AS raw_count FROM " . DB_PREFIX . "shop_keeper_raw_transactions WHERE customer_id = ".$this->db->escape($customer_id)." AND shopping_amount_inputed = ".$this->db->escape($shopping_amount_inputed)." AND transaction_date > DATE_SUB( NOW(), INTERVAL 15 MINUTE )";
				$raw_query = $this->db->query($raw_sql);
				if((int)$raw_query->row['raw_count'] > 0) {
					return true;
				} else {
					return false;
				}
			}
		} else {
			return false;
		}
	}

	public function addBkashPaymentTrackingData($data) {
		if($data) {
			$sql = "INSERT INTO " . DB_PREFIX . "bkash_payment_recharge (shopper_id, shopper_phone_number, recharge_track_number, recharge_amount, recharge_by_bkash_number, status, bkash_response, bkash_transaction_id, date_added) VALUES (" . $data['shopper_id'] . ", '" . $this->db->escape($data['shopper_phone_number']) . "', '" . $this->db->escape($data['recharge_track_number']) . "', '" . $this->db->escape($data['recharge_amount']) . "', '', 1, '', '', NOW())";
			$this->db->query($sql);
		}
	}

	public function updateBkashPaymentTrackingData($data) {
		if($data) {
			//
		}
	}
}