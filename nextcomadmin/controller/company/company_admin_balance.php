<?php
class ControllerCompanyCompanyAdminBalance extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/company_admin_balance');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/company_to_admin_balance_transfer');

		$this->getList();
	}

	protected function getList() {
		
		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'B.branch_name';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.transfer_amount';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.transfer_date';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'DESC';
		}

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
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
			'href' => $this->url->link('company/company_admin_balance', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['company_admin_balance_list'] = array();

		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/company_to_admin_balance_transfer');
		
		$results = $this->model_company_company_to_admin_balance_transfer->getAllAdminBalance();

		foreach ($results as $result) {
			$row_data = array(
				'user_id' 		=> $result['user_id'],
				'admin_user'            => $result['admin_user'],
				'balance'               => $result['balance']
			);
			
			$data['company_admin_balance_list'][] = $row_data;
		}

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		if (isset($this->request->post['selected'])) {
			$data['selected'] = (array)$this->request->post['selected'];
		} else {
			$data['selected'] = array();
		}

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/company_admin_balance_list', $data));
	}
}
