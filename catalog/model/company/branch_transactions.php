<?php
class ModelCompanyBranchTransactions extends Model {
	public function addBranchTransactions($data) {
		
		$transaction_amount = (float)$this->db->escape($data['transaction_amount']);
			
		$earned_point = ($transaction_amount) / 5;

		$this->db->query("INSERT INTO " . DB_PREFIX . "branch_transactions SET company_branch_id = '" . $data['company_branch_id'] . "', customer_id = '" . $data['customer_id'] . "', transaction_amount = '" . (float)$data['transaction_amount'] . "', previous_remain_amount = '', earned_point = ".$earned_point.", transaction_date = NOW(), created_by = '', created_date = '', is_deleted = 0");

		//Point summery insert or update
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $data['customer_id'] . ", ".$earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$earned_point."");
		

		$branch_sql = "SELECT * FROM " . DB_PREFIX . "branch WHERE branch_id = '" . (int)$data['company_branch_id'] . "' AND (is_deleted <> 1)";

		$query = $this->db->query($branch_sql);

		if(isset($query->row) && isset($query->row['introducer_customer_id']) && ((int)$query->row['introducer_customer_id'] > 0)) {
			$introducer_customer_id = $query->row['introducer_customer_id'];
			$customer_id = $query->row['reference_customer_id'];
			
			$others_amount = $earned_point * 0.2; //Others 0.20
			$reference_transaction_amount = ($others_amount * 20) / 100; // 20 % (Percent of others amount)
			$earned_point = $reference_transaction_amount / 5;
			$reference_earned_point = $reference_transaction_amount / 5;

			$sql = "INSERT INTO " . DB_PREFIX . "branch_transactions_reference SET company_branch_id = '" . $data['company_branch_id'] . "', customer_id = '" . $customer_id . "', transaction_amount = '" . (float)$reference_transaction_amount . "', previous_remain_amount = '', earned_point = ".$earned_point.", transaction_date = NOW(), created_by = '', created_date = '', is_deleted = 0, introducer_customer_id = " . $introducer_customer_id . ", reference_earned_point = " . $reference_earned_point;
			
			$this->db->query($sql);

			//Point summery insert or update
			$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $introducer_customer_id . ", ".$earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$earned_point."");
			$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $customer_id . ", ".$reference_earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$reference_earned_point."");
		}

		$transaction_id = $this->db->getLastId();

		return $transaction_id;
	}

	public function delayOneSec($data, $transaction_id) {
		usleep(100);
		return $transaction_id;
	}

	public function waitOneSec($data, $transaction_id) {
		usleep(100);
		return $transaction_id;
	}

	public function editBranchTransactions($receive_method_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "receive_method SET receive_method_name = '" . $data['receive_method_name'] . "', account_number = '" . $data['account_number'] . "', branch_name = '" . $data['branch_name'] . "', company_branch_id = '" . (int)$data['company_branch_id'] . "', updated_by = '', updated_date = '' WHERE receive_method_id = '" . (int)$receive_method_id . "'");
	}

	public function deleteBranchTransactions($receive_method_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "receive_method SET is_deleted = 1 WHERE receive_method_id = '" . (int)$receive_method_id . "'");
	}

	public function getBranchTransaction($receive_method_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "receive_method WHERE receive_method_id = '" . (int)$receive_method_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function addTransactionToQue($shop_keeper_id, $customer_id, $transaction_amount, $user_token) {
		$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_transaction_que (shop_keeper_id, customer_id, transaction_amount, created_date, is_branch_transaction, user_token) VALUES ($shop_keeper_id, $customer_id, $transaction_amount, NOW(), 1, '".$this->db->escape($user_token)."')";
		$this->db->query($sql);

		$transaction_que_id = $this->db->getLastId();

		return $transaction_que_id;
	}

	public function addTransactionToQueReInvestment($shop_keeper_id, $customer_id, $transaction_amount) {
		$sql = "INSERT INTO " . DB_PREFIX . "shop_keeper_transaction_que (shop_keeper_id, customer_id, transaction_amount, created_date, is_branch_transaction, user_token) VALUES ($shop_keeper_id, $customer_id, $transaction_amount, NOW(), 0, '')";
		$this->db->query($sql);

		$transaction_que_id = $this->db->getLastId();

		return $transaction_que_id;
	}

	public function removeTransactionQueById($que_id) {
		$sql = "DELETE FROM " . DB_PREFIX . "shop_keeper_transaction_que WHERE id = " . $this->db->escape($que_id);
		$this->db->query($sql);
	}

	public function removeTransactionCronQue() {
		$sql = "DELETE FROM " . DB_PREFIX . "shop_keeper_transaction_cron_que";
		$this->db->query($sql);
	}

	public function afterAddBranchTransaction($info, $tran_id) {
		usleep(100);
	}
}