<?php
class ModelCustomerUpayNumbers extends Model {
	public function getUpayNumberRawList($data = array()) {
		$sql = "
			SELECT u.id, u.customer_id, u.created_date, CONCAT(c.firstname , ' ' , c.lastname) AS customer_name, upay_number FROM `btc_customer_upay_numbers` u LEFT JOIN btc_customer c ON u.customer_id = c.customer_id WHERE u.status = 1 AND u.is_listed_in_verify_process = 0 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$sql .= " ORDER BY u.`customer_id` ASC";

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

	public function getUpayNumberRawTotal($data = array()) {
		$sql = "
			SELECT COUNT(id) AS total FROM " . DB_PREFIX . "customer_upay_numbers  u WHERE u.status = 1 AND u.is_listed_in_verify_process = 0 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function doShortListAllForVerification() {
		$this->db->query("UPDATE `" . DB_PREFIX . "customer_upay_numbers` SET is_listed_in_verify_process = '1' WHERE status = '1' AND is_listed_in_verify_process = 0");
	}

	public function getUpayNumberVerificationProcessList($data = array()) {
		$sql = "
			SELECT u.id, u.customer_id, u.created_date, CONCAT(c.firstname , ' ' , c.lastname) AS customer_name, upay_number FROM `btc_customer_upay_numbers` u LEFT JOIN btc_customer c ON u.customer_id = c.customer_id WHERE u.status = 1 AND u.is_listed_in_verify_process = 1 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$sql .= " ORDER BY u.`customer_id` ASC";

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

	public function getUpayNumberVerificationProcessTotal($data = array()) {
		$sql = "
			SELECT COUNT(id) AS total FROM " . DB_PREFIX . "customer_upay_numbers  u WHERE u.status = 1 AND u.is_listed_in_verify_process = 1 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getAllUnverifiedNumbersForVerification() {
		$sql = "
			SELECT u.id, u.customer_id, u.created_date, CONCAT(c.firstname , ' ' , c.lastname) AS customer_name, upay_number FROM `btc_customer_upay_numbers` u LEFT JOIN btc_customer c ON u.customer_id = c.customer_id WHERE u.status = 1 AND u.is_listed_in_verify_process = 1 
		";
		$sql .= " ORDER BY u.`customer_id` ASC";

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function updateUpayNumberStatus($upay_number) {
		$sql = "UPDATE `" . DB_PREFIX . "customer_upay_numbers` SET status = '2', is_listed_in_verify_process = 2, updated_date = NOW() WHERE upay_number = '" . $this->db->escape($upay_number) . "'";
		$this->db->query($sql);
	}

	public function deleteUpayNumberAsInvalid($id) {
		$sql = "DELETE FROM `" . DB_PREFIX . "customer_upay_numbers` WHERE id = '" . (int)$id . "'";
		
		$this->db->query($sql);
	}

	public function getVerifiedUpayNumberList($data = array()) {
		$sql = "
			SELECT u.id, u.customer_id, u.created_date, u.updated_date, CONCAT(c.firstname , ' ' , c.lastname) AS customer_name, upay_number FROM `btc_customer_upay_numbers` u LEFT JOIN btc_customer c ON u.customer_id = c.customer_id WHERE u.status = 2 AND u.is_listed_in_verify_process = 2 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$sql .= " ORDER BY u.`customer_id` ASC";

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

	public function getVerifiedUpayNumberTotal($data = array()) {
		$sql = "
			SELECT COUNT(id) AS total FROM " . DB_PREFIX . "customer_upay_numbers  u WHERE u.status = 2 AND u.is_listed_in_verify_process = 2 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getAllVerifiedNumbers($data = array()) {
		$sql = "
			SELECT ROW_NUMBER() OVER (ORDER BY u.customer_id) AS serial, u.id, u.customer_id, u.created_date, u.updated_date, CONCAT(c.firstname , ' ' , c.lastname) AS customer_name, upay_number FROM `btc_customer_upay_numbers` u LEFT JOIN btc_customer c ON u.customer_id = c.customer_id WHERE u.status = 2 AND u.is_listed_in_verify_process = 2 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND u.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND u.upay_number = '" . $this->db->escape($data['filter_mobile_number']) . "'";
		}

		$sql .= " ORDER BY u.`customer_id` ASC";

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
}