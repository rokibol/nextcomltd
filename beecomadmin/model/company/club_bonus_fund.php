<?php
class ModelCompanyClubBonusFund extends Model {
	public function CreateNewClubBonusFund() {
		$sql_fund_number = "SELECT (IFNULL((SELECT club_bonus_fund_id FROM " . DB_PREFIX . "club_bonus_funds ORDER BY club_bonus_fund_id DESC LIMIT 1), 0) + 1) AS fund_number";
		$query_result = $this->db->query($sql_fund_number);
		$fund_number = $query_result->row['fund_number'];

		$sql = "INSERT INTO " . DB_PREFIX . "club_bonus_funds SET fund_name = 'Club Bonus Fund ".$fund_number."', created_date = NOW()";

		$query = $this->db->query($sql);

		$club_bonus_fund_id = $this->db->getLastId();

		return $club_bonus_fund_id;
	}

	public function getFirstClubBonusFunds() {
		$sql = "SELECT club_bonus_fund_id FROM " . DB_PREFIX . "club_bonus_funds ORDER BY club_bonus_fund_id ASC LIMIT 0, 1";
		$query = $this->db->query($sql);
		if(isset($query->rows) && count($query->rows) > 0) {
			return $query->row['club_bonus_fund_id'];
		} else {
			return 1;
		}
	}

	public function getClubBonusFunds() {
		$sql = "SELECT * FROM " . DB_PREFIX . "club_bonus_funds";
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function DepositFundBalance($data = array())
	{
		$sql = "INSERT INTO " . DB_PREFIX . "club_bonus_fund_balance_deposit SET club_bonus_fund_id = '".$data['club_bonus_fund_id']."', customer_id = '".$data['customer_id']."', deposit_amount = '".$data['deposit_amount']."', deposit_date = NOW(), club_member_tree_id = " . $data['club_member_tree_id'];

		$query = $this->db->query($sql);

		$club_bonus_fund_deposit_id = $this->db->getLastId();

		return $club_bonus_fund_deposit_id;
	}

	public function WithdrawFundBalance($data = array())
	{
		$sql = "INSERT INTO " . DB_PREFIX . "club_bonus_fund_balance_withdrawable SET club_bonus_fund_id = '".$data['club_bonus_fund_id']."', customer_id = '".$data['customer_id']."', withdraw_amount = '".$data['withdraw_amount']."', withdraw_date = NOW(), club_member_tree_id = " . $data['club_member_tree_id'];

		$query = $this->db->query($sql);

		$club_bonus_fund_withdraw_id = $this->db->getLastId();

		return $club_bonus_fund_withdraw_id;
	}

	public function IsClubExists($level)
	{
		$sql = "SELECT COUNT(1) AS Output FROM " . DB_PREFIX . "club_bonus_funds WHERE club_bonus_fund_id = ".$level." LIMIT 1";
		$query = $this->db->query($sql);
		return $query->row['Output'];
	}
}