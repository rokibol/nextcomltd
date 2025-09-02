<?php
class ModelCustomerWithdrawRequest extends Model {
	public function getWithdrawRequestFromBranch($data = array()) {
		$sql = "
			SELECT 
				WCBFB.id AS withdraw_id,
				WCBFB.branch_id,
				B.branch_name,
				WCBFB.customer_id,
				CONCAT(c.firstname , ' ' , c.lastname) AS customer_name,
				WCBFB.withdraw_amount,
				WCBFB.withdrawable,
				WCBFB.service_charge,
				WCBFB.is_approved,
				WCBFB.created_by,
				WCBFB.created_date,
				WCBFB.approved_by,
				WCBFB.phone_number,
				u.firstname,
				u.lastname,
				WCBFB.approve_date
			FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WCBFB 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = WCBFB.branch_id AND (B.is_deleted IS NULL OR B.is_deleted = 0)
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = WCBFB.approved_by 
			WHERE 1 = 1 
		";

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND WCBFB.branch_id = '" . $this->db->escape($data['filter_branch_id']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.`withdraw_amount` = " . $this->db->escape($data['filter_withdraw_amount']);
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.`withdrawable` = " . $this->db->escape($data['filter_withdrawable']);
		}

		if (!empty($data['filter_withdraw_phone_number'])) {
			$sql .= " AND WCBFB.`phone_number` LIKE '%" . $this->db->escape($data['filter_withdraw_phone_number'])."%'";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$sql .= " ORDER BY WCBFB.`id` DESC";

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

	public function getTotalWithdrawRequestFromBranch($data = array()) {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdraw_amount) AS total_amount,
				SUM(WCBFB.withdrawable) AS total_withdrawable_amount
			FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WCBFB 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = WCBFB.branch_id AND (B.is_deleted IS NULL OR B.is_deleted = 0)
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = WCBFB.approved_by 
			WHERE 1 = 1 
		";

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND WCBFB.branch_id = '" . $this->db->escape($data['filter_branch_id']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.`withdraw_amount` = " . $this->db->escape($data['filter_withdraw_amount']);
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.`withdrawable` = " . $this->db->escape($data['filter_withdrawable']);
		}

		if (!empty($data['filter_withdraw_phone_number'])) {
			$sql .= " AND WCBFB.`phone_number` LIKE '%" . $this->db->escape($data['filter_withdraw_phone_number'])."%'";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function getWithdrawRequestMobileBanking($data = array()) {
		$sql = "
			SELECT 
				WCBFB.id AS withdraw_id,
				WCBFB.withdraw_method_id,
				WM.method_name,
				WCBFB.method_number,
				WCBFB.customer_id,
				CONCAT(c.firstname , ' ' , c.lastname) AS customer_name,
				WCBFB.withdraw_amount,
				WCBFB.withdrawable,
				WCBFB.service_charge,
				WCBFB.is_approved,
				WCBFB.created_by,
				WCBFB.created_date,
				WCBFB.approved_by,
				u.firstname,
				u.lastname,
				WCBFB.approve_date
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = WCBFB.approved_by 
			WHERE WCBFB.is_disbursment_process = 0  
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$sql .= " ORDER BY WCBFB.`id` ASC";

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

	public function getWithdrawMethods($data = array()) {
		$sql = " SELECT * FROM " . DB_PREFIX . "withdraw_method";

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getTotalWithdrawRequestMobileBanking($data = array()) {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdraw_amount) AS withdraw_total 
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			WHERE WCBFB.is_disbursment_process = 0 
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function getWithdrawRequestMobileBankingDisbursment($data = array()) {
		$sql = "
			SELECT 
				WCBFB.id AS withdraw_id,
				WCBFB.withdraw_method_id,
				WM.method_name,
				WCBFB.method_number,
				WCBFB.customer_id,
				CONCAT(c.firstname , ' ' , c.lastname) AS customer_name,
				WCBFB.withdraw_amount,
				WCBFB.withdrawable,
				WCBFB.service_charge,
				WCBFB.is_approved,
				WCBFB.created_by,
				WCBFB.created_date,
				WCBFB.approved_by,
				u.firstname,
				u.lastname,
				WCBFB.approve_date,
				WCBFB.disbursment_status
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = WCBFB.approved_by 
			WHERE WCBFB.is_disbursment_process = 1 
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$sql .= " ORDER BY WCBFB.`id` ASC";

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

	public function getTotalWithdrawRequestMobileBankingDisbursment($data = array()) {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdraw_amount) AS withdraw_total 
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			WHERE WCBFB.is_disbursment_process = 1 
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function getWithdrawRequestMobileBankingPaymentHistory($data = array()) {
		$sql = "
			SELECT 
				WCBFB.id AS withdraw_id,
				WCBFB.withdraw_method_id,
				WM.method_name,
				WCBFB.method_number,
				WCBFB.customer_id,
				CONCAT(c.firstname , ' ' , c.lastname) AS customer_name,
				WCBFB.withdraw_amount,
				WCBFB.withdrawable,
				WCBFB.service_charge,
				WCBFB.is_approved,
				WCBFB.created_by,
				WCBFB.created_date,
				WCBFB.approved_by,
				u.firstname,
				u.lastname,
				WCBFB.approve_date,
				WCBFB.disbursment_status
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			LEFT JOIN " . DB_PREFIX . "user u ON u.user_id = WCBFB.approved_by 
			WHERE 1 = 1 
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$sql .= " ORDER BY WCBFB.`id` ASC";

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

	public function getTotalWithdrawRequestMobileBankingPaymentHistory($data = array()) {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdraw_amount) AS withdraw_total 
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			WHERE 1 = 1 
		";

		if (!empty($data['filter_payment_method_id'])) {
			$sql .= " AND WCBFB.withdraw_method_id = '" . $this->db->escape($data['filter_payment_method_id']) . "'";
		}

		if (!empty($data['filter_user_id'])) {
			$sql .= " AND WCBFB.approved_by = '" . $this->db->escape($data['filter_user_id']) . "'";
		}

		if (!empty($data['filter_payment_number'])) {
			$sql .= " AND WCBFB.method_number = '" . $this->db->escape($data['filter_payment_number']) . "'";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND WCBFB.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_created_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) = DATE('" . $this->db->escape($data['filter_created_date']) . "')";
		}

		if (!empty($data['filter_withdraw_from_date']) && !empty($data['filter_withdraw_to_date'])) {
			$sql .= " AND DATE(WCBFB.`created_date`) BETWEEN DATE('" . $this->db->escape($data['filter_withdraw_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_withdraw_to_date']) . "')";
		}

		if (!empty($data['filter_withdraw_amount'])) {
			$sql .= " AND WCBFB.withdraw_amount = '" . $this->db->escape($data['filter_withdraw_amount']) . "'";
		}

		if (!empty($data['filter_withdrawable'])) {
			$sql .= " AND WCBFB.withdrawable = '" . $this->db->escape($data['filter_withdrawable']) . "'";
		}

		if (!empty($data['filter_is_approved'])) {
			$sql .= " AND WCBFB.`is_approved` = " . $data['filter_is_approved'];
		} else {
			$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";
		}

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function get_withdraw_pending_total_balance() {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdrawable) AS withdraw_total 
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			WHERE WCBFB.is_disbursment_process = 0 
		";
		$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function get_withdraw_pending_total_balance_disbursment() {
		$sql = "
			SELECT 
				COUNT(WCBFB.id) AS total,
				SUM(WCBFB.withdrawable) AS withdraw_total 
			FROM " . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking WCBFB 
			LEFT JOIN " . DB_PREFIX . "withdraw_method WM ON WM.id = WCBFB.withdraw_method_id 
			LEFT JOIN " . DB_PREFIX . "customer c ON c.customer_id = WCBFB.customer_id 
			WHERE WCBFB.is_disbursment_process = 1
		";
		$sql .= " AND (WCBFB.is_approved = 0 OR WCBFB.is_approved IS NULL)";

		$query = $this->db->query($sql);

		return $query->row;
	}

	public function approveWithdrawRequest_Branch($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_from_branch` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function denyWithdrawRequest_Branch($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_from_branch` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function approveWithdrawRequest_MobileBanking($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW(), is_disbursment_process = '2' WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function denyWithdrawRequest_MobileBanking($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW(), is_disbursment_process = '2' WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function doShortListAllForDisbursment($withdraw_method_id) {
		if($withdraw_method_id) {
			$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_disbursment_process = '1' WHERE (is_approved = '0' OR approved_by IS NULL) AND withdraw_method_id = " . $withdraw_method_id);
		}
	}

	public function approveAllDisbursmented($approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_disbursment_process = '2', is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE is_approved = '0' AND is_disbursment_process = '1'");
	}

	public function approveWithdrawRequest_MobileBankingByCustomerWithMobile($customer_id, $mobile_number, $approved_by, $status) {
		$sql = "UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW(), is_disbursment_process = '2', disbursment_status = '".$this->db->escape($status)."' WHERE customer_id = '" . (int)$customer_id . "' AND method_number = '" . $this->db->escape($mobile_number) . "'";
		$this->db->query($sql);
	}

	public function updateDisbursmentStatus_MobileBankingByCustomerWithMobile($customer_id, $mobile_number, $status) {
		$sql = "UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET disbursment_status = '".$this->db->escape($status)."' WHERE customer_id = '" . (int)$customer_id . "' AND method_number = '" . $this->db->escape($mobile_number) . "'";
		$this->db->query($sql);
	}

	public function approveWithdrawRequest_MobileBankingImportDisbursment($withdraw_id, $approved_by, $status) {
		$sql = "UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW(), is_disbursment_process = '2', disbursment_status = '".$this->db->escape($status)."' WHERE id = '" . (int)$withdraw_id . "'";
		$this->db->query($sql);
	}

	public function updateDisbursmentStatus_MobileBankingImportDisbursment($withdraw_id, $status) {
		$sql = "UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET disbursment_status = '".$this->db->escape($status)."' WHERE id = '" . (int)$withdraw_id . "'";
		$this->db->query($sql);
	}

	public function denyWithdrawRequest_MobileBankingImportDisbursment($withdraw_id, $approved_by, $status) {
		$sql = "UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW(), is_disbursment_process = '2', disbursment_status = '".$this->db->escape($status)."' WHERE id = '" . (int)$withdraw_id . "'";
		$this->db->query($sql);
	}
}