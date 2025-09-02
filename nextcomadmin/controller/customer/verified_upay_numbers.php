<?php
require_once(DIR_EXCEL_LIB . 'vendor/autoload.php');
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class ControllerCustomerVerifiedUpayNumbers extends Controller {
	public function index() {
		$this->load->language('customer/verified_upay_numbers');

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
			'href' => $this->url->link('customer/verified_upay_numbers', 'user_token=' . $this->session->data['user_token'], true)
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

		$results = $this->model_customer_upay_numbers->getVerifiedUpayNumberList($filter_data);
		$total_upay_number = $this->model_customer_upay_numbers->getVerifiedUpayNumberTotal($filter_data);

		foreach ($results as $result) {
			$data['verified_upay_numbers_list'][] = array(
				'customer_id' 		=> $result['customer_id'],
				'customer_name' 		=> $result['customer_name'],
				'updated_date' 		=> $result['updated_date'],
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

		$data['sort_customer_id'] = $this->url->link('customer/verified_upay_numbers', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.customer_id' . $url, true);
		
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
		$pagination->url = $this->url->link('customer/verified_upay_numbers', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_upay_number) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_upay_number - $this->config->get('config_limit_admin'))) ? $total_upay_number : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_upay_number, ceil($total_upay_number / $this->config->get('config_limit_admin')));

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_mobile_number'] = $filter_mobile_number;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('customer/verified_upay_numbers_list', $data));
	}

	public function export_to_csv() {
		$this->load->language('customer/verified_upay_numbers');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/verified_upay_numbers')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/upay_numbers');

			$verified_numbers = $this->model_customer_upay_numbers->getAllVerifiedNumbers();

			$filename = uniqid('verified_upay_numbers'. rand(), true) . '.xlsx';

			$csv_file_path = DIR_IMAGE . 'withdraw_csv/' . $filename;
			if (!file_exists(DIR_IMAGE . 'withdraw_csv')) {
				mkdir(DIR_IMAGE . 'withdraw_csv', 0777, true);
			}
			
			$files = glob(DIR_IMAGE . 'withdraw_csv/*'); // get all file names
			foreach($files as $file){ // iterate files
				if(is_file($file)) {
					unlink($file); // delete file
				}
			}

			$URL = HTTPS_CATALOG . 'image/withdraw_csv/'.$filename;

			$spreadsheet = new Spreadsheet();
			$sheet = $spreadsheet->getActiveSheet();
			$sheet->setCellValue('A1', 'Serial');
			$sheet->setCellValue('B1', 'Employee ID');
			$sheet->setCellValue('C1', 'Customer Name');
			$sheet->setCellValue('D1', 'Wallet Number');

			$sheet->getColumnDimension('A')->setAutoSize(true);
			$sheet->getColumnDimension('B')->setAutoSize(true);
			$sheet->getColumnDimension('C')->setAutoSize(true);
			$sheet->getColumnDimension('D')->setAutoSize(true);

			$row_number = 2;
			foreach ($verified_numbers as $result) {
				$sheet->setCellValue('A' . $row_number, $result['serial']);
				$sheet->setCellValue('B' . $row_number, $result['customer_id']);
				$sheet->setCellValue('C' . $row_number, $result['customer_name']);
				$sheet->setCellValueExplicit('D' . $row_number, str_replace("&quot;","", $result['upay_number']), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
				$sheet->getStyle('D' . $row_number)->getNumberFormat()->setFormatCode('@');
				$row_number++;
			}

			$writer = new Xlsx($spreadsheet);
			$writer->save($csv_file_path);

			$json['CSV_DOWNLOAD'] = $URL;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
