<?php
class ModelCompanyCoOrdinator extends Model {
	public function addCoOrdinator($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "co_ordinator SET co_ordinator_name = '" . $this->db->escape($data['co_ordinator_name']) . "', co_ordinator_category_id = '".$this->db->escape($data['co_ordinator_category_id'])."', address = '" . $this->db->escape($data['address']) . "', picture = '" . $this->db->escape($data['picture']) . "', phone = '" . $this->db->escape($data['phone']) . "', created_by = '', created_date = '', is_deleted = 0");

		$co_ordinator_id = $this->db->getLastId();

		$parts = explode(' ', $data['co_ordinator_name']);
		$name_first = array_shift($parts);

		$name_last = trim(implode(' ', $parts));

		//Co - Ordinator User Goup ID Is: 5.
		$this->db->query("INSERT INTO `" . DB_PREFIX . "user` SET username = '" . $this->db->escape($data['phone']) . "', user_group_id = '5', salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "', firstname = '" . $this->db->escape($name_first) . "', lastname = '" . $this->db->escape($name_last) . "', email = '" . $this->db->escape($data['phone'] . '@gmail.com') . "', image = '', status = '1', date_added = NOW()");
		
		$user_id = $this->db->getLastId();

		$this->db->query("INSERT INTO `" . DB_PREFIX . "co_ordinator_users` SET co_ordinator_id = '" . $co_ordinator_id . "', user_id = '" . (int)$user_id . "', created_date = NOW(), is_deleted = 0");

		if($data['co_ordinator_category_id'] == 1) {
			//Central
			$this->db->query("INSERT INTO btc_co_ordinator_income_distribution_central (co_ordinator_id, income_amount, date_added) VALUES (".$co_ordinator_id.", 0, NOW())");
		} else if($data['co_ordinator_category_id'] == 2) {
			//Divisional
		} else if($data['co_ordinator_category_id'] == 3) {
			//District
			$this->db->query("INSERT INTO btc_co_ordinator_income_distribution_district (co_ordinator_id, income_amount, date_added) VALUES (".$co_ordinator_id.", 0, NOW())");
		} else if($data['co_ordinator_category_id'] == 4) {
			//Thana
			$this->db->query("INSERT INTO btc_co_ordinator_income_distribution_thana (co_ordinator_id, income_amount, date_added) VALUES (".$co_ordinator_id.", 0, NOW())");
		}

		return $co_ordinator_id;
	}

	public function editCoOrdinator($co_ordinator_id, $data) {
		$admin_user_id = $this->user->getId();
		$query_1 = "UPDATE " . DB_PREFIX . "co_ordinator SET co_ordinator_name = '" . $data['co_ordinator_name'] . "', co_ordinator_category_id = '".$data['co_ordinator_category_id']."', address = '" . $data['address'] . "', picture = '" . $data['picture'] . "', phone = '" . $data['phone'] . "', updated_by = '".$admin_user_id."', updated_date = NOW(), status = '" . (int)$data['status'] . "' WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "'";
		
		$this->db->query($query_1);
		$user_info = $this->getUserByCoOrdinatorID($co_ordinator_id);

		$parts = explode(' ', $data['co_ordinator_name']);
		$name_first = array_shift($parts);

		$name_last = trim(implode(' ', $parts));

		$user_id = $user_info['user_id'];

		$query_2 = "UPDATE `" . DB_PREFIX . "user` SET username = '" . $this->db->escape($data['phone']) . "', firstname = '" . $this->db->escape($name_first) . "', lastname = '" . $this->db->escape($name_last) . "', email = '" . $this->db->escape($data['phone'] . '@gmail.com') . "', image = '" . $this->db->escape($data['image']) . "', status = '" . (int)$data['status'] . "' WHERE user_id = '" . (int)$user_id . "'";
		$this->db->query($query_2);

		if ($data['password']) {
			$query_3 = "UPDATE `" . DB_PREFIX . "user` SET salt = '" . $this->db->escape($salt = token(9)) . "', password = '" . $this->db->escape(sha1($salt . sha1($salt . sha1($data['password'])))) . "' WHERE user_id = '" . (int)$user_id . "'";
			$this->db->query($query_3);
		}
	}

	public function deleteCoOrdinator($co_ordinator_id) {
		$user_info = $this->getUserByCoOrdinatorID($co_ordinator_id);
		$user_id = $user_info['user_id'];
		$this->db->query("DELETE FROM " . DB_PREFIX . "user WHERE user_id = '" . (int)$user_id . "'");
		$this->db->query("DELETE FROM " . DB_PREFIX . "co_ordinator WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "'");
	}

	public function getCoOrdinator($co_ordinator_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "co_ordinator WHERE co_ordinator_id = '" . (int)$co_ordinator_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getCoOrdinatorByLoggedUser($user_id) {
		$sql = "
		SELECT 
			COU.co_ordinator_user_id, COU.co_ordinator_id, COU.user_id, COU.created_by, COU.created_date, COU.updated_by, COU.updated_dat, COU.is_deleted,
			CO.co_ordinator_category_id
		FROM " . DB_PREFIX . "co_ordinator_users COU 
		INNER JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = COU.co_ordinator_id
		WHERE user_id = " . $user_id;

		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getUserByCoOrdinatorID($co_ordinator_id) {
		$sql = "
		SELECT 
			COU.co_ordinator_user_id, COU.co_ordinator_id, COU.user_id, COU.created_by, COU.created_date, COU.updated_by, COU.updated_dat, COU.is_deleted,
			CO.co_ordinator_category_id
		FROM " . DB_PREFIX . "co_ordinator_users COU 
		INNER JOIN " . DB_PREFIX . "co_ordinator CO ON CO.co_ordinator_id = COU.co_ordinator_id
		WHERE COU.co_ordinator_id = " . $co_ordinator_id;

		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getCoOrdinators($data = array()) {
		$sql = "SELECT * FROM " . DB_PREFIX . "co_ordinator co_or INNER JOIN " . DB_PREFIX . "co_ordinator_category COC ON COC.id = co_or.co_ordinator_category_id  WHERE (co_or.is_deleted <> 1)";

		if (!empty($data['filter_co_ordinator_name'])) {
			$sql .= " AND co_or.co_ordinator_name LIKE '%" . $this->db->escape($data['filter_co_ordinator_name']) . "%'";
		}

		if (!empty($data['filter_address'])) {
			$sql .= " AND co_or.address LIKE '%" . $this->db->escape($data['filter_address']) . "%'";
		}

		if (!empty($data['filter_phone'])) {
			$sql .= " AND co_or.phone LIKE '%" . $this->db->escape($data['filter_phone']) . "%'";
		}

		if (!empty($data['filter_co_ordinator_category_id'])) {
			$sql .= " AND co_or.co_ordinator_category_id = '" . $this->db->escape($data['filter_co_ordinator_category_id']) . "'";
		}

		$sort_data = array(
			'co_or.co_ordinator_name',
			'co_or.co_ordinator_category_id',
			'co_or.address',
			'co_or.phone'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY co_or.co_ordinator_name";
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

	public function getTotalCoOrdinators($data = array()) {
		$sql = "SELECT COUNT(co_ordinator_id) AS total FROM " . DB_PREFIX . "co_ordinator co_or INNER JOIN " . DB_PREFIX . "co_ordinator_category COC ON COC.id = co_or.co_ordinator_category_id  WHERE (co_or.is_deleted <> 1)";
		if (!empty($data['filter_co_ordinator_name'])) {
			$sql .= " AND co_or.co_ordinator_name LIKE '%" . $this->db->escape($data['filter_co_ordinator_name']) . "%'";
		}

		if (!empty($data['filter_address'])) {
			$sql .= " AND co_or.address LIKE '%" . $this->db->escape($data['filter_address']) . "%'";
		}

		if (!empty($data['filter_phone'])) {
			$sql .= " AND co_or.phone LIKE '%" . $this->db->escape($data['filter_phone']) . "%'";
		}

		if (!empty($data['filter_co_ordinator_category_id'])) {
			$sql .= " AND co_or.co_ordinator_category_id = '" . $this->db->escape($data['filter_co_ordinator_category_id']) . "'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getBalance($co_ordinator_id, $co_category_id) {
		if($co_category_id == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->getBalance($co_ordinator_id);
		} else if($co_category_id == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->getBalance($co_ordinator_id);
		} else if($co_category_id == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->getBalance($co_ordinator_id);
		} else if($co_category_id == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->getBalance($co_ordinator_id);
		}
	}

	public function addWithdrawAmountFromCompany($data) {
		if($data['co_ordinator_category_id'] == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->addCoOrdinatorWithdraw_Central($data);
		} else if($data['co_ordinator_category_id'] == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->addCoOrdinatorWithdraw_Division($data);
		} else if($data['co_ordinator_category_id'] == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->addCoOrdinatorWithdraw_District($data);
		} else if($data['co_ordinator_category_id'] == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->addCoOrdinatorWithdraw_Thana($data);
		}
	}

	public function getWithdrawRequests($data) {
		if($data['co_ordinator_category_id'] == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->getCoOrdinatorWithdraw_Central($data);
		} else if($data['co_ordinator_category_id'] == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->getCoOrdinatorWithdraw_Division($data);
		} else if($data['co_ordinator_category_id'] == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->getCoOrdinatorWithdraw_District($data);
		} else if($data['co_ordinator_category_id'] == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->getCoOrdinatorWithdraw_Thana($data);
		}
	}

	public function getTotalWithdrawRequest($data) {
		if($data['co_ordinator_category_id'] == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->getTotalWithdrawRequest($data);
		} else if($data['co_ordinator_category_id'] == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->getTotalWithdrawRequest($data);
		} else if($data['co_ordinator_category_id'] == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->getTotalWithdrawRequest($data);
		} else if($data['co_ordinator_category_id'] == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->getTotalWithdrawRequest($data);
		}
	}

	public function approveWithdrawal($data) {
		if($data['co_ordinator_category_id'] == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->approve($data);
		} else if($data['co_ordinator_category_id'] == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->approve($data);
		} else if($data['co_ordinator_category_id'] == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->approve($data);
		} else if($data['co_ordinator_category_id'] == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->approve($data);
		}
	}

	public function denyWithdrawal($data) {
		if($data['co_ordinator_category_id'] == 1) {
			$this->load->model('calculations/central_co_ordinator_income_record');
			return $this->model_calculations_central_co_ordinator_income_record->deny($data);
		} else if($data['co_ordinator_category_id'] == 2) {
			$this->load->model('calculations/divisional_co_ordinator_income_record');
			return $this->model_calculations_divisional_co_ordinator_income_record->deny($data);
		} else if($data['co_ordinator_category_id'] == 3) {
			$this->load->model('calculations/district_co_ordinator_income_record');
			return $this->model_calculations_district_co_ordinator_income_record->deny($data);
		} else if($data['co_ordinator_category_id'] == 4) {
			$this->load->model('calculations/thana_co_ordinator_income_record');
			return $this->model_calculations_thana_co_ordinator_income_record->deny($data);
		}
	}
}