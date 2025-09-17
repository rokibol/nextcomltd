<?php
class ControllerCompanyBranch extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch');
		$this->load->model('company/area_zone');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_branch->addBranch($this->request->post);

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

			$this->response->redirect($this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_branch->editBranch($this->request->get['branch_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/branch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/branch');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $branch_id) {
				$this->model_company_branch->deleteBranch($branch_id);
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

			$this->response->redirect($this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_branch_name'])) {
			$filter_branch_name = $this->request->get['filter_branch_name'];
		} else {
			$filter_branch_name = '';
		}

		if (isset($this->request->get['filter_branch_owner'])) {
			$filter_branch_owner = $this->request->get['filter_branch_owner'];
		} else {
			$filter_branch_owner = '';
		}

		if (isset($this->request->get['filter_owner_phone'])) {
			$filter_owner_phone = $this->request->get['filter_owner_phone'];
		} else {
			$filter_owner_phone = '';
		}

		if (isset($this->request->get['filter_geo_zone_id'])) {
			$filter_geo_zone_id = $this->request->get['filter_geo_zone_id'];
		} else {
			$filter_geo_zone_id = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'agd.name';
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
			'href' => $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/branch/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['user_token'] = $this->session->data['user_token'];

		$data['branches'] = array();

		$filter_data = array(
			'filter_branch_name' => $filter_branch_name,
			'filter_branch_owner' => $filter_branch_owner,
			'filter_owner_phone' => $filter_owner_phone,
			'filter_geo_zone_id' => $filter_geo_zone_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$data['filter_branch_name'] = $filter_branch_name;
		$data['filter_branch_owner'] = $filter_branch_owner;
		$data['filter_owner_phone'] = $filter_owner_phone;
		$data['filter_geo_zone_id'] = $filter_geo_zone_id;

		$this->load->model('company/area_zone');
		
		$area_zone_info = $this->model_company_area_zone->getAreaZone($filter_geo_zone_id);

		if($area_zone_info)
		{
			$data['filter_geo_zone'] = $area_zone_info['area_zone_name'];
		}

		$branch_total = $this->model_company_branch->getTotalBranches($filter_data);
		$results = $this->model_company_branch->getBranches($filter_data);

		foreach ($results as $result) {
			if($result['branch_id'] != 49) 
			{
				$zone_path = '';
				if($result['geo_zone_id'] > 0) {
					$area_zone = $this->model_company_area_zone->getAreaZone($result['geo_zone_id']);
					if(isset($area_zone['path']))
					{
						$zone_path = $area_zone['path'] . ' > ' . $area_zone['area_zone_name'];
					}
					else
					{
						$zone_path = $area_zone['area_zone_name'];
					}
				}

				$branch_balance = $this->model_company_branch->getBalance($result['branch_id']);

				$data['branches'][] = array(
					'branch_id' => $result['branch_id'],
					'branch_name'               => $result['branch_name'],
					'branch_owner'               => $result['branch_owner'],
					'owner_phone'               => $result['owner_phone'],
					'reference_customer_id'               => $result['reference_customer_id'],
					'introducer_customer_id'               => $result['introducer_customer_id'],
					'area_zone_id'				=> $result['geo_zone_id'],
					'area_zone'					=> $zone_path,
					'balance'					=> $branch_balance,
					'edit'               => $this->url->link('company/branch/edit', 'user_token=' . $this->session->data['user_token'] . '&branch_id=' . $result['branch_id'] . $url, true)
				);
			}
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

		$data['sort_branch_name'] = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . '&sort=br.branch_name' . $url, true);
		$data['sort_branch_owner'] = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . '&sort=br.branch_owner' . $url, true);
		$data['sort_owner_phone'] = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . '&sort=br.owner_phone' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $branch_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($branch_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($branch_total - $this->config->get('config_limit_admin'))) ? $branch_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $branch_total, ceil($branch_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_list', $data));
	}

	protected function getForm() {
		$this->document->addScript('view/javascript/select2.min.js');
		$this->document->addStyle('view/stylesheet/select2.min.css');
		
		$data['text_form'] = !isset($this->request->get['branch_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['branch_id'] = isset($this->request->get['branch_id']) ? $this->request->get['branch_id'] : 0;



		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['branch_name'])) {
			$data['error_branch_name'] = $this->error['branch_name'];
		} else {
			$data['error_branch_name'] = array();
		}

		if (isset($this->error['reference_customer_id'])) {
			$data['error_reference_customer_id'] = $this->error['reference_customer_id'];
		} else {
			$data['error_reference_customer_id'] = '';
		}

		if (isset($this->error['introducer_customer_id'])) {
			$data['error_introducer_customer_id'] = $this->error['introducer_customer_id'];
		} else {
			$data['error_introducer_customer_id'] = '';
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
			'href' => $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['branch_id'])) {
			$data['action'] = $this->url->link('company/branch/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/branch/edit', 'user_token=' . $this->session->data['user_token'] . '&branch_id=' . $this->request->get['branch_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['branch_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$branch_info = $this->model_company_branch->getBranch($this->request->get['branch_id']);
		}

		if (isset($this->request->post['branch_name'])) {
			$data['branch_name'] = $this->request->post['branch_name'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['branch_name'] = $branch_info['branch_name'];
		} else {
			$data['branch_name'] = '';
		}

		if (isset($this->request->post['branch_owner'])) {
			$data['branch_owner'] = $this->request->post['branch_owner'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['branch_owner'] = $branch_info['branch_owner'];
		} else {
			$data['branch_owner'] = '';
		}

		if (isset($this->request->post['reference_customer_id'])) {
			$data['reference_customer_id'] = $this->request->post['reference_customer_id'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['reference_customer_id'] = $branch_info['reference_customer_id'];
		} else {
			$data['reference_customer_id'] = '';
		}

		if (isset($this->request->post['introducer_customer_id'])) {
			$data['introducer_customer_id'] = $this->request->post['introducer_customer_id'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['introducer_customer_id'] = $branch_info['introducer_customer_id'];
		} else {
			$data['introducer_customer_id'] = '';
		}

		if (isset($this->request->post['owner_picture'])) {
			$data['owner_picture'] = $this->request->post['owner_picture'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['owner_picture'] = $branch_info['owner_picture'];
		} else {
			$data['owner_picture'] = '';
		}

		//owner_picture_thumb
		$this->load->model('tool/image');

		if (isset($this->request->post['image']) && is_file(DIR_IMAGE . $this->request->post['owner_picture'])) {
			$data['owner_picture_thumb'] = $this->model_tool_image->resize($this->request->post['owner_picture'], 100, 100);
		} elseif (!empty($branch_info) && is_file(DIR_IMAGE . $branch_info['owner_picture'])) {
			$data['owner_picture_thumb'] = $this->model_tool_image->resize($branch_info['owner_picture'], 100, 100);
		} else {
			$data['owner_picture_thumb'] = $this->model_tool_image->resize('no_image.png', 100, 100);
		}

		$data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);

		if (isset($this->request->post['owner_phone'])) {
			$data['owner_phone'] = $this->request->post['owner_phone'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['owner_phone'] = $branch_info['owner_phone'];
		} else {
			$data['owner_phone'] = '';
		}

		if (isset($this->request->post['geo_zone_id'])) {
			$data['geo_zone_id'] = $this->request->post['geo_zone_id'];
		} elseif (isset($this->request->get['branch_id'])) {
			$data['geo_zone_id'] = $branch_info['geo_zone_id'];
		} else {
			$data['geo_zone_id'] = '';
		}

		$this->load->model('company/area_zone');
		
		if (isset($this->request->get['branch_id'])) {
			if(isset($branch_info['geo_zone_id']) && $branch_info['geo_zone_id'] > 0)
			{
				$geo_zone = $this->model_company_area_zone->getAreaZone($branch_info['geo_zone_id']);
				if($geo_zone['path'])
				{
					$data['geo_zone'] = $geo_zone['path'] . ' > ' . $geo_zone['area_zone_name'];
				}
				else
				{
					$data['geo_zone'] = $geo_zone['area_zone_name'];
				}
			}
		} else {
			$data['geo_zone'] = '';
		}
		

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/branch_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/branch')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['branch_name']) < 1) || (utf8_strlen($this->request->post['branch_name']) > 64)) {
			$this->error['branch_name'] = $this->language->get('error_branch_name');
		}

		$this->load->model('customer/customer');

		$reference_id = $this->request->post['reference_customer_id'];

		$customer_info = $this->model_customer_customer->getCustomer($reference_id);

		if(!($customer_info && $customer_info['customer_id'] == $reference_id))
		{
			$this->error['reference_customer_id'] = $this->language->get('error_reference_customer_id');
		}

		$introducer_customer_id = $this->request->post['introducer_customer_id'];

		$introducer_customer_info = $this->model_customer_customer->getCustomer($introducer_customer_id);

		if(!($introducer_customer_info && $introducer_customer_info['customer_id'] == $introducer_customer_id))
		{
			$this->error['reference_introducer_customer_id'] = $this->language->get('error_introducer_customer_id');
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

	public function autocomplete() {

		$json = array();

		$this->load->model('company/branch');
		
		if (isset($this->request->get['filter_branch_name'])) {
			$filter_branch_name = $this->request->get['filter_branch_name'];
		} else {
			$filter_branch_name = '';
		}

		if (isset($this->request->get['limit'])) {
			$limit = (int)$this->request->get['limit'];
		} else {
			$limit = 500;
		}

		$filter_data = array(
			'filter_branch_name'  => $filter_branch_name,
			'start'        => 0,
			'limit'        => $limit
		);

		$results = $this->model_company_branch->getBranches($filter_data);

		foreach ($results as $result) {
			$json[] = array(
				'branch_id' => $result['branch_id'],
				'branch_name'       => strip_tags(html_entity_decode($result['branch_name'], ENT_QUOTES, 'UTF-8'))
			);
		}

		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
