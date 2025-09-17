<?php
class ModelAccountShooper extends Model {
	public function addShooper($data) {
		
		//$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_register_request SET reference_customer_id = ".(int)$data['reference_customer_id'].", introducer_customer_id = ".(int)$data['introducer_customer_id'].", requested_branch_id = ".(int)$data['company_branch_id'].", shop_name = '" . $this->db->escape($data['shop_name']) . "', owner_name = '" . $this->db->escape($data['owner_name']) . "', nid_number = '" . $this->db->escape($data['nid_number']) . "', firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', mobile_number = '" . $this->db->escape($data['telephone']) . "', salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "', ip = '" . $this->db->escape($this->request->server['REMOTE_ADDR']) . "', status = '0', date_added = NOW(), is_deleted = 0");

		$name = $data['owner_name'];

		$parts = explode(" ", $name);
		if(count($parts) > 1) {
			$lastname = array_pop($parts);
			$firstname = implode(" ", $parts);
		}
		else {
			$firstname = $name;
			$lastname = " ";
		}

		$insert_query = "
		INSERT INTO " . DB_PREFIX . "shop_keeper_register_request (
			reference_customer_id, 
			introducer_customer_id, 
			requested_branch_id, 
			shop_name,
			owner_name,
			nid_number,
			firstname, 
			lastname, 
			email, 
			mobile_number,
			shop_area_zone_id,
			salt, 
			password, 
			ip, 
			status, 
			date_added, 
			is_deleted
		)
		SELECT 
			" . (int)$data['reference_customer_id'] . ",
			" . (int)$data['introducer_customer_id'] . ",
			" . (int)$data['company_branch_id'] . ",
			'" . $this->db->escape($data['shop_name']) . "',
			'" . $this->db->escape($data['owner_name']) . "',
			'" . $this->db->escape($data['nid_number']) . "',
			'" . $this->db->escape($firstname) . "',
			'" . $this->db->escape($lastname) . "',
			'" . $this->db->escape($data['email']) . "',
			'" . $this->db->escape($data['telephone']) . "',
			'" . $this->db->escape($data['hidden_shop_area_id']) . "',
			'" . $this->db->escape($salt = token(9)) . "',
			'" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "',
			'" . $this->db->escape($this->request->server['REMOTE_ADDR']) . "',
			'0',
			NOW(),
			0
		FROM DUAL WHERE NOT EXISTS (
			SELECT 1 FROM " . DB_PREFIX . "shop_keeper_register_request WHERE mobile_number = '" . $this->db->escape($data['telephone']) . "'
		)
		";
		
		$this->db->query($insert_query);
		
		$customer_id = $this->db->getLastId();

		$calculation_type_id = (int)$data['calculation_type_id'];
		if($calculation_type_id == 2) {
			$calculation_amount = 0;
		} else {
			$calculation_amount = (float)$data['calculation_amount'];
		}

		//$this->approve_request($customer_id, $calculation_type_id, $calculation_amount);
		
		return $customer_id;
	}

	public function getShooper($shop_keeper_id) {
		$sql = "
			SELECT
				SKRR.shop_keeper_id, SKRR.reference_customer_id, SKRR.introducer_customer_id, SKRR.introducer_customer_id, SKRR.shop_name, SKRR.owner_name, SKRR.mobile_number, SKRR.nid_number, SKRR.requested_branch_id, B.branch_name, SKRR.calculation_type_id, CT.calculation_type, SKRR.calculation_amount, SKRR.created_by, SKRR.created_date, SKRR.updated_by, SKRR.updated_date,
				SKRR.firstname, SKRR.lastname, SKRR.email, SKRR.mobile_number,
				SKRR.is_approved,
				SKRR.shop_category_id,
				SKRR.shop_area_zone_id
			FROM " . DB_PREFIX . "shop_keeper_register_request SKRR 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = SKRR.requested_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "calculation_types CT ON CT.calculation_type_id = SKRR.calculation_type_id
			LEFT JOIN " . DB_PREFIX . "shop_keeper_customer_mapping SKCM ON SKCM.shop_keeper_id = SKRR.shop_keeper_id 
			WHERE SKRR.shop_keeper_id = '".(int)$shop_keeper_id."' AND (SKRR.is_deleted <> 1)
		";
		$query = $this->db->query($sql);
		
		return $query->row;
	}

	public function getShopperByTelephone($telephone)
	{
		$query_result = $this->db->query("SELECT * FROM " . DB_PREFIX . "shop_keeper_register_request WHERE mobile_number = '" . $this->db->escape($telephone) . "'");
		return $query_result->row;
	}

	public function approve_request($shop_keeper_id, $calculation_type_id, $calculation_amount)
	{
		$calculation_update_query = "UPDATE " . DB_PREFIX . "shop_keeper_register_request SET calculation_type_id = ".$calculation_type_id.", calculation_amount = ".$calculation_amount.", is_approved = 1 WHERE shop_keeper_id = " . $shop_keeper_id;
		$this->db->query($calculation_update_query);

		$customer_insert_query = "
		INSERT INTO " . DB_PREFIX . "customer (reference_id, customer_group_id, store_id, language_id, firstname, lastname, email, telephone, fax, password, salt, newsletter, address_id, custom_field, ip, status, safe, date_added)
		SELECT reference_customer_id, 3, 0, 1, firstname, lastname, email, mobile_number, '', password, salt, 0, 0, '[]', '::1', 1, 0, CURRENT_TIMESTAMP() FROM " . DB_PREFIX . "shop_keeper_register_request WHERE " . DB_PREFIX . "shop_keeper_register_request.shop_keeper_id = ".$shop_keeper_id."
		";

		$customer_id = $this->db->query($customer_insert_query);

		$customer_id = $this->db->getLastId();

		$mapping_insert_query = "INSERT INTO " . DB_PREFIX . "shop_keeper_customer_mapping (shop_keeper_id, customer_id) VALUES (".$shop_keeper_id.", ".$customer_id.")";
		$mapping_id = $this->db->query($mapping_insert_query);
		return $mapping_id;
	}

	public function getShooperByCustomerMapping($customer_id)
	{
		$mapping_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_customer_mapping WHERE customer_id = " . (int)$customer_id;
		
		$mapping_query_result = $this->db->query($mapping_sql);
		
		if(isset($mapping_query_result->row['shop_keeper_id']))
		{
			$shop_keeper_id = $mapping_query_result->row['shop_keeper_id'];
			if($shop_keeper_id)
			{
				return $this->getShooper($shop_keeper_id);
			}
		}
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

	public function updateShopCategory($shop_keeper_id, $category_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_category_id = '" . (int)$category_id . "' WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
	}

	public function updateShopAreaZone($shop_keeper_id, $shopper_area_zone_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_area_zone_id = '" . (int)$shopper_area_zone_id . "' WHERE shop_keeper_id = '" . (int)$shop_keeper_id . "'");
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

	public function getShooperBalance($customer_id)
	{
		if(isset($customer_id)) {
			$shop_keeper_mapping_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_customer_mapping SKCM WHERE SKCM.customer_id = " . $customer_id;
			$mapping_result = $this->db->query($shop_keeper_mapping_sql);
			$shop_keeper_mapping_id = 0;
			if(isset($mapping_result->row['shop_keeper_id']) && $mapping_result->row['shop_keeper_id'] > 0)
			{
				$shop_keeper_mapping_id = $mapping_result->row['shop_keeper_id'];
			}
			
			return $this->getShopperBalanceByShopperId($shop_keeper_mapping_id);
		} else {
			return 0;
		}
	}

	public function getShopperBalanceByShopperId($shop_keeper_id) {
		$sum_sql = "
			SELECT IFNULL(SUM(amount), 0) AS balance FROM (
				SELECT 
					SUM(transfer_amount) AS amount
				FROM " . DB_PREFIX . "shop_keeper_balance_transfer SKBT 
				WHERE SKBT.shop_keeper_id = ".$shop_keeper_id." AND (SKBT.is_deleted IS NULL OR SKBT.is_deleted != 1)
			
				UNION ALL
				
				SELECT
					SUM(transfer_amount) AS amount
				FROM " . DB_PREFIX . "shop_keeper_transaction_balance_transfer
				WHERE shop_keeper_id = ".$shop_keeper_id."
				GROUP BY shop_keeper_id
				
				UNION ALL 

				SELECT 
					(0 - SUM(transaction_amount)) AS amount 
				FROM " . DB_PREFIX . "shop_keeper_transactions SKT 
				WHERE SKT.shop_keeper_id = ".$shop_keeper_id." AND (SKT.is_deleted IS NULL OR SKT.is_deleted != 1)

				UNION ALL 

				SELECT 
					0 - SUM(transaction_amount_calculated) AS amount 
				FROM (
				SELECT 
					TRQue.shop_keeper_id, 
					SKRR.calculation_type_id,
					CASE 
					WHEN SKRR.calculation_type_id = 1 THEN (TRQue.transaction_amount * SKRR.calculation_amount)/100 
					ELSE TRQue.transaction_amount
					END AS transaction_amount_calculated
				FROM " . DB_PREFIX . "shop_keeper_transaction_que TRQue
				INNER JOIN " . DB_PREFIX . "shop_keeper_register_request SKRR ON SKRR.shop_keeper_id = TRQue.shop_keeper_id
				WHERE TRQue.shop_keeper_id = ".$shop_keeper_id."
				) AS STRQue WHERE STRQue.shop_keeper_id = ".$shop_keeper_id." GROUP BY STRQue.shop_keeper_id
			) AS shop_keeper_balance_info
		";
		
		$query_result = $this->db->query($sum_sql);
		return $query_result->row['balance'];
	}

	public function getAreaZones($country_id = 18) {
		$sql = "
			WITH RECURSIVE
			shopper_area_zone_tree AS (
				SELECT
					shopper_area_zone_id,
					shopper_area_zone_name,
					parent_id,
					sort_order
				FROM
				" . DB_PREFIX . "shopper_area_zone
				WHERE
					parent_id = 0 AND country_id = " . $country_id . "
				UNION ALL
				SELECT
					c.shopper_area_zone_id,
					CONCAT (ct.shopper_area_zone_name, ' > ', c.shopper_area_zone_name) AS shopper_area_zone_name,
					c.parent_id, 
					c.sort_order
				FROM
				" . DB_PREFIX . "shopper_area_zone c 
				JOIN shopper_area_zone_tree ct ON c.parent_id = ct.shopper_area_zone_id
				WHERE c.country_id = " . $country_id . "
			)
			SELECT
			*
			FROM
			shopper_area_zone_tree 
		";
		
		$sql .= " ORDER BY sort_order";

		$sql .= " ASC";
		
		$query = $this->db->query($sql);
		
		return $query->rows;
	}

	public function getShopArea($shopper_area_zone_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "shopper_area_zone` WHERE parent_id = '" . (int)$shopper_area_zone_id . "'");

		return $query->rows;
	}

	public function getShopCategory($shopper_category_id) {
		$sql = "
			SELECT 
				sc.shop_category_id, 
				sc.image, 
				sc.parent_id, 
				sc.sort_order, 
				sc.status, 
				sc.date_added, 
				sc.date_modified,
				scd.name,
				scd.description
			FROM " . DB_PREFIX . "shop_category sc LEFT JOIN " . DB_PREFIX . "shop_category_description scd ON sc.shop_category_id = scd.shop_category_id AND scd.language_id = " . (int)$this->config->get('config_language_id') . " WHERE sc.parent_id = ".$shopper_category_id."
		";
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function updateShopArea($shop_keeper_id, $data) {
		if($shop_keeper_id) {
			$shop_keeper_mapping_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_customer_mapping SKCM WHERE SKCM.customer_id = " . $shop_keeper_id;
			$mapping_result = $this->db->query($shop_keeper_mapping_sql);
			$shop_keeper_mapping_id = 0;
			if(isset($mapping_result->row['shop_keeper_id']) && $mapping_result->row['shop_keeper_id'] > 0)
			{
				$shop_keeper_mapping_id = $mapping_result->row['shop_keeper_id'];
			}

			$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_category_id = '" . (int)$data['hidden_shop_category_id'] . "', shop_area_zone_id = '" . (int)$data['hidden_shop_area_id'] . "', google_map_location = '".$this->db->escape($data['google_map_location'])."'  WHERE shop_keeper_id = '" . (int)$shop_keeper_mapping_id . "'");
		}
	}

	public function getShopperArea($shop_keeper_id) {
		if($shop_keeper_id) {
			$shop_keeper_mapping_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_customer_mapping SKCM WHERE SKCM.customer_id = " . $shop_keeper_id;
			$mapping_result = $this->db->query($shop_keeper_mapping_sql);
			$shop_keeper_mapping_id = 0;
			if(isset($mapping_result->row['shop_keeper_id']) && $mapping_result->row['shop_keeper_id'] > 0)
			{
				$shop_keeper_mapping_id = $mapping_result->row['shop_keeper_id'];
			}

			$shop_keeper_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_register_request skrr WHERE skrr.shop_keeper_id = " . $shop_keeper_mapping_id;
			$shop_keeper_result = $this->db->query($shop_keeper_sql);

			$area_data = array(
				'shop_keeper_id' => $shop_keeper_result->row['shop_keeper_id'],
				'shop_category_id' => $shop_keeper_result->row['shop_category_id'],
				'shop_area_zone_id' => $shop_keeper_result->row['shop_area_zone_id'],
				'shop_category_path' => $this->getCategoryPath($shop_keeper_result->row['shop_category_id']),
				'shop_area_path' => $this->getAreaPath($shop_keeper_result->row['shop_area_zone_id']),
				'google_map_location' => $shop_keeper_result->row['google_map_location']
			);

			return $area_data;
		}
	}

	public function getShopperAreaByShopperId($shop_keeper_id) {
		if($shop_keeper_id) {
			
			$shop_keeper_sql = "SELECT * FROM " . DB_PREFIX . "shop_keeper_register_request skrr WHERE skrr.shop_keeper_id = '" . $this->db->escape($shop_keeper_id) . "'";
			$shop_keeper_result = $this->db->query($shop_keeper_sql);

			$area_data = array(
				'shop_keeper_id' => $shop_keeper_result->row['shop_keeper_id'],
				'shop_category_id' => $shop_keeper_result->row['shop_category_id'],
				'shop_area_zone_id' => $shop_keeper_result->row['shop_area_zone_id'],
				'shop_category_path' => $this->getCategoryPath($shop_keeper_result->row['shop_category_id']),
				'shop_area_path' => $this->getAreaPath($shop_keeper_result->row['shop_area_zone_id']),
				'google_map_location' => $shop_keeper_result->row['google_map_location']
			);

			return $area_data;
		}
	}

	public function getAreaPath($area_leaf_id) {
		if($area_leaf_id) {
			$sql = "
				WITH RECURSIVE generation AS ( 
					SELECT shopper_area_zone_id, 
						shopper_area_zone_name,
						parent_id,
						0 as level 
					FROM btc_shopper_area_zone
					WHERE shopper_area_zone_id = " . $area_leaf_id . "

					UNION ALL 

					SELECT p.shopper_area_zone_id,
						p.shopper_area_zone_name,
						p.parent_id, 
						G.level + 1
					FROM btc_shopper_area_zone p
					JOIN generation G ON G.parent_id = p.shopper_area_zone_id
				)
				SELECT
				shopper_area_zone_id,
				shopper_area_zone_name,
				parent_id,
				level
				FROM generation ORDER BY level DESC
			";
			$query = $this->db->query($sql);

			return $query->rows;
		} else {
			return null;
		}
	}

	public function getCategoryPath($category_leaf_id) {
		if($category_leaf_id) {
			$sql = "
				WITH RECURSIVE generation AS ( 
					SELECT sc.shop_category_id, 
						scd.name AS category_name,
						sc.parent_id,
						0 as level 
					FROM btc_shop_category sc
					INNER JOIN btc_shop_category_description scd ON scd.shop_category_id = sc.shop_category_id AND scd.language_id = 1 
					WHERE sc.shop_category_id = ".$category_leaf_id."

					UNION ALL 

					SELECT p.shop_category_id,
						scdp.name AS category_name,
						p.parent_id, 
						G.level + 1
					FROM btc_shop_category p
					INNER JOIN btc_shop_category_description scdp ON scdp.shop_category_id = p.shop_category_id AND scdp.language_id = 1 
					JOIN generation G ON G.parent_id = p.shop_category_id
				)
				SELECT
				shop_category_id,
				category_name,
				parent_id,
				level
				FROM generation ORDER BY level DESC
			";

			$query = $this->db->query($sql);

			return $query->rows;
		} else {
			return null;
		}
	}

	public function getShopperAreaZone($area_leaf_id) {
		if($area_leaf_id) {
			$sql = "
				WITH RECURSIVE
				shopper_area_zone_tree AS (
					SELECT
						shopper_area_zone_id,
						shopper_area_zone_name,
						parent_id,
						sort_order
					FROM
					btc_shopper_area_zone
					WHERE
						shopper_area_zone_id = " . $area_leaf_id . "
					UNION ALL
					SELECT
						c.shopper_area_zone_id,
						CONCAT (ct.shopper_area_zone_name, ' > ', c.shopper_area_zone_name) AS shopper_area_zone_name,
						c.parent_id, 
						c.sort_order
					FROM
					btc_shopper_area_zone c 
					JOIN shopper_area_zone_tree ct ON c.parent_id = ct.shopper_area_zone_id
					
				)
				SELECT
				*
				FROM
				shopper_area_zone_tree 
			";
			$query = $this->db->query($sql);

			return $query->rows;
		} else {
			return null;
		}
	}

	public function search_outlet($selected_area_leaf_id) {
		if($selected_area_leaf_id) {
			$zones = $this->getShopperAreaZone($selected_area_leaf_id);
			$zone_ids = implode(",", array_column($zones, "shopper_area_zone_id"));
			
			$search_sql = "
				SELECT
					skrr.shop_keeper_id,
					skrr.shop_name,
					skrr.shop_area_zone_id,
					saz.shopper_area_zone_name,
					skrr.shop_category_id,
					scd.name AS shop_category,
					skrr.google_map_location
				FROM btc_shop_keeper_register_request skrr 
				LEFT JOIN btc_shopper_area_zone saz ON saz.shopper_area_zone_id = skrr.shop_area_zone_id
				LEFT JOIN btc_shop_category_description scd ON scd.shop_category_id = skrr.shop_category_id AND scd.language_id = 1
				WHERE shop_area_zone_id IN (".$zone_ids.")
			";
			$query = $this->db->query($search_sql);

			return $query->rows;
		}
	}

	public function getAreaReversePath($area_leaf_id, $generation_limit = 30)
	{
		$cte_query = "
			WITH RECURSIVE generation AS ( 
				SELECT customer_id, 
					firstname, 
					lastname,
					reference_id,
					0 as level 
				FROM " . DB_PREFIX . "customer
				WHERE customer_id = ".$area_leaf_id."
			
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

	public function updateShopperInformation($shop_keeper_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "shop_keeper_register_request SET shop_name = '" . $this->db->escape($data['shop_name']) . "', owner_name = '" . $this->db->escape($data['owner_name']) . "', nid_number = '" . $this->db->escape($data['nid_number']) . "', firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', shop_area_zone_id = '" . $this->db->escape($data['shop_area_zone_id']) . "', shop_category_id = '" . $this->db->escape($data['shop_category_id']) . "', google_map_location = '" . $this->db->escape($data['google_map_location']) . "' WHERE shop_keeper_id = '" . $this->db->escape($shop_keeper_id) . "'");
	}
}