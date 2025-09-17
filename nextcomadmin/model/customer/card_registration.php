<?php
class ModelCustomerCardRegistration extends Model {
	public function getCardRegistrationList($data = array()) {
		$sql = "
			SELECT * FROM " . DB_PREFIX . "customer_card_registration  CCR WHERE 1 = 1 
		";

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND CCR.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_name'])) {
			$sql .= " AND CCR.name = '" . $this->db->escape($data['filter_name']) . "'";
		}

		if (!empty($data['filter_mobile_number'])) {
			$sql .= " AND CCR.mobile_number = '" . $this->db->escape($data['mobile_number']) . "'";
		}

		if (!empty($data['filter_email'])) {
			$sql .= " AND CCR.email = '" . $this->db->escape($data['email']) . "'";
		}

		$sql .= " ORDER BY CCR.`customer_id` ASC";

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

	public function approveWithdrawRequest_Branch($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_from_branch` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function denyWithdrawRequest_Branch($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_from_branch` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function approveWithdrawRequest_MobileBanking($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '1', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}

	public function denyWithdrawRequest_MobileBanking($withdraw_id, $approved_by) {
		$this->db->query("UPDATE `" . DB_PREFIX . "withdraw_customer_balance_by_mobile_banking` SET is_approved = '2', approved_by = '".(int)$approved_by."', approve_date = NOW() WHERE id = '" . (int)$withdraw_id . "'");
	}
}