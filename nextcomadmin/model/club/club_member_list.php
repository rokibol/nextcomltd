<?php
class ModelClubClubMemberList extends Model {
	public function getClubMembers($data = array()) {
		$sql = "
			SELECT 
				cml.club_member_list_id, 
				cml.customer_id,
				c.telephone,
				CONCAT(c.firstname, ' ' , c.lastname) AS customer_name
			FROM btc_club_member_list cml 
			LEFT JOIN btc_customer c  ON c.customer_id = cml.customer_id WHERE 1 = 1 
		";
		
		$implode = array();

		if (!empty($data['filter_customer_id'])) {
			$implode[] = "cml.customer_id = '" . (int)$data['filter_customer_id'] . "'";
		}

		if (!empty($data['filter_club_member_list_id'])) {
			$implode[] = "cml.club_member_list_id >= '" . (int)$data['filter_club_member_list_id'] . "'";
		}

		if (!empty($data['filter_telephone'])) {
			$implode[] = "c.telephone = '" . $data['filter_telephone'] . "'";
		}

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(c.firstname, ' ', c.lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		if ($implode) {
			$sql .= " AND " . implode(" AND ", $implode);
		}

		$sort_data = array(
			'c.customer_id',
			'c.customer_name',
			'c.telephone',
			'cml.club_member_list_id'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY c.customer_id";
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

	public function getTotalClubMembers($data = array()) {
		$sql = "
			SELECT 
				COUNT(c.customer_id) AS total
			FROM btc_club_member_list cml 
			LEFT JOIN btc_customer c  ON c.customer_id = cml.customer_id WHERE 1 = 1 
		";

		$implode = array();

		if (!empty($data['filter_customer_id'])) {
			$implode[] = "cml.customer_id = '" . (int)$data['filter_customer_id'] . "'";
		}

		if (!empty($data['filter_club_member_list_id'])) {
			$implode[] = "cml.club_member_list_id >= '" . (int)$data['filter_club_member_list_id'] . "'";
		}

		if (!empty($data['filter_telephone'])) {
			$implode[] = "c.telephone = '" . $data['filter_telephone'] . "'";
		}

		if (!empty($data['filter_name'])) {
			$implode[] = "CONCAT(c.firstname, ' ', c.lastname) LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
		}

		if ($implode) {
			$sql .= " AND " . implode(" AND ", $implode);
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getClubTreeDataByIDSerial($club_bonus_fund_id) {
		$club_last_level_info = $this->GetCurrentLevelInfo($club_bonus_fund_id);
		$up_level_of_last_level = $club_last_level_info['level'] - 1;
		$condition_for_club_one = "";
		if($club_bonus_fund_id > 1) {
			$condition_for_club_one = "AND BT.club_serial IS NOT NULL";
		}
		$sql = "
			SELECT 
				id,
				customer_id_as_club_member_id,
				parent_id,
				lvl,
				club_serial,
				one_serial,
				club_tree_chain_parent_id
				FROM (
				WITH RECURSIVE employee_paths AS
							( SELECT id,
							customer_id_as_club_member_id,
									parent_id,
									1 lvl,
							club_serial,
							club_tree_chain_parent_id
							FROM btc_club_member_tree
							WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_bonus_fund_id." AND is_auto_member = 0 
							UNION ALL
							SELECT e.id,
							e.customer_id_as_club_member_id,
									e.parent_id,
									lvl+1,
							e.club_serial,
							e.club_tree_chain_parent_id
							FROM btc_club_member_tree e
							INNER JOIN employee_paths ep ON ep.id = e.parent_id )
						SELECT ep.id,
							ep.customer_id_as_club_member_id,
								ep.parent_id,
								ep.lvl,
						ep.club_serial,
						BT.club_serial AS one_serial,
						ep.club_tree_chain_parent_id
						FROM employee_paths ep
					LEFT JOIN btc_club_member_tree BT ON BT.id = ep.club_tree_chain_parent_id
					WHERE ep.lvl >= ".$up_level_of_last_level." " . $condition_for_club_one . " AND ep.id > (SELECT club_member_tree_id FROM btc_club_bonus_fund_balance_withdrawable WHERE club_bonus_fund_id = ".$club_bonus_fund_id." ORDER BY id DESC LIMIT 0, 1) 
						ORDER BY id ASC
				) AS club_serial ORDER BY id ASC
		";
		
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getClubTreeDataByClubSerial($club_bonus_fund_id) {
		$club_last_level_info = $this->GetCurrentLevelInfo($club_bonus_fund_id);
		$up_level_of_last_level = $club_last_level_info['level'] - 1;
		$condition_for_club_one = "";
		if($club_bonus_fund_id > 1) {
			$condition_for_club_one = "AND BT.club_serial IS NOT NULL";
		}

		/*$sql = "
			SELECT 
				customer_id_as_club_member_id,
				parent_id,
				lvl,
				club_serial,
				one_serial,
				club_tree_chain_parent_id
				FROM (
				WITH RECURSIVE employee_paths AS
							( SELECT id,
							customer_id_as_club_member_id,
									parent_id,
									1 lvl,
							club_serial,
							club_tree_chain_parent_id
							FROM btc_club_member_tree
							WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_bonus_fund_id." AND is_auto_member = 0 
							UNION ALL
							SELECT e.id,
							e.customer_id_as_club_member_id,
									e.parent_id,
									lvl+1,
							e.club_serial,
							e.club_tree_chain_parent_id
							FROM btc_club_member_tree e
							INNER JOIN employee_paths ep ON ep.id = e.parent_id )
						SELECT ep.id,
							ep.customer_id_as_club_member_id,
								ep.parent_id,
								ep.lvl,
						ep.club_serial,
						BT.club_serial AS one_serial,
						ep.club_tree_chain_parent_id
						FROM employee_paths ep
					LEFT JOIN btc_club_member_tree BT ON BT.id = ep.club_tree_chain_parent_id
					WHERE ep.lvl >= ".$up_level_of_last_level." " . $condition_for_club_one . " AND ep.id > (SELECT club_member_tree_id FROM btc_club_bonus_fund_balance_withdrawable WHERE club_bonus_fund_id = ".$club_bonus_fund_id." ORDER BY id DESC LIMIT 0, 1) 
						ORDER BY id ASC
				) AS club_serial ORDER BY one_serial ASC
		";*/

		$sql = "
			SELECT 
				customer_id_as_club_member_id,
				parent_id,
				lvl,
				club_serial,
				one_serial,
				club_tree_chain_parent_id
			FROM (
				WITH RECURSIVE employee_paths AS
					( SELECT id,
						customer_id_as_club_member_id,
						parent_id,
						1 lvl,
						club_serial,
						club_tree_chain_parent_id
					FROM btc_club_member_tree
					WHERE parent_id = 0 AND club_bonus_fund_id = ".$club_bonus_fund_id." AND is_auto_member = 0 
					UNION ALL
					SELECT e.id,
						e.customer_id_as_club_member_id,
						e.parent_id,
						lvl+1,
						e.club_serial,
						e.club_tree_chain_parent_id
					FROM btc_club_member_tree e
					INNER JOIN employee_paths ep ON ep.id = e.parent_id )
					SELECT ep.id,
					ep.customer_id_as_club_member_id,
					ep.parent_id,
					ep.lvl,
					ep.club_serial,
					reverse_tree_root_serial(ep.id) AS one_serial,
					ep.club_tree_chain_parent_id
					FROM employee_paths ep

					WHERE ep.lvl = ".$up_level_of_last_level." AND ep.id > (SELECT club_member_tree_id FROM btc_club_bonus_fund_balance_withdrawable WHERE club_bonus_fund_id = ".$club_bonus_fund_id." ORDER BY id DESC LIMIT 0, 1)
			) AS club_serial WHERE club_serial.one_serial > 0 ORDER BY one_serial ASC
		";

		$query = $this->db->query($sql);
		return $query->rows;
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

	public function getCustomerLastClubBonusFund($customer_id) {
		if($customer_id) {
			$sql = "SELECT MAX(club_bonus_fund_id) AS max_club_bonus_fund_id FROM btc_club_member_tree WHERE customer_id_as_club_member_id = " . $this->db->escape($customer_id);
			$query = $this->db->query($sql);
			return $query->row['max_club_bonus_fund_id'];
		}
		return 0;
	}

	public function getCustomerTreeData($customer_id, $club_bonus_fund_id) {
		if($customer_id && $club_bonus_fund_id) {
			$sql = "SELECT * FROM btc_club_member_tree WHERE customer_id_as_club_member_id = ".$this->db->escape($customer_id)." AND club_bonus_fund_id = ".$this->db->escape($club_bonus_fund_id)." ORDER BY id ASC";
			$query = $this->db->query($sql);
			return $query->rows;
		}
		return null;
	}

	public function updateTreeChainParentId($tree_id, $club_chain_parent_id) {
		if($tree_id && $club_chain_parent_id) {
			$sql = "UPDATE btc_club_member_tree SET club_tree_chain_parent_id = ".$this->db->escape($club_chain_parent_id)." WHERE id = " . $this->db->escape($tree_id);
			$this->db->query($sql);
		}
	}

	public function getClubDepositData($customer_id, $club_bonus_fund_id) {
		if($customer_id && $club_bonus_fund_id) {
			$sql = "SELECT * FROM btc_club_bonus_fund_balance_deposit WHERE customer_id = ".$this->db->escape($customer_id)." AND club_bonus_fund_id = ".$this->db->escape($club_bonus_fund_id)." ORDER BY id ASC";
			$query = $this->db->query($sql);
			return $query->rows;
		}
		return null;
	}

	public function updateDepositClubTreeId($deposit_id, $club_tree_id) {
		if($deposit_id && $club_tree_id) {
			$sql = "UPDATE btc_club_bonus_fund_balance_deposit SET club_member_tree_id = ".$this->db->escape($club_tree_id)." WHERE id = " . $this->db->escape($deposit_id);
			$this->db->query($sql);
		}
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
			) SELECT tree_chain.id, tree_chain.club_bonus_fund_id, tree_chain.club_tree_chain_parent_id, tree_chain.customer_id_as_club_member_id, depo.id, depo.deposit_amount, withdrawable.id, IF(ISNULL(withdrawable.id), 'PROCESSING', 'COMPLETED') AS withdraw_status, IF(ISNULL(withdrawable.id), '', withdrawable.withdraw_date) AS withdraw_date FROM tree_chain 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_deposit depo ON depo.customer_id = tree_chain.customer_id_as_club_member_id AND depo.club_member_tree_id = tree_chain.id 
			LEFT JOIN " . DB_PREFIX . "club_bonus_fund_balance_withdrawable withdrawable ON withdrawable.customer_id = tree_chain.customer_id_as_club_member_id AND withdrawable.club_member_tree_id = tree_chain.id 	
			ORDER BY tree_chain.id ASC
			";
			
			$query = $this->db->query($sql);
			return $query->rows;
		}
	}
}
