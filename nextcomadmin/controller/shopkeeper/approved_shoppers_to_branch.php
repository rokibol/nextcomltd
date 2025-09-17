<?php
class ControllerShopkeeperApprovedShoppersToBranch extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('shopkeeper/approved_shoppers_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/register_request_to_branch');
		
		$this->getList();
	}

	public function add() {
		$this->load->language('shopkeeper/approved_shoppers_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/register_request_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_register_request_to_branch->addRegisterRequest($this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch');
		$this->load->language('shopkeeper/register_request_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/register_request_to_branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_shopkeeper_register_request_to_branch->editRegisterRequest($this->request->get['shop_keeper_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('shopkeeper/register_request_to_branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('shopkeeper/register_request_to_branch');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $shop_keeper_id) {
				$this->model_shopkeeper_register_request_to_branch->deleteRegisterRequest($shop_keeper_id);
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

			$this->response->redirect($this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		$url = '';
		if (isset($this->request->get['filter_requested_branch_id'])) {
			$filter_requested_branch_id = $this->request->get['filter_requested_branch_id'];
			$url .= '&filter_requested_branch_id='.$filter_requested_branch_id;
		} else {
			$filter_requested_branch_id = '';
		}

		if (isset($this->request->get['filter_shop_name'])) {
			$filter_shop_name = $this->request->get['filter_shop_name'];
			$url .= '&filter_shop_name='.$filter_shop_name;
		} else {
			$filter_shop_name = '';
		}

		if (isset($this->request->get['filter_shop_owner_name'])) {
			$filter_shop_owner_name = $this->request->get['filter_shop_owner_name'];
			$url .= '&filter_shop_owner_name='.$filter_shop_owner_name;
		} else {
			$filter_shop_owner_name = '';
		}

		if (isset($this->request->get['filter_owner_mobile_number'])) {
			$filter_owner_mobile_number = $this->request->get['filter_owner_mobile_number'];
			$url .= '&filter_owner_mobile_number='.$filter_owner_mobile_number;
		} else {
			$filter_owner_mobile_number = '';
		}

		if (isset($this->request->get['filter_shopper_id'])) {
			$filter_shopper_id = $this->request->get['filter_shopper_id'];
			$url .= '&filter_shopper_id='.$filter_shopper_id;
		} else {
			$filter_shopper_id = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'skrr.shop_keeper_id';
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
			'href' => $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['user_token'] = $this->session->data['user_token'];

		$data['register_request_to_branchs'] = array();

		$filter_data = array(
			'filter_requested_branch_id' => $filter_requested_branch_id,
			'filter_shop_name' => $filter_shop_name,
			'filter_shop_owner_name' => $filter_shop_owner_name,
			'filter_owner_mobile_number' => $filter_owner_mobile_number,
			'filter_shopper_id' => $filter_shopper_id,
			'filter_is_approved' => "1",
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_requested_branch_id'] = $filter_requested_branch_id;
		$data['filter_shop_name'] = $filter_shop_name;
		$data['filter_shop_owner_name'] = $filter_shop_owner_name;
		$data['filter_owner_mobile_number'] = $filter_owner_mobile_number;
		$data['filter_shopper_id'] = $filter_shopper_id;

		$this->load->model('company/branch');
		
		$branches = $this->model_company_branch->getBranches();

		$data['branches'] = $branches;
		
		foreach($branches as $branch)
		{
			if($branch['branch_id'] == $filter_requested_branch_id)
			{
				$data['filter_requested_branch'] = $branch['branch_name'];
				break;
			}
		}

		$this->load->model('setting/store');

		$stores = $this->model_setting_store->getStores();

		$register_request_to_branch_total = $this->model_shopkeeper_register_request_to_branch->getTotalRegisterRequestToBranch($filter_data);
		$results = $this->model_shopkeeper_register_request_to_branch->getRegisterRequestToBranchs($filter_data);

		foreach ($results as $result) {
			$data['register_request_to_branchs'][] = array(
				'shop_keeper_id' => $result['shop_keeper_id'],
				'reference_customer_id' => $result['reference_customer_id'],
				'introducer_customer_id' => $result['introducer_customer_id'],
				'customer_id'			=> $result['customer_id'],
				'shop_name'               => $result['shop_name'],
				'owner_name'               => $result['owner_name'],
				'mobile_number'               => $result['mobile_number'],
				'branch_name'               => $result['branch_name'],
				'is_approved'               => $result['is_approved'],
				'view'               => $this->url->link('shopkeeper/approved_shoppers_to_branch/view', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $result['shop_keeper_id'] . $url, true),
				'edit'               => $this->url->link('shopkeeper/approved_shoppers_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $result['shop_keeper_id'] . $url, true)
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

		$data['sort_shop_name'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.shop_name' . $url, true);
		$data['sort_owner_name'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.owner_name' . $url, true);
		$data['sort_mobile_number'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.mobile_number' . $url, true);
		$data['sort_branch_name'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=B.branch_name' . $url, true);
		$data['sort_shopper_id'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . '&sort=skrr.shop_keeper_id' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['filter_shopper_id'])) {
			$url .= '&filter_shopper_id=' . $this->request->get['filter_shopper_id'];
		}

		if (isset($this->request->get['filter_requested_branch_id'])) {
			$url .= '&filter_requested_branch_id=' . $this->request->get['filter_requested_branch_id'];
		}

		if (isset($this->request->get['filter_shop_owner_name'])) {
			$url .= '&filter_shop_owner_name=' . $this->request->get['filter_shop_owner_name'];
		}

		if (isset($this->request->get['filter_shop_name'])) {
			$url .= '&filter_shop_name=' . $this->request->get['filter_shop_name'];
		}

		if (isset($this->request->get['filter_owner_mobile_number'])) {
			$url .= '&filter_owner_mobile_number=' . $this->request->get['filter_owner_mobile_number'];
		}

		$pagination = new Pagination();
		$pagination->total = $register_request_to_branch_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($register_request_to_branch_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($register_request_to_branch_total - $this->config->get('config_limit_admin'))) ? $register_request_to_branch_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $register_request_to_branch_total, ceil($register_request_to_branch_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/approved_shoppers_to_branch_list', $data));
	}

	public function login_shopper_account() {
		$json = array();

		if (!$this->user->hasPermission('modify', 'shopkeeper/approved_shoppers_to_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('shopkeeper/register_request_to_branch');

			$shopkeeperid = $this->request->post['shopkeeperid'];
			
			$customer_id = $this->model_shopkeeper_register_request_to_branch->getCustomerIdByShopkepperId($shopkeeperid);

			$href = $this->url->link('customer/customer/login', 'user_token=' . $this->session->data['user_token'] . '&customer_id=' . $customer_id . '&store_id=0', false);
			//$href = HTTP_CATALOG . 'index.php?route=customer/customer/login&user_token=' . $this->session->data['user_token'] . '&customer_id=' . $customer_id . '&store_id=0';
			$json['href'] = $href;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function view() {
		$this->load->language('shopkeeper/approved_shoppers_to_branch');

		$data['text_form'] = !isset($this->request->get['shop_keeper_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['shop_keeper_id'] = isset($this->request->get['shop_keeper_id']) ? $this->request->get['shop_keeper_id'] : 0;
		$shop_keeper_id = isset($this->request->get['shop_keeper_id']) ? $this->request->get['shop_keeper_id'] : 0;

		$data['text_calculation_type'] = $this->language->get('text_calculation_type');
		$data['text_calculation_amount'] = $this->language->get('text_calculation_amount');

		$url = '';

		if (isset($this->request->get['filter_requested_branch_id'])) {
			$url .= '&filter_requested_branch_id='.$this->request->get['filter_requested_branch_id'];
		}

		if (isset($this->request->get['filter_shop_name'])) {
			$url .= '&filter_shop_name='.$this->request->get['filter_shop_name'];
		}

		if (isset($this->request->get['filter_shop_owner_name'])) {
			$url .= '&filter_shop_owner_name='.$$this->request->get['filter_shop_owner_name'];
		}

		if (isset($this->request->get['filter_owner_mobile_number'])) {
			$url .= '&filter_owner_mobile_number='.$this->request->get['filter_owner_mobile_number'];
		}

		if (isset($this->request->get['filter_co_ordinator_id'])) {
			$url .= '&filter_co_ordinator_id='.$this->request->get['filter_co_ordinator_id'];
		}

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
			'href' => $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['shop_keeper_id'])) {
			$data['action'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $this->request->get['shop_keeper_id'] . $url, true);
		}

		$this->load->model('shopkeeper/register_request_to_branch');

		$data['cancel'] = $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['shop_keeper_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$register_request_info = $this->model_shopkeeper_register_request_to_branch->getRegisterRequest($this->request->get['shop_keeper_id']);
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['reference_customer_id'] = $register_request_info['reference_customer_id'];
		} else {
			$data['reference_customer_id'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['is_approved'] = $register_request_info['is_approved'];
		} else {
			$data['is_approved'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['shop_name'] = $register_request_info['shop_name'];
		} else {
			$data['shop_name'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['owner_name'] = $register_request_info['owner_name'];
		} else {
			$data['owner_name'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['mobile_number'] = $register_request_info['mobile_number'];
		} else {
			$data['mobile_number'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['nid_number'] = $register_request_info['nid_number'];
		} else {
			$data['nid_number'] = '';
		}

		$this->load->model('company/branch');

		$branches = $this->model_company_branch->getBranches();

		$data['branches'] = $branches;

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['requested_branch_id'] = $register_request_info['requested_branch_id'];
			$data['requested_branch'] = $register_request_info['branch_name'];
		} else {
			$data['requested_branch_id'] = '';
			$data['requested_branch'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['calculation_type_id'] = $register_request_info['calculation_type_id'];
		} else {
			$data['calculation_type_id'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['calculation_amount'] = $register_request_info['calculation_amount'];
		} else {
			$data['calculation_amount'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['firstname'] = $register_request_info['firstname'];
		} else {
			$data['firstname'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['lastname'] = $register_request_info['lastname'];
		} else {
			$data['lastname'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['email'] = $register_request_info['email'];
		} else {
			$data['email'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['calculation_type'] = $register_request_info['calculation_type'];
		} else {
			$data['calculation_type'] = '';
		}

		$this->load->model('company/calculation_type');
		$calculation_types = $this->model_company_calculation_type->getCalculationTypes();
		$data['calculation_types'] = $calculation_types;

		$data['user_token'] = $this->session->data['user_token'];
		$data['shop_keeper_controller'] = "register_request_to_branch";

		$data['edit'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $shop_keeper_id . $url, true);

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/approved_shoppers_view', $data));
	}

	public function approve_request()
	{
		$json = array();
		
		$shop_keeper_id = $this->request->post['shop_keeper_id'];
		$calculation_type_id = $this->request->post['calculation_type_id'];
		$calculation_amount = (int)$this->request->post['calculation_amount'];
		if($calculation_type_id == 1 && $calculation_amount == 0)
		{
			$json['error'] = 'You must enter the percent amount!';
		}
		else
		{
			$this->load->model('shopkeeper/register_request_to_branch');

			$mapping_id = $this->model_shopkeeper_register_request_to_branch->approve_request($shop_keeper_id, $calculation_type_id, $calculation_amount);
			$json['mapping_id'] = $mapping_id;
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	protected function getForm() {
		$this->document->addStyle('view/stylesheet/select2.min.css');
		$this->document->addScript('view/javascript/select2.min.js');
		
		$data['text_form'] = !isset($this->request->get['shop_keeper_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['shop_keeper_id'] = isset($this->request->get['shop_keeper_id']) ? $this->request->get['shop_keeper_id'] : 0;

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['shop_name'])) {
			$data['error_shop_name'] = $this->error['shop_name'];
		} else {
			$data['error_shop_name'] = array();
		}

		$url = '';

		$url .= '&shop_keeper_id=' . $data['shop_keeper_id'];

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
			'href' => $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['shop_keeper_id'])) {
			$data['action'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/edit', 'user_token=' . $this->session->data['user_token'] . '&shop_keeper_id=' . $this->request->get['shop_keeper_id'] . $url, true);
		}

		$this->load->model('shopkeeper/register_request_to_branch');

		$data['cancel'] = $this->url->link('shopkeeper/approved_shoppers_to_branch/view', 'user_token=' . $this->session->data['user_token'] . $url, true);
		//$results = $this->model_shopkeeper_register_request_to_branch->getRegisterRequestToBranchs($filter_data);
		if (isset($this->request->get['shop_keeper_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$register_request_info = $this->model_shopkeeper_register_request_to_branch->getRegisterRequest($this->request->get['shop_keeper_id']);
		}

		if (isset($this->request->post['shop_name'])) {
			$data['shop_name'] = $this->request->post['shop_name'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['shop_name'] = $register_request_info['shop_name'];
		} else {
			$data['shop_name'] = '';
		}

		if (isset($this->request->post['owner_name'])) {
			$data['owner_name'] = $this->request->post['owner_name'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['owner_name'] = $register_request_info['owner_name'];
		} else {
			$data['owner_name'] = '';
		}

		if (isset($this->request->post['mobile_number'])) {
			$data['mobile_number'] = $this->request->post['mobile_number'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['mobile_number'] = $register_request_info['mobile_number'];
		} else {
			$data['mobile_number'] = '';
		}

		if (isset($this->request->post['nid_number'])) {
			$data['nid_number'] = $this->request->post['nid_number'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['nid_number'] = $register_request_info['nid_number'];
		} else {
			$data['nid_number'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['reference_customer_id'] = $register_request_info['reference_customer_id'];
		} else {
			$data['reference_customer_id'] = '';
		}

		$this->load->model('company/branch');

		$branches = $this->model_company_branch->getBranches();

		$data['branches'] = $branches;

		if (isset($this->request->post['requested_branch_id'])) {
			$data['requested_branch_id'] = $this->request->post['requested_branch_id'];
			$branch_id_search_column = array_column($branches, 'branch_id');
			$found_key = array_search($data['requested_branch_id'], $branch_id_search_column);
			$found_branch = $branches[$found_key];
			$data['requested_branch'] = $found_branch['branch_name'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['requested_branch_id'] = $register_request_info['requested_branch_id'];
			$data['requested_branch'] = $register_request_info['branch_name'];
		} else {
			$data['requested_branch_id'] = '';
			$data['requested_branch'] = '';
		}

		if (isset($this->request->post['calculation_type_id'])) {
			$data['calculation_type_id'] = $this->request->post['calculation_type_id'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['calculation_type_id'] = $register_request_info['calculation_type_id'];
		} else {
			$data['calculation_type_id'] = '';
		}

		if (isset($this->request->post['calculation_amount'])) {
			$data['calculation_amount'] = $this->request->post['calculation_amount'];
		} elseif (isset($this->request->get['shop_keeper_id'])) {
			$data['calculation_amount'] = $register_request_info['calculation_amount'];
		} else {
			$data['calculation_amount'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['firstname'] = $register_request_info['firstname'];
		} else {
			$data['firstname'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['lastname'] = $register_request_info['lastname'];
		} else {
			$data['lastname'] = '';
		}

		if (isset($this->request->get['shop_keeper_id'])) {
			$data['email'] = $register_request_info['email'];
		} else {
			$data['email'] = '';
		}

		$data['shop_keeper_controller'] = "register_request_to_branch";
		$data['redirect_controller'] = "approved_shoppers_to_branch";

		$this->load->model('company/calculation_type');
		$calculation_types = $this->model_company_calculation_type->getCalculationTypes();
		$data['calculation_types'] = $calculation_types;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('shopkeeper/approved_shoppers_to_branch_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'shopkeeper/approved_shoppers_to_branch')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['shop_name']) < 1) || (utf8_strlen($this->request->post['shop_name']) > 64)) {
			$this->error['shop_name'] = $this->language->get('error_shop_name');
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'catalog/attribute_group')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		/*$this->load->model('catalog/attribute');

		foreach ($this->request->post['selected'] as $attribute_group_id) {
			$attribute_total = $this->model_catalog_attribute->getTotalAttributesByAttributeGroupId($attribute_group_id);

			if ($attribute_total) {
				$this->error['warning'] = sprintf($this->language->get('error_attribute'), $attribute_total);
			}
		}*/

		return !$this->error;
	}

	public function branch_users() {
		$this->load->language('company/branch');

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$data['branch_users'] = array();

		$this->load->model('company/branch');

		$results = $this->model_company_branch->getBranchUsers($this->request->get['branch_id'], ($page - 1) * 10, 10);

		$this->load->model('tool/image');

		foreach ($results as $result) {
			$user_image = '';
			if (isset($result['image']) && is_file(DIR_IMAGE . $result['image'])) {
				$user_image = $this->model_tool_image->resize($result['image'], 50, 50);
			}else {
				$user_image = $this->model_tool_image->resize('no_image.png', 50, 50);
			}

			$data['branch_users'][] = array(
				'branch_user_id'     => $result['branch_user_id'],
				'branch_id'     => $result['branch_id'],
				'user_id'    => $result['user_id'],
				'username' => $result['username'],
				'firstname' => $result['firstname'],
				'lastname' => $result['lastname'],
				'email' => $result['email'],
				'image' => $user_image
			);
		}

		$data['user_token'] = $this->session->data['user_token'];
		$data['branch_id'] = $this->request->get['branch_id'];

		$user_total = $this->model_company_branch->getTotalBranchUsers($this->request->get['branch_id']);

		$pagination = new Pagination();
		$pagination->total = $user_total;
		$pagination->page = $page;
		$pagination->limit = 10;
		$pagination->url = $this->url->link('company/branch/edit', 'user_token=' . $this->session->data['user_token'] . '&branch_id=' . $this->request->get['branch_id'] . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($user_total) ? (($page - 1) * 10) + 1 : 0, ((($page - 1) * 10) > ($user_total - 10)) ? $user_total : ((($page - 1) * 10) + 10), $user_total, ceil($user_total / 10));

		$this->response->setOutput($this->load->view('company/branch_user_list', $data));
	}

	public function autocomplete_shopkeeper() {
		
		$json = array();
		
		$this->load->model('shopkeeper/shopkeeper');
		
		if (isset($this->request->get['filter_shop_name'])) {
			$filter_shop_name = $this->request->get['filter_shop_name'];
		} else {
			$filter_shop_name = '';
		}

		if (isset($this->request->get['filter_requested_branch_id'])) {
			$filter_requested_branch_id = $this->request->get['filter_requested_branch_id'];
		} else {
			$filter_requested_branch_id = '';
		}


		$filter_data = array(
			'filter_shop_name'  => $filter_shop_name,
			'filter_requested_branch_id'  => $filter_requested_branch_id
		);

		$results = $this->model_shopkeeper_shopkeeper->getShopKeepers($filter_data);

		foreach ($results as $result) {
			$json[] = array(
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name'       => strip_tags(html_entity_decode($result['shop_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function autocomplete_shopkeeper_information() {
		
		$json = array();
		
		$this->load->model('shopkeeper/shopkeeper');
		
		if (isset($this->request->get['filter_shopper_id'])) {
			$filter_shopper_id = $this->request->get['filter_shopper_id'];
		} else {
			$filter_shopper_id = '';
		}

		$result = $this->model_shopkeeper_shopkeeper->getShopkeeper($filter_shopper_id);
		
		if($result) {
			$json = array(
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name'       => strip_tags(html_entity_decode($result['shop_name'], ENT_QUOTES, 'UTF-8')),
				'owner_name'       => strip_tags(html_entity_decode($result['owner_name'], ENT_QUOTES, 'UTF-8')),
				'mobile_number'       => strip_tags(html_entity_decode($result['mobile_number'], ENT_QUOTES, 'UTF-8')),
				'branch_id' => $result['requested_branch_id'],
				'branch_name'       => strip_tags(html_entity_decode($result['branch_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function change_reference() {
		$json = array();

		if (!$this->user->hasPermission('modify', 'shopkeeper/approved_shoppers_to_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('shopkeeper/register_request_to_branch');

			$shopkeeperid = $this->request->post['shopkeeperid'];
			$reference_id = $this->request->post['reference_id'];

			$this->model_shopkeeper_register_request_to_branch->changeReference($shopkeeperid, $reference_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function change_introducer() {
		$json = array();

		if (!$this->user->hasPermission('modify', 'shopkeeper/approved_shoppers_to_branch')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('shopkeeper/register_request_to_branch');

			$shopkeeperid = $this->request->post['shopkeeperid'];
			$introducer_id = $this->request->post['introducer_id'];

			$this->model_shopkeeper_register_request_to_branch->changeIntroducer($shopkeeperid, $introducer_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
