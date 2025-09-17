<?php
class ModelShopkeeperTransactionHistory extends Model {

	public function getTransactionHistory($data = array()) {
		$sql = "
			SELECT 
				SKT.id AS transaction_id,
				B.branch_id,
				B.branch_name,
				SKT.shop_keeper_id,
				SKRR.shop_name,
				SKT.customer_id,
				(C.firstname + ' ' + C.lastname) AS customer_name,
				C.telephone,
				SKT.transaction_amount,
				SKT.transaction_date,
				SKT.earned_point
			FROM btc_shop_keeper_transactions SKT 
			INNER JOIN btc_shop_keeper_register_request SKRR ON SKRR.shop_keeper_id = SKT.shop_keeper_id
			INNER JOIN btc_customer C on C.customer_id = SKT.customer_id
			INNER JOIN btc_branch B ON B.branch_id = SKRR.requested_branch_id AND B.is_deleted <> 1 
			WHERE SKT.is_deleted = 0
		";

		if (!empty($data['filter_branch_name_id'])) {
			$sql .= " AND B.branch_id = " . $this->db->escape($data['filter_branch_name_id']) . "";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND SKT.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND SKT.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_telephone'])) {
			$sql .= " AND C.telephone = '" . $this->db->escape($data['filter_telephone']) . "'";
		}

		if (!empty($data['filter_transaction_amount'])) {
			$sql .= " AND SKT.transaction_amount = '" . $this->db->escape($data['filter_transaction_amount']) . "'";
		}

		if (!empty($data['filter_transaction_from_date']) && !empty($data['filter_transaction_to_date'])) {
			$sql .= " AND SKT.transaction_date BETWEEN DATE('".$this->db->escape($data['filter_transaction_from_date'])."') AND DATE('".$this->db->escape($data['filter_transaction_to_date'])."') ";
		}

		if (!empty($data['filter_earned_point'])) {
			$sql .= " AND SKT.earned_point = '" . $this->db->escape($data['filter_earned_point']) . "'";
		}

		$sort_data = array(
			'SKT.id',
			'B.branch_name',
			'SKRR.shop_name',
			'SKT.customer_id',
			'C.telephone',
			'SKT.transaction_amount',
			'SKT.transaction_date',
			'SKT.earned_point'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY SKT.id";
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

	public function getTotalTransaction($data = array())
	{
		$sql = "
			SELECT COUNT(*) AS Total
			FROM btc_shop_keeper_transactions SKT 
			INNER JOIN btc_shop_keeper_register_request SKRR ON SKRR.shop_keeper_id = SKT.shop_keeper_id
			INNER JOIN btc_customer C on C.customer_id = SKT.customer_id
			INNER JOIN btc_branch B ON B.branch_id = SKRR.requested_branch_id AND B.is_deleted <> 1 
			WHERE SKT.is_deleted = 0
		";

		if (!empty($data['filter_branch_name_id'])) {
			$sql .= " AND B.branch_id = " . $this->db->escape($data['filter_branch_name_id']) . "";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND SKT.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_customer_id'])) {
			$sql .= " AND SKT.customer_id = '" . $this->db->escape($data['filter_customer_id']) . "'";
		}

		if (!empty($data['filter_telephone'])) {
			$sql .= " AND C.telephone = '" . $this->db->escape($data['filter_telephone']) . "'";
		}

		if (!empty($data['filter_transaction_amount'])) {
			$sql .= " AND SKT.transaction_amount = '" . $this->db->escape($data['filter_transaction_amount']) . "'";
		}

		if (!empty($data['filter_transaction_from_date']) && !empty($data['filter_transaction_to_date'])) {
			$sql .= " AND SKT.transaction_date BETWEEN DATE('".$this->db->escape($data['filter_transaction_from_date'])."') AND DATE('".$this->db->escape($data['filter_transaction_to_date'])."') ";
		}

		if (!empty($data['filter_earned_point'])) {
			$sql .= " AND SKT.earned_point = '" . $this->db->escape($data['filter_earned_point']) . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['Total'];
	}
}