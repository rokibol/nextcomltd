<?php
class ModelCatalogWatch extends Model {
	public function addWatch($data) {
		$this->db->query("INSERT INTO " . DB_PREFIX . "watch SET youtubelink = '" . $data['youtubelink'] . "', video_title = '".$data['video_title']."', sort_order = '" . (int)$data['sort_order'] . "', status = '" . (int)$data['status'] . "'");

		$watch_id = $this->db->getLastId();

		return $watch_id;
	}

	public function editWatch($watch_id, $data) {
		$this->db->query("UPDATE " . DB_PREFIX . "watch SET youtubelink = '" . $data['youtubelink'] . "', video_title = '".$data['video_title']."', sort_order = '" . (int)$data['sort_order'] . "', status = '" . (int)$data['status'] . "' WHERE watch_id = '" . (int)$watch_id . "'");
	}

	public function deleteWatch($watch_id) {
		
		$this->db->query("DELETE FROM " . DB_PREFIX . "watch WHERE watch_id = '" . (int)$watch_id . "'");
		
	}

	public function getWatch($watch_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "watch WHERE watch_id = " . $watch_id;
		$query = $this->db->query($sql);
		return $query->row;
	}

	public function getWatches($data = array()) {
		
		$sql = "SELECT * FROM " . DB_PREFIX . "watch w";

		if (!empty($data['filter_video_title'])) {
			$sql .= " WHERE w.video_title LIKE '%" . $this->db->escape($data['filter_video_title']) . "%'";
		}
		
		$sort_data = array(
			'sort_order'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY sort_order";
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

	public function getTotalWatches($data = array()) {

		$sql = "SELECT COUNT(*) AS total FROM " . DB_PREFIX . "watch w";

		if (!empty($data['filter_video_title'])) {
			$sql .= " WHERE w.video_title LIKE '%" . $this->db->escape($data['filter_video_title']) . "%'";
		}

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
}