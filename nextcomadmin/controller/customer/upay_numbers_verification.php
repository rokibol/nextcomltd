<?php
require_once(DIR_EXCEL_LIB . 'vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class ControllerCustomerUpayNumbersVerification extends Controller {
	public function index() {
		$this->load->language('customer/upay_numbers_verification');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$filter_mobile_number = $this->request->get['filter_mobile_number'];
		} else {
			$filter_mobile_number = '';
		}

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$url .= '&filter_mobile_number=' . $this->request->get['filter_mobile_number'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('customer/upay_numbers', 'user_token=' . $this->session->data['user_token'], true)
		);

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'u.customer_id';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'ASC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$filter_data = array(
			'filter_customer_id' => $filter_customer_id,
			'filter_mobile_number' => $filter_mobile_number,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);
		
		
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_mobile_number'] = $filter_mobile_number;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('customer/upay_numbers');

		$results = $this->model_customer_upay_numbers->getUpayNumberVerificationProcessList($filter_data);
		$total_upay_number = $this->model_customer_upay_numbers->getUpayNumberVerificationProcessTotal($filter_data);

		foreach ($results as $result) {
			$data['upay_numbers_list'][] = array(
				'customer_id' 		=> $result['customer_id'],
				'customer_name' 		=> $result['customer_name'],
				'created_date' 		=> $result['created_date'],
				'mobile_number'           => $result['upay_number']
			);
		}

		//For paginations
		$url = '';
		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$url .= '&filter_mobile_number=' . $this->request->get['filter_mobile_number'];
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&customer_id=DESC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_customer_id'] = $this->url->link('customer/upay_numbers', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.customer_id' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$url .= '&filter_mobile_number=' . $this->request->get['filter_mobile_number'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $total_upay_number;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('customer/upay_numbers_verification', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_upay_number) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_upay_number - $this->config->get('config_limit_admin'))) ? $total_upay_number : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_upay_number, ceil($total_upay_number / $this->config->get('config_limit_admin')));

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_mobile_number'] = $filter_mobile_number;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('customer/upay_numbers_verification_list', $data));
	}

	public function export_to_csv() {
		$this->load->language('customer/upay_numbers_verification');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/upay_numbers_verification')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/upay_numbers');

			$upay_numbers = $this->model_customer_upay_numbers->getAllUnverifiedNumbersForVerification();

			$filename = uniqid('upay_verification_numbers_'. rand(), true) . '.csv';

			$csv_file_path = DIR_IMAGE . 'upay_csv/' . $filename;
			if (!file_exists(DIR_IMAGE . 'upay_csv')) {
				mkdir(DIR_IMAGE . 'upay_csv', 0777, true);
			}
			
			$files = glob(DIR_IMAGE . 'upay_csv/*'); // get all file names
			foreach($files as $file){ // iterate files
				if(is_file($file)) {
					unlink($file); // delete file
				}
			}

			$URL = HTTPS_CATALOG . 'image/upay_csv/'.$filename;
			
			$fp = fopen($csv_file_path, 'w+');

			$csv_header = array(
				'Serial', 'Customer ID', 'Customer Name', 'Mobile Number'
			);
			fputcsv($fp, $csv_header);
			foreach ($upay_numbers as $result) {
				$csv_data = array(
					$result['id'],
					$result['customer_id'],
					$result['customer_name'],
					'"'.$result['upay_number'].'"'
				);
				fputcsv($fp, $csv_data);
			}
			fclose($fp);
			$json['CSV_DOWNLOAD'] = $URL;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function import() {
		$this->load->language('customer/upay_numbers_verification');

		$json = array();

		// Check user has permission
		if (!$this->user->hasPermission('modify', 'customer/upay_numbers_verification')) {
			$json['error'] = $this->language->get('error_permission');
		}

		if (!$json) {
			if (!empty($this->request->files['file']['name']) && is_file($this->request->files['file']['tmp_name'])) {
				// Sanitize the filename
				$filename = basename(html_entity_decode($this->request->files['file']['name'], ENT_QUOTES, 'UTF-8'));

				// Allowed file extension types
				if (utf8_strtolower(utf8_substr(strrchr($filename, '.'), 1)) != 'xlsx') {
					$json['error'] = $this->language->get('error_filetype');
				}

				// Allowed file mime types
				if ($this->request->files['file']['type'] != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
					$json['error'] = $this->language->get('error_filetype');
				}

				// Return any upload error
				if ($this->request->files['file']['error'] != UPLOAD_ERR_OK) {
					$json['error'] = $this->language->get('error_upload_' . $this->request->files['file']['error']);
				}
			} else {
				$json['error'] = $this->language->get('error_upload');
			}
		}

		if (!$json) {
			try {
				$this->load->model('customer/upay_numbers');

				$inputFileName = $this->request->files['file']['tmp_name'];
				
				$inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($inputFileName, null, true);
				/**  Create a new Reader of the type defined in $inputFileType  **/
				$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
				
				/**  Advise the Reader that we only want to load cell's that contain actual content  **/
				$reader->setReadEmptyCells(false);
				/**  Advise the Reader that we do not want rows with no cells  **/
				//$reader->setIgnoreRowsWithNoCells(true);
				/**  Advise the Reader that we only want to load cell data  **/
				$reader->setReadDataOnly(true);

				//$reader->setSheetIndex(0);

				$spreadsheet = $reader->load($inputFileName);
				
				$worksheet = $spreadsheet->getActiveSheet();  

				$spreadsheet_arr = $worksheet->toArray(); 

				// Remove header row 
            	unset($spreadsheet_arr[0]); 
				
				foreach($spreadsheet_arr as $row){
					$id = $row[0];
					$customer_id = $row[1];
					$upay_number = $row[3];
					if (strpos($upay_number, '0') !== 0) {
						$upay_number = '0' . $upay_number;
					}
					$status = $row[4];
					if(strtoupper($status) == 'ACTIVE') {
						$this->model_customer_upay_numbers->updateUpayNumberStatus($upay_number);
					} else {
						$this->model_customer_upay_numbers->deleteUpayNumberAsInvalid($id);
					}
				}
				
				unlink($this->request->files['file']['tmp_name']);

				$json['success'] = $this->language->get('text_success');
			} catch(\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
				$json['error'] = $this->language->get('error_upload') . '-- Msg: ' . $e->getMessage();
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
