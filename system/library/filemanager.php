<?php
class FileManager {
	
	public function __construct() {
		
	}

	public function save_file($files) {
		
		$json = array();

		$directory = DIR_CARD_IMAGE;

		$last_file_name = '';

		foreach ($files as $file) {
			if (is_file($file['tmp_name'])) {
				// Sanitize the filename
				$filename = basename(html_entity_decode($file['name'], ENT_QUOTES, 'UTF-8'));
				
				$filename = $this->appendDateTimeToFileName($filename);

				$last_file_name = $filename;

				// Validate the filename length
				if ((utf8_strlen($filename) < 3) || (utf8_strlen($filename) > 255)) {
					$json['error'] = 'Invalid file name!';
				}

				// Allowed file extension types
				$allowed = array(
					'jpg',
					'jpeg',
					'gif',
					'png'
				);

				if (!in_array(utf8_strtolower(utf8_substr(strrchr($filename, '.'), 1)), $allowed)) {
					$json['error'] = 'File type is not allowed!';
				}

				// Allowed file mime types
				$allowed = array(
					'image/jpeg',
					'image/pjpeg',
					'image/png',
					'image/x-png',
					'image/gif'
				);

				if (!in_array($file['type'], $allowed)) {
					$json['error'] = 'File type is not allowed!';
				}

				if ($file['size'] > 1200000) {
					$json['error'] = 'File size is more than 120KB!';
				}

				// Return any upload error
				if ($file['error'] != UPLOAD_ERR_OK) {
					$json['error'] = $file['error'];
				}
			} else {
				$json['error'] = 'Something is wrong!';
			}

			if (!$json) {
				if (!file_exists($directory)) {
					mkdir($directory, 0777, true);
				}
				move_uploaded_file($file['tmp_name'], $directory . '/' . $filename);
			}
		}

		if (!$json) {
			$json['success'] = 'Successfully uploaded file!';
		}

		return $last_file_name;
	}

	public function appendDateTimeToFileName($fileName) {
		$appended = date('_Y_m_d_H_i_s');
		$dotCount = substr_count($fileName, '.');
		if (!$dotCount) {
			return $fileName . $appended;
		}
		$extension = pathinfo($fileName, PATHINFO_EXTENSION);
		$fileName = pathinfo($fileName, PATHINFO_FILENAME);
		return $fileName . $appended . '.' . $extension;
	}

	public function __destruct() {
	}
}