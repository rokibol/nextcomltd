<?php
class ControllerCompanyCoOrdinator extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/co_ordinator');

		$this->document->setTitle($this->language->get('heading_title'));
		$this->load->model('company/co_ordinator');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/co_ordinator');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/co_ordinator');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm('ADD')) {
			$this->model_company_co_ordinator->addCoOrdinator($this->request->post);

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

			$this->response->redirect($this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/co_ordinator');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/co_ordinator');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm('EDIT')) {
			$this->model_company_co_ordinator->editCoOrdinator($this->request->get['co_ordinator_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/co_ordinator');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/co_ordinator');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $co_ordinator_id) {
				$this->model_company_co_ordinator->deleteCoOrdinator($co_ordinator_id);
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

			$this->response->redirect($this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_co_ordinator_name'])) {
			$filter_co_ordinator_name = $this->request->get['filter_co_ordinator_name'];
		} else {
			$filter_co_ordinator_name = '';
		}

		if (isset($this->request->get['filter_address'])) {
			$filter_address = $this->request->get['filter_address'];
		} else {
			$filter_address = '';
		}

		if (isset($this->request->get['filter_phone'])) {
			$filter_phone = $this->request->get['filter_phone'];
		} else {
			$filter_phone = '';
		}

		if (isset($this->request->get['filter_co_ordinator_category_id'])) {
			$filter_co_ordinator_category_id = $this->request->get['filter_co_ordinator_category_id'];
		} else {
			$filter_co_ordinator_category_id = '';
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
			'href' => $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/co_ordinator/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/co_ordinator/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['co_ordinators'] = array();

		$filter_data = array(
			'filter_co_ordinator_name' => $filter_co_ordinator_name,
			'filter_address' => $filter_address,
			'filter_phone' => $filter_phone,
			'filter_co_ordinator_category_id' => $filter_co_ordinator_category_id,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$this->load->model('company/co_ordinator_category');
		$co_ordinator_categories = $this->model_company_co_ordinator_category->getCoOrdinatorCategories();
		$data['co_ordinator_categories'] = $co_ordinator_categories;

		$data['filter_co_ordinator_name'] = $filter_co_ordinator_name;
		$data['filter_address'] = $filter_address;
		$data['filter_phone'] = $filter_phone;
		$data['filter_co_ordinator_category_id'] = $filter_co_ordinator_category_id;

		$data['user_token'] = $this->session->data['user_token'];

		$co_ordinator_total = $this->model_company_co_ordinator->getTotalCoOrdinators($filter_data);
		$results = $this->model_company_co_ordinator->getCoOrdinators($filter_data);

		foreach ($results as $result) {
			$data['co_ordinators'][] = array(
				'co_ordinator_id' => $result['co_ordinator_id'],
				'co_ordinator_name'               => $result['co_ordinator_name'],
				'address'               => $result['address'],
				'category_name'               => $result['category_name'],
				'phone'               => $result['phone'],
				'edit'               => $this->url->link('company/co_ordinator/edit', 'user_token=' . $this->session->data['user_token'] . '&co_ordinator_id=' . $result['co_ordinator_id'] . $url, true)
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

		$data['sort_co_ordinator_name'] = $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . '&sort=br.co_ordinator_name' . $url, true);
		$data['sort_address'] = $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . '&sort=br.address' . $url, true);
		$data['sort_phone'] = $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . '&sort=br.phone' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $co_ordinator_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($co_ordinator_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($co_ordinator_total - $this->config->get('config_limit_admin'))) ? $co_ordinator_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $co_ordinator_total, ceil($co_ordinator_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;
		$data['order_direction'] = $order_direction;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/co_ordinator_list', $data));
	}

	protected function getForm() {
		$this->document->addStyle('view/stylesheet/select2.min.css');
		$this->document->addScript('view/javascript/select2.min.js');
		
		$data['text_form'] = !isset($this->request->get['co_ordinator_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['co_ordinator_name'])) {
			$data['error_co_ordinator_name'] = $this->error['co_ordinator_name'];
		} else {
			$data['error_co_ordinator_name'] = array();
		}

		if (isset($this->error['user_exists'])) {
			$data['error_phone'] = $this->error['user_exists'];
		} else {
			$data['error_phone'] = array();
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
			'href' => $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['co_ordinator_id'])) {
			$data['action'] = $this->url->link('company/co_ordinator/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/co_ordinator/edit', 'user_token=' . $this->session->data['user_token'] . '&co_ordinator_id=' . $this->request->get['co_ordinator_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['co_ordinator_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$co_ordinator_info = $this->model_company_co_ordinator->getCoOrdinator($this->request->get['co_ordinator_id']);
		}

		if (isset($this->request->post['co_ordinator_name'])) {
			$data['co_ordinator_name'] = $this->request->post['co_ordinator_name'];
		} elseif (isset($this->request->get['co_ordinator_id'])) {
			$data['co_ordinator_name'] = $co_ordinator_info['co_ordinator_name'];
		} else {
			$data['co_ordinator_name'] = '';
		}

		if (isset($this->request->post['address'])) {
			$data['address'] = $this->request->post['address'];
		} elseif (isset($this->request->get['co_ordinator_id'])) {
			$data['address'] = $co_ordinator_info['address'];
		} else {
			$data['address'] = '';
		}

		if (isset($this->request->post['picture'])) {
			$data['picture'] = $this->request->post['picture'];
		} elseif (isset($this->request->get['co_ordinator_id'])) {
			$data['picture'] = $co_ordinator_info['picture'];
		} else {
			$data['picture'] = '';
		}

		//picture_thumb
		$this->load->model('tool/image');

		if (isset($this->request->post['image']) && is_file(DIR_IMAGE . $this->request->post['picture'])) {
			$data['picture_thumb'] = $this->model_tool_image->resize($this->request->post['picture'], 100, 100);
		} elseif (!empty($co_ordinator_info) && is_file(DIR_IMAGE . $co_ordinator_info['picture'])) {
			$data['picture_thumb'] = $this->model_tool_image->resize($co_ordinator_info['picture'], 100, 100);
		} else {
			$data['picture_thumb'] = $this->model_tool_image->resize('no_image.png', 100, 100);
		}

		$data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);

		if (isset($this->request->post['phone'])) {
			$data['phone'] = $this->request->post['phone'];
		} elseif (isset($this->request->get['co_ordinator_id'])) {
			$data['phone'] = $co_ordinator_info['phone'];
		} else {
			$data['phone'] = '';
		}

		if (isset($this->request->post['co_ordinator_category_id'])) {
			$data['co_ordinator_category_id'] = $this->request->post['co_ordinator_category_id'];
		} elseif (isset($this->request->get['co_ordinator_category_id'])) {
			$data['co_ordinator_category_id'] = $this->request->get['co_ordinator_category_id'];
		} elseif ($co_ordinator_info){
			$data['co_ordinator_category_id'] = $co_ordinator_info['co_ordinator_category_id'];
		} else {
			$data['co_ordinator_category_id'] = '';
		}

		if (isset($this->request->post['status'])) {
			$data['status'] = $this->request->post['status'];
		} elseif (isset($this->request->get['co_ordinator_id'])) {
			$data['status'] = $co_ordinator_info['status'];
		} else {
			$data['status'] = '';
		}

		$this->load->model('company/co_ordinator_category');
		$co_ordinator_categories = $this->model_company_co_ordinator_category->getCoOrdinatorCategories();
		$data['co_ordinator_categories'] = $co_ordinator_categories;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/co_ordinator_form', $data));
	}

	protected function validateForm($source = 'ADD') {
		if (!$this->user->hasPermission('modify', 'company/co_ordinator')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['co_ordinator_name']) < 1) || (utf8_strlen($this->request->post['co_ordinator_name']) > 64)) {
			$this->error['co_ordinator_name'] = $this->language->get('error_co_ordinator_name');
		}

		$this->load->model('user/user');
		
		if($source == 'ADD') {
			$user_info = $this->model_user_user->getUserByUsername($this->request->post['phone']);
			if($user_info && isset($user_info['user_id'])) {
				$this->error['user_exists'] = $this->language->get('error_user_exists');
			}
		} else if($source == 'EDIT') {
			$co_ordinator_id = $this->request->get['co_ordinator_id'];
			$is_duplicate = $this->model_user_user->isCoOrdinatorUserDuplicate($this->request->post['phone'], $co_ordinator_id);
			if($is_duplicate == 1) {
				$this->error['user_exists'] = $this->language->get('error_user_exists');
			}
		}
		
		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'company/co_ordinator')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	public function autocomplete() {
		$json = array();

		if (isset($this->request->get['filter_co_ordinator_name'])) {
			$this->load->model('company/co_ordinator');
			
			if (isset($this->request->get['filter_co_ordinator_name'])) {
				$filter_co_ordinator_name = $this->request->get['filter_co_ordinator_name'];
			} else {
				$filter_co_ordinator_name = '';
			}

			if (isset($this->request->get['limit'])) {
				$limit = (int)$this->request->get['limit'];
			} else {
				$limit = 5;
			}

			$filter_data = array(
				'filter_co_ordinator_name'  => $filter_co_ordinator_name,
				'start'        => 0,
				'limit'        => $limit
			);

			$results = $this->model_company_co_ordinator->getCoOrdinators($filter_data);

			foreach ($results as $result) {
				$json[] = array(
					'co_ordinator_id' => $result['co_ordinator_id'],
					'co_ordinator_name'       => strip_tags(html_entity_decode($result['co_ordinator_name'], ENT_QUOTES, 'UTF-8'))
				);
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function co_ordinator_category_autocomplete() {
		$json = array();
		
		$this->load->model('company/co_ordinator_category');

		$results = $this->model_company_co_ordinator_category->getCoOrdinatorCategories();

		foreach ($results as $result) {
			$json[] = array(
				'id' => $result['id'],
				'category_name'        => strip_tags(html_entity_decode($result['category_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
