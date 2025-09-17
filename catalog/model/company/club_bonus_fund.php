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

	public function addClubTreeLevel($club_bonus_fund_id) {
		$sql = "INSERT INTO btc_club_tree_level SET club_bonus_fund_id = ".$club_bonus_fund_id.", tree_last_level = 1";
		$this->db->query($sql);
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

	public function getCustomerWithdrawableFundBalance($customer_id) {
		if($customer_id) {
			$sql = "SELECT IFNULL(SUM(withdraw_amount), 0) AS total_withdrawable FROM " . DB_PREFIX . "club_bonus_fund_balance_withdrawable CBFBW WHERE CBFBW.customer_id = " . $customer_id;
			$query = $this->db->query($sql);
			return $query->row['total_withdrawable'];
		} else {
			return 0;
		}
	}

	public function getDepositInformation($club_bonus_fund_id, $customer_id, $club_member_tree_id) {
		if($club_bonus_fund_id && $customer_id && $club_member_tree_id) {
			$sql = "SELECT * FROM " . DB_PREFIX . "club_bonus_fund_balance_deposit WHERE club_bonus_fund_id = '".$this->db->escape($club_bonus_fund_id)."' AND customer_id = '".$this->db->escape($customer_id)."' AND club_member_tree_id = '".$this->db->escape($club_member_tree_id)."'";
			$query = $this->db->query($sql);
			return $query->row;
		} else {
			return 0;
		}
	}

	public function updateDepositAfterAutoInvest($deposit_id, $amount) {
		if($deposit_id && $amount) {
			$sql = "UPDATE " . DB_PREFIX . "club_bonus_fund_balance_deposit SET deposit_amount = '".$this->db->escape($amount)."' WHERE id = '".$this->db->escape($deposit_id)."'";
			$this->db->query($sql);
		}
	}

	public function IsClubExists($level)
	{
		$sql = "SELECT COUNT(1) AS Output FROM " . DB_PREFIX . "club_bonus_funds WHERE club_bonus_fund_id = ".$level." LIMIT 1";
		$query = $this->db->query($sql);
		return $query->row['Output'];
	}
}