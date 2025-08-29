<?php
class ModelClubClubBonusAdjustment extends Model {
	public function getBonusAdjustmentList($data = array()) {
		$sql = "
			SELECT 
				* 
			FROM btc_club_bonus_adjustment_list cbal WHERE cbal.is_adjusted = 0 
		";

		$sort_data = array(
			'cbal.id'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY cbal.id";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
		}

		if (isset($data['limit']) && $data['limit'] != 0) {
			if (isset($data['start']) || isset($data['limit'])) {
				if ($data['start'] < 0) {
					$data['start'] = 0;
				}

				if ($data['limit'] < 1) {
					$data['limit'] = 20;
				}

				$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
			}
		}

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getTotalBonusAdjustment($data = array()) {
		$sql = "
			SELECT 
				COUNT(cbal.id) AS total
			FROM btc_club_bonus_adjustment_list cbal WHERE 1 = 1 AND cbal.is_adjusted = 0 
		";

		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function addClubBonusAdjustment($data = array()) {
		$this->db->query("INSERT INTO `" . DB_PREFIX . "club_bonus_adjustment_list` SET customer_id = '" . (int)$data['customer_id'] . "', club_serial = '" . (int)$data['club_serial'] . "', is_adjusted = 0");
		$id = $this->db->getLastId();
		return $id;
	}

	public function deleteBonusAdjustment($id) {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "club_bonus_adjustment_list` WHERE id = '" . (int)$id . "'");
	}

	public function updateClubBonusAdjustment($id) {
		$this->db->query("UPDATE `" . DB_PREFIX . "club_bonus_adjustment_list` SET is_adjusted = 1 WHERE id = '" . (int)$id . "'");
		$id = $this->db->getLastId();
		return $id;
	}
}
