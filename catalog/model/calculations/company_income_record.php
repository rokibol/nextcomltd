<?php
class ModelCalculationsCompanyIncomeRecord extends Model {
	public function addCompanyIncomeRecord($data) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "income_company_record` SET `income_amount` = '" . (float)$data['income_amount'] . "', `transaction_id` = '".(int)$data['transaction_id']."', `created_date` = NOW()");
	}

	public function addCompanyIncomeRecordDatewise($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseForEngineer($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_engineer icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_engineer SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_engineer (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_engineer";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseAfterDeathBenefit($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_after_death_benefit icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_after_death_benefit SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_after_death_benefit (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_after_death_benefit";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseSocialDevelopment($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_social_development icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_social_development SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_social_development (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_social_development";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseSuperShopDevelopment($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_supershop_development SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_supershop_development (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_supershop_development";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseCompanyOwnBuilding($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_company_own_building icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_company_own_building SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_company_own_building (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_company_own_building";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseTrainningDepartment($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_training_department icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_training_department SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_training_department (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_training_department";
			$this->db->query($sql_insert);
		}
	}

	public function addCompanyIncomeRecordDatewiseManagement($data) {
		$sql_exists = "SELECT COUNT(id) AS total FROM " . DB_PREFIX . "income_company_record_datewise_for_management icrd WHERE DATE(icrd.created_date) = DATE(NOW())";

		$query = $this->db->query($sql_exists);

		if($query->row['total']) {
			$sql_update = "UPDATE " . DB_PREFIX . "income_company_record_datewise_for_management SET income_amount = income_amount + " . (float)$data['income_amount'] . " WHERE DATE(created_date) = DATE(NOW())";
			$this->db->query($sql_update);
		} else {
			$sql_insert = "INSERT INTO " . DB_PREFIX . "income_company_record_datewise_for_management (id, income_amount, created_date) SELECT MAX(id) + 1, " . (float)$data['income_amount'] . ", NOW() FROM " . DB_PREFIX . "income_company_record_datewise_for_management";
			$this->db->query($sql_insert);
		}
	}
}