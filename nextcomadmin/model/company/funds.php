<?php
class ModelCompanyFunds extends Model {
	public function getFundsBalance() {
		$funds_array = array();

		$sql_income_branch = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_branch_record";
		$result_income_branch = $this->db->query($sql_income_branch);
		$total_income_branch = $result_income_branch->row['total_income'];
		$funds_array['Branch_Fund'] = $total_income_branch;

		$sql_income_central_co_ordinator = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_central_co_ordinator_record";
		$result_income_central_co_ordinator = $this->db->query($sql_income_central_co_ordinator);
		$total_income_central_co_ordinator = $result_income_central_co_ordinator->row['total_income'];
		$funds_array['Central_Co_Ordinator_Fund'] = $total_income_central_co_ordinator;

		$sql_income_club_bonus = "
		SELECT SUM(fund_balance) AS total_income FROM (
			SELECT IFNULL(SUM(income_amount), 0) AS fund_balance FROM " . DB_PREFIX . "income_club_bonus_record
			UNION
			SELECT 0 - SUM(amount) AS deduction_amount FROM 
			(
				SELECT SUM(withdraw_amount) AS amount FROM " . DB_PREFIX . "club_bonus_fund_balance_withdrawable
				UNION
				SELECT SUM(deposit_amount) AS amount FROM " . DB_PREFIX . "club_bonus_fund_balance_deposit WHERE customer_id = 1
			)
			AS ClubDeduction
		) AS club_balance
		";
		$result_income_club_bonus = $this->db->query($sql_income_club_bonus);
		$total_income_club_bonus = $result_income_club_bonus->row['total_income'];
		$funds_array['Club_Bonus_Fund'] = $total_income_club_bonus;

		$sql_income_club_generation = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_club_generation_record";
		$result_income_club_generation = $this->db->query($sql_income_club_generation);
		$total_income_club_generation = $result_income_club_generation->row['total_income'];
		$funds_array['Club_Generation_Fund'] = $total_income_club_generation;

		$sql_income_company_generation = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_company_generation_record";
		$result_income_company_generation = $this->db->query($sql_income_company_generation);
		$total_income_company_generation = $result_income_company_generation->row['total_income'];
		$funds_array['Company_Generation_Fund'] = $total_income_company_generation;

		$sql_income_company = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_company_record";
		$result_income_company = $this->db->query($sql_income_company);
		$total_income_company = $result_income_company->row['total_income'];
		$funds_array['Company_Fund'] = $total_income_company;

		$sql_income_district_co_ordinator = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_district_co_ordinator_record";
		$result_income_district_co_ordinator = $this->db->query($sql_income_district_co_ordinator);
		$total_income_district_co_ordinator = $result_income_district_co_ordinator->row['total_income'];
		$funds_array['District_Co_Ordinator_Fund'] = $total_income_district_co_ordinator;

		$sql_income_divisional_co_ordinator = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_divisional_co_ordinator_record";
		$result_income_divisional_co_ordinator = $this->db->query($sql_income_divisional_co_ordinator);
		$total_income_divisional_co_ordinator = $result_income_divisional_co_ordinator->row['total_income'];
		$funds_array['Divisional_Co_Ordinator_Fund'] = $total_income_divisional_co_ordinator;

		$sql_income_incentive_generation = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_incentive_generation_record";
		$result_income_incentive_generation = $this->db->query($sql_income_incentive_generation);
		$total_income_incentive_generation = $result_income_incentive_generation->row['total_income'];
		$funds_array['Incentive_Generation_Fund'] = $total_income_incentive_generation;

		$sql_income_royalty = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_royalty_record";
		$result_income_royalty = $this->db->query($sql_income_royalty);
		$total_income_royalty = $result_income_royalty->row['total_income'];
		$funds_array['Royalty_Fund'] = $total_income_royalty;

		$sql_income_thana_co_ordinator = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_thana_co_ordinator_record";
		$result_income_thana_co_ordinator = $this->db->query($sql_income_thana_co_ordinator);
		$total_income_thana_co_ordinator = $result_income_thana_co_ordinator->row['total_income'];
		$funds_array['Thana_Co_Ordinator_Fund'] = $total_income_thana_co_ordinator;

		$sql_income_union_co_ordinator = "SELECT SUM(income_amount) AS total_income FROM " . DB_PREFIX . "income_union_co_ordinator_record";
		$result_income_union_co_ordinator = $this->db->query($sql_income_union_co_ordinator);
		$total_income_union_co_ordinator = $result_income_union_co_ordinator->row['total_income'];
		$funds_array['Union_Co_Ordinator_Fund'] = $total_income_union_co_ordinator;

		return $funds_array;
	}
}