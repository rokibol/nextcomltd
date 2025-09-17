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

		$insert_query = "INSERT INTO " . DB_PREFIX . "customer (reference_id, customer_group_id, store_id, language_id, firstname, lastname, email, telephone, custom_field, salt, password, newsletter, ip, status, date_added, country_id) 
			SELECT '" . (int)$data['reference'] . "', '" . (int)$customer_group_id . "', '" . (int)$this->config->get('config_store_id') . "', '" . (int)$this->config->get('config_language_id') . "', '" . $this->db->escape($data['firstname']) . "', '" . $this->db->escape($data['lastname']) . "', '" . $this->db->escape($data['email']) . "', '" . $this->db->escape($data['telephone']) . "', '" . $this->db->escape(isset($data['custom_field']['account']) ? json_encode($data['custom_field']['account']) : '') . "', '" . $this->db->escape($salt = token(9)) . "', '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "', '" . (isset($data['newsletter']) ? (int)$data['newsletter'] : 0) . "', '" . $this->db->escape($this->request->server['REMOTE_ADDR']) . "', '" . (int)!$customer_group_info['approval'] . "', NOW(), " . (int)$data['country_id'] . "
			FROM DUAL 
			WHERE NOT EXISTS (
			SELECT 1 FROM " . DB_PREFIX . "customer WHERE telephone = '" . $this->db->escape($data['telephone']) . "'
			)
			";
		
		$this->db->query($insert_query);

		$customer_id = $this->db->getLastId();

		if ($customer_group_info['approval']) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_approval` SET customer_id = '" . (int)$customer_id . "', type = 'customer', date_added = NOW()");
		}
		
		return $customer_id;
	}

	public function editCustomer($customer_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', telephone = '" . $this->db->escape($data['telephone']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']['account']) ? json_encode($data['custom_field']['account']) : '') . "', customer_identification_number = '" . $this->db->escape($data['customer_identification_number']) . "', nominee_identification_number = '" . $this->db->escape($data['nominee_identification_number']) . "', nominee_name = '" . $this->db->escape($data['nominee_name']) . "', nominee_relation = '" . $this->db->escape($data['nominee_relation']) . "' WHERE customer_id = '" . (int)$customer_id . "'");
	}

	public function editPassword($email, $password) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($password)))) . "', code = '' WHERE LOWER(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");
	}

	public function editPasswordById($customer_id, $password) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($password)))) . "', code = '' WHERE customer_id = '" . $this->db->escape($customer_id) . "'");
	}

	public function editAddressId($customer_id, $address_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET address_id = '" . (int)$address_id . "' WHERE customer_id = '" . (int)$customer_id . "'");
	}
	
	public function editCode($email, $code) {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer` SET code = '" . $this->db->escape($code) . "' WHERE LCASE(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");
	}

	public function editCodeByOTP($customer_id, $code) {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer` SET code = '" . $this->db->escape($code) . "' WHERE customer_id = '" . $this->db->escape(utf8_strtolower($customer_id)) . "'");
	}

	public function editNewsletter($newsletter) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET newsletter = '" . (int)$newsletter . "' WHERE customer_id = '" . (int)$this->customer->getId() . "'");
	}

	public function getCustomer($customer_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer INNER JOIN " . DB_PREFIX . "country CO ON CO.country_id = " . DB_PREFIX . "customer.country_id WHERE customer_id = '" . (int)$customer_id . "'");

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

	public function getTotalCustomersByCustomerIdentificationNumber($code) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE LOWER(customer_identification_number) = '" . $this->db->escape(utf8_strtolower($code)) . "'");

		return $query->row['total'];
	}

	public function getTotalCustomersByNomineeIdentificationNumber($code) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE LOWER(nominee_identification_number) = '" . $this->db->escape(utf8_strtolower($code)) . "'");

		return $query->row['total'];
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
		if($customer_id)
		{
			$query = $this->db->query("SELECT `customer_id`, `reference_id`, `customer_group_id`, `store_id`, `language_id`, `firstname`, `lastname`, `telephone` FROM `" . DB_PREFIX . "customer` WHERE `reference_id` = " . $this->db->escape($customer_id) . " AND status = 1");

			return $query->rows;
		}
	}

	public function getTeamMemberBySearchKeywords($customer_id, $keywords) {
		if($customer_id) {
			$cte_query = "
				WITH RECURSIVE tree_path (customer_id, reference_id, customer_name, team, customer_group_id, status, telephone, path) AS
				(
					SELECT customer_id, reference_id, CONCAT(firstname, ' ' , lastname) AS customer_name, 0 as team, customer_group_id, status, telephone, CAST(customer_id AS CHAR(200)) AS path
					FROM btc_customer
					WHERE customer_id = " . $this->db->escape($customer_id) . " AND customer_group_id = 1 AND status = 1 
				UNION 
					SELECT c.customer_id, c.reference_id, CONCAT(c.firstname, ' ' , c.lastname) AS customer_name, tp.team + 1, tp.customer_group_id, tp.status, c.telephone, CASE WHEN  c.customer_id not in (select reference_id from btc_customer) THEN CONCAT(tp.path) ELSE  CONCAT(tp.path,',', c.customer_id) END as path
					FROM tree_path AS tp JOIN btc_customer AS c
					ON tp.customer_id = c.reference_id
					WHERE tp.team + 1 <= 30 AND tp.customer_group_id = 1 AND tp.status = 1
				)
				SELECT customer_id, reference_id, TRIM(customer_name) AS customer_name, team, telephone, CONCAT(path,',',customer_id) AS path FROM tree_path WHERE customer_id = '".$this->db->escape($keywords)."' ";

			$query = $this->db->query($cte_query);

			if(count($query->rows) > 0) {
				$team_data = $query->rows[0];
				$customer_path = $team_data['path'];
				
				$path_query = "SELECT customer_id,  reference_id, CONCAT('(', customer_id, ') ', firstname, ' ', lastname, ' (', telephone, ')') AS customer_name FROM btc_customer WHERE customer_id IN (".$this->db->escape($customer_path).")";
				$path_query_result = $this->db->query($path_query);
				return $path_query_result->rows;
			} else {
				return null;
			}
		} else {
			return null;
		}
	}

	public function getCustomerReverseGeneration($customer_id, $generation_limit = 30)
	{
		if($customer_id) {
			$cte_query = "
				WITH RECURSIVE generation AS ( 
					SELECT customer_id, 
						firstname, 
						lastname,
						reference_id,
						0 as level 
					FROM " . DB_PREFIX . "customer
					WHERE customer_id = '".$this->db->escape($customer_id)."'
				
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
				WHERE generation.customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "customer_black_list)
			";
			$query_result = $this->db->query($cte_query);
			return $query_result->rows;
		} else {
			return 0;
		}
	}

	public function getTeam($customer_id) {
		if($customer_id) {
			$cte_query = "
				WITH RECURSIVE tree_path (customer_id, reference_id, customer_name, team, customer_group_id, status, telephone) AS
				(
					SELECT customer_id, reference_id, CONCAT(firstname, ' ' , lastname) AS customer_name, 0 as team, customer_group_id, status, telephone
					FROM " . DB_PREFIX . "customer
					WHERE customer_id = " . $this->db->escape($customer_id) . " AND customer_group_id = 1 AND status = 1 
				UNION 
					SELECT c.customer_id, c.reference_id, CONCAT(c.firstname, ' ' , c.lastname) AS customer_name, tp.team + 1, tp.customer_group_id, tp.status, c.telephone
					FROM tree_path AS tp JOIN " . DB_PREFIX . "customer AS c ON tp.customer_id = c.reference_id WHERE tp.team + 1 <= 30 AND tp.customer_group_id = 1 AND tp.status = 1 
				) SELECT customer_id, reference_id, TRIM(customer_name) AS customer_name, team, telephone FROM tree_path ";

			$query = $this->db->query($cte_query);
			return $query->rows;
		} else {
			return 0;
		}
	}

	public function getTeamSummery($customer_id) {
		if($customer_id) {
			$cte_query = "
				SELECT team, COUNT(customer_id) AS total_member
				FROM 
				(
					WITH RECURSIVE tree_path (customer_id, reference_id, customer_name, team, customer_group_id, status, telephone) AS
					(
					SELECT customer_id, reference_id, CONCAT(firstname, ' ' , lastname) AS customer_name, 0 as team, customer_group_id, status, telephone
						FROM " . DB_PREFIX . "customer
						WHERE customer_id = " . $this->db->escape($customer_id) . " AND customer_group_id = 1 AND status = 1 -- the tree node
					UNION ALL 
					SELECT c.customer_id, c.reference_id, CONCAT(c.firstname, ' ' , c.lastname) AS customer_name, tp.team + 1, c.customer_group_id, c.status, c.telephone
						FROM tree_path AS tp JOIN " . DB_PREFIX . "customer AS c
						ON tp.customer_id = c.reference_id
						WHERE tp.team + 1 <= 30 AND tp.customer_group_id = 1 AND tp.status = 1
					)
					SELECT customer_id, reference_id, customer_name, team, telephone FROM tree_path
				) AS generation_tree 
				WHERE generation_tree.team > 0 
				GROUP BY generation_tree.team 
				ORDER BY team
			";
			$query = $this->db->query($cte_query);
			return $query->rows;
		} else {
			return 0;
		}
	}

	public function getTeamRankAcheiverData($customer_id) {
		if($customer_id) {
			$sql = "
				SELECT rank_id, COUNT(customer_id) AS total_rank_acheiver
					FROM (
						WITH RECURSIVE tree_path (customer_id, reference_id, customer_name, team, customer_group_id, status, telephone) AS
							(
								SELECT customer_id, reference_id, CONCAT(firstname, ' ' , lastname) AS customer_name, 0 as team, customer_group_id, status, telephone
								FROM btc_customer
								WHERE customer_id = ".$this->db->escape($customer_id)." AND customer_group_id = 1 AND status = 1 
							UNION 
								SELECT c.customer_id, c.reference_id, CONCAT(c.firstname, ' ' , c.lastname) AS customer_name, tp.team + 1, tp.customer_group_id, tp.status, c.telephone
								FROM tree_path AS tp JOIN btc_customer AS c
								ON tp.customer_id = c.reference_id
								WHERE tp.team + 1 <= 30 AND tp.customer_group_id = 1 AND tp.status = 1
							)
							SELECT 
								tree_path.customer_id, 
								tree_path.reference_id, 
								TRIM(tree_path.customer_name) AS customer_name, 
								tree_path.team, 
								tree_path.telephone, 
								RML.rank_id
							FROM tree_path
							INNER JOIN btc_rank_member_list AS RML ON RML.customer_id = tree_path.customer_id 
							WHERE RML.customer_id IS NOT NULL 
						) AS team_ranks GROUP BY team_ranks.rank_id ORDER BY team_ranks.rank_id DESC LIMIT 0, 1
			";
			
			$query = $this->db->query($sql);
			return $query->row;
		} else {
			return null;
		}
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

	public function updateTeamLinkRankId($record_id, $rank_id) {
		if($record_id && $rank_id) {
			$this->db->query("UPDATE btc_team_point_record SET link_rank_id = " . $this->db->escape($rank_id) . " WHERE record_id = " . $this->db->escape($record_id));
		}
	}

	public function getTeamTotalSameRankAcheived($customer_id, $rank_id) {
		if($customer_id && $rank_id) {
			$sql = "SELECT COUNT(record_id) AS total_rank_acheiver FROM btc_team_point_record WHERE team_owner_customer_id = ".$this->db->escape($customer_id)." AND link_rank_id >= " . $this->db->escape($rank_id);
			$query = $this->db->query($sql);
			return $query->row;
		} else {
			return null;
		}
	}

	public function getGenerationDistributionChart()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "generation_distribution_chart";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getGenerationEarningTotal($customer_id)
	{
		if($customer_id) {
			$sum_sql = "
				SELECT IFNULL(ROUND(SUM(generation_income_sum), 2), 0) AS balance FROM (
					SELECT ROUND(SUM(ICGR.income_amount), 2) AS generation_income_sum FROM " . DB_PREFIX . "income_customer_generation_record ICGR WHERE ICGR.customer_id = ".$customer_id."
				) AS IncomeBalance
			";
			
			$query_result = $this->db->query($sum_sql);
			return $query_result->row['balance'];
		} else {
			return 0;
		}
	}

	public function getSubordinateTeamMemberSameRanksCount($customer_id, $rank_id) {
		if($customer_id) {
			$sql = "
			SELECT COUNT(customer_id) AS total FROM (
				WITH RECURSIVE tree_path (customer_id, reference_id, customer_name, team, customer_group_id, status, telephone) AS
				(
					SELECT customer_id, reference_id, CONCAT(firstname, ' ' , lastname) AS customer_name, 0 as team, customer_group_id, status, telephone
					FROM btc_customer
					WHERE customer_id = 12 AND customer_group_id = 1 AND status = 1 
				UNION 
					SELECT c.customer_id, c.reference_id, CONCAT(c.firstname, ' ' , c.lastname) AS customer_name, tp.team + 1, tp.customer_group_id, tp.status, c.telephone
					FROM tree_path AS tp JOIN btc_customer AS c
					ON tp.customer_id = c.reference_id
					WHERE tp.team + 1 <= 30 AND tp.customer_group_id = 1 AND tp.status = 1
				)
				SELECT tree_path.customer_id, tree_path.reference_id, TRIM(tree_path.customer_name) AS customer_name, tree_path.team, tree_path.telephone, RML.rank_id FROM tree_path
				INNER JOIN btc_rank_member_list RML ON RML.customer_id = tree_path.customer_id
				) AS team_ranks WHERE team_ranks.customer_id != 12 AND team_ranks.rank_id = 10
			";

			$query_result = $this->db->query($sql);
			return $query_result->row['total'];
		} else {
			return 0;
		}
	}

	public function getPointEarningTotal($customer_id)
	{
		$sum_sql = "
		SELECT SUM(total_earned_point) AS total_earned_point 
			FROM (
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "shop_keeper_transactions SKT WHERE SKT.customer_id = '".$this->db->escape($customer_id)."' 
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.customer_id = '".$this->db->escape($customer_id)."' 
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(reference_earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.introducer_customer_id = '".$this->db->escape($customer_id)."'
					UNION 
					SELECT IFNULL(SUM(earned_point), 0) AS total_earned_point FROM " . DB_PREFIX . "shop_keeper_transactions_reference SKTR WHERE SKTR.customer_id = '".$this->db->escape($customer_id)."' 
					UNION 
					SELECT 0 - IFNULL(SUM(used_club_point), 0) AS total_earned_point FROM " . DB_PREFIX . "customer_used_club_point CUCP WHERE CUCP.customer_id = '".$this->db->escape($customer_id)."' 
			) AS CustomerEarnedPoint
		";
		$query_result = $this->db->query($sum_sql);
		return (float)$query_result->row['total_earned_point'];
	}

	public function getCustomerTempPoint($customer_id) {
		$sum_sql = "
		SELECT total_point FROM " . DB_PREFIX . "customer_temp_point WHERE customer_id = " . $customer_id;
		$query_result = $this->db->query($sum_sql);
		return (float)$query_result->row['total_point'];
	}

	public function isSpecialClubMember($customer_id) {
		$sum_sql = "
		SELECT customer_id FROM " . DB_PREFIX . "customer_temp_point WHERE customer_id = " . $customer_id;
		$query_result = $this->db->query($sum_sql);
		$is_exists = (int)$query_result->row['customer_id'];
		if($is_exists > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function emailExistsForAnotherCustomer($customer_id, $email) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE email = '" . $email . "' AND customer_id != " . $this->db->escape($customer_id));
		if ($query->row['total'] > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function getPointTotal($customer_id)
	{
		if($customer_id) {
			$sum_sql = "SELECT earned_point_summery AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery WHERE customer_id = " . $customer_id;
			$query_result = $this->db->query($sum_sql);
			return (float)$query_result->row['total_point'];
		} else {
			return 0;
		}
	}

	public function addUsedClubPoint($data = array())
	{
		$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_used_club_point` SET customer_id = '" . (int)$data['customer_id'] . "', used_club_point = '" . $data['used_club_point'] . "', created_date = NOW()");
	}

	public function removeTemporaryCustomerPoint($customer_id) {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer_temp_point` SET total_point = '0', created_date = NOW() WHERE customer_id = '" . (int)$customer_id . "'");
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
	    if($customer_id) {
    		$sql = "SELECT IFNULL(COUNT(customer_id), 0) AS is_club_member FROM " . DB_PREFIX . "club_member_list WHERE customer_id = " . $customer_id;
    		$query_result = $this->db->query($sql);
    		return (int)$query_result->row['is_club_member'] > 0 ? 1 : 0;
	    } else {
	        return 0;
	    }
	}

	public function getCustomerRank($customer_id) {
	    if($customer_id) {
    		$sql = "SELECT RML.rank_member_id, RML.customer_id, RML.rank_id, R.rank_code, R.rank_name, R.badge FROM " . DB_PREFIX . "rank_member_list RML INNER JOIN " . DB_PREFIX . "ranks R ON R.rank_id = RML.rank_id WHERE customer_id = " . $customer_id . " ORDER BY rank_id DESC LIMIT 0, 1";
    		
    		$query_result = $this->db->query($sql);
    		return $query_result->row;
	    } else {
	        return 0;
	    }
	}

	public function IsJME($customer_id) {
	    if($customer_id) {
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
	    } else {
	        return false;
	    }
	}

	public function IsJMEExists($customer_id) {
		$jme_sql = "SELECT * FROM " . DB_PREFIX . "rank_member_list WHERE rank_id = 1 AND customer_id = " . $customer_id;
		$query_result = $this->db->query($jme_sql);
		if(count($query_result->rows)) {
			return true;
		} else {
			return false;
		}
	}

	public function getLastRankInfo($customer_id) {
		if($customer_id) {
			$rank_sql = "SELECT * FROM " . DB_PREFIX . "rank_member_list RML INNER JOIN btc_ranks R ON R.rank_id = RML.rank_id WHERE RML.customer_id = " . $this->db->escape($customer_id);
			$query_result = $this->db->query($rank_sql);

			return $query_result->row;
		}
	}

	public function getNextRankInfo($current_rank_id) {
		if($current_rank_id >= 0) {
			$sql = "SELECT * FROM " . DB_PREFIX . "ranks WHERE rank_id > " . (int)$current_rank_id . " ORDER BY rank_id ASC LIMIT 1";
			$query_result = $this->db->query($sql);

			return $query_result->row;
		}
	}

	public function save_customer_rank($customer_id, $rank_id) {
		if($customer_id && $rank_id) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "rank_member_list (
				customer_id, rank_id, created_date
			) SELECT 
				'" . (int)$customer_id . "', 
				'" . (int)$rank_id . "',
				NOW()
			FROM " . DB_PREFIX . "rank_member_list
			WHERE NOT EXISTS (
				SELECT 1
				FROM " . DB_PREFIX . "rank_member_list
				WHERE 
				customer_id = '" . (int)$customer_id . "' AND rank_id = '" . (int)$rank_id . "'
				LIMIT 1
			) LIMIT 1");
		}
	}

	public function update_customer_rank($customer_id, $rank_id) {
		if($customer_id && $rank_id) {
			$sql = "UPDATE btc_rank_member_list SET rank_id = ".$this->db->escape($rank_id)." WHERE customer_id = " . $this->db->escape($customer_id);
			$this->db->query($sql);
		}
	}

	public function get_ranks() {
		$sql = "SELECT * FROM " . DB_PREFIX . "ranks";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getCustomersByRank($rank_id) {
		if($rank_id) {
			$sql = "SELECT * FROM " . DB_PREFIX . "rank_member_list WHERE customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "rank_member_list WHERE rank_id != ".$rank_id.") AND customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "customer_black_list)";
			$query = $this->db->query($sql);
			return $query->rows;
		}
	}

	public function save_customer_royalty_income($data) {
		
		$query_result = $this->db->query("select COUNT(customer_id) AS total_customer from btc_customer_royalty_income WHERE customer_id = " . (int)$data['customer_id']);
		$total_customer = (int)$query_result->row['total_customer'];
		if($total_customer == 0) {
			$sql = "INSERT INTO btc_customer_royalty_income (customer_id, income_amount, created_date) VALUES (".(int)$data['customer_id'].",".(float)$data['income_amount'].", NOW())";
		} else {
			$sql = "UPDATE btc_customer_royalty_income SET income_amount = income_amount + ".(float)$data['income_amount'].", created_date = NOW() WHERE customer_id = " . (int)$data['customer_id'];
		}
		
		$this->db->query($sql);
	}

	public function save_customer_royalty_income_bulk($official_amount, $rank_id) {
		
		$this->SaveNewMemberForRoyalty();

		$query_result = $this->db->query("SELECT COUNT(rank_member_id) AS total_customer FROM btc_rank_member_list WHERE rank_id = " . (int)$rank_id);
		$total_customer = (int)$query_result->row['total_customer'];

		if($total_customer > 0) {
			$insert_temp = "
				INSERT INTO btc_customer_royalty_income_temp (customer_id, income_amount, created_date)
					SELECT 
						RML.customer_id,
					((" . $official_amount . " * (R.rank_value * 100)) / 100) / " . $total_customer . " AS royalty,
					NOW()
					FROM btc_rank_member_list RML 
					LEFT JOIN btc_ranks R ON RML.rank_id = R.rank_id
					WHERE R.rank_id = 
			" . $rank_id;
			$this->db->query($insert_temp);

			$bulk_update_royalty_sql = "
				UPDATE btc_customer_royalty_income CRI
				JOIN btc_customer_royalty_income_temp CRIT ON CRI.customer_id = CRIT.customer_id
				SET CRI.income_amount = CRI.income_amount + CRIT.income_amount, CRI.created_date = NOW();
			";
			$this->db->query($bulk_update_royalty_sql);

			$truncate_temp = "TRUNCATE TABLE btc_customer_royalty_income_temp";
			$this->db->query($truncate_temp);
		}
	}

	public function SaveNewMemberForRoyalty() {
		$sql = "
			INSERT INTO btc_customer_royalty_income (customer_id, income_amount, created_date) 
			SELECT rml.customer_id, 0, NOW()
			FROM btc_rank_member_list rml
			LEFT JOIN btc_customer_royalty_income cri ON rml.customer_id = cri.customer_id
			WHERE cri.customer_id IS NULL
		";
		$this->db->query($sql);
	}

	public function MakeRoyaltyTableUnique() {
		$query_result = $this->db->query("select COUNT(CONSTRAINT_NAME) AS total_unique from information_schema.TABLE_CONSTRAINTS where constraint_type = 'UNIQUE' AND table_name = 'btc_customer_royalty_income'");
		$total_unique = (int)$query_result->row['total_unique'];
		if($total_unique == 0) {
			//Make it unique
			$this->db->query("
				CREATE TABLE IF NOT EXISTS `btc_customer_royalty_income_temp` (
					`customer_royalty_income_id` int NOT NULL AUTO_INCREMENT,
					`customer_id` int DEFAULT NULL,
					`income_amount` float DEFAULT NULL,
					`created_date` datetime DEFAULT NULL,
					PRIMARY KEY (`customer_royalty_income_id`)
				) ENGINE=InnoDB AUTO_INCREMENT=2249983 DEFAULT CHARSET=utf8mb3
			");

			$this->db->query("
				INSERT INTO btc_customer_royalty_income_temp (customer_id, income_amount, created_date) 
				SELECT customer_id, SUM(income_amount), NOW() FROM btc_customer_royalty_income GROUP BY customer_id
			");

			$this->db->query("TRUNCATE TABLE btc_customer_royalty_income");

			$this->db->query("INSERT INTO btc_customer_royalty_income (customer_id, income_amount, created_date) SELECT customer_id, income_amount, NOW() FROM btc_customer_royalty_income_temp");

			$this->db->query("ALTER TABLE `btc_customer_royalty_income` ADD UNIQUE INDEX `customer_id_UNIQUE` (`customer_id` ASC) VISIBLE");
		}
	}

	public function getCustomerRoyaltyIncome($customer_id) {
		if($customer_id) {
			$sum_sql = "SELECT SUM(income_amount) AS total_royalty_income FROM " . DB_PREFIX . "customer_royalty_income WHERE customer_id = " . $this->db->escape($customer_id);
			$query_result = $this->db->query($sum_sql);
			return (float)$query_result->row['total_royalty_income'];
		} else {
			return 0;
		}
	}

	public function getCustomerReferralIncome($customer_id) {
		if($customer_id) {
			$sum_sql = "
				SELECT SUM(total_referral_income) AS total_referral_income FROM (
					SELECT SUM(income_amount) AS total_referral_income FROM " . DB_PREFIX . "income_shopper_introducer_customer_record WHERE introducer_customer_id = ".$this->db->escape($customer_id)."
					UNION ALL
					SELECT SUM(income_amount) AS total_referral_income FROM " . DB_PREFIX . "income_branch_introducer_customer_record WHERE introducer_customer_id = ".$this->db->escape($customer_id)."
				) AS income_introducer_sum
			";
			$query_result = $this->db->query($sum_sql);
			return (float)$query_result->row['total_referral_income'];
		} else {
			return 0;
		}
	}

	public function getDeniedReturnAmount($customer_id) {
		if($customer_id) {
			if($customer_id != '') {
				$sum_sql = "
					SELECT SUM(withdraw_amount) AS denied_amount FROM (
						SELECT IFNULL(SUM(withdraw_amount), 0) AS withdraw_amount FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WHERE customer_id = " . $this->db->escape($customer_id) . " AND is_approved = 2
						UNION ALL
						SELECT IFNULL(SUM(withdraw_amount), 0) AS withdraw_amount FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WHERE customer_id = " . $this->db->escape($customer_id) . " AND is_approved = 2
					) AS denied_amount
				";
				
				$query_result = $this->db->query($sum_sql);
				return (float)$query_result->row['denied_amount'];
			} else {
				return 0;
			}
		} else {
			return 0;
		}
	}

	public function getTeamPointTable($customer_id) {
		if($customer_id)
		{
			$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "team_point_record WHERE team_owner_customer_id = '" . $this->db->escape($customer_id) . "'");

			//If team record not exists by the team owner
			if($query->row['total'] > 0) {
				$team_point_sql = "
					SELECT 
						PR.record_id,
						PR.team_owner_customer_id AS reference_id,
						PR.team_member_customer_id AS customer_id,
						C.firstname,
						C.lastname,
						PR.rank_id,
						PR.rank_code,
						PR.total_point
					FROM " . DB_PREFIX . "team_point_record PR 
					INNER JOIN " . DB_PREFIX . "customer C ON C.customer_id = PR.team_member_customer_id 
					LEFT JOIN " . DB_PREFIX . "ranks Ranks ON Ranks.rank_id = PR.rank_id 
					WHERE PR.team_owner_customer_id = ".$this->db->escape($customer_id)."";

				$query = $this->db->query($team_point_sql);
				return $query->rows;
			}
			else {
				$team_point_sql = "
					SELECT 
						point_table.customer_id,
						point_table.firstname,
						point_table.lastname,
						point_table.reference_id,
						point_table.total_point,
						IFNULL(RML.rank_id, 0) AS rank_id,
						IFNULL(Ranks.rank_code, '') AS rank_code,
						IFNULL(Ranks.rank_name, '') AS rank_name
					FROM 
					(
						SELECT 
							" . DB_PREFIX . "customer.customer_id,
							" . DB_PREFIX . "customer.firstname,
							" . DB_PREFIX . "customer.lastname,
							" . DB_PREFIX . "customer.reference_id,
							0.0 AS total_point
						FROM " . DB_PREFIX . "customer WHERE " . DB_PREFIX . "customer.reference_id = ".$this->db->escape($customer_id)."
						) AS point_table 
					LEFT JOIN " . DB_PREFIX . "rank_member_list RML ON RML.customer_id = point_table.customer_id
					LEFT JOIN " . DB_PREFIX . "ranks Ranks ON Ranks.rank_id = RML.rank_id
				";

				$query = $this->db->query($team_point_sql);
				return $query->rows;
			}
		}
	}

	public function saveTeamToTemporaryTable($team_leader_customer_id) {
		if($team_leader_customer_id) {
			$this->db->query("DELETE FROM " . DB_PREFIX . "team_point_record_temporary_for_team_refresh WHERE team_owner_customer_id = " . $this->db->escape($team_leader_customer_id));

			$sql_copy_data = "
				INSERT INTO " . DB_PREFIX . "team_point_record_temporary_for_team_refresh (
					team_owner_customer_id,
					team_member_customer_id,
					rank_id,
					total_point,
					rank_code
				) SELECT 
					team_owner_customer_id,
					team_member_customer_id,
					rank_id,
					total_point,
					rank_code
				FROM " . DB_PREFIX . "team_point_record WHERE " . DB_PREFIX . "team_point_record.team_owner_customer_id = " . $this->db->escape($team_leader_customer_id);
			
			$this->db->query($sql_copy_data);

			$this->db->query("DELETE FROM " . DB_PREFIX . "team_point_record WHERE team_owner_customer_id = " . $this->db->escape($team_leader_customer_id));
		}
	}

	public function getRefreshedTeamPointTable($customer_id) {
		if($customer_id) {
			$sql_refresh_team = "
			UPDATE " . DB_PREFIX . "team_point_record BT 
				INNER JOIN " . DB_PREFIX . "team_point_record_temporary_for_team_refresh TT ON BT.team_owner_customer_id = TT.team_owner_customer_id AND BT.team_member_customer_id = TT.team_member_customer_id
			SET BT.rank_id = TT.rank_id, BT.total_point = TT.total_point, BT.rank_code = TT.rank_code
			WHERE BT.team_owner_customer_id = " . $this->db->escape($customer_id);

			$this->db->query($sql_refresh_team);

			//Delete the temporarrily saved data.
			$this->db->query("DELETE FROM " . DB_PREFIX . "team_point_record_temporary_for_team_refresh WHERE team_owner_customer_id = " . $this->db->escape($customer_id));
		}
	}

	public function getTeamMemberUpdatePoint($customer_id) {
		if($customer_id) {
			$sql = "SELECT customer_cumulative_sum_point(".$this->db->escape($customer_id).") AS total_point";
			
			$query = $this->db->query($sql);
			return $query->row['total_point'];
		}
	}

	public function updateTeamMemberPointRecord($record_id, $total_point) {
		if($record_id && $total_point) {
			$sql = "UPDATE " . DB_PREFIX . "team_point_record SET total_point = ".$this->db->escape($total_point)." WHERE record_id = " . $this->db->escape($record_id);
			$this->db->query($sql);
		}
	}

	public function updateTeamMemberRankRecord($record_id, $rank_id, $rank_code) {
		if($record_id && $rank_id && $rank_code) {
			$sql = "UPDATE " . DB_PREFIX . "team_point_record SET rank_id = ".$this->db->escape($rank_id).", rank_code = '".$this->db->escape($rank_code)."' WHERE record_id = " . $this->db->escape($record_id);
			$this->db->query($sql);
		}
	}

	public function getTeamPointRecordSummery($team_owner_customer_id) {
		if($team_owner_customer_id) {
			$sql = "SELECT team_owner_customer_id, SUM(total_point) AS total_team_point, ((SELECT COUNT(rank_id) FROM btc_team_point_record WHERE rank_id >= 1 AND team_owner_customer_id = ".(int)$team_owner_customer_id.") * 4000) AS rank_point FROM " . DB_PREFIX . "team_point_record WHERE team_owner_customer_id = ".(int)$team_owner_customer_id." AND rank_id <= 0 GROUP BY team_owner_customer_id";
			$query = $this->db->query($sql);
			return $query->row['total_team_point'] + $query->row['rank_point'];
		}
	}

	public function insert_team_point_record($data, $team_owner_id) {
		if(count($data) > 0) {
			$insert_query = "INSERT INTO " . DB_PREFIX . "team_point_record (team_owner_customer_id, team_member_customer_id, rank_id, rank_code, total_point) VALUES ";
			foreach($data as $team_data) {
				
				$insert_query .= "(".$this->db->escape($team_data['reference_id']).", " . $this->db->escape($team_data['customer_id']) . ", " . $this->db->escape($team_data['rank_id']) . ", '" . $this->db->escape($team_data['rank_code']) . "', 0.0),";
			}
			$insert_query = rtrim($insert_query, ",");
			$insert_query .= ";";

			$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "team_point_record WHERE team_owner_customer_id = '" . $this->db->escape($team_owner_id) . "'");

			//If team record not exists by the team owner
			if((int)$query->row['total'] <= 0) {
				$this->db->query($insert_query);
			}
		}
	}

	public function getClubList($customer_id) {
		if($customer_id) {
			$club_sql = "
			SELECT 
				id,
				club_bonus_fund_id,
				created_date,
				club_serial
			FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = 1 AND customer_id_as_club_member_id = " . $customer_id;
			$query = $this->db->query($club_sql);
			return $query->rows;
		}
	}

	public function getClubWithdrawReport($customer_id, $club_tree_id) {
		if($customer_id) {
			$sql = "
			WITH RECURSIVE tree_chain AS (
				SELECT tree_base.id, tree_base.club_bonus_fund_id, tree_base.customer_id_as_club_member_id, tree_base.club_tree_chain_parent_id FROM " . DB_PREFIX . "club_member_tree tree_base 
					WHERE tree_base.parent_id > 0 AND tree_base.club_bonus_fund_id = 1 
					AND tree_base.club_tree_chain_parent_id = 0 
					AND tree_base.customer_id_as_club_member_id = ".$customer_id." 
					AND tree_base.id = ".$club_tree_id."
				UNION ALL 
				SELECT tree.id, tree.club_bonus_fund_id, tree.customer_id_as_club_member_id, tree.club_tree_chain_parent_id FROM " . DB_PREFIX . "club_member_tree tree 
				INNER JOIN tree_chain ON tree_chain.id = tree.club_tree_chain_parent_id
			) SELECT tree_chain.id, tree_chain.club_bonus_fund_id, tree_chain.club_tree_chain_parent_id, tree_chain.customer_id_as_club_member_id, depo.id, depo.deposit_amount, withdrawable.id, IF(ISNULL(withdrawable.id), 'PROCESSING', 'COMPLETED') AS withdraw_status, IF(ISNULL(withdrawable.id), '', withdrawable.withdraw_date) AS withdraw_date FROM tree_chain 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_deposit depo ON depo.customer_id = tree_chain.customer_id_as_club_member_id AND depo.club_member_tree_id = tree_chain.id 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_withdrawable withdrawable ON withdrawable.customer_id = tree_chain.customer_id_as_club_member_id AND withdrawable.club_member_tree_id = tree_chain.id 	
			ORDER BY tree_chain.club_bonus_fund_id ASC, tree_chain.id ASC
			";
			
			$query = $this->db->query($sql);
			return $query->rows;
		}
	}

	public function getTotalCustomersByPhone($telephone) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE telephone = '" . $this->db->escape($telephone) . "'");

		return $query->row['total'];
	}

	public function getCustomerByPhone($telephone) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer WHERE telephone = '" . $this->db->escape($telephone) . "'");
		return $query->row;
	}

	public function OTP_Sending_Test() {
		$telephone = '01775141572';

		//if(empty($json['error'])){

			$otpcode = rand(100000,999999);
			
			$find = array(
				'{code}'
			);

			$replace = array(
				'code' => $otpcode
			);

			$mobilemessage = str_replace('+',' ',urlencode(trim(str_replace($find, $replace, 'TEST OTP'))));
			$mobilemessage = str_replace(' ',' ',$mobilemessage);

			if(!empty($mobilemessage)){
				$sms_data = array(
					'telephone' 	=> $telephone,
					'message' 		=> $mobilemessage,
				);

				$this->load->model('extension/beetcsms/beetcsms');
				$this->model_extension_beetcsms_beetcsms->sendSms($sms_data);

				$data_sms_log = array();
				$data_sms_log['telephone'] = $telephone;
				$data_sms_log['sms_details'] = $mobilemessage;
				$data_sms_log['cost'] = '.22';
				
				$this->load->model('extension/beetcsms/beetcsmslog');
				$this->model_extension_beetcsms_beetcsmslog->save_withdraw_otp_log($data_sms_log);
			}

			$this->session->data['otpcode'] = $otpcode;
			$this->session->data['customernumber'] = $telephone;
			$this->session->data['otp_time'] = date('y-m-d h:i:s');
			
			$number = $telephone;
			$mask_number =  str_repeat("*", strlen($number)-4) . substr($number, -4);
			$json['tele'] = $mask_number;
			$json['otpcode'] = $otpcode;
			$json['success'] = 'Success';
		//}
	}
}