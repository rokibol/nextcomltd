<?php
class ModelAccountWithdraw extends Model {
	public function addMobileBankingWithdrawRequest($customer_id, $data) {
		$withdraw_amount = (float)$data['withdraw_amount'];

		$service_charge_amount = ($withdraw_amount * 5) / 100;

		$withdrawable_amount = $withdraw_amount - $service_charge_amount;

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking SET customer_id = '" . (int)$customer_id . "', withdraw_amount = '" . $this->db->escape($withdraw_amount) . "', withdrawable = '" . $this->db->escape($withdrawable_amount) . "', service_charge = '" . $this->db->escape($service_charge_amount) . "', is_approved = 0, withdraw_method_id = '" . $this->db->escape($data['withdraw_method']) . "', method_number = '" . $this->db->escape($data['method_number']) . "', created_by = '" . $customer_id . "', created_date = NOW()");

		$withdraw_id = $this->db->getLastId();

		$data['withdraw_id'] = $withdraw_id;

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_customer_service_charge_enrolled SET customer_id = '" . (int)$customer_id . "', withdraw_method_id = '" . $this->db->escape($data['withdraw_method']) . "', withdraw_amount = '" . $this->db->escape($data['withdraw_amount']) . "', service_charge = '10', service_charge_amount = '" . $service_charge_amount . "', date_added = NOW()");

		return $withdraw_id;
	}

	public function addFromBranchWithdrawRequest($customer_id, $data) {
		$withdraw_amount = (float)$data['withdraw_amount'];

		$service_charge_amount = ($withdraw_amount * 5) / 100;
		
		$withdrawable_amount = $withdraw_amount - $service_charge_amount;

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_customer_balance_from_branch SET customer_id = '" . (int)$customer_id . "', withdraw_amount = '" . $this->db->escape($withdraw_amount) . "', withdrawable = '" . $this->db->escape($withdrawable_amount) . "', service_charge = '" . $this->db->escape($service_charge_amount) . "', is_approved = 0, phone_number = '" . $this->db->escape($data['withdraw_phone_number']) . "', branch_id = '" . $this->db->escape($data['branch_id']) . "', created_by = '" . $customer_id . "', created_date = NOW()");

		$withdraw_id = $this->db->getLastId();

		$data['withdraw_id'] = $withdraw_id;

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_customer_service_charge_enrolled SET customer_id = '" . (int)$customer_id . "', withdraw_method_id = 0, withdraw_amount = '" . $this->db->escape($data['withdraw_amount']) . "', service_charge = '10', service_charge_amount = '" . $service_charge_amount . "', date_added = NOW()");

		return $withdraw_id;
	}

	public function getWithdrawMethod()
	{
		$result = $this->db->query("SELECT * FROM " . DB_PREFIX . "withdraw_method WHERE is_active != 0");
		return $result->rows;
	}

	public function getWithdrawHistoryFromBranch($customer_id) {
		if($customer_id) {
			$sql = "SELECT * FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WHERE customer_id = " . $customer_id;
			$result = $this->db->query($sql);
			return $result->rows;
		}
	}

	public function getWithdrawHistoryFromBranchSummery($customer_id) {
		if($customer_id) {
			$sql = "SELECT SUM(withdraw_amount) AS total_withdraw FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WHERE customer_id = " . $customer_id . " AND is_approved != 2";
			$result = $this->db->query($sql);
			return $result->row['total_withdraw'];
		}
	}

	public function getWithdrawHistoryMobileBanking($customer_id) {
		if($customer_id) {
			$sql = "SELECT * FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WHERE customer_id = " . $customer_id;
			$result = $this->db->query($sql);
			return $result->rows;
		}
	}

	public function getWithdrawHistoryMobileBankingSummery($customer_id) {
		if($customer_id) {
			$sql = "SELECT SUM(withdraw_amount) AS total_withdraw FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WHERE customer_id = " . $customer_id . " AND is_approved != 2";
			$result = $this->db->query($sql);
			return $result->row['total_withdraw'];
		}
	}

	public function isWithdrawExistsInSameNumber($method_number, $amount) {
		if($method_number && $amount) {
			$withdrawable_amount = $amount - (($amount * 5) / 100);
			$sql = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WHERE method_number = '".$this->db->escape($method_number)."' AND DATE(created_date) = DATE(NOW()) AND ROUND(withdrawable) = ROUND(".$this->db->escape($withdrawable_amount).")";
			$query_result = $this->db->query($sql);
			return $query_result->row['total'];
		}
	}

	public function isWithdrawLimitExits($method_number, $amount) {
		if($method_number && $amount) {
			$withdrawable_amount = $amount - (($amount * 5) / 100);
			$sql = "SELECT SUM(withdrawable) AS total FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WHERE method_number = '".$this->db->escape($method_number)."' AND DATE(created_date) = DATE(NOW())";
			$query_result = $this->db->query($sql);
			if($query_result->row['total'] + $withdrawable_amount > 50000) {
				return 1;
			} else {
				return 0;
			}
		}
	}

	public function denyWithdrawRequest_Branch($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_from_branch` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW(), comments = 'CANCELED BY CUSTOMER' WHERE id = '" . (int)$withdraw_id . "'");
		return 1;
	}
}