<?php
class ModelExtensionbeetcsmsbeetcSmslog extends Model {
	public function save_customer_registration_otp_log($data)
	{
		$this->save_otp_log('sms_customer_registration_otp_log', $data);
	}

	public function get_customer_registration_otp_attempts($data) {
		$this->get_otp_log('sms_customer_registration_otp_log', $data);
	}

	public function save_customer_registration_approved_sms_log($data)
	{
		$this->save_otp_log('sms_customer_registration_approved_sms_log', $data);
	}

	public function save_shopper_registration_otp_log($data)
	{
		$this->db->query("INSERT INTO " . DB_PREFIX . "sms_shopper_registration_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '".$this->db->escape(date('Y-m-d H:i:s'))."', 1)");
	}

	public function save_login_otp_log($data)
	{
		$this->db->query("INSERT INTO " . DB_PREFIX . "sms_login_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '".$this->db->escape(date('Y-m-d H:i:s'))."', 1)");
	}

	public function save_withdraw_otp_log($data)
	{
		$this->db->query("INSERT INTO " . DB_PREFIX . "sms_withdraw_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '".$this->db->escape(date('Y-m-d H:i:s'))."', 1)");
	}

	public function save_reset_password_otp_log($data)
	{
		$this->db->query("INSERT INTO " . DB_PREFIX . "sms_reset_password_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '".$this->db->escape(date('Y-m-d H:i:s'))."', 1)");
	}

	private function save_otp_log($table_name, $data)
	{
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "".$table_name." WHERE telephone_number = '" . $this->db->escape($data['telephone']) . "' ORDER BY date_time DESC LIMIT 0, 1");

		if (!$query->num_rows) {
			$this->db->query("INSERT INTO " . DB_PREFIX . "sms_customer_registration_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '" . $this->db->escape(date('Y-m-d H:i:s')) . "', 1)");
		} else {
			$otp_id = $query->row['id'];
			$date_time = $query->row['date_time'];
			$otp_count = $query->row['otp_count'];
			$date_time_diff = $this->db->query("SELECT TIMESTAMPDIFF(MINUTE, '".$date_time."', '".$this->db->escape(date('Y-m-d H:i:s'))."') AS time_diff");
			$time_diff = (int)$date_time_diff->row['time_diff'];

			if($time_diff >= (int)$data['beetc_sms_otp_max_count_time_limit'])
			{
				$this->db->query("INSERT INTO " . DB_PREFIX . "sms_customer_registration_otp_log (telephone_number, sms_details, cost, date_time, otp_count) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['sms_details'])."', ".(float)$data['cost'].", '".$this->db->escape(date('Y-m-d H:i:s'))."', 1)");
			}
			else
			{
				$this->db->query("UPDATE " . DB_PREFIX . "sms_customer_registration_otp_log SET otp_count = (otp_count + 1), date_time = '" . $this->db->escape(date('Y-m-d H:i:s')) . "', sms_details = '".$this->db->escape($data['sms_details'])."', cost = ".(float)$data['cost']." WHERE id = '" . $otp_id . "'");
			}
		}
	}

	private function get_otp_log($table_name, $data)
	{
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "".$table_name."` WHERE telephone_number = '" . $this->db->escape($data['telephone']) . "' ORDER BY date_time DESC LIMIT 0, 1");
		
		$attempt_info = array();

		if (!$query->num_rows) {
			$attempt_info['otp_count'] = 0;
			$attempt_info['last_attempt_time'] = $this->db->escape(date('Y-m-d H:i:s'));
		} else {
			$date_time = $query->row['date_time'];
			$otp_count = $query->row['otp_count'];
			$date_time_diff = $this->db->query("SELECT TIMESTAMPDIFF(MINUTE, '".$date_time."', '".$this->db->escape(date('Y-m-d H:i:s'))."') AS time_diff");
			$time_diff = (int)$date_time_diff->row['time_diff'];

			if($time_diff >= (int)$data['beetc_sms_otp_max_count_time_limit']) {
				$attempt_info['otp_count'] = 0;
				$attempt_info['last_attempt_time'] = $this->db->escape(date('Y-m-d H:i:s'));
			} else {
				$attempt_info['otp_count'] = $otp_count;
				$attempt_info['last_attempt_time'] = $date_time;
			}
		}

		return $attempt_info;
	}
}
