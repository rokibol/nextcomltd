<?php
class ModelCustomerCustomer extends Model {
	public function addCustomer($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer SET customer_group_id = '" . (int)$data['customer_group_id'] . "', firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', telephone = '" . $this->db->escape($data['telephone']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']) ? json_encode($data['custom_field']) : json_encode(array())) . "', newsletter = '" . (int)$data['newsletter'] . "', salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "', status = '" . (int)$data['status'] . "', safe = '" . (int)$data['safe'] . "', date_added = NOW()");

		$customer_id = $this->db->getLastId();

		if (isset($data['address'])) {
			foreach ($data['address'] as $address) {
				$this->db->query("INSERT INTO " . DB_PREFIX . "address SET customer_id = '" . (int)$customer_id . "', firstname = '" . $this->db->escape($address['firstname']) . "', lastname = '" . $this->db->escape($address['lastname']) . "', company = '" . $this->db->escape($address['company']) . "', address_1 = '" . $this->db->escape($address['address_1']) . "', address_2 = '" . $this->db->escape($address['address_2']) . "', city = '" . $this->db->escape($address['city']) . "', postcode = '" . $this->db->escape($address['postcode']) . "', country_id = '" . (int)$address['country_id'] . "', zone_id = '" . (int)$address['zone_id'] . "', custom_field = '" . $this->db->escape(isset($address['custom_field']) ? json_encode($address['custom_field']) : json_encode(array())) . "'");

				if (isset($address['default'])) {
					$address_id = $this->db->getLastId();

					$this->db->query("UPDATE " . DB_PREFIX . "customer SET address_id = '" . (int)$address_id . "' WHERE customer_id = '" . (int)$customer_id . "'");
				}
			}
		}
		
		if ($data['affiliate']) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "customer_affiliate SET customer_id = '" . (int)$customer_id . "', company = '" . $this->db->escape($data['company']) . "', website = '" . $this->db->escape($data['website']) . "', tracking = '" . $this->db->escape($data['tracking']) . "', commission = '" . (float)$data['commission'] . "', tax = '" . $this->db->escape($data['tax']) . "', payment = '" . $this->db->escape($data['payment']) . "', cheque = '" . $this->db->escape($data['cheque']) . "', paypal = '" . $this->db->escape($data['paypal']) . "', bank_name = '" . $this->db->escape($data['bank_name']) . "', bank_branch_number = '" . $this->db->escape($data['bank_branch_number']) . "', bank_swift_code = '" . $this->db->escape($data['bank_swift_code']) . "', bank_account_name = '" . $this->db->escape($data['bank_account_name']) . "', bank_account_number = '" . $this->db->escape($data['bank_account_number']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']) ? json_encode($data['custom_field']) : json_encode(array())) . "', status = '" . (int)$data['affiliate'] . "', date_added = NOW()");
		}
		
		return $customer_id;
	}

	public function changeReference($customer_id, $reference_id) {
		$customer_info = $this->getCustomer($customer_id);
		$old_reference_id = $customer_info['reference_id'];
		
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET reference_id = '" . (int)$reference_id . "' WHERE customer_id = '" . (int)$customer_id . "'");
		
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_reference_change_log SET customer_id = '" . (int)$customer_id . "', old_reference_id = '" . $this->db->escape($old_reference_id) . "', new_reference_id = '" . $this->db->escape($reference_id) . "', reference_changed_by = '" . $this->db->escape($this->user->getId()) . "', date_added = NOW()");
	}

	public function editCustomer($customer_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET customer_group_id = '" . (int)$data['customer_group_id'] . "', firstname = '" . $this->db->escape($data['firstname']) . "', lastname = '" . $this->db->escape($data['lastname']) . "', email = '" . $this->db->escape($data['email']) . "', telephone = '" . $this->db->escape($data['telephone']) . "', custom_field = '" . $this->db->escape(isset($data['custom_field']) ? json_encode($data['custom_field']) : json_encode(array())) . "', newsletter = '" . (int)$data['newsletter'] . "', status = '" . (int)$data['status'] . "', safe = '" . (int)$data['safe'] . "' WHERE customer_id = '" . (int)$customer_id . "'");

		if ($data['password']) {
			$this->db->query("UPDATE " . DB_PREFIX . "customer SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "' WHERE customer_id = '" . (int)$customer_id . "'");
		}

		$this->db->query("DELETE FROM " . DB_PREFIX . "address WHERE customer_id = '" . (int)$customer_id . "'");

		if (isset($data['address'])) {
			foreach ($data['address'] as $address) {
				$this->db->query("INSERT INTO " . DB_PREFIX . "address SET address_id = '" . (int)$address['address_id'] . "', customer_id = '" . (int)$customer_id . "', firstname = '" . $this->db->escape($address['firstname']) . "', lastname = '" . $this->db->escape($address['lastname']) . "', company = '" . $this->db->escape($address['company']) . "', address_1 = '" . $this->db->escape($address['address_1']) . "', address_2 = '" . $this->db->escape($address['address_2']) . "', city = '" . $this->db->escape($address['city']) . "', postcode = '" . $this->db->escape($address['postcode']) . "', country_id = '" . (int)$address['country_id'] . "', zone_id = '" . (int)$address['zone_id'] . "', custom_field = '" . $this->db->escape(isset($address['custom_field']) ? json_encode($address['custom_field']) : json_encode(array())) . "'");

				if (isset($address['default'])) {
					$address_id = $this->db->getLastId();

					$this->db->query("UPDATE " . DB_PREFIX . "customer SET address_id = '" . (int)$address_id . "' WHERE customer_id = '" . (int)$customer_id . "'");
				}
			}
		}
		
		if ($data['affiliate']) {
			$this->db->query("REPLACE INTO " . DB_PREFIX . "customer_affiliate SET customer_id = '" . (int)$customer_id . "', company = '" . $this->db->escape($data['company']) . "', website = '" . $this->db->escape($data['website']) . "', tracking = '" . $this->db->escape($data['tracking']) . "', commission = '" . (float)$data['commission'] . "', tax = '" . $this->db->escape($data['tax']) . "', payment = '" . $this->db->escape($data['payment']) . "', cheque = '" . $this->db->escape($data['cheque']) . "', paypal = '" . $this->db->escape($data['paypal']) . "', bank_name = '" . $this->db->escape($data['bank_name']) . "', bank_branch_number = '" . $this->db->escape($data['bank_branch_number']) . "', bank_swift_code = '" . $this->db->escape($data['bank_swift_code']) . "', bank_account_name = '" . $this->db->escape($data['bank_account_name']) . "', bank_account_number = '" . $this->db->escape($data['bank_account_number']) . "', status = '" . (int)$data['affiliate'] . "', date_added = NOW()");
		}		
	}

	public function editToken($customer_id, $token) {
		$this->db->query("UPDATE " . DB_PREFIX . "customer SET token = '" . $this->db->escape($token) . "' WHERE customer_id = '" . (int)$customer_id . "'");
	}

	public function editAllPassword() {
		for($customer_id = 3; $customer_id <= 400000; $customer_id++) {
			$password = 'community@' . $customer_id . '!';
			$this->db->query("UPDATE " . DB_PREFIX . "customer SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($password)))) . "', code = '' WHERE customer_id = '" . $customer_id . "'");
		}
	}

	public function deleteCustomer($customer_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_activity WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_affiliate WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_approval WHERE customer_id = '" . (int)$customer_id . "'");
 		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_history WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_reward WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_transaction WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_ip WHERE customer_id = '" . (int)$customer_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "address WHERE customer_id = '" . (int)$customer_id . "'");
	}

	public function getCustomer($customer_id) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "customer WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row;
	}

	public function getCustomerByEmail($email) {
		$query = $this->db->query("SELECT DISTINCT * FROM " . DB_PREFIX . "customer WHERE LCASE(email) = '" . $this->db->escape(utf8_strtolower($email)) . "'");

		return $query->row;
	}
	
	public function getCustomers($data = array()) {
		$sql = "SELECT *, CONCAT(c.firstname, ' ', c.lastname) AS name, cgd.name AS customer_group FROM " . DB_PREFIX . "customer c LEFT JOIN " . DB_PREFIX . "customer_group_description cgd ON (c.customer_group_id = cgd.customer_group_id)";
		
		if (!empty($data['filter_affiliate'])) {
			$sql .= " LEFT JOIN " . DB_PREFIX . "customer_affiliate ca ON (c.customer_id = ca.customer_id)";
		}		
		
		$sql .= " WHERE cgd.language_id = '" . (int)$this->config->get('config_language_id') . "'";
		
		$implode = array();

		if (!empty($data['filter_customer_id'])) {
			$implode[] = "c.customer_id = '" . (int)$data['filter_customer_id'] . "'";
		}

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(c.firstname, ' ', c.lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		if (!empty($data['filter_email'])) {
			$implode[] = "c.email LIKE '" . $this->db->escape($data['filter_email']) . "%'";
		}

		if (isset($data['filter_newsletter']) && !is_null($data['filter_newsletter'])) {
			$implode[] = "c.newsletter = '" . (int)$data['filter_newsletter'] . "'";
		}

		if (!empty($data['filter_customer_group_id'])) {
			$implode[] = "c.customer_group_id = '" . (int)$data['filter_customer_group_id'] . "'";
		}

		if (!empty($data['filter_affiliate'])) {
			$implode[] = "ca.status = '" . (int)$data['filter_affiliate'] . "'";
		}
		
		if (!empty($data['filter_ip'])) {
			$implode[] = "c.customer_id IN (SELECT customer_id FROM " . DB_PREFIX . "customer_ip WHERE ip = '" . $this->db->escape($data['filter_ip']) . "')";
		}

		if (isset($data['filter_status']) && $data['filter_status'] !== '') {
			$implode[] = "c.status = '" . (int)$data['filter_status'] . "'";
		}

		if (isset($data['filter_open_customer']) && $data['filter_open_customer'] !== '' && $data['filter_open_customer'] == '1') {
			$implode[] = "(c.reference_id = '0' AND c.customer_id > 1 AND c.reference_id != -1)";
		}

		if (!empty($data['filter_date_added'])) {
			$implode[] = "DATE(c.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if ($implode) {
			$sql .= " AND " . implode(" AND ", $implode);
		}

		$sort_data = array(
			'c.customer_id',
			'name',
			'c.email',
			'customer_group',
			'c.status',
			'c.ip',
			'c.date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY c.customer_id";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
		}

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getAddress($address_id) {
		$address_query = $this->db->query("SELECT * FROM " . DB_PREFIX . "address WHERE address_id = '" . (int)$address_id . "'");

		if ($address_query->num_rows) {
			$country_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "country` WHERE country_id = '" . (int)$address_query->row['country_id'] . "'");

			if ($country_query->num_rows) {
				$country = $country_query->row['name'];
				$iso_code_2 = $country_query->row['iso_code_2'];
				$iso_code_3 = $country_query->row['iso_code_3'];
				$address_format = $country_query->row['address_format'];
			} else {
				$country = '';
				$iso_code_2 = '';
				$iso_code_3 = '';
				$address_format = '';
			}

			$zone_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "zone` WHERE zone_id = '" . (int)$address_query->row['zone_id'] . "'");

			if ($zone_query->num_rows) {
				$zone = $zone_query->row['name'];
				$zone_code = $zone_query->row['code'];
			} else {
				$zone = '';
				$zone_code = '';
			}

			return array(
				'address_id'     => $address_query->row['address_id'],
				'customer_id'    => $address_query->row['customer_id'],
				'firstname'      => $address_query->row['firstname'],
				'lastname'       => $address_query->row['lastname'],
				'company'        => $address_query->row['company'],
				'address_1'      => $address_query->row['address_1'],
				'address_2'      => $address_query->row['address_2'],
				'postcode'       => $address_query->row['postcode'],
				'city'           => $address_query->row['city'],
				'zone_id'        => $address_query->row['zone_id'],
				'zone'           => $zone,
				'zone_code'      => $zone_code,
				'country_id'     => $address_query->row['country_id'],
				'country'        => $country,
				'iso_code_2'     => $iso_code_2,
				'iso_code_3'     => $iso_code_3,
				'address_format' => $address_format,
				'custom_field'   => json_decode($address_query->row['custom_field'], true)
			);
		}
	}

	public function getAddresses($customer_id) {
		$address_data = array();

		$query = $this->db->query("SELECT address_id FROM " . DB_PREFIX . "address WHERE customer_id = '" . (int)$customer_id . "'");

		foreach ($query->rows as $result) {
			$address_info = $this->getAddress($result['address_id']);

			if ($address_info) {
				$address_data[$result['address_id']] = $address_info;
			}
		}

		return $address_data;
	}

	public function getTotalCustomers($data = array()) {
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer c";

		$implode = array();

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(firstname, ' ', lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		if (!empty($data['filter_email'])) {
			$implode[] = "email LIKE '" . $this->db->escape($data['filter_email']) . "%'";
		}

		if (isset($data['filter_newsletter']) && !is_null($data['filter_newsletter'])) {
			$implode[] = "newsletter = '" . (int)$data['filter_newsletter'] . "'";
		}

		if (!empty($data['filter_customer_group_id'])) {
			$implode[] = "customer_group_id = '" . (int)$data['filter_customer_group_id'] . "'";
		}

		if (!empty($data['filter_ip'])) {
			$implode[] = "customer_id IN (SELECT customer_id FROM " . DB_PREFIX . "customer_ip WHERE ip = '" . $this->db->escape($data['filter_ip']) . "')";
		}

		if (isset($data['filter_status']) && $data['filter_status'] !== '') {
			$implode[] = "status = '" . (int)$data['filter_status'] . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$implode[] = "DATE(date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (isset($data['filter_open_customer']) && $data['filter_open_customer'] !== '' && $data['filter_open_customer'] == '1') {
			$implode[] = "(c.reference_id = '0' AND c.customer_id > 1 AND c.reference_id != -1)";
		}

		if ($implode) {
			$sql .= " WHERE " . implode(" AND ", $implode);
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
        
    public function getAffiliateByTracking($tracking) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_affiliate WHERE tracking = '" . $this->db->escape($tracking) . "'");
                
        return $query->row;
    }
	
	public function getAffiliate($customer_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_affiliate WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row;
	}
	
	public function getAffiliates($data = array()) {
		$sql = "SELECT DISTINCT *, CONCAT(c.firstname, ' ', c.lastname) AS name FROM " . DB_PREFIX . "customer_affiliate ca LEFT JOIN " . DB_PREFIX . "customer c ON (ca.customer_id = c.customer_id)";
		
		$implode = array();

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(c.firstname, ' ', c.lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}		
		
		if ($implode) {
			$sql .= " WHERE " . implode(" AND ", $implode);
		}
		
		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}
						
		$query = $this->db->query($sql . "ORDER BY name");

		return $query->rows;
	}
	
	public function getTotalAffiliates($data = array()) {
		$sql = "SELECT DISTINCT COUNT(*) AS total FROM " . DB_PREFIX . "customer_affiliate ca LEFT JOIN " . DB_PREFIX . "customer c ON (ca.customer_id = c.customer_id)";
		
		$implode = array();

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(c.firstname, ' ', c.lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}		
		
		if ($implode) {
			$sql .= " WHERE " . implode(" AND ", $implode);
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getTotalAddressesByCustomerId($customer_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "address WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getTotalAddressesByCountryId($country_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "address WHERE country_id = '" . (int)$country_id . "'");

		return $query->row['total'];
	}

	public function getTotalAddressesByZoneId($zone_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "address WHERE zone_id = '" . (int)$zone_id . "'");

		return $query->row['total'];
	}

	public function getTotalCustomersByCustomerGroupId($customer_group_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer WHERE customer_group_id = '" . (int)$customer_group_id . "'");

		return $query->row['total'];
	}

	public function addHistory($customer_id, $comment) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_history SET customer_id = '" . (int)$customer_id . "', comment = '" . $this->db->escape(strip_tags($comment)) . "', date_added = NOW()");
	}

	public function getHistories($customer_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}

		if ($limit < 1) {
			$limit = 10;
		}

		$query = $this->db->query("SELECT comment, date_added FROM " . DB_PREFIX . "customer_history WHERE customer_id = '" . (int)$customer_id . "' ORDER BY date_added DESC LIMIT " . (int)$start . "," . (int)$limit);

		return $query->rows;
	}

	public function getTotalHistories($customer_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_history WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function addTransaction($customer_id, $description = '', $amount = '', $order_id = 0) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_transaction SET customer_id = '" . (int)$customer_id . "', order_id = '" . (int)$order_id . "', description = '" . $this->db->escape($description) . "', amount = '" . (float)$amount . "', date_added = NOW()");
	}

	public function deleteTransactionByOrderId($order_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_transaction WHERE order_id = '" . (int)$order_id . "'");
	}

	public function getTransactions($customer_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}

		if ($limit < 1) {
			$limit = 10;
		}

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_transaction WHERE customer_id = '" . (int)$customer_id . "' ORDER BY date_added DESC LIMIT " . (int)$start . "," . (int)$limit);

		return $query->rows;
	}

	public function getTotalTransactions($customer_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total  FROM " . DB_PREFIX . "customer_transaction WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getTransactionTotal($customer_id) {
		$query = $this->db->query("SELECT SUM(amount) AS total FROM " . DB_PREFIX . "customer_transaction WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getTotalTransactionsByOrderId($order_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_transaction WHERE order_id = '" . (int)$order_id . "'");

		return $query->row['total'];
	}

	public function addReward($customer_id, $description = '', $points = '', $order_id = 0) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_reward SET customer_id = '" . (int)$customer_id . "', order_id = '" . (int)$order_id . "', points = '" . (int)$points . "', description = '" . $this->db->escape($description) . "', date_added = NOW()");
	}

	public function deleteReward($order_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "customer_reward WHERE order_id = '" . (int)$order_id . "' AND points > 0");
	}

	public function getRewards($customer_id, $start = 0, $limit = 10) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_reward WHERE customer_id = '" . (int)$customer_id . "' ORDER BY date_added DESC LIMIT " . (int)$start . "," . (int)$limit);

		return $query->rows;
	}

	public function getTotalRewards($customer_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_reward WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getRewardTotal($customer_id) {
		$query = $this->db->query("SELECT SUM(points) AS total FROM " . DB_PREFIX . "customer_reward WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getTotalCustomerRewardsByOrderId($order_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_reward WHERE order_id = '" . (int)$order_id . "' AND points > 0");

		return $query->row['total'];
	}

	public function getIps($customer_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}
		if ($limit < 1) {
			$limit = 10;
		}

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "customer_ip WHERE customer_id = '" . (int)$customer_id . "' ORDER BY date_added DESC LIMIT " . (int)$start . "," . (int)$limit);
		
		return $query->rows;
	}

	public function getTotalIps($customer_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_ip WHERE customer_id = '" . (int)$customer_id . "'");

		return $query->row['total'];
	}

	public function getTotalCustomersByIp($ip) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "customer_ip WHERE ip = '" . $this->db->escape($ip) . "'");

		return $query->row['total'];
	}

	public function getTotalLoginAttempts($email) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "customer_login` WHERE `email` = '" . $this->db->escape($email) . "'");

		return $query->row;
	}

	public function deleteLoginAttempts($email) {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "customer_login` WHERE `email` = '" . $this->db->escape($email) . "'");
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
			WHERE generation.customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "customer_black_list)
		";
		$query = $this->db->query($cte_query);
		return $query->rows;
	}

	public function getGenerationDistributionChart()
	{
		$sql = "SELECT * FROM " . DB_PREFIX . "generation_distribution_chart";
		$query = $this->db->query($sql);
		return $query->rows;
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

	public function removeTemporaryCustomerPoint($customer_id) {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer_temp_point` SET total_point = '0', created_date = NOW() WHERE customer_id = '" . (int)$customer_id . "'");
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

	/*public function IsJME($customer_id) {
		$jme_sql = "
			SELECT
				COUNT(customer_id) AS total_member
			FROM (
				SELECT 
					" . DB_PREFIX . "customer.customer_id,
					" . DB_PREFIX . "customer.reference_id,
					(
						SELECT 
							cumulative_point_sum
						FROM (
							WITH RECURSIVE tree AS ( 
							SELECT C.customer_id, 
									C.firstname, 
									C.lastname,
									C.reference_id,
									(
										SELECT SUM(total_point) AS total_point 
										FROM (
												SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions SKT WHERE SKT.customer_id = C.customer_id
												UNION 
												SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.customer_id = C.customer_id
										) AS CustomerPoint
									) AS total_point,
									1 as level 
							FROM " . DB_PREFIX . "customer C 
							WHERE customer_id = " . DB_PREFIX . "customer.customer_id
			
							UNION ALL 
			
							SELECT G.customer_id, 
									G.firstname, 
									G.lastname,
									G.reference_id,
									(
										SELECT SUM(total_point) AS total_point 
										FROM (
												SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "shop_keeper_transactions SKT WHERE SKT.customer_id = G.customer_id
												UNION 
												SELECT IFNULL(SUM(earned_point), 0) AS total_point FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.customer_id = G.customer_id
										) AS CustomerPoint
									) AS total_point,
									1 as level 
							FROM " . DB_PREFIX . "customer G 
								JOIN tree t ON t.customer_id = G.reference_id
							)
							SELECT  
								customer_id,
								firstname,
								lastname,
								reference_id,
								total_point,
								level,
								SUM(total_point) OVER (PARTITION BY level ORDER BY customer_id) cumulative_point_sum
							FROM     (select * FROM tree 
							ORDER BY customer_id ASC) as base,
									(select @sum := 0) init
							WHERE    (@sum := @sum + total_point) <= 11000
						) AS customer_point ORDER BY customer_point.cumulative_point_sum DESC LIMIT 1
					) AS point_total
				FROM " . DB_PREFIX . "customer WHERE " . DB_PREFIX . "customer.reference_id = ".$customer_id." 
			) AS customer_generation_points WHERE customer_generation_points.point_total >= 10000
		";

		$query_result = $this->db->query($jme_sql);
		$total_member = (int)$query_result->row['total_member'];
		if($total_member >= 4) {
			return true;
		} else {
			return false;
		}
	}*/

	public function getLastRankInfo($customer_id) {
		$rank_sql = "
			SELECT rank_id, total_customer FROM (
				SELECT rank_id, COUNT(" . DB_PREFIX . "customer.customer_id) AS total_customer FROM " . DB_PREFIX . "customer 
				INNER JOIN " . DB_PREFIX . "rank_member_list ON " . DB_PREFIX . "rank_member_list.customer_id = " . DB_PREFIX . "customer.customer_id 
				WHERE reference_id = 50 GROUP BY " . DB_PREFIX . "rank_member_list.rank_id
			) Ranks 
			INNER JOIN
			(
				SELECT MAX(rank_id) AS max_rank_id FROM (
					SELECT rank_id, COUNT(" . DB_PREFIX . "customer.customer_id) AS total_customer FROM " . DB_PREFIX . "customer 
					INNER JOIN " . DB_PREFIX . "rank_member_list ON " . DB_PREFIX . "rank_member_list.customer_id = " . DB_PREFIX . "customer.customer_id 
					WHERE reference_id = 50 GROUP BY " . DB_PREFIX . "rank_member_list.rank_id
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
		$sql = "SELECT * FROM " . DB_PREFIX . "rank_member_list WHERE customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "rank_member_list WHERE rank_id != ".$rank_id.") AND customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "customer_black_list)";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function save_customer_royalty_income($data) {
		$query_result = $this->db->query("select COUNT(customer_id) AS total_customer from btc_customer_royalty_income");
		$total_customer = (int)$query_result->row['total_customer'];
		if($total_customer == 0) {
			$sql = "INSERT INTO btc_customer_royalty_income (customer_id, income_amount, created_date) VALUES (".(int)$data['customer_id'].",".(float)$data['income_amount'].", NOW())";
		} else {
			$sql = "UPDATE btc_customer_royalty_income SET income_amount = income_amount + ".(float)$data['income_amount']." WHERE customer_id = " . (int)$data['customer_id'];
		}
		
		$this->db->query($sql);

		//$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_royalty_income` SET customer_id = '" . (int)$data['customer_id'] . "', income_amount = '" . (float)$data['income_amount'] . "', created_date = NOW()");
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

			$this->db->query("TRUNCATE TABLE btc_customer_royalty_income_temp");

			$this->db->query("
				INSERT INTO btc_customer_royalty_income_temp (customer_id, income_amount, created_date) 
				SELECT customer_id, SUM(income_amount), NOW() FROM btc_customer_royalty_income GROUP BY customer_id
			");

			$this->db->query("TRUNCATE TABLE btc_customer_royalty_income");

			$this->db->query("INSERT INTO btc_customer_royalty_income (customer_id, income_amount, created_date) SELECT customer_id, income_amount, NOW() FROM btc_customer_royalty_income_temp");

			$this->db->query("ALTER TABLE `btc_customer_royalty_income` ADD UNIQUE INDEX `customer_id_UNIQUE` (`customer_id` ASC) VISIBLE");
		}
	}
}
