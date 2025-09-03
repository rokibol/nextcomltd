<?php
class ModelCompanyBranch extends Model {
	public function addBranch($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "branch SET branch_name = '" . $data['branch_name'] . "', branch_owner = '" . $data['branch_owner'] . "', reference_customer_id = '" . $data['reference_customer_id'] . "', introducer_customer_id = '" . $data['introducer_customer_id'] . "', owner_picture = '" . $data['owner_picture'] . "', owner_phone = '" . $data['owner_phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$branch_id = $this->db->getLastId();

		return $branch_id;
	}

	public function editBranch($branch_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch SET branch_name = '" . $data['branch_name'] . "', branch_owner = '" . $data['branch_owner'] . "', reference_customer_id = '" . $data['reference_customer_id'] . "', introducer_customer_id = '" . $data['introducer_customer_id'] . "', owner_picture = '" . $data['owner_picture'] . "', owner_phone = '" . $data['owner_phone'] . "', geo_zone_id = '" . (int)$data['geo_zone_id'] . "', updated_by = '', updated_date = '' WHERE branch_id = '" . (int)$branch_id . "'");
	}

	public function deleteBranch($branch_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "branch SET is_deleted = 1 WHERE branch_id = '" . (int)$branch_id . "'");
	}

	public function getBranch($branch_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "branch WHERE branch_id = '" . (int)$branch_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function ApproveWithdrawRecordFromCompany($withdraw_branch_from_company_id)
	{
		$this->db->query("UPDATE " . DB_PREFIX . "withdraw_branch_from_company SET is_approved = 1 WHERE withdraw_branch_from_company_id = '" . (int)$withdraw_branch_from_company_id . "'");
	}

	public function ApproveWithdrawRecordToBank($withdraw_branch_to_bank_id)
	{
		$this->db->query("UPDATE " . DB_PREFIX . "withdraw_branch_to_bank SET is_approved = 1 WHERE withdraw_branch_to_bank_id = '" . (int)$withdraw_branch_to_bank_id . "'");
	}

	public function getBranchByUser($user_id)
	{
		$query_sql = "
		SELECT * FROM (
			SELECT 0 AS branch_id, 'NEXTCOM' AS branch_name
			UNION ALL
			SELECT B.branch_id, B.branch_name FROM " . DB_PREFIX . "branch_users BU  INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = BU.branch_id  WHERE BU.user_id = ".$user_id."
			) AS UserBranch ORDER BY branch_id DESC LIMIT 0, 1
		";
		$query = $this->db->query($query_sql);
		return $query->row;
	}

	public function getBranches($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "branch br WHERE (br.is_deleted <> 1) AND br.branch_id != 49 ";

		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_branch_owner'])) {
			$sql .= " AND br.branch_owner LIKE '%" . $this->db->escape($data['filter_branch_owner']) . "%'";
		}

		if (!empty($data['filter_owner_phone'])) {
			$sql .= " AND br.owner_phone LIKE '%" . $this->db->escape($data['filter_owner_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
			//$geo_zone_path_sql = "SELECT IFNULL(GROUP_CONCAT(path_id SEPARATOR ','), 0) AS path_ids FROM btc_area_zone_path WHERE area_zone_id = " . $filter_geo_zone_id;
			
			$geo_zone_path_sql = "
			SELECT 
			IFNULL(GROUP_CONCAT(area_zone_id SEPARATOR ','), 0) AS path_ids
			FROM (
				SELECT area_zone_id FROM " . DB_PREFIX . "area_zone_path WHERE path_id = ".$filter_geo_zone_id."  GROUP BY area_zone_id ORDER BY area_zone_id ASC
			) AS zone_path
			";

			$geo_zone_path_result = $this->db->query($geo_zone_path_sql);
			if($geo_zone_path_result)
			{
				$geo_zone_path_ids = $geo_zone_path_result->row['path_ids'];
			}
			
			$sql .= " AND br.geo_zone_id IN (" . $geo_zone_path_ids . ")";
		}

		$sort_data = array(
			'br.branch_name',
			'br.branch_owner',
			'br.owner_phone'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY br.branch_name";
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

	public function getTotalBranches($data = array()) {
		
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "branch br WHERE is_deleted <> 1 AND br.branch_id != 49 ";
		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_branch_owner'])) {
			$sql .= " AND br.branch_owner LIKE '%" . $this->db->escape($data['filter_branch_owner']) . "%'";
		}

		if (!empty($data['filter_owner_phone'])) {
			$sql .= " AND br.owner_phone LIKE '%" . $this->db->escape($data['filter_owner_phone']) . "%'";
		}

		if (!empty($data['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $data['filter_geo_zone_id'];
			$geo_zone_path_ids = '';
			
			//$geo_zone_path_sql = "SELECT IFNULL(GROUP_CONCAT(path_id SEPARATOR ','), 0) AS path_ids FROM btc_area_zone_path WHERE area_zone_id = " . $filter_geo_zone_id;
			
			$geo_zone_path_sql = "
			SELECT 
			IFNULL(GROUP_CONCAT(area_zone_id SEPARATOR ','), 0) AS path_ids
			FROM (
				SELECT area_zone_id FROM btc_area_zone_path WHERE path_id = ".$filter_geo_zone_id."  GROUP BY area_zone_id ORDER BY area_zone_id ASC
			) AS zone_path
			";

			$geo_zone_path_result = $this->db->query($geo_zone_path_sql);
			if($geo_zone_path_result)
			{
				$geo_zone_path_ids = $geo_zone_path_result->row['path_ids'];
			}
			
			$sql .= " AND br.geo_zone_id IN (" . $geo_zone_path_ids . ")";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getBranchUsers($branch_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}

		if ($limit < 1) {
			$limit = 10;
		}

		$query_sql = "
			SELECT 
				BU.branch_user_id, 
				BU.branch_id, 
				BU.user_id, 
				U.username,
				U.firstname,
				U.lastname,
				U.email,
				U.image,
				BU.created_by, 
				BU.created_date, 
				BU.updated_by, 
				BU.updated_date
			FROM " . DB_PREFIX . "branch_users BU 
			INNER JOIN " . DB_PREFIX . "branch B ON B.branch_id = BU.branch_id AND (B.is_deleted IS NULL OR B.is_deleted != 1)
			INNER JOIN " . DB_PREFIX . "user U ON U.user_id = BU.user_id
			WHERE BU.branch_id = $branch_id AND (BU.is_deleted IS NULL OR BU.is_deleted != 1)
			ORDER BY BU.created_date DESC
			LIMIT ".(int)$start.", ".(int)$limit."
		";
		//$query = $this->db->query("SELECT oh.date_added, os.name AS status, oh.comment, oh.notify FROM " . DB_PREFIX . "order_history oh LEFT JOIN " . DB_PREFIX . "order_status os ON oh.order_status_id = os.order_status_id WHERE oh.order_id = '" . (int)$order_id . "' AND os.language_id = '" . (int)$this->config->get('config_language_id') . "' ORDER BY oh.date_added DESC LIMIT " . (int)$start . "," . (int)$limit);
		$query = $this->db->query($query_sql);

		return $query->rows;
	}

	public function getTotalBranchUsers($branch_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "branch_users BU WHERE BU.branch_id = '" . (int)$branch_id . "' AND (BU.is_deleted IS NULL OR BU.is_deleted != 1)");

		return $query->row['total'];
	}

	public function getBranchRemainCalculationAmount($branch_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "branch_calculation_remain_amount` WHERE `branch_id` = '" . $this->db->escape($branch_id) . "'");

		return $query->row;
	}

	public function saveBranchRemainCalculationAmount($branch_id, $remain_amount)
	{
		$sql = "
		INSERT INTO " . DB_PREFIX . "branch_calculation_remain_amount(branch_id, remain_amount) 
		VALUES (".$branch_id.", ".(float)$remain_amount.") 
		ON DUPLICATE KEY UPDATE remain_amount = '".(float)$remain_amount."'";
		$this->db->query($sql);
	}

	public function getBalance($branch_id)
	{
		if($branch_id) {
			$sql = "
			SELECT SUM(Amount) AS Balance 
			FROM 
			(
				SELECT SUM(transfer_amount) AS Amount FROM " . DB_PREFIX . "company_to_branch_balance_transfer CTBBT WHERE CTBBT.company_branch_id = ".$branch_id." AND (CTBBT.is_deleted = 0 OR CTBBT.is_deleted != 1)
				UNION ALL 
				SELECT 0 - SUM(transaction_amount) AS Amount FROM " . DB_PREFIX . "branch_transactions BT WHERE BT.company_branch_id = ".$branch_id." AND (BT.is_deleted = 0 OR BT.is_deleted != 1)
				UNION ALL
				SELECT 0 - SUM(BSKBT.transfer_amount) AS Amount FROM " . DB_PREFIX . "shop_keeper_balance_transfer BSKBT WHERE BSKBT.company_branch_id = ".$branch_id." AND (BSKBT.is_deleted = 0 OR BSKBT.is_deleted != 1) 
				UNION ALL
				SELECT SUM(WBBB.amount) AS Amount FROM " . DB_PREFIX . "withdraw_branch_to_branch_balance WBBB WHERE WBBB.to_branch_id = ".$branch_id." 
				UNION ALL 
				SELECT SUM(WCBFRB.withdrawable) AS Amount FROM " . DB_PREFIX . "withdraw_customer_balance_from_branch WCBFRB WHERE WCBFRB.branch_id = ".$branch_id." AND WCBFRB.is_approved = 1 AND WCBFRB.approved_by IN (SELECT user_id FROM " . DB_PREFIX . "branch_users BU WHERE BU.branch_id = ".$branch_id.")
			) AS BranchBalance
			";
			
			$query = $this->db->query($sql);

			return $query->row['Balance'];
		} else {
			return 0;
		}
	}

	public function getBranchTransactionBalance($branch_id)
	{
		if($branch_id) {
			$sql = "SELECT IFNULL(ROUND(SUM(Amount), 5), 0) AS Balance
			FROM 
			(
				SELECT IFNULL(ROUND(SUM(transaction_amount), 5), 0) AS Amount FROM " . DB_PREFIX . "branch_transactions_reference BTR WHERE BTR.company_branch_id = ".$branch_id." AND (BTR.is_deleted = 0 OR BTR.is_deleted != 1)
				UNION ALL
				SELECT 0 - SUM(withdraw_amount) FROM " . DB_PREFIX . "withdraw_branch_from_company WBFC WHERE WBFC.branch_id = ".$branch_id."
				UNION ALL
				SELECT 0 - SUM(withdraw_amount) FROM " . DB_PREFIX . "withdraw_branch_to_bank WBTB WHERE WBTB.branch_id = ".$branch_id." 
				UNION ALL
				SELECT 0 - SUM(amount) FROM " . DB_PREFIX . "withdraw_branch_to_branch_balance WBBB WHERE WBBB.from_branch_id = ".$branch_id."
			) AS BranchTransactionBalance
			";
			
			$query = $this->db->query($sql);

			return $query->row['Balance'];
		} else {
			return 0;
		}
	}

	public function addWithdrawAmountFromCompany($data) {

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_branch_from_company SET branch_id = '" . $data['branch_id'] . "', withdraw_amount = '" . $this->db->escape($data['withdraw_amount']) . "', date_added = NOW(), is_approved = 0");

		$branch_id = $this->db->getLastId();

		return $branch_id;
	}

	public function addRechargeBranchBalance($data) {

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_branch_to_branch_balance SET from_branch_id = '" . $data['branch_id'] . "', to_branch_id = '" . $data['branch_id'] . "', amount = '" . $this->db->escape($data['recharge_amount']) . "', date_added = NOW(), branch_user_id = '" . $data['branch_user_id'] . "'");

		$branch_id = $this->db->getLastId();

		return $branch_id;
	}

	public function addWithdrawBankDeposit($data) {

		$this->db->query("INSERT INTO " . DB_PREFIX . "withdraw_branch_to_bank SET branch_id = '" . $data['branch_id'] . "', receive_method_id = '" . $data['receive_method_id'] . "', withdraw_amount = '" . $this->db->escape($data['withdraw_amount']) . "', date_added = NOW(), is_approved = 0");

		$branch_id = $this->db->getLastId();

		return $branch_id;
	}

	public function getWithdrawRecordFromCompany($data) {
		$sql = "SELECT wbfc.withdraw_branch_from_company_id, wbfc.branch_id, B.branch_name, wbfc.withdraw_amount, wbfc.date_added, wbfc.is_approved FROM btc_withdraw_branch_from_company wbfc INNER JOIN btc_branch B ON B.branch_id = wbfc.branch_id WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND wbfc.branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND wbfc.withdraw_amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(wbfc.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (empty($data['filter_is_branch_manager']) || $data['filter_is_branch_manager'] == false)
		{
			$sql .= " AND wbfc.is_approved != 1 ";
		}

		$sort_data = array(
			'B.branch_name',
			'wbfc.withdraw_amount',
			'wbfc.date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY B.branch_name";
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

	public function getTotalWithdrawRecordFromCompany($data) {
		$sql = "SELECT COUNT(withdraw_branch_from_company_id) AS total FROM btc_withdraw_branch_from_company WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND withdraw_amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND date_added = '" . $this->db->escape($data['filter_date_added']) . "'";
		}

		if (empty($data['filter_is_branch_manager']) || $data['filter_is_branch_manager'] == false)
		{
			$sql .= " AND is_approved != 1 ";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}


	public function getWithdrawBranchToBank($data) {
		$sql = "
		SELECT WBB.withdraw_branch_to_bank_id, WBB.branch_id, B.branch_name, WBB.receive_method_id, RM.receive_method_name, WBB.withdraw_amount, WBB.date_added, WBB.is_approved FROM btc_withdraw_branch_to_bank WBB 
		INNER JOIN btc_branch B ON B.branch_id = WBB.branch_id 
		INNER JOIN btc_receive_method RM ON RM.receive_method_id = WBB.receive_method_id 
		WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND WBB.branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND WBB.receive_method_id = '" . $this->db->escape($data['filter_receive_method_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND WBB.withdraw_amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(WBB.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (empty($data['filter_is_branch_manager']) || $data['filter_is_branch_manager'] == false)
		{
			$sql .= " AND WBB.is_approved != 1 ";
		}

		$sort_data = array(
			'B.branch_name',
			'WBB.withdraw_amount',
			'WBB.date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY B.branch_name";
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

	public function getTotalWithdrawBranchToBank($data) {
		$sql = "
		SELECT COUNT(WBB.withdraw_branch_to_bank_id) AS total FROM btc_withdraw_branch_to_bank WBB 
		INNER JOIN btc_branch B ON B.branch_id = WBB.branch_id 
		INNER JOIN btc_receive_method RM ON RM.receive_method_id = WBB.receive_method_id 
		WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND WBB.branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_receive_method_id'])) {
			$sql .= " AND WBB.receive_method_id = '" . $this->db->escape($data['filter_receive_method_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND WBB.withdraw_amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(WBB.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		if (empty($data['filter_is_branch_manager']) || $data['filter_is_branch_manager'] == false)
		{
			$sql .= " AND WBB.is_approved != 1 ";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getRechargeBalance($data) {
		$sql = "
		SELECT withdraw_branch_to_branch_balance_id, from_branch_id, B1.branch_name, to_branch_id, B2.branch_name, amount, date_added, branch_user_id FROM btc_withdraw_branch_to_branch_balance WBBB 
		INNER JOIN btc_branch B1 ON WBBB.from_branch_id = B1.branch_id
		INNER JOIN btc_branch B2 ON WBBB.to_branch_id = B2.branch_id
		WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND WBBB.from_branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND WBBB.amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(WBBB.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		$sort_data = array(
			'B1.branch_name',
			'WBBB.withdraw_amount',
			'WBBB.date_added'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY B1.branch_name";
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

	public function getTotalRechargeBalance($data) {
		$sql = "
		SELECT COUNT(withdraw_branch_to_branch_balance_id) AS total FROM btc_withdraw_branch_to_branch_balance WBBB 
		INNER JOIN btc_branch B1 ON WBBB.from_branch_id = B1.branch_id
		INNER JOIN btc_branch B2 ON WBBB.to_branch_id = B2.branch_id
		WHERE 1 = 1 ";
		
		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND WBBB.from_branch_id = '" . $this->db->escape($data['filter_company_branch_id']) . "'";
		}

		if (!empty($data['filter_amount'])) {
			$sql .= " AND WBBB.amount = '" . $this->db->escape($data['filter_amount']) . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND DATE(WBBB.date_added) = DATE('" . $this->db->escape($data['filter_date_added']) . "')";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}