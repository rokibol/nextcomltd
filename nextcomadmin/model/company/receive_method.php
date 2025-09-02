<?php
class ModelCompanyReceiveMethod extends Model {
	public function addReceiveMethod($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "receive_method SET receive_method_name = '" . $this->db->escape($data['receive_method_name']) . "', account_number = '" . $this->db->escape($data['account_number']) . "', account_name = '" . $this->db->escape($data['account_name']) . "', branch_name = '" . $this->db->escape($data['branch_name']) . "', routing_number = '" . $this->db->escape($data['routing_number']) . "', company_branch_id = '" . (int)$data['company_branch_id'] . "', created_by = '', created_date = '', is_deleted = 0");

		$receive_method_id = $this->db->getLastId();

		return $receive_method_id;
	}

	public function editReceiveMethod($receive_method_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "receive_method SET receive_method_name = '" . $this->db->escape($data['receive_method_name']) . "', account_number = '" . $this->db->escape($data['account_number']) . "', account_name = '" . $this->db->escape($data['account_name']) . "', branch_name = '" . $this->db->escape($data['branch_name']) . "', company_branch_id = '" . (int)$data['company_branch_id'] . "', routing_number = '" . $this->db->escape($data['routing_number']) . "', updated_by = '', updated_date = '' WHERE receive_method_id = '" . (int)$receive_method_id . "'");
	}

	public function deleteReceiveMethod($receive_method_id) {
		$this->db->query("UPDATE " . DB_PREFIX . "receive_method SET is_deleted = 1 WHERE receive_method_id = '" . (int)$receive_method_id . "'");
	}

	public function getReceiveMethod($receive_method_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "receive_method WHERE receive_method_id = '" . (int)$receive_method_id . "' AND (is_deleted <> 1)");

		return $query->row;
	}

	public function getReceiveMethods($data = array()) {
		$sql = "
			SELECT
				br.receive_method_id,
				br.company_branch_id,
				br.receive_method_name,
				br.account_number,
				br.account_name,
				br.routing_number,
				br.branch_name,
				br.created_by,
				br.created_date,
				br.updated_by,
				br.updated_date,
				br.is_deleted,
				B.branch_name AS company_branch_name 
			FROM " . DB_PREFIX . "receive_method br 
			LEFT JOIN " . DB_PREFIX . "branch B ON B.branch_id = br.company_branch_id 
		";
		$sql .= " WHERE (br.is_deleted <> 1)";

		if (!empty($data['filter_receive_method_name'])) {
			$sql .= " AND br.receive_method_name LIKE '%" . $this->db->escape($data['filter_receive_method_name']) . "%'";
		}

		if (!empty($data['filter_account_number'])) {
			$sql .= " AND br.account_number LIKE '%" . $this->db->escape($data['filter_account_number']) . "%'";
		}

		if (!empty($data['filter_account_name'])) {
			$sql .= " AND br.account_name LIKE '%" . $this->db->escape($data['filter_account_name']) . "%'";
		}

		if (!empty($data['filter_routing_number'])) {
			$sql .= " AND br.routing_number LIKE '%" . $this->db->escape($data['filter_routing_number']) . "%'";
		}

		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND br.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		$sort_data = array(
			'br.receive_method_name',
			'br.account_number',
			'br.branch_name'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY br.receive_method_name";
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

	public function getTotalReceiveMethods($data = array()) {
		$sql = "SELECT COUNT(br.receive_method_id) AS total FROM " . DB_PREFIX . "receive_method br WHERE (br.is_deleted <> 1)";

		if (!empty($data['filter_receive_method_name'])) {
			$sql .= " AND br.receive_method_name LIKE '%" . $this->db->escape($data['filter_receive_method_name']) . "%'";
		}

		if (!empty($data['filter_account_number'])) {
			$sql .= " AND br.account_number LIKE '%" . $this->db->escape($data['filter_account_number']) . "%'";
		}

		if (!empty($data['filter_account_name'])) {
			$sql .= " AND br.account_name LIKE '%" . $this->db->escape($data['filter_account_name']) . "%'";
		}

		if (!empty($data['filter_routing_number'])) {
			$sql .= " AND br.routing_number LIKE '%" . $this->db->escape($data['filter_routing_number']) . "%'";
		}

		if (!empty($data['filter_branch_name'])) {
			$sql .= " AND br.branch_name LIKE '%" . $this->db->escape($data['filter_branch_name']) . "%'";
		}

		if (!empty($data['filter_company_branch_id'])) {
			$sql .= " AND br.company_branch_id = " . $this->db->escape($data['filter_company_branch_id']) . "";
		}

		$sort_data = array(
			'br.receive_method_name',
			'br.account_number',
			'br.account_name',
			'br.routing_number',
			'br.branch_name'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY br.receive_method_name";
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

		return $query->row['total'];
	}
}