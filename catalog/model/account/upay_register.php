<?php
class ModelAccountUpayRegister extends Model {
	public function addUpayNumber($data) {
		$is_already_validated = 0;
		$upay_info = $this->getInfoByNumber($this->db->escape($data['upay_number']));
		if(count($upay_info) > 0) {
			$last_upay_info = $upay_info[0];
		}
		if($last_upay_info) {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_upay_numbers` SET `customer_id` = '" . $this->customer->getId() . "', `upay_number` = '" . $this->db->escape($data['upay_number']) . "', `status` = '".$last_upay_info['status']."', is_listed_in_verify_process = 2, `created_date` = NOW(), `updated_date` = NOW()");
			$is_already_validated = 1;
		} else {
			$this->db->query("INSERT INTO `" . DB_PREFIX . "customer_upay_numbers` SET `customer_id` = '" . $this->customer->getId() . "', `upay_number` = '" . $this->db->escape($data['upay_number']) . "', `status` = '1', `created_date` = NOW()");
		}
		return $is_already_validated;
	}

	public function isExistsNumber($number) {
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "customer_upay_numbers WHERE upay_number = '" . $this->db->escape($number) . "' AND customer_id = '" . $this->customer->getId() . "'";
		
		$result = $this->db->query($sql);
		return $result->row['total'];
	}

	public function isExistsNumberButDifferentCustomer($number) {
		$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "customer_upay_numbers WHERE upay_number = '" . $this->db->escape($number) . "' AND customer_id != '" . $this->customer->getId() . "'";
		
		$result = $this->db->query($sql);
		return $result->row['total'];
	}

	public function getInfoByNumber($number) {
		$sql = "SELECT * FROM btc_customer_upay_numbers cun WHERE upay_number = '" . $this->db->escape($number) . "' ORDER BY id DESC LIMIT 1";
		$result = $this->db->query($sql);
		return $result->rows;
	}

	public function getUpayNumbers() {
		$sql = "SELECT ROW_NUMBER() over (PARTITION by '1') AS serial_number, CUN.id, CUN.customer_id, CUN.upay_number, DATE_FORMAT(CUN.created_date, '%Y-%m-%d %h:%i') AS created_date, UNS.status FROM btc_customer_upay_numbers CUN INNER JOIN btc_upay_numbers_status UNS ON CUN.status = UNS.id WHERE customer_id = " . $this->customer->getId();
		$result = $this->db->query($sql);
		return $result->rows;
	}

	public function getUpayNumbersByCustomerId($customer_id) {
		$sql = "SELECT ROW_NUMBER() over (PARTITION by '1') AS serial_number, CUN.id, CUN.customer_id, CUN.upay_number, DATE_FORMAT(CUN.created_date, '%Y-%m-%d %h:%i') AS created_date, UNS.status FROM btc_customer_upay_numbers CUN INNER JOIN btc_upay_numbers_status UNS ON CUN.status = UNS.id WHERE customer_id = " . $customer_id;
		$result = $this->db->query($sql);
		return $result->rows;
	}

	public function getMyValidUpayNumbers() {
		$sql = "SELECT ROW_NUMBER() over (PARTITION by '1') AS serial_number, CUN.customer_id, CUN.upay_number, UNS.status FROM btc_customer_upay_numbers CUN INNER JOIN btc_upay_numbers_status UNS ON CUN.status = UNS.id WHERE CUN.status = 2 AND customer_id = " . $this->customer->getId();
		$result = $this->db->query($sql);
		return $result->rows;
	}

	public function getMyValidUpayNumbersByCustomerId($customer_id) {
		$sql = "SELECT ROW_NUMBER() over (PARTITION by '1') AS serial_number, CUN.customer_id, CUN.upay_number, UNS.status FROM btc_customer_upay_numbers CUN INNER JOIN btc_upay_numbers_status UNS ON CUN.status = UNS.id WHERE CUN.status = 2 AND customer_id = " . $customer_id;
		$result = $this->db->query($sql);
		return $result->rows;
	}

	public function deleteUpayNumberByCustomer($upay_number) {
		$sql = "DELETE FROM btc_customer_upay_numbers WHERE upay_number = '" . $this->db->escape($upay_number) . "'";

		$this->db->query($sql);
	}

	public function deleteUpayNumberByCustomerID($upay_number_id) {
		$sql = "DELETE FROM btc_customer_upay_numbers WHERE id = '" . $this->db->escape($upay_number_id) . "'";

		$this->db->query($sql);
	}
}