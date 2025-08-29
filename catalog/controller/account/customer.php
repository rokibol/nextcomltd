<?php
class ModelAccountCustomer extends Model {
	public function addCustomer($data) {
		if (isset($data['customer_group_id']) && is_array($this->config->get('config_customer_group_display')) && in_array($data['customer_group_id'], $this->config->get('config_customer_group_display'))) {
			$customer_group_id = $data['customer_group_id'];
		} else {
			$customer_group_id = $this->config->get('config_customer_group_id');
		}

		$this->load->model('account/customer_group');

		$customer_group_info = $this->model_account_customer_group->getCustomerGroup($customer_group_id);

		$this->db->query("INSERT INTO " . DB_PREFIX . "customer SET reference_id = '" . (int)$data['reference'] . "', customer_group_id = '" . (int)$customer_group_id . "', store_id = '" . (int)$this->config->get('config_store_id') . "', language_id = '" . (int)$this->config->get('config_language_id') . "', firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', telephone = '" . $this->db->escape($data['telephone']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']['account']) ? json_encode($data['custom_field']['account']) : '') . "', salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "', newsletter = '" . (isset($data['newsletter']) ? (int)$data['newsletter'] : 0) . "', ip = '" . $this->db->escape($this->request->server['REMOTE_ADDR']) . "', status = '" . (int)!$customer_group_info['approval'] . "', date_added = NOW()");

		$customer_id = $this->db->getLastId();

		if ($customer_group_info['approval']) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_approval` SET customer_id = '" . (int)$customer_id . "', type = 'customer', date_added = NOW()");
		}
		
		return $customer_id;
	}

	public function editCustomer($customer_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', telephone = '" . $this->db->escape($data['telephone']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']['account']) ? json_encode($data['custom_field']['account']) : '') . "' WHERE customer_id = '" . (int)$customer_id . "'");
	}

	public function editPassword($email, $password) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($password)))) . "', code = '' WHERE LOWER(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");
	}

	public function editAddressId($customer_id, $address_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET address_id = '" . (int)$address_id . "' WHERE customer_id = '" . (int)$customer_id . "'");
	}
	
	public function editCode($email, $code) {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer` SET code = '" . $this->db->escape($code) . "' WHERE LCASE(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");
	}

	public function editNewsletter($newsletter) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET newsletter = '" . (int)$newsletter . "' WHERE customer_id = '" . (int)$this->customer->getId() . "'");
	}

	public function getCustomer($customer_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row;
	}

	public function getCustomerByEmail($email) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer WHERE LOWER(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");

		return $query->row;
	}

	public function getCustomerByCode($code) {
		$query = $this->db->query("SELECT customer_id, firstname, lastname, email FROM `" . DB_PREFIX . "customer` WHERE code = '" . $this->db->escape($code) . "' AND code != ''");

		return $query->row;
	}

	public function getCustomerByToken($token) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer WHERE token = '" . $this->db->escape($token) . "' AND token != ''");

		$this->db->query("UPDATE " . DB_PREFIX . "customer SET token = ''");

		return $query->row;
	}
	
	public function getTotalCustomersByEmail($email) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE LOWER(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");

		return $query->row['total'];
	}

	public function addTransaction($customer_id, $description, $amount = '', $order_id = 0) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_transaction SET customer_id = '" . (int)$customer_id . "', order_id = '" . (float)$order_id . "', description = '" . $this->db->escape($description) . "', amount = '" . (float)$amount . "', date_added = NOW()");
	}

	public function deleteTransactionByOrderId($order_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_transaction WHERE order_id = '" . (int)$order_id . "'");
	}

	public function getTransactionTotal($customer_id) {
		$query = $this->db->query("SELECT SUM(amount) AS total FROM " . DB_PREFIX . "customer_transaction WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}
	
	public function getTotalTransactionsByOrderId($order_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_transaction WHERE order_id = '" . (int)$order_id . "'");

		return $query->row['total'];
	}
	
	public function getRewardTotal($customer_id) {
		$query = $this->db->query("SELECT SUM(points) AS total FROM " . DB_PREFIX . "customer_reward WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getIps($customer_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_ip` WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->rows;
	}

	public function addLoginAttempt($email) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_login WHERE email = '" . $this->db->escape(utf8_strtolower((string)$email)) . "'");

		if (!$query->num_rows) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "customer_login SET email = '" . $this->db->escape(utf8_strtolower((string)$email)) . "', ip = '" . $this->db->escape($this->request->server['REMOTE_ADDR']) . "', total = 1, date_added = '" . $this->db->escape(date('Y-m-d H:i:s')) . "', date_modified = '" . $this->db->escape(date('Y-m-d H:i:s')) . "'");
		} else {
			$this->db->query("UPDATE " . DB_PREFIX . "customer_login SET total = (total + 1), date_modified = '" . $this->db->escape(date('Y-m-d H:i:s')) . "' WHERE customer_login_id = '" . (int)$query->row['customer_login_id'] . "'");
		}
	}

	public function getLoginAttempts($email) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_login` WHERE email = '" . $this->db->escape(utf8_strtolower($email)) . "'");

		return $query->row;
	}

	public function deleteLoginAttempts($email) {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "customer_login` WHERE email = '" . $this->db->escape(utf8_strtolower($email)) . "'");
	}
	
	public function addAffiliate($customer_id, $data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_affiliate SET `customer_id` = '" . (int)$customer_id . "', `company` = '" . $this->db->escape($data['company']) . "', `website` = '" . $this->db->escape($data['website']) . "', `tracking` = '" . $this->db->escape(token(64)) . "', `commission` = '" . (float)$this->config->get('config_affiliate_commission') . "', `tax` = '" . $this->db->escape($data['tax']) . "', `payment` = '" . $this->db->escape($data['payment']) . "', `cheque` = '" . $this->db->escape($data['cheque']) . "', `paypal` = '" . $this->db->escape($data['paypal']) . "', `bank_name` = '" . $this->db->escape($data['bank_name']) . "', `bank_branch_number` = '" . $this->db->escape($data['bank_branch_number']) . "', `bank_swift_code` = '" . $this->db->escape($data['bank_swift_code']) . "', `bank_account_name` = '" . $this->db->escape($data['bank_account_name']) . "', `bank_account_number` = '" . $this->db->escape($data['bank_account_number']) . "', `status` = '" . (int)!$this->config->get('config_affiliate_approval') . "'");
		
		if ($this->config->get('config_affiliate_approval')) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_approval` SET customer_id = '" . (int)$customer_id . "', type = 'affiliate', date_added = NOW()");
		}		
	}
		
	public function editAffiliate($customer_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer_affiliate SET `company` = '" . $this->db->escape($data['company']) . "', `website` = '" . $this->db->escape($data['website']) . "', `commission` = '" . (float)$this->config->get('config_affiliate_commission') . "', `tax` = '" . $this->db->escape($data['tax']) . "', `payment` = '" . $this->db->escape($data['payment']) . "', `cheque` = '" . $this->db->escape($data['cheque']) . "', `paypal` = '" . $this->db->escape($data['paypal']) . "', `bank_name` = '" . $this->db->escape($data['bank_name']) . "', `bank_branch_number` = '" . $this->db->escape($data['bank_branch_number']) . "', `bank_swift_code` = '" . $this->db->escape($data['bank_swift_code']) . "', `bank_account_name` = '" . $this->db->escape($data['bank_account_name']) . "', `bank_account_number` = '" . $this->db->escape($data['bank_account_number']) . "' WHERE `customer_id` = '" . (int)$customer_id . "'");
	}
	
	public function getAffiliate($customer_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_affiliate` WHERE `customer_id` = '" . (int)$customer_id . "'");

		return $query->row;
	}
	
	public function getAffiliateByTracking($tracking) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_affiliate` WHERE `tracking` = '" . $this->db->escape($tracking) . "'");

		return $query->row;
	}

	public function getCustomerFirstGeneration($customer_id)
	{
		$query = $this->db->query("SELECT `customer_id`, `reference_id`, `customer_group_id`, `store_id`, `language_id`, `firstname`, `lastname` FROM `" . DB_PREFIX . "customer` WHERE `reference_id` = " . $this->db->escape($customer_id) . "");

		return $query->rows;
	}

	public function getCustomerReverseGeneration($customer_id, $generation_limit = 30)
	{
		$cte_query = "
			WITH RECURSIVE generation AS ( 
				SELECT customer_id, 
					firstname, 
					lastname,
					reference_id,
					0 as level 
				FROM " . DB_PREFIX . "customer
				WHERE customer_id = ".$customer_id."
			
				UNION ALL 
			
				SELECT p.customer_id,
					p.firstname,
					p.lastname,
					p.reference_id, 
					G.level + 1
				FROM " . DB_PREFIX . "customer p
				JOIN generation G ON G.reference_id = p.customer_id
				WHERE G.level < ".$generation_limit."
			)
			SELECT
			customer_id,
			firstname,
			lastname,
			reference_id,
			level
			FROM generation
		";
		$query = $this->db->query($cte_query);
		return $query->rows;
	}

	public function getCustomerRemainCalculationAmount($customer_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_calculation_remain_amount` WHERE `customer_id` = '" . $this->db->escape($customer_id) . "'");

		return $query->row;
	}

	public function saveCustomerRemainCalculationAmount($customer_id, $remain_amount)
	{
		$sql = "
		INSERT INTO " . DB_PREFIX . "customer_calculation_remain_amount(customer_id, remain_amount) 
		VALUES (".$customer_id.", ".(float)$remain_amount.") 
		ON DUPLICATE KEY UPDATE remain_amount = '".(float)$remain_amount."'";
		$this->db->query($sql);
	}

	public function getGenerationDistributionChart()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "generation_distribution_chart";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getGenerationEarningTotal($customer_id)
	{
		/*$sum_sql = "
			SELECT IFNULL(ROUND(SUM(generation_income_sum), 2), 0) AS balance FROM (
				SELECT ROUND(SUM(ICGR.income_amount), 2) AS generation_income_sum FROM " . DB_PREFIX . "income_customer_generation_record ICGR WHERE ICGR.customer_id = ".$customer_id."
				UNION ALL
				SELECT 0 - ROUND(SUM(WCB.withdraw_amount), 2) AS withdraw_sum FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCB WHERE WCB.customer_id = ".$customer_id." 
				UNION ALL
				SELECT 0 -ROUND(SUM(WCBFB.withdraw_amount), 2) AS withdraw_sum FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WCBFB WHERE WCBFB.customer_id = ".$customer_id."  
			) AS IncomeBalance
		";*/

		$sum_sql = "
			SELECT IFNULL(ROUND(SUM(generation_income_sum), 2), 0) AS balance FROM (
				SELECT ROUND(SUM(ICGR.income_amount), 2) AS generation_income_sum FROM " . DB_PREFIX . "income_customer_generation_record ICGR WHERE ICGR.customer_id = ".$customer_id."
			) AS IncomeBalance
		";
		
		$query_result = $this->db->query($sum_sql);
		return $query_result->row['balance'];
	}

	public function getPointEarningTotal($customer_id)
	{
		$sum_sql = "
		SELECT SUM(total_earned_point) AS total_earned_point 
			FROM (
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "shop_keeper_transactions SKT WHERE SKT.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "shop_keeper_transactions_reference SKTR WHERE SKTR.customer_id = '".$this->db->escape($customer_id)."' 
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(reference_earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.introducer_customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT 0 - IFNULL(SUM(used_club_point), 0) AS total_earned_point FROM " . DB_PREFIX . "customer_used_club_point CUCP WHERE CUCP.customer_id = '".$this->db->escape($customer_id)."'
			) AS CustomerEarnedPoint
		";
		$query_result = $this->db->query($sum_sql);
		return (float)$query_result->row['total_earned_point'];
	}

	public function getPointTotal($customer_id)
	{
		$sum_sql = "
			SELECT SUM(total_point) AS total_point 
			FROM (
					SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions SKT WHERE SKT.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions_reference SKTR WHERE SKTR.customer_id = '".$this->db->escape($customer_id)."' 
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.customer_id = '".$this->db->escape($customer_id)."'
					UNION
					SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(reference_earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.introducer_customer_id = '".$this->db->escape($customer_id)."'
			) AS CustomerPoint
		";
		$query_result = $this->db->query($sum_sql);
		return (float)$query_result->row['total_point'];
	}

	public function addUsedClubPoint($data = array())
	{
		$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_used_club_point` SET customer_id = '" . (int)$data['customer_id'] . "', used_club_point = '" . $data['used_club_point'] . "', created_date = NOW()");
	}

	public function getClubIncome($customer_id) {
		if($customer_id) {
			$sum_sql = "SELECT SUM(income_amount) AS club_income FROM " . DB_PREFIX . "club_income_for_customer CIFC WHERE CIFC.customer_id = " . $customer_id;
			$query_result = $this->db->query($sum_sql);
			return (float)$query_result->row['club_income'];
		} else {
			return 0;
		}
	}

	public function IsClubMember($customer_id) {
		$sql = "SELECT IFNULL(COUNT(customer_id), 0) AS is_club_member FROM " . DB_PREFIX . "club_member_list WHERE customer_id = " . $customer_id;
		$query_result = $this->db->query($sql);
		return (int)$query_result->row['is_club_member'] > 0 ? 1 : 0;
	}

	public function getCustomerRank($customer_id) {
		$sql = "SELECT RML.rank_member_id, RML.customer_id, RML.rank_id, R.rank_code, R.rank_name FROM " . DB_PREFIX . "rank_member_list RML INNER JOIN " . DB_PREFIX . "ranks R ON R.rank_id = RML.rank_id WHERE customer_id = " . $customer_id . " ORDER BY rank_id DESC LIMIT 0, 1";
		$query_result = $this->db->query($sql);
		return $query_result->row;
	}

	public function IsJME($customer_id) {
		$jme_sql = "
		SELECT
			SUM(point_total) AS total_point
		FROM (
			SELECT 
			" . DB_PREFIX . "customer.customer_id,
			" . DB_PREFIX . "customer.reference_id,
			(
				`customer_cumulative_sum_point`(" . DB_PREFIX . "customer.customer_id)
			) AS point_total
			FROM " . DB_PREFIX . "customer WHERE " . DB_PREFIX . "customer.reference_id = ".$customer_id."
		) AS customer_generation_points 
		";

		$query_result = $this->db->query($jme_sql);
		$total_point = (int)$query_result->row['total_point'];
		if($total_point >= 16000) {
			return true;
		} else {
			return false;
		}
	}

	public function getLastRankInfo($customer_id) {
		$rank_sql = "
			SELECT rank_id, total_customer FROM (
				SELECT rank_id, COUNT(" . DB_PREFIX . "customer.customer_id) AS total_customer FROM " . DB_PREFIX . "customer 
				INNER JOIN " . DB_PREFIX . "rank_member_list ON " . DB_PREFIX . "rank_member_list.customer_id = " . DB_PREFIX . "customer.customer_id 
				WHERE reference_id = ".$customer_id." GROUP BY " . DB_PREFIX . "rank_member_list.rank_id
			) Ranks 
			INNER JOIN
			(
				SELECT MAX(rank_id) AS max_rank_id FROM (
					SELECT rank_id, COUNT(" . DB_PREFIX . "customer.customer_id) AS total_customer FROM " . DB_PREFIX . "customer 
					INNER JOIN " . DB_PREFIX . "rank_member_list ON " . DB_PREFIX . "rank_member_list.customer_id = " . DB_PREFIX . "customer.customer_id 
					WHERE reference_id = ".$customer_id." GROUP BY " . DB_PREFIX . "rank_member_list.rank_id
				) AS MaxRanks
			) Ranks2
				ON Ranks.rank_id = Ranks2.max_rank_id
		";

		$query_result = $this->db->query($rank_sql);

		if($query_result->num_rows > 0){
			$rank_info = array(
				'rank_id' => $query_result['rank_id'],
				'total_customer' => $query_result['total_customer']
			);
		} else {
			$rank_info = array(
				'rank_id' => 0,
				'total_customer' => 0
			);
		}

		return $rank_info;
	}

	public function save_customer_rank($customer_id, $rank_id) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "rank_member_list` SET customer_id = '" . (int)$customer_id . "', rank_id = '" . (int)$rank_id . "', created_date = NOW()");
	}

	public function get_ranks() {
		$sql = "SELECT * FROM " . DB_PREFIX . "ranks";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getCustomersByRank($rank_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "rank_member_list WHERE customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "rank_member_list WHERE rank_id != ".$rank_id.")";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function save_customer_royalty_income($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_royalty_income` SET customer_id = '" . (int)$data['customer_id'] . "', income_amount = '" . (float)$data['income_amount'] . "', created_date = NOW()");
	}

	public function getCustomerRoyaltyIncome($customer_id) {
		$sum_sql = "SELECT SUM(income_amount) AS total_royalty_income FROM " . DB_PREFIX . "customer_royalty_income WHERE customer_id = " . $customer_id;
		$query_result = $this->db->query($sum_sql);
		return (float)$query_result->row['total_royalty_income'];
	}

	public function getTeamPointTable($customer_id) {
		$team_point_sql = "
			SELECT 
				point_table.customer_id,
				point_table.firstname,
				point_table.lastname,
				point_table.reference_id,
				point_table.point_total,
				RML.rank_id,
				Ranks.rank_code,
				Ranks.rank_name
			FROM 
			(
				SELECT 
					" . DB_PREFIX . "customer.customer_id,
					" . DB_PREFIX . "customer.firstname,
					" . DB_PREFIX . "customer.lastname,
					" . DB_PREFIX . "customer.reference_id,
					customer_cumulative_sum_point(" . DB_PREFIX . "customer.customer_id) AS point_total
				FROM " . DB_PREFIX . "customer WHERE " . DB_PREFIX . "customer.reference_id = ".$customer_id."
				) AS point_table 
			LEFT JOIN " . DB_PREFIX . "rank_member_list RML ON RML.customer_id = point_table.customer_id
			LEFT JOIN " . DB_PREFIX . "ranks Ranks ON Ranks.rank_id = RML.rank_id
		";

		$query = $this->db->query($team_point_sql);
		return $query->rows;
	}
}