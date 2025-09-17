<?php
class ControllerAccountBeecomUpayRegister extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/upay_register', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/upay_register', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/upay_register');

		if($this->session->data['text_success']) {
			$data['success'] = $this->session->data['text_success'];
			$this->session->data['text_success'] = '';
		}

		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->load->model('account/upay_register');

			$is_already_validated = $this->model_account_upay_register->addUpayNumber($this->request->post);

			if($is_already_validated) {
				$this->session->data['text_success'] = $this->language->get('text_success_already');
				$data['success'] = $this->language->get('text_success_already');
			} else {
				$this->session->data['text_success'] = $this->language->get('text_success');
				$data['success'] = $this->language->get('text_success');
			}

			if($mobile_session) {
				$this->response->redirect($this->url->link('account/upay_register', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/upay_register', '', true));
			}
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/account', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('account/upay_register', '', true)
		);

		if (isset($this->error['upay_number'])) {
			$data['error_upay_number'] = $this->error['upay_number'];
		} else {
			$data['error_upay_number'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/upay_register', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/upay_register', '', true);
		}

		if (isset($this->request->post['upay_number'])) {
			$data['upay_number'] = $this->request->post['upay_number'];
		} else {
			$data['upay_number'] = '';
		}

		if($mobile_session) {
			$data['back'] = $this->url->link('account/account', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/account', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/upay_register', $data));
	}

	protected function validate() {
		$this->load->model('account/upay_register');

		if ((utf8_strlen(html_entity_decode($this->request->post['upay_number'], ENT_QUOTES, 'UTF-8')) != 11)) {
			$this->error['upay_number'] = $this->language->get('error_upay_number');
		} else if (!$this->isNumberStartWith01($this->request->post['upay_number'])) {
			$this->error['upay_number'] = $this->language->get('error_upay_number');
		} else if ((utf8_strlen(html_entity_decode($this->request->post['upay_number'], ENT_QUOTES, 'UTF-8')) == 11)) {
			$is_validated = $this->validate_10_digit_number((int)$this->request->post['upay_number']);
			if(!$is_validated) {
				$this->error['upay_number'] = $this->language->get('error_upay_number');
			} else {
				if($this->model_account_upay_register->isExistsNumberButDifferentCustomer($this->request->post['upay_number'])) {
					$upay_info = $this->model_account_upay_register->getInfoByNumber($this->request->post['upay_number']);

					if(count($upay_info) > 0) {
						$last_upay_info = $upay_info[0];
					}

					if($last_upay_info['status'] == '1') {
						$this->error['upay_number'] = $this->language->get('error_upay_number_in_pending');
					} else if($last_upay_info['status'] == '2') {
						if($this->model_account_upay_register->isExistsNumber($this->request->post['upay_number'])) {
							$this->error['upay_number'] = $this->language->get('error_upay_number');
						}
					}
				} else if($this->model_account_upay_register->isExistsNumber($this->request->post['upay_number'])) {
					$this->error['upay_number'] = $this->language->get('error_upay_number');
				}
			}
		}

		return !$this->error;
	}

	private function isNumberStartWith01($number) {
		if (substr($this->request->post['upay_number'], 0, 1) == '0' && substr($this->request->post['upay_number'], 0, 2) == '01') {
			return 1;
		} else {
			return 0;
		}
	}

	private function validate_10_digit_number($customer_code) {
		$is_validated = false;
		$check_1 = false; $check_2 = false; $check_3 = false; $check_4 = false; $check_5 = false;
		if(ctype_digit($customer_code)) {
			$check_1 = true;
		}

		if(preg_match('/^[0-9]+$/', $customer_code)) {
			$check_2 = true;
		}

		if(is_numeric($customer_code)) {
			$check_3 = true;
		}

		if(filter_var($customer_code, FILTER_VALIDATE_INT) !== false) {
			$check_4 = true;
		}

		if (strspn($customer_code, '0123456789') == strlen($customer_code)) {
			$check_5 = true;
		}

		$is_validated = $check_1 && $check_2 && $check_3 && $check_4 && $check_5;
		return $is_validated;
	}

	public function getMyUpayNumbers() {
		if ($this->customer->isLogged()) {
			$this->load->model('account/upay_register');
			$my_upay_numbers = $this->model_account_upay_register->getUpayNumbers();
			

			$this->response->addHeader('Content-Type: application/json');
			$this->response->setOutput(json_encode($my_upay_numbers));
		}
	}

	public function deleteUpayNumber() {
		if ($this->customer->isLogged()) {
			$json = array();
			$json['status'] = "Success";

			$this->load->model('account/upay_register');
			$this->model_account_upay_register->deleteUpayNumberByCustomer($this->request->post['upay_number_del']);

			$this->response->addHeader('Content-Type: application/json');
			$this->response->setOutput(json_encode($json));
		}
	}

	public function deleteSingleUpayNumber() {
		if ($this->customer->isLogged()) {
			$json = array();
			$json['status'] = "Success";

			$this->load->model('account/upay_register');
			$this->model_account_upay_register->deleteUpayNumberByCustomerID($this->request->post['upay_number_id_del']);

			$this->response->addHeader('Content-Type: application/json');
			$this->response->setOutput(json_encode($json));
		}
	}
}