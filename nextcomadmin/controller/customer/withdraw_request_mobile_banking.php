<?php
class ControllerCustomerWithdrawRequestMobileBanking extends Controller {
	public function index() {
		$this->load->language('customer/withdraw_request_mobile_banking');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['filter_payment_method_id'])) {
			$filter_payment_method_id = $this->request->get['filter_payment_method_id'];
		} else {
			$filter_payment_method_id = '';
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$filter_withdraw_amount = $this->request->get['filter_withdraw_amount'];
		} else {
			$filter_withdraw_amount = '';
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$filter_withdraw_date = $this->request->get['filter_withdraw_date'];
		} else {
			$filter_withdraw_date = '';
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$filter_withdraw_from_date = $this->request->get['filter_withdraw_from_date'];
		} else {
			$filter_withdraw_from_date = '';
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$filter_withdraw_to_date = $this->request->get['filter_withdraw_to_date'];
		} else {
			$filter_withdraw_to_date = '';
		}

		if (isset($this->request->get['filter_payment_method_id'])) {
			$filter_payment_method_id = $this->request->get['filter_payment_method_id'];
		} else {
			$filter_payment_method_id = '';
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$filter_payment_number = $this->request->get['filter_payment_number'];
		} else {
			$filter_payment_number = '';
		}

		$url = '';

		if (isset($this->request->get['filter_payment_method_id'])) {
			$url .= '&filter_payment_method_id=' . urlencode(html_entity_decode($this->request->get['filter_payment_method_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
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
			'href' => $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'], true)
		);

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'B.branch_name';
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

		$this->load->model('setting/store');

		$stores = $this->model_setting_store->getStores();

		$filter_data = array(
			'filter_withdraw_date' => $filter_withdraw_date,
			'filter_withdraw_from_date' => $filter_withdraw_from_date,
			'filter_withdraw_to_date' => $filter_withdraw_to_date,
			'filter_customer_id' => $filter_customer_id,
			'filter_is_approved' => 0,
			'filter_payment_method_id' => $filter_payment_method_id,
			'filter_payment_number' => $filter_payment_number,
			'filter_withdraw_amount' => $filter_withdraw_amount,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);
		
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		$data['filter_withdraw_date'] = $filter_withdraw_date;
		$data['filter_withdraw_from_date'] = $filter_withdraw_from_date;
		$data['filter_withdraw_to_date'] = $filter_withdraw_to_date;
		$data['filter_payment_method_id'] = $filter_payment_method_id;
		$data['filter_payment_number'] = $filter_payment_number;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('customer/withdraw_request');

		$withdraw_methods = $this->model_customer_withdraw_request->getWithdrawMethods();

		$total_withdraw_row = $this->model_customer_withdraw_request->getTotalWithdrawRequestMobileBanking($filter_data);
		$total_withdraw = $total_withdraw_row['total'];
		$total_withdraw_amount = $total_withdraw_row['withdraw_total'];

		$results = $this->model_customer_withdraw_request->getWithdrawRequestMobileBanking($filter_data);

		foreach ($results as $result) {
			$store_data = array();

			$store_data[] = array(
				'name' => $this->config->get('config_name'),
				'href' => $this->url->link('customer/customer/login', 'user_token=' . $this->session->data['user_token'] . '&customer_id=' . $result['customer_id'] . '&store_id=0&redirect=balance', true)
			);

			foreach ($stores as $store) {
				$store_data[] = array(
					'name' => $store['name'],
					'href' => $this->url->link('customer/customer/login', 'user_token=' . $this->session->data['user_token'] . '&customer_id=' . $result['customer_id'] . '&store_id=' . $store['store_id'] . '&redirect=balance', true)
				);
			}

			$data['withdraw_requests'][] = array(
				'withdraw_id' 		=> $result['withdraw_id'],
				'customer_id'           => $result['customer_id'],
				'customer_name'           => $result['customer_name'],
				'withdraw_amount'           => $result['withdraw_amount'],
				'withdrawable'           => $result['withdrawable'],
				'service_charge'           => $result['service_charge'],
				'withdraw_method_id'           => $result['withdraw_method_id'],
				'withdraw_date'      => $result['created_date'],
				'method_name'   => $result['method_name'],
				'store'          => $store_data,
				'method_number'   => $result['method_number']
			);
		}

		$data['withdraw_methods'] = $withdraw_methods;

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_quantity'])) {
			$url .= '&filter_quantity=' . $this->request->get['filter_quantity'];
		}

		if (isset($this->request->get['filter_status'])) {
			$url .= '&filter_status=' . $this->request->get['filter_status'];
		}

		if (isset($this->request->get['filter_payment_method_id'])) {
			$url .= '&filter_payment_method_id=' . $this->request->get['filter_payment_method_id'];
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$url .= '&filter_payment_number=' . $this->request->get['filter_payment_number'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&withdraw_id=DESC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_customer_id'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.customer_id' . $url, true);
		$data['sort_withdraw_id'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_id' . $url, true);
		$data['sort_withdraw_amount'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_amount' . $url, true);
		$data['sort_withdrawable'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdrawable' . $url, true);
		$data['sort_service_charge'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.service_charge' . $url, true);
		$data['sort_withdraw_date'] = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.created_date' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_payment_method_id'])) {
			$url .= '&filter_payment_method_id=' . $this->request->get['filter_payment_method_id'];
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$url .= '&filter_payment_number=' . $this->request->get['filter_payment_number'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $total_withdraw;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_withdraw) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_withdraw - $this->config->get('config_limit_admin'))) ? $total_withdraw : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_withdraw, ceil($total_withdraw / $this->config->get('config_limit_admin')));

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		$data['filter_withdraw_date'] = $filter_withdraw_date;
		$data['filter_withdraw_from_date'] = $filter_withdraw_from_date;
		$data['filter_withdraw_to_date'] = $filter_withdraw_to_date;
		$data['filter_payment_method_id'] = $filter_payment_method_id;
		$data['filter_payment_number'] = $filter_payment_number;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$data['approved_selected_action'] = $this->url->link('customer/withdraw_request_mobile_banking/approve_multiple', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$this->response->setOutput($this->load->view('customer/withdraw_request_mobile_banking_list', $data));
	}

	public function approve() {
		$this->load->language('customer/withdraw_request_mobile_banking');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_mobile_banking')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->approveWithdrawRequest_MobileBanking($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function approve_multiple() {
		if(($this->request->server['REQUEST_METHOD'] == 'POST'))
		{
			if (!$this->user->hasPermission('modify', 'customer/withdraw_request_mobile_banking')) {
				$data['error'] = $this->language->get('error_permission');
			} else {
				$this->load->model('customer/withdraw_request');
				if(isset($this->request->post['selected']))
				{
					foreach ($this->request->post['selected'] as $withdraw_id) {
						$user_id = $this->user->getId();

						$this->model_customer_withdraw_request->approveWithdrawRequest_MobileBanking($withdraw_id, $user_id);
					}
				}
			}
		}
		$this->response->redirect($this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'], true));
	}

	public function deny() {
		$this->load->language('customer/withdraw_request_mobile_banking');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_mobile_banking')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->denyWithdrawRequest_MobileBanking($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function check_withdraw_pending_total_balance() {
		$this->load->language('customer/withdraw_request_mobile_banking');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_mobile_banking')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$total_withdraw_pending = $this->model_customer_withdraw_request->get_withdraw_pending_total_balance();

			$json['total_pending_amount'] = $total_withdraw_pending;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function withdraw_request_csv() {
		$this->load->language('customer/withdraw_request_mobile_banking');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_mobile_banking')) {
			$json['error'] = $this->language->get('error_permission');
		} else {

			if (isset($this->request->get['filter_payment_method_id'])) {
				$filter_payment_method_id = $this->request->get['filter_payment_method_id'];
			} else {
				$filter_payment_method_id = '';
			}

			if (isset($this->request->get['filter_customer_id'])) {
				$filter_customer_id = $this->request->get['filter_customer_id'];
			} else {
				$filter_customer_id = '';
			}

			if (isset($this->request->get['filter_withdraw_amount'])) {
				$filter_withdraw_amount = $this->request->get['filter_withdraw_amount'];
			} else {
				$filter_withdraw_amount = '';
			}

			if (isset($this->request->get['filter_withdraw_date'])) {
				$filter_withdraw_date = $this->request->get['filter_withdraw_date'];
			} else {
				$filter_withdraw_date = '';
			}

			if (isset($this->request->get['filter_withdraw_from_date'])) {
				$filter_withdraw_from_date = $this->request->get['filter_withdraw_from_date'];
			} else {
				$filter_withdraw_from_date = '';
			}

			if (isset($this->request->get['filter_withdraw_to_date'])) {
				$filter_withdraw_to_date = $this->request->get['filter_withdraw_to_date'];
			} else {
				$filter_withdraw_to_date = '';
			}

			if (isset($this->request->get['filter_payment_method_id'])) {
				$filter_payment_method_id = $this->request->get['filter_payment_method_id'];
			} else {
				$filter_payment_method_id = '';
			}

			if (isset($this->request->get['filter_payment_number'])) {
				$filter_payment_number = $this->request->get['filter_payment_number'];
			} else {
				$filter_payment_number = '';
			}

			$sort = '';
			$order = '';
			$start = 0;
			$limit = 1000000;
			$filter_data = array(
				'filter_withdraw_date' => $filter_withdraw_date,
				'filter_withdraw_from_date' => $filter_withdraw_from_date,
				'filter_withdraw_to_date' => $filter_withdraw_to_date,
				'filter_customer_id' => $filter_customer_id,
				'filter_payment_method_id' => $filter_payment_method_id,
				'filter_payment_number' => $filter_payment_number,
				'filter_withdraw_amount' => $filter_withdraw_amount,
				'sort'  => $sort,
				'order' => $order,
				'start' => $start,
				'limit' => $limit
			);

			$this->load->model('customer/withdraw_request');

			$results = $this->model_customer_withdraw_request->getWithdrawRequestMobileBanking($filter_data);
			
			$filename = uniqid('withdraw_request_'. rand(), true) . '.csv';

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
			
			$fp = fopen($csv_file_path, 'w+');

			$csv_header = array(
				'Phone Number', 'Withdraw By', 'Withdraw Amount', 'Withdraw Date'
			);
			fputcsv($fp, $csv_header);
			$summery = 0;
			foreach ($results as $result) {
				$csv_data = array(
					'"'.$result['method_number'].'"',
					$result['method_name'],
					$result['withdrawable'],
					$result['created_date']
				);
				$summery += $result['withdrawable'];
				fputcsv($fp, $csv_data);
			}
			$csv_summery = array(
				'', 'Total:', $summery, ''
			);
			fputcsv($fp, $csv_summery);
			fclose($fp);
			$json['CSV_DOWNLOAD'] = $URL;
			$this->response->addHeader('Content-Type: application/json');
			$this->response->setOutput(json_encode($json));
		}
	}

	public function disbursment_short_list() {
		$this->load->language('customer/upay_numbers');
		$filter_payment_method_id = $this->request->post['withdraw_method_id'];
		
		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/upay_numbers')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$results = $this->model_customer_withdraw_request->doShortListAllForDisbursment($filter_payment_method_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
