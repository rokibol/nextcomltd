<?php
class ControllerCompanyReceiveMethod extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/receive_method');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/receive_method');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/receive_method');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/receive_method');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {

			$this->model_company_receive_method->addReceiveMethod($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/receive_method');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/receive_method');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_receive_method->editReceiveMethod($this->request->get['receive_method_id'], $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/receive_method');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/receive_method');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $receive_method_id) {
				$this->model_company_receive_method->deleteReceiveMethod($receive_method_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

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

			$this->response->redirect($this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if(isset($this->session->data['user_branch_info']))
		{
			$branch_name_info = $this->session->data['user_branch_info'];
			$filter_requested_branch_id = $branch_name_info['branch_id'];
		}
		else
		{
			$filter_requested_branch_id = 0;
		}

		if (isset($this->request->get['filter_receive_method_name'])) {
			$filter_receive_method_name = $this->request->get['filter_receive_method_name'];
		} else {
			$filter_receive_method_name = '';
		}

		if (isset($this->request->get['filter_account_number'])) {
			$filter_account_number = $this->request->get['filter_account_number'];
		} else {
			$filter_account_number = '';
		}

		if (isset($this->request->get['filter_account_name'])) {
			$filter_account_name = $this->request->get['filter_account_name'];
		} else {
			$filter_account_name = '';
		}

		if (isset($this->request->get['filter_routing_number'])) {
			$filter_routing_number = $this->request->get['filter_routing_number'];
		} else {
			$filter_routing_number = '';
		}

		if (isset($this->request->get['filter_branch_name'])) {
			$filter_branch_name = $this->request->get['filter_branch_name'];
		} else {
			$filter_branch_name = '';
		}

		if($filter_requested_branch_id > 0)
		{
			$filter_company_branch_id = $filter_requested_branch_id;
			$data['is_branch_manager'] = true;
		}
		else
		{
			if (isset($this->request->get['filter_company_branch_id'])) {
				$filter_company_branch_id = $this->request->get['filter_company_branch_id'];
			} else {
				$filter_company_branch_id = '';
			}
			$data['is_branch_manager'] = false;
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'br.receive_method_name';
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
			'href' => $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/receive_method/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/receive_method/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['receive_methods'] = array();

		$filter_data = array(
			'filter_receive_method_name' => $filter_receive_method_name,
			'filter_account_number' => $filter_account_number,
			'filter_account_name' => $filter_account_name,
			'filter_routing_number' => $filter_routing_number,
			'filter_branch_name' => $filter_branch_name,
			'filter_company_branch_id' => $filter_company_branch_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_receive_method_name'] = $filter_receive_method_name;
		$data['filter_account_number'] = $filter_account_number;
		$data['filter_account_name'] = $filter_account_name;
		$data['filter_routing_number'] = $filter_routing_number;
		$data['filter_branch_name'] = $filter_branch_name;
		$data['filter_company_branch_id'] = $filter_company_branch_id;

		$data['user_token'] = $this->session->data['user_token'];

		$this->load->model('company/area_zone');
		
		$receive_method_total = $this->model_company_receive_method->getTotalReceiveMethods($filter_data);
		$results = $this->model_company_receive_method->getReceiveMethods($filter_data);

		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		foreach ($results as $result) {
			$data['receive_methods'][] = array(
				'receive_method_id' => $result['receive_method_id'],
				'receive_method_name'               => $result['receive_method_name'],
				'account_number'               => $result['account_number'],
				'account_name'               => $result['account_name'],
				'routing_number'               => $result['routing_number'],
				'branch_name'               => $result['branch_name'],
				'company_branch_name'               => $result['company_branch_name'],
				'edit'               => $this->url->link('company/receive_method/edit', 'user_token=' . $this->session->data['user_token'] . '&receive_method_id=' . $result['receive_method_id'] . $url, true)
			);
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

		$url = '';
		$order_direction = '';

		if ($order == 'ASC') {
			$url .= '&order=DESC';
			$order_direction = 'A-Z';
		} else {
			$url .= '&order=ASC';
			$order_direction = 'Z-A';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_receive_method_name'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=br.receive_method_name' . $url, true);
		$data['sort_account_number'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=br.account_number' . $url, true);
		$data['sort_account_name'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=br.account_name' . $url, true);
		$data['sort_routing_number'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=br.routing_number' . $url, true);
		$data['sort_branch_name'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=br.branch_name' . $url, true);
		$data['sort_company_branch_name'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $receive_method_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($receive_method_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($receive_method_total - $this->config->get('config_limit_admin'))) ? $receive_method_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $receive_method_total, ceil($receive_method_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/receive_method_list', $data));
	}

	protected function getForm() {
		$branch_name_info = $this->session->data['user_branch_info'];
		$filter_requested_branch_id = $branch_name_info['branch_id'];

		$data['text_form'] = !isset($this->request->get['receive_method_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['receive_method_name'])) {
			$data['error_receive_method_name'] = $this->error['receive_method_name'];
		} else {
			$data['error_receive_method_name'] = array();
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
			'href' => $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['receive_method_id'])) {
			$data['action'] = $this->url->link('company/receive_method/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/receive_method/edit', 'user_token=' . $this->session->data['user_token'] . '&receive_method_id=' . $this->request->get['receive_method_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['receive_method_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$receive_method_info = $this->model_company_receive_method->getReceiveMethod($this->request->get['receive_method_id']);
		}

		if (isset($this->request->post['receive_method_name'])) {
			$data['receive_method_name'] = $this->request->post['receive_method_name'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['receive_method_name'] = $receive_method_info['receive_method_name'];
		} else {
			$data['receive_method_name'] = '';
		}

		if (isset($this->request->post['account_number'])) {
			$data['account_number'] = $this->request->post['account_number'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['account_number'] = $receive_method_info['account_number'];
		} else {
			$data['account_number'] = '';
		}

		if (isset($this->request->post['account_name'])) {
			$data['account_name'] = $this->request->post['account_name'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['account_name'] = $receive_method_info['account_name'];
		} else {
			$data['account_name'] = '';
		}

		if (isset($this->request->post['routing_number'])) {
			$data['routing_number'] = $this->request->post['routing_number'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['routing_number'] = $receive_method_info['routing_number'];
		} else {
			$data['routing_number'] = '';
		}

		if (isset($this->request->post['branch_name'])) {
			$data['branch_name'] = $this->request->post['branch_name'];
		} elseif (isset($this->request->get['receive_method_id'])) {
			$data['branch_name'] = $receive_method_info['branch_name'];
		} else {
			$data['branch_name'] = '';
		}

		if($filter_requested_branch_id > 0)
		{
			$data['company_branch_id'] = $filter_requested_branch_id;
			$data['is_branch_manager'] = true;
		}
		else
		{
			if (isset($this->request->post['company_branch_id'])) {
				$data['company_branch_id'] = $this->request->post['company_branch_id'];
			} elseif (isset($this->request->get['receive_method_id'])) {
				$data['company_branch_id'] = $receive_method_info['company_branch_id'];
			} else {
				$data['company_branch_id'] = '';
			}

			$data['is_branch_manager'] = false;
		}


		$this->load->model('company/branch');

		$company_branches = $this->model_company_branch->getBranches();

		$data['company_branches'] = $company_branches;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/receive_method_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/receive_method')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['receive_method_name']) < 1) || (utf8_strlen($this->request->post['receive_method_name']) > 64)) {
			$this->error['receive_method_name'] = $this->language->get('error_receive_method_name');
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'catalog/attribute_group')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		$this->load->model('catalog/attribute');

		foreach ($this->request->post['selected'] as $attribute_group_id) {
			$attribute_total = $this->model_catalog_attribute->getTotalAttributesByAttributeGroupId($attribute_group_id);

			if ($attribute_total) {
				$this->error['warning'] = sprintf($this->language->get('error_attribute'), $attribute_total);
			}
		}

		return !$this->error;
	}

	public function autocomplete() {
		
		$json = array();
		
		$this->load->model('company/receive_method');
		
		$user_branch_info = $this->session->data['user_branch_info'];
		$filter_requested_branch_id = $user_branch_info['branch_id'];

		if($filter_requested_branch_id > 0)
		{
			$filter_company_branch_id = $filter_requested_branch_id;
		}
		else
		{
			if (isset($this->request->get['filter_company_branch_id'])) {
				$filter_company_branch_id = $this->request->get['filter_company_branch_id'];
			} else {
				$filter_company_branch_id = '';
			}
		}

		//filter_receive_method_name
		if (isset($this->request->get['filter_receive_method_name'])) {
			$filter_receive_method_name = $this->request->get['filter_receive_method_name'];
		} else {
			$filter_receive_method_name = '';
		}

		$filter_data = array(
			'filter_company_branch_id'  => $filter_company_branch_id,
			'filter_receive_method_name' => $filter_receive_method_name
		);

		$results = $this->model_company_receive_method->getReceiveMethods($filter_data);

		foreach ($results as $result) {
			$json[] = array(
				'receive_method_id' => $result['receive_method_id'],
				'receive_method_name'       => strip_tags(html_entity_decode($result['receive_method_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
