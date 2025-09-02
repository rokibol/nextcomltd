<?php
class ModelCompanyRanks extends Model {
	
	public function editBadge($rank_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "ranks SET badge = '" . $this->db->escape($data['badge']) . "' WHERE rank_id = '" . (int)$rank_id . "'");
	}

	public function getRanks() {
		$sql = "SELECT * FROM " . DB_PREFIX . "ranks r ";

		$sql .= " ORDER BY r.rank_id";
		
		$sql .= " ASC";
		
		$sql .= " LIMIT 0, 20";

		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getRanksById($id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "ranks r WHERE r.rank_id = " . $this->db->escape($id);
		
		$query = $this->db->query($sql);

		return $query->row;
	}

	public function getTotalRanks() {
		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "ranks r ";
		
		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}