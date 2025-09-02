<?php
class ModelCompanyClubLevelDepositChart extends Model {
	public function GetDepositAmount($club_level_id)
	{
		$sql = "SELECT deposit_amount FROM " . DB_PREFIX . "club_level_deposit_chart WHERE club_level_id = " . $club_level_id;
		$query = $this->db->query($sql);
		return $query->row['deposit_amount'];
	}
}