<?php
class ModelAccountCardRegistration extends Model {
	public function addCardRegistration($data, $image) {
		
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_card_registration SET customer_id = '" . $this->customer->getId() ."', name = '".$this->db->escape($data['name'])."', father_name = '".$this->db->escape($data['father_name'])."', mother_name = '".$this->db->escape($data['mother_name'])."', occupation = '".$this->db->escape($data['occupation'])."', position = '".$this->db->escape($data['position'])."', blood_group = '".$this->db->escape($data['blood_group'])."', mobile_number = '".$this->db->escape($data['mobile_number'])."', email = '".$this->db->escape($data['email'])."', birth_date = '".$this->db->escape($data['birth_date'])."', gender = '".$this->db->escape($data['gender'])."', nid_number = '".$this->db->escape($data['nid_number'])."', nationality = '".$this->db->escape($data['nationality'])."', religion = '".$this->db->escape($data['religion'])."', present_village = '".$this->db->escape($data['present_village'])."', present_post_office = '".$this->db->escape($data['present_post_office'])."', present_police_station = '".$this->db->escape($data['present_police_station'])."', present_district = '".$this->db->escape($data['present_district'])."', permanent_village = '".$this->db->escape($data['permanent_village'])."', permanent_post_office = '".$this->db->escape($data['permanent_post_office'])."', permanent_police_station = '".$this->db->escape($data['permanent_police_station'])."', permanent_district = '".$this->db->escape($data['permanent_district'])."', referral_name = '".$this->db->escape($data['referral_name'])."', referral_mobile_no = '".$this->db->escape($data['referral_mobile_no'])."', image = '".$this->db->escape($image)."'");

		return $this->customer->getId();
	}

	public function addCardRegistrationByAPI($data, $image) {
		
		$this->db->query("INSERT INTO " . DB_PREFIX . "customer_card_registration SET customer_id = '" . $data['customer_id'] ."', name = '".$this->db->escape($data['name'])."', father_name = '".$this->db->escape($data['father_name'])."', mother_name = '".$this->db->escape($data['mother_name'])."', occupation = '".$this->db->escape($data['occupation'])."', position = '".$this->db->escape($data['position'])."', blood_group = '".$this->db->escape($data['blood_group'])."', mobile_number = '".$this->db->escape($data['mobile_number'])."', email = '".$this->db->escape($data['email'])."', birth_date = '".$this->db->escape($data['birth_date'])."', gender = '".$this->db->escape($data['gender'])."', nid_number = '".$this->db->escape($data['nid_number'])."', nationality = '".$this->db->escape($data['nationality'])."', religion = '".$this->db->escape($data['religion'])."', present_village = '".$this->db->escape($data['present_village'])."', present_post_office = '".$this->db->escape($data['present_post_office'])."', present_police_station = '".$this->db->escape($data['present_police_station'])."', present_district = '".$this->db->escape($data['present_district'])."', permanent_village = '".$this->db->escape($data['permanent_village'])."', permanent_post_office = '".$this->db->escape($data['permanent_post_office'])."', permanent_police_station = '".$this->db->escape($data['permanent_police_station'])."', permanent_district = '".$this->db->escape($data['permanent_district'])."', referral_name = '".$this->db->escape($data['referral_name'])."', referral_mobile_no = '".$this->db->escape($data['referral_mobile_no'])."', image = '".$this->db->escape($image)."'");

		return $data['customer_id'];
	}

	public function isExistsCustomer($customer_id) {
		$sql = "SELECT COUNT(customer_id) AS customer_count FROM " . DB_PREFIX . "customer_card_registration WHERE customer_id = " . $customer_id;
		$query = $this->db->query($sql);
		if((int)$query->row['customer_count'] > 0) {
			return true;
		} else {
			return false;
		}
	}
}