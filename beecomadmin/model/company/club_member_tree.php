<?php
class ModelCompanyClubMemberTree extends Model {
	public function InsertClubMember($data = array())
	{
	    $is_auto_member = 0;
	    if(isset($data['is_auto_member']))
	    {
	        $is_auto_member = $data['is_auto_member'];
	    }
		$sql = "INSERT INTO " . DB_PREFIX . "club_member_tree SET club_bonus_fund_id = ".$data['club_bonus_fund_id'].", customer_id_as_club_member_id = ".$data['customer_id_as_club_member_id'].", parent_id = ".$data['parent_id'].", created_date = NOW(), is_auto_member = " . $is_auto_member . ", club_tree_chain_parent_id = " . $data['club_tree_chain_parent_id'] . ", level = " . $data['level'];
		$query = $this->db->query($sql);
		$club_id = $this->db->getLastId();
		
		$last_serial = $this->getLastSerial($data['club_bonus_fund_id']);

		$last_serial = $last_serial + 1;

		$this->db->query("UPDATE " . DB_PREFIX . "club_member_tree SET club_serial = ".$last_serial." WHERE id = " . $club_id);

		return $club_id;
	}

	public function getLastSerial($club_bonus_fund_id)
	{
		$sql = "SELECT IFNULL(MAX(club_serial), 0) AS last_serial FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = " . $club_bonus_fund_id;
		$query = $this->db->query($sql);
		$last_serial = $query->row['last_serial'];
		return $last_serial;
	}

	public function GetLastNodeParent($club_id_as_level) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = ".$club_id_as_level." ORDER BY id DESC LIMIT 0, 1";
		$query = $this->db->query($sql);
		$parent_id = $query->row['parent_id'];
		if($parent_id == 0) {
			return $query->row['id'];
		} else {
			return $parent_id;
		}
	}

	public function GetTreeFirstNode($club_id_as_level) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = ".$club_id_as_level." AND parent_id = 0";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function GetNodeInfo($node_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE id = ".$node_id;
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function GetTotalMemberInNode($club_id_as_level, $parent_id) {
		$sql = "SELECT COUNT(id) AS total_member FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = ".$club_id_as_level." AND parent_id = " . $parent_id;
		$query = $this->db->query($sql);
		$total_member = $query->row['total_member'];
		return $total_member;
	}

	public function GetParentFirstNode($club_id_as_level, $parent_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = ".$club_id_as_level." AND parent_id = ".$parent_id." ORDER BY id ASC LIMIT 0, 1";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function SaveClubMemberInList($customer_id) {
	    if(!$this->IsAutoMember($customer_id))
	    {
    		$sql = "
    		INSERT INTO " . DB_PREFIX . "club_member_list (customer_id, created_date)
    		SELECT * FROM (SELECT ".$customer_id." AS customer_id, NOW() AS created_date) AS temp
    		WHERE NOT EXISTS (
    			SELECT customer_id FROM " . DB_PREFIX . "club_member_list WHERE customer_id = ".$customer_id."
    		) LIMIT 1
    		";
    		$this->db->query($sql);

			$this->addClubCustomerToClubIncome($customer_id);
	    }
	}
	
	public function IsAutoMember($customer_id) {
	    $sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE customer_id_as_club_member_id = ".$customer_id." AND is_auto_member = 1 ORDER BY id ASC LIMIT 0, 1";
		$query = $this->db->query($sql);
		$is_auto_member = 0;
		if(isset($query->row) && isset($query->row['is_auto_member'])) {
		    $is_auto_member = $query->row['is_auto_member'];
		}
		return $is_auto_member;
	}

	public function GetClubMemberList() {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_list WHERE customer_id NOT IN (SELECT customer_id FROM " . DB_PREFIX . "customer_black_list)";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function addClubIncomeForCustomer($data = array()) {
		$sql = "INSERT INTO " . DB_PREFIX . "club_income_for_customer_source SET customer_id = ".$data['customer_id'].", income_amount = ".$data['income_amount'].", created_date = NOW(), tracking_number = ".$data['tracking_number'];
		$this->db->query($sql);
	}

	public function addClubCustomerToClubIncome($customer_id) {
		/*$sql = "INSERT INTO " . DB_PREFIX . "club_income_for_customer SET customer_id = ".$customer_id.", income_amount = 0, created_date = NOW()";
		$this->db->query($sql);*/

		$sql = "
    		INSERT INTO " . DB_PREFIX . "club_income_for_customer (customer_id, income_amount, created_date)
    		SELECT * FROM (SELECT " . $customer_id . " AS customer_id, 0 AS income_amount, NOW() AS created_date) AS temp
    		WHERE NOT EXISTS (
    			SELECT customer_id FROM " . DB_PREFIX . "club_income_for_customer WHERE customer_id = ".$customer_id."
    		) LIMIT 1
    		";
    	$this->db->query($sql);
	}

	public function getCustomerClubMember($club_bonus_fund_id, $root_member_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = ".$club_bonus_fund_id." AND parent_id = " . $root_member_id;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function addClubIncomeForCustomerFromSource($tracking_number) {
		$sql = "
			UPDATE " . DB_PREFIX . "club_income_for_customer
			INNER JOIN " . DB_PREFIX . "club_income_for_customer_source ON (" . DB_PREFIX . "club_income_for_customer.customer_id = " . DB_PREFIX . "club_income_for_customer_source.customer_id AND " . DB_PREFIX . "club_income_for_customer_source.tracking_number = ".$tracking_number.")
			SET " . DB_PREFIX . "club_income_for_customer.income_amount = (" . DB_PREFIX . "club_income_for_customer.income_amount + " . DB_PREFIX . "club_income_for_customer_source.income_amount), " . DB_PREFIX . "club_income_for_customer.created_date = NOW()
		";
		$this->db->query($sql);
	}

	public function deleteClubIncomeForCustomerSourceTracked($tracking_number) {
		$tracking_number_delete_sql = "DELETE FROM " . DB_PREFIX . "club_income_for_customer_source WHERE tracking_number = " . $tracking_number;
		$this->db->query($tracking_number_delete_sql);
	}

	public function GetCurrentLevelInfo($club_id_as_level)
	{
		$sql = "
			WITH RECURSIVE employee_paths AS
			( SELECT id,
					parent_id,
					1 lvl
			FROM " . DB_PREFIX . "club_member_tree
			WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_id_as_level." 
			UNION ALL
			SELECT e.id,
					e.parent_id,
					lvl+1
			FROM " . DB_PREFIX . "club_member_tree e
			INNER JOIN employee_paths ep ON ep.id = e.parent_id )
		SELECT id,
				parent_id,
				lvl
		FROM employee_paths ep
		ORDER BY lvl DESC LIMIT 0, 1
		";
		$query = $this->db->query($sql);
		$info_array = array(
			'id' => $query->row['id'],
			'parent_id' => $query->row['parent_id'],
			'level' => $query->row['lvl']
		);
		return $info_array;
	}

	public function getTreeLevelInformation($club_id_as_level) {
		$sql = "SELECT * FROM btc_club_tree_level WHERE club_bonus_fund_id = " . $club_id_as_level;
		$query = $this->db->query($sql);
		$info_array = array(
			'id' => $query->row['id'],
			'club_bonus_fund_id' => $query->row['club_bonus_fund_id'],
			'level' => $query->row['tree_last_level']
		);
		return $info_array;
	}

	public function updateLevelInfo($club_bonus_fund_id, $level) {
		$sql = "UPDATE btc_club_tree_level SET tree_last_level = " . $level . " WHERE club_bonus_fund_id = " . $club_bonus_fund_id;
		$this->db->query($sql);
	}

	public function GetNextRootNode($club_id_as_level, $previous_level_of_current_level, $current_root_id)
	{
		$sql = "
			WITH RECURSIVE employee_paths AS
				( SELECT id,
						parent_id,
						is_auto_member,
						1 lvl
				FROM " . DB_PREFIX . "club_member_tree
				WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_id_as_level." 
				UNION ALL
				SELECT e.id,
						e.parent_id,
						e.is_auto_member,
						lvl+1
				FROM " . DB_PREFIX . "club_member_tree e
				INNER JOIN employee_paths ep ON ep.id = e.parent_id )
			SELECT id,
					parent_id,
					is_auto_member,
					lvl
			FROM employee_paths ep 
			WHERE ep.lvl = ".$previous_level_of_current_level." AND ep.id > ".$current_root_id." AND ep.is_auto_member = 0 
			ORDER BY lvl DESC, id ASC LIMIT 0, 1
		";
		$query = $this->db->query($sql);
		if(isset($query->row['id']))
		{
			$id_int = (int)$query->row['id'];
			if($id_int > 0)
			{
				return $id_int;
			}
		}
		return 0;
	}

	public function GetNextRootNodeByLevel($club_id_as_level, $previous_level_of_current_level, $current_root_id)
	{
		$sql = "SELECT * FROM btc_club_member_tree WHERE club_bonus_fund_id = " . $club_id_as_level . " AND level = " . $previous_level_of_current_level . " AND id > " . $current_root_id . " AND is_auto_member = 0 ORDER BY id ASC LIMIT 1";
		$query = $this->db->query($sql);
		if(isset($query->row['id']))
		{
			$id_int = (int)$query->row['id'];
			if($id_int > 0)
			{
				return $id_int;
			}
		}
		return 0;
	}

	public function IsLevelCompleted($club_id_as_level, $level, $current_node_parent_id)
	{
		$level = $level - 1;
		$sql = "
			WITH RECURSIVE employee_paths AS
				( SELECT id,
						parent_id,
						customer_id_as_club_member_id,
                        is_auto_member,
						1 lvl
				FROM " . DB_PREFIX . "club_member_tree
				WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_id_as_level." 
				UNION ALL 
				SELECT e.id,
						e.parent_id,
						e.customer_id_as_club_member_id,
                        e.is_auto_member,
						lvl+1
				FROM " . DB_PREFIX . "club_member_tree e
				INNER JOIN employee_paths ep ON ep.id = e.parent_id )
			SELECT id, parent_id, customer_id_as_club_member_id, lvl, is_auto_member
			FROM employee_paths ep 
			WHERE ep.lvl = " . $level . " AND ep.is_auto_member = 0 
			ORDER BY id DESC 
			LIMIT 0, 1
		";

		$query_result = $this->db->query($sql);
		$previous_level_last_node_id = $query_result->row['id'];
		if($current_node_parent_id == $previous_level_last_node_id) {
			return true;
		} else {
			return false;
		}
	}

	public function IsLevelCompleted_LeveInfo($club_id_as_level, $level, $current_node_parent_id) {
		if($level == 1) {
			return true;
		} else if($level == 2) {
			$total_member_in_first_node = $this->GetTotalMemberInNode($club_id_as_level, $current_node_parent_id);
			if($total_member_in_first_node == 3) {
				return true;
			} else {
				return false;
			}
		} else {
			$level = $level - 1;
			$sql = "SELECT * FROM btc_club_member_tree WHERE club_bonus_fund_id = " . $club_id_as_level . " AND btc_club_member_tree.level = " . $level . " ORDER BY btc_club_member_tree.id DESC LIMIT 1";
			$query_result = $this->db->query($sql);
			$previous_level_last_node_id = $query_result->row['id'];
			if($current_node_parent_id == $previous_level_last_node_id) {
				return true;
			} else {
				return false;
			}
		}
	}

	public function GetCurrentLevelFirstNode($club_id_as_level, $current_level) {
		$sql = "
			WITH RECURSIVE employee_paths AS
				( SELECT id,
						parent_id,
						is_auto_member,
						" . DB_PREFIX . "club_member_tree.serial,
						1 lvl
				FROM " . DB_PREFIX . "club_member_tree
				WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_id_as_level." 
				UNION ALL
				SELECT e.id,
						e.parent_id,
						e.is_auto_member,
						e.serial,
						lvl+1
				FROM " . DB_PREFIX . "club_member_tree e
				INNER JOIN employee_paths ep ON ep.id = e.parent_id )
			SELECT id,
					parent_id,
					is_auto_member,
					ep.serial,
					lvl
			FROM employee_paths ep 
			WHERE ep.lvl = ".$current_level." AND ep.is_auto_member = 0 
			ORDER BY lvl ASC, ep.serial ASC LIMIT 0, 1
		";

		$query = $this->db->query($sql);
		$info_array = array(
			'id' => $query->row['id'],
			'parent_id' => $query->row['parent_id'],
			'level' => $query->row['lvl']
		);
		return $info_array;
	}

	public function GetCurrentLevelFirstNodeByLevel($club_id_as_level, $current_level) {
		$sql = "SELECT * FROM `btc_club_member_tree` WHERE club_bonus_fund_id = ".$club_id_as_level." AND level = ".$current_level." ORDER BY id ASC LIMIT 1";
		$query = $this->db->query($sql);
		$info_array = array(
			'id' => $query->row['id'],
			'parent_id' => $query->row['parent_id'],
			'level' => $query->row['level']
		);
		return $info_array;
	}

	public function GetLastBonusAcheiverInfo($club_id_as_level) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE id = (SELECT parent_id FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = " . $club_id_as_level . " ORDER BY id DESC LIMIT 1, 1)";
		$query = $this->db->query($sql);
		$info_array = array(
			'id' => $query->row['id'],
			'parent_id' => $query->row['parent_id'],
			'club_bonus_fund_id' => $query->row['club_bonus_fund_id'],
			'customer_id_as_club_member_id' => $query->row['customer_id_as_club_member_id']
		);
		return $info_array;
	}

	public function GetClubFundData($club_bonus_fund_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = " . $club_bonus_fund_id . " ORDER BY id ASC";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function GetClubBonusFundLevelInfo($club_bonus_fund_id) {
		if($club_bonus_fund_id) {
			$sql = "
				WITH RECURSIVE employee_paths AS
				( SELECT id,
						parent_id,
						1 lvl
				FROM " . DB_PREFIX . "club_member_tree
				WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_bonus_fund_id." 
				UNION ALL
				SELECT e.id,
						e.parent_id,
						lvl+1
				FROM " . DB_PREFIX . "club_member_tree e
				INNER JOIN employee_paths ep ON ep.id = e.parent_id )
			SELECT id,
					parent_id,
					lvl
			FROM employee_paths ep
			ORDER BY lvl DESC LIMIT 0, 1
			";
			$query = $this->db->query($sql);
			$info_array = array(
				'id' => $query->row['id'],
				'parent_id' => $query->row['parent_id'],
				'level' => $query->row['lvl']
			);
			return $info_array;
		}
	}

	public function GetClubFundDataByLevel($club_bonus_fund_id, $club_level, $last_id) {
		if($club_bonus_fund_id && $club_level) {
			$sql = "
				WITH RECURSIVE employee_paths AS
				( SELECT id,
						parent_id,
						customer_id_as_club_member_id,
						1 lvl
				FROM " . DB_PREFIX . "club_member_tree
				WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_bonus_fund_id." 
				UNION ALL
				SELECT e.id,
						e.parent_id,
						e.customer_id_as_club_member_id,
						lvl+1
				FROM " . DB_PREFIX . "club_member_tree e
				INNER JOIN employee_paths ep ON ep.id = e.parent_id )
			SELECT id,
					parent_id,
					customer_id_as_club_member_id,
					lvl
			FROM employee_paths ep 
			WHERE lvl = " . $club_level . " AND id > " . $last_id;

			$query = $this->db->query($sql);
			return $query->rows;
		}
	}

	public function GetClubTreeInfoByClubSerial($customer_id, $club_serial) {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_member_tree WHERE club_bonus_fund_id = 1 AND customer_id_as_club_member_id = ".$customer_id." AND club_serial = ".$club_serial." AND club_tree_chain_parent_id = 0 ORDER BY id ASC LIMIT 0, 1";
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function UpdateNodeAsAutoMember($tree_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "club_member_tree SET is_auto_member = 1 WHERE id = " . $tree_id);
	}

	public function getClubWithdrawReport($customer_id, $club_tree_id) {
		if($customer_id) {
			$sql = "
			WITH RECURSIVE tree_chain AS (
				SELECT tree_base.id, tree_base.club_bonus_fund_id, tree_base.customer_id_as_club_member_id, tree_base.club_tree_chain_parent_id FROM " . DB_PREFIX . "club_member_tree tree_base 
					WHERE tree_base.parent_id > 0 AND tree_base.club_bonus_fund_id = 1 
					AND tree_base.club_tree_chain_parent_id = 0 
					AND tree_base.customer_id_as_club_member_id = ".$customer_id." 
					AND tree_base.id = ".$club_tree_id."
				UNION ALL 
				SELECT tree.id, tree.club_bonus_fund_id, tree.customer_id_as_club_member_id, tree.club_tree_chain_parent_id FROM " . DB_PREFIX . "club_member_tree tree 
				INNER JOIN tree_chain ON tree_chain.id = tree.club_tree_chain_parent_id
			) SELECT tree_chain.id, tree_chain.club_bonus_fund_id, tree_chain.club_tree_chain_parent_id, tree_chain.customer_id_as_club_member_id, depo.id as deposit_id, depo.deposit_amount, withdrawable.id as withdraw_id, IF(ISNULL(withdrawable.id), 'PROCESSING', 'COMPLETED') AS withdraw_status, IF(ISNULL(withdrawable.id), '', withdrawable.withdraw_date) AS withdraw_date FROM tree_chain 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_deposit depo ON depo.customer_id = tree_chain.customer_id_as_club_member_id AND depo.club_member_tree_id = tree_chain.id 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_withdrawable withdrawable ON withdrawable.customer_id = tree_chain.customer_id_as_club_member_id AND withdrawable.club_member_tree_id = tree_chain.id 	
			ORDER BY tree_chain.club_bonus_fund_id ASC, tree_chain.id ASC
			";
			
			$query = $this->db->query($sql);
			return $query->rows;
		}
	}
}