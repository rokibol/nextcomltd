<?php
class ControllerCoordinatorWithdrawRequestDistrict extends Controller {
	public function index() {
		$this->getList();
	}

	public function getList() {
		
		$this->load->language('coordinator/withdraw_request_district');

		$this->document->setTitle($this->language->get('heading_title'));

		if (isset($this->request->get['filter_co_ordinator_id'])) {
			$filter_co_ordinator_id = $this->request->get['filter_co_ordinator_id'];
		} else {
			$filter_co_ordinator_id = '';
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

		$url = '';

		if (isset($this->request->get['filter_co_ordinator_id'])) {
			$url .= '&filter_co_ordinator_id=' . urlencode(html_entity_decode($this->request->get['filter_co_ordinator_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$url .= '&filter_withdraw_date=' . $this->request->get['filter_withdraw_date'];
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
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
			'href' => $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'], true)
		);

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'co_oiwc.id';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'DESC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$filter_data = array(
			'filter_date_added' => $filter_withdraw_date,
			'filter_co_ordinator_id' => $filter_co_ordinator_id,
			'filter_withdraw_amount' => $filter_withdraw_amount,
			'co_ordinator_category_id' => 3,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);
		
		$data['filter_co_ordinator_id'] = $filter_co_ordinator_id;
		$data['filter_date_added'] = $filter_withdraw_date;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/co_ordinator');

		$co_ordinator_filter = array();
		$co_ordinator_filter['filter_co_ordinator_category_id'] = 3;
		$co_ordinators = $this->model_company_co_ordinator->getCoOrdinators($co_ordinator_filter);

		$data['co_ordinators'] = $co_ordinators;

		$results = $this->model_company_co_ordinator->getWithdrawRequests($filter_data);

		$total_withdraw = $this->model_company_co_ordinator->getTotalWithdrawRequest($filter_data);

		foreach ($results as $result) {
			$data['withdraw_requests'][] = array(
				'id' 		=> $result['id'],
				'co_ordinator_id'           => $result['co_ordinator_id'],
				'co_ordinator_name'           => $result['co_ordinator_name'],
				'withdraw_amount'           => $result['withdraw_amount'],
				'withdraw_amount_calculated'           => $result['withdraw_amount_calculated'],
				'phone'						=> $result['phone'],
				'withdraw_date'      => $result['date_added']
			);
		}

		$url = '';

		if (isset($this->request->get['filter_co_ordinator_id'])) {
			$url .= '&filter_co_ordinator_id=' . urlencode(html_entity_decode($this->request->get['filter_co_ordinator_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$url .= '&filter_withdraw_date=' . urlencode(html_entity_decode($this->request->get['filter_withdraw_date'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&id=DESC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_withdraw_id'] = $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'] . '&sort=co_oiwc.id' . $url, true);
		$data['sort_withdraw_amount'] = $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'] . '&sort=co_oiwc.withdraw_amount' . $url, true);
		$data['sort_withdraw_date'] = $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'] . '&sort=co_oiwc.date_added' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_co_ordinator_id'])) {
			$url .= '&filter_co_ordinator_id=' . urlencode(html_entity_decode($this->request->get['filter_co_ordinator_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$url .= '&filter_withdraw_date=' . urlencode(html_entity_decode($this->request->get['filter_withdraw_date'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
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
		$pagination->url = $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_withdraw) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_withdraw - $this->config->get('config_limit_admin'))) ? $total_withdraw : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_withdraw, ceil($total_withdraw / $this->config->get('config_limit_admin')));

		$data['filter_co_ordinator_id'] = $filter_co_ordinator_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		$data['filter_withdraw_date'] = $filter_withdraw_date;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$data['approved_selected_action'] = $this->url->link('coordinator/withdraw_request_district/approve_multiple', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$this->response->setOutput($this->load->view('coordinator/withdraw_request_district_list', $data));
	}

	public function approve_multiple() {
		if(($this->request->server['REQUEST_METHOD'] == 'POST'))
		{
			if (!$this->user->hasPermission('modify', 'coordinator/withdraw_request_district')) {
				$data['error'] = $this->language->get('error_permission');
			} else {
				$this->load->model('company/co_ordinator');
				if(isset($this->request->post['selected']))
				{
					foreach ($this->request->post['selected'] as $withdraw_id) {
						$approve_data = array();
						$approve_data['id'] = $withdraw_id;
						$approve_data['co_ordinator_category_id'] = 3;
						$approve_data['logged_user_id'] = $this->user->getId();

						$this->model_company_co_ordinator->approveWithdrawal($approve_data);
					}
				}
			}
		}
		$this->response->redirect($this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'], true));
	}

	public function approve() {
		$this->load->language('coordinator/withdraw_request_district');

		$json = array();

		if (!$this->user->hasPermission('modify', 'coordinator/withdraw_request_district')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('company/co_ordinator');

			$withdraw_id = $this->request->get['withdraw_id'];

			$approve_data = array();
			$approve_data['id'] = $withdraw_id;
			$approve_data['co_ordinator_category_id'] = 3;
			$approve_data['logged_user_id'] = $this->user->getId();

			$this->model_company_co_ordinator->approveWithdrawal($approve_data);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function deny() {
		$this->load->language('coordinator/withdraw_request_district');

		$json = array();

		if (!$this->user->hasPermission('modify', 'coordinator/withdraw_request_district')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('company/co_ordinator');

			$withdraw_id = $this->request->get['withdraw_id'];

			$approve_data = array();
			$approve_data['id'] = $withdraw_id;
			$approve_data['co_ordinator_category_id'] = 3;
			$approve_data['logged_user_id'] = $this->user->getId();

			$this->model_company_co_ordinator->denyWithdrawal($approve_data);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
