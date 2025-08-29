<?php
class ControllerCustomerCardRegistration extends Controller {
	public function index() {
		$this->load->language('customer/card_registration');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_name'])) {
			$filter_name = $this->request->get['filter_name'];
		} else {
			$filter_name = '';
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$filter_mobile_number = $this->request->get['filter_mobile_number'];
		} else {
			$filter_mobile_number = '';
		}

		if (isset($this->request->get['filter_email'])) {
			$filter_email = $this->request->get['filter_email'];
		} else {
			$filter_email = '';
		}

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_name'])) {
			$url .= '&filter_name=' . urlencode(html_entity_decode($this->request->get['filter_name'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_mobile_number'])) {
			$url .= '&filter_mobile_number=' . $this->request->get['filter_mobile_number'];
		}

		if (isset($this->request->get['filter_email'])) {
			$url .= '&filter_email=' . $this->request->get['filter_email'];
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
			'href' => $this->url->link('customer/card_registration', 'user_token=' . $this->session->data['user_token'], true)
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

		$filter_data = array(
			'filter_customer_id' => $filter_customer_id,
			'filter_name' => $filter_name,
			'filter_mobile_number' => $filter_mobile_number,
			'filter_email' => $filter_email,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);
		
		
		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_name'] = $filter_name;
		$data['filter_mobile_number'] = $filter_mobile_number;
		$data['filter_email'] = $filter_email;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('customer/card_registration');

		$results = $this->model_customer_card_registration->getCardRegistrationList($filter_data);

		foreach ($results as $result) {
			$data['registration_list'][] = array(
				'customer_id' 		=> $result['customer_id'],
				'customer_name'           => $result['name'],
				'occupation'           => $result['occupation'],
				'position'           => $result['position'],
				'mobile_number'           => $result['mobile_number'],
				'email'      => $result['email']
			);
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('customer/card_registration_list', $data));
	}

	public function approve() {
		$this->load->language('customer/withdraw_request_from_branch');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/withdraw_request_from_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->approveWithdrawRequest_Branch($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function deny() {
		$this->load->language('customer/customer_approval');

		$json = array();

		if (!$this->user->hasPermission('modify', 'customer/customer_approval')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('customer/withdraw_request');

			$withdraw_id = $this->request->get['withdraw_id'];

			$user_id = $this->user->getId();

			$this->model_customer_withdraw_request->denyWithdrawRequest_Branch($withdraw_id, $user_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
