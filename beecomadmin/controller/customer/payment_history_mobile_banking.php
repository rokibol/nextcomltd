<?php
class ControllerCustomerPaymentHistoryMobileBanking extends Controller {
	public function index() {
		$this->load->language('customer/payment_history_mobile_banking');

		$this->document->setTitle($this->language->get('heading_title'));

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

		if (isset($this->request->get['filter_user_id'])) {
			$filter_user_id = $this->request->get['filter_user_id'];
		} else {
			$filter_user_id = '';
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$filter_payment_number = $this->request->get['filter_payment_number'];
		} else {
			$filter_payment_number = '';
		}

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdraw_date'])) {
			$url .= '&filter_withdraw_date=' . $this->request->get['filter_withdraw_date'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
		}

		if (isset($this->request->get['filter_payment_method_id'])) {
			$url .= '&filter_payment_method_id=' . $this->request->get['filter_payment_method_id'];
		}

		if (isset($this->request->get['filter_user_id'])) {
			$url .= '&filter_user_id=' . $this->request->get['filter_user_id'];
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$url .= '&filter_payment_number=' . $this->request->get['filter_payment_number'];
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
			'href' => $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'], true)
		);

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'WCBFB.withdraw_id';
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
			'filter_withdraw_date' => $filter_withdraw_date,
			'filter_withdraw_from_date' => $filter_withdraw_from_date,
			'filter_withdraw_to_date' => $filter_withdraw_to_date,
			'filter_customer_id' => $filter_customer_id,
			'filter_payment_method_id' => $filter_payment_method_id,
			'filter_user_id' => $filter_user_id,
			'filter_payment_number' => $filter_payment_number,
			'filter_withdraw_amount' => $filter_withdraw_amount,
			'filter_is_approved' => 1,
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
		$data['filter_user_id'] = $filter_user_id;
		$data['filter_payment_number'] = $filter_payment_number;
		
		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('customer/withdraw_request');
		$this->load->model('user/user');

		$userGroupIds = array(2, 3);
		
		$approval_users = $this->model_user_user->getUsersByGroups($userGroupIds);

		$data['approval_users'] = $approval_users;
		
		$withdraw_methods = $this->model_customer_withdraw_request->getWithdrawMethods();

		$total_withdraw_row = $this->model_customer_withdraw_request->getTotalWithdrawRequestMobileBankingPaymentHistory($filter_data);

		$total_withdraw = $total_withdraw_row['total'];
		$total_withdraw_amount = $total_withdraw_row['withdraw_total'];

		$results = $this->model_customer_withdraw_request->getWithdrawRequestMobileBankingPaymentHistory($filter_data);

		foreach ($results as $result) {
			$data['withdraw_requests'][] = array(
				'withdraw_id' 		=> $result['withdraw_id'],
				'customer_id'           => $result['customer_id'],
				'customer_name'           => $result['customer_name'],
				'method_name'           => $result['method_name'],
				'method_number'           => $result['method_number'],
				'withdraw_amount'           => $result['withdraw_amount'],
				'withdrawable'           => $result['withdrawable'],
				'withdraw_date'      => $result['created_date'],
				'approved_by_user'   => $result['firstname'] . ' ' . $result['lastname']
			);
		}

		$data['withdraw_methods'] = $withdraw_methods;

		$data['total_withdraw_amount'] = $total_withdraw_amount;

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdrawable'])) {
			$url .= '&filter_withdrawable=' . $this->request->get['filter_withdrawable'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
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

		if (isset($this->request->get['filter_user_id'])) {
			$url .= '&filter_user_id=' . $this->request->get['filter_user_id'];
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$url .= '&filter_payment_number=' . $this->request->get['filter_payment_number'];
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&withdraw_id=DESC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_customer_id'] = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.customer_id' . $url, true);
		$data['sort_withdraw_id'] = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_id' . $url, true);
		$data['sort_withdraw_amount'] = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdraw_amount' . $url, true);
		$data['sort_withdrawable'] = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.withdrawable' . $url, true);
		$data['sort_withdraw_date'] = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . '&sort=WCBFB.created_date' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_withdraw_amount'])) {
			$url .= '&filter_withdraw_amount=' . $this->request->get['filter_withdraw_amount'];
		}

		if (isset($this->request->get['filter_withdrawable'])) {
			$url .= '&filter_withdrawable=' . $this->request->get['filter_withdrawable'];
		}

		if (isset($this->request->get['filter_withdraw_from_date'])) {
			$url .= '&filter_withdraw_from_date=' . $this->request->get['filter_withdraw_from_date'];
		}

		if (isset($this->request->get['filter_withdraw_to_date'])) {
			$url .= '&filter_withdraw_to_date=' . $this->request->get['filter_withdraw_to_date'];
		}

		if (isset($this->request->get['filter_payment_method_id'])) {
			$url .= '&filter_payment_method_id=' . $this->request->get['filter_payment_method_id'];
		}

		if (isset($this->request->get['filter_user_id'])) {
			$url .= '&filter_user_id=' . $this->request->get['filter_user_id'];
		}

		if (isset($this->request->get['filter_payment_number'])) {
			$url .= '&filter_payment_number=' . $this->request->get['filter_payment_number'];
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
		$pagination->url = $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($total_withdraw) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($total_withdraw - $this->config->get('config_limit_admin'))) ? $total_withdraw : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $total_withdraw, ceil($total_withdraw / $this->config->get('config_limit_admin')));

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_withdraw_amount'] = $filter_withdraw_amount;
		//$data['filter_withdrawable'] = $filter_withdrawable;
		$data['filter_withdraw_date'] = $filter_withdraw_date;
		$data['filter_withdraw_from_date'] = $filter_withdraw_from_date;
		$data['filter_withdraw_to_date'] = $filter_withdraw_to_date;
		$data['filter_payment_method_id'] = $filter_payment_method_id;
		$data['filter_user_id'] = $filter_user_id;
		$data['filter_payment_number'] = $filter_payment_number;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('customer/payment_history_mobile_banking', $data));
	}
}
