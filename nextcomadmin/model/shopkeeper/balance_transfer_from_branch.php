<?php
class ModelShopkeeperBalanceTransferFromBranch extends Model {
	public function addBalanceTransfer($data) {
		$user_id = $this->user->getId();
		$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_balance_transfer SET company_branch_id = '" . $data['company_branch_id'] . "', transfer_amount = '" . $data['transfer_amount'] . "', transfer_date = '" . $data['transfer_date'] . "', shop_keeper_id = '" . $data['shop_keeper_id'] . "', created_by = '".$user_id."', created_date = NOW(), is_deleted = 0");
		$id = $this->db->getLastId();

		if(isset($data['company_to_shop_balance_transfer']) && $data['company_to_shop_balance_transfer'] == 1) {
			$shopper_branch_id = $data['shopper_branch_id'];
			$this->addBranchIncomeAndPoint($shopper_branch_id, $data['transfer_amount']);
		} else {
			$this->addBranchIncomeAndPoint($data['company_branch_id'], $data['transfer_amount']);
		}

		return $id;
	}

	private function addBranchIncomeAndPoint($branch_id, $transfer_amount)
	{
		$this->load->model('company/branch');
		$branch_info = $this->model_company_branch->getBranch($branch_id);

		//11.76 and 2 taka equivalant point.
		if(isset($branch_info['reference_customer_id'])) {
			$reference_customer_id = (int)$branch_info['reference_customer_id'];
			$introducer_customer_id = (int)$branch_info['introducer_customer_id'];
			if($reference_customer_id > 0) {

				$reference_transaction_amount = ($transfer_amount * 11.76) / 1000;

				$earned_point = ($transfer_amount * 0.33333) / 1000;

				$reference_earned_point = $earned_point / 2;

				$sql = "INSERT INTO " . DB_PREFIX . "branch_transactions_reference SET company_branch_id = '" . $branch_id . "', customer_id = '" . $reference_customer_id . "', transaction_amount = '" . (float)$reference_transaction_amount . "', previous_remain_amount = '', earned_point = ".$earned_point.", transaction_date = NOW(), created_by = '', created_date = '', is_deleted = 0, introducer_customer_id = " . $introducer_customer_id . ", reference_earned_point = " . $reference_earned_point;
			
				$this->db->query($sql);

				$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $reference_customer_id . ", ".$earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$earned_point."");
				$this->db->query("INSERT INTO " . DB_PREFIX . "shop_keeper_transactions_customer_point_summery (customer_id, earned_point_summery) VALUES(" . $introducer_customer_id . ", ".$reference_earned_point.") ON DUPLICATE KEY UPDATE earned_point_summery = earned_point_summery + ".$reference_earned_point."");
			}
		}
	}

	public function getBalanceTransfer($balance_transfer_id) {
		$query = $this->db->query("
			SELECT
				skbt.balance_transfer_id, 
				skbt.company_branch_id, 
				B.branch_name,
				skbt.transfer_amount, 
				skbt.transfer_date, 
				skbt.transfer_method_id, 
				skbt.shop_keeper_id,
				skrr.shop_name,
				skbt.created_by, 
				skbt.created_date, 
				skbt.updated_by, 
				skbt.updated_date, 
				skbt.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_transfer skbt
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbt.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbt.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			WHERE (skbt.is_deleted IS NULL OR skbt.is_deleted != 1)
			AND skbt.balance_transfer_id = ".$balance_transfer_id."
		");

		return $query->row;
	}

	public function getBalanceTransferFromBranchs($data = array()) {
		$sql = "
			SELECT
				skbt.balance_transfer_id, 
				skbt.company_branch_id, 
				B.branch_name,
				skbt.transfer_amount, 
				DATE(skbt.transfer_date) AS transfer_date, 
				skbt.shop_keeper_id,
				skrr.shop_name,
				skbt.created_by, 
				skbt.created_date, 
				CONCAT(bu.firstname, ' ' , bu.lastname) AS transfer_by,
				skbt.updated_by, 
				skbt.updated_date, 
				skbt.is_deleted
			FROM " . DB_PREFIX . "shop_keeper_balance_transfer skbt
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = skbt.company_branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "shop_keeper_register_request skrr ON skrr.shop_keeper_id = skbt.shop_keeper_id AND (skrr.is_deleted IS NULL OR skrr.is_deleted != 1)
			LEFT JOIN " . DB_PREFIX . "user bu ON bu.user_id = skbt.created_by
			WHERE (skbt.is_deleted IS NULL OR skbt.is_deleted != 1) 
		";

		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbt.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		} else {
			$sql .= " AND skbt.company_branch_id != 49 ";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbt.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_transfer_amount'])) {
			$sql .= " AND skbt.transfer_amount =" . $this->db->escape($data['filter_transfer_amount']) . "";
		}

		if (!empty($data['filter_transfer_from_date']) && !empty($data['filter_transfer_to_date'])) {
			$sql .= " AND DATE(skbt.transfer_date) BETWEEN DATE('" . $this->db->escape($data['filter_transfer_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_transfer_to_date']) . "')";
		}

		$sort_data = array(
			'B.branch_name',
			'skbt.requested_amount',
			'skbt.requested_date',
			'skbt.shop_keeper_id',
			'skrr.shop_name',
			'skbt.balance_transfer_id'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY skbt.balance_transfer_id";
		}

		if (isset($data['order']) && ($data['order'] == 'ASC')) {
			$sql .= " ASC";
		} else {
			$sql .= " DESC";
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

	public function getTotalBalanceTransferFromBranch($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "shop_keeper_balance_transfer skbt WHERE (skbt.is_deleted IS NULL OR skbt.is_deleted != 1) ";
		if (!empty($data['filter_branch_id'])) {
			$sql .= " AND skbt.company_branch_id =" . $this->db->escape($data['filter_branch_id']) . "";
		} else {
			$sql .= " AND skbt.company_branch_id != 49 ";
		}

		if (!empty($data['filter_shop_keeper_id'])) {
			$sql .= " AND skbt.shop_keeper_id = " . $this->db->escape($data['filter_shop_keeper_id']) . "";
		}

		if (!empty($data['filter_transfer_amount'])) {
			$sql .= " AND skbt.transfer_amount =" . $this->db->escape($data['filter_transfer_amount']) . "";
		}

		if (!empty($data['filter_transfer_from_date']) && !empty($data['filter_transfer_to_date'])) {
			$sql .= " AND DATE(skbt.transfer_date) BETWEEN DATE('" . $this->db->escape($data['filter_transfer_from_date']) . "') AND DATE('" . $this->db->escape($data['filter_transfer_to_date']) . "')";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function return_amount_to_company($data = array()) {
		if(isset($data['transfer_id'])) {
			$sql = "UPDATE btc_shop_keeper_balance_transfer SET is_deleted = 1, updated_date = NOW(), updated_by = " . $data['return_by_user_id'] . " WHERE balance_transfer_id = " . $this->db->escape($data['transfer_id']);
			$this->db->query($sql);
		}
	}
}