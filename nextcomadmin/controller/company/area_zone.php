<?php
class ControllerCompanyAreaZone extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/area_zone');

		$this->document->setTitle($this->language->get('heading_title'));
		$this->load->model('company/area_zone');

		$this->getList();
	}

	public function add() {
		$this->load->language('company/area_zone');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/area_zone');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_area_zone->addAreaZone($this->request->post);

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

			$this->response->redirect($this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function edit() {
		$this->load->language('company/area_zone');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/area_zone');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_area_zone->editAreaZone($this->request->get['area_zone_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	public function delete() {
		$this->load->language('company/area_zone');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/area_zone');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $area_zone_id) {
				$this->model_company_area_zone->deleteAreaZone($area_zone_id);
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

			$this->response->redirect($this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	
	protected function getList() {
		if (isset($this->request->get['filter_name'])) {
			$filter_area_zone_name = $this->request->get['filter_name'];
		} else {
			$filter_area_zone_name = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'name';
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
			'href' => $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('company/area_zone/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('company/area_zone/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['repair'] = $this->url->link('company/area_zone/repair', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['area_zones'] = array();

		$filter_data = array(
			'filter_name'	  => $filter_area_zone_name,
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$area_zone_total = $this->model_company_area_zone->getTotalAreaZones($filter_data);

		$results = $this->model_company_area_zone->getAreaZones($filter_data);

		foreach ($results as $result) {
			$data['area_zones'][] = array(
				'area_zone_id' => $result['area_zone_id'],
				'area_zone_name'        => $result['area_zone_name'],
				'sort_order'  => $result['sort_order'],
				'edit'        => $this->url->link('company/area_zone/edit', 'user_token=' . $this->session->data['user_token'] . '&area_zone_id=' . $result['area_zone_id'] . $url, true),
				'delete'      => $this->url->link('company/area_zone/delete', 'user_token=' . $this->session->data['user_token'] . '&area_zone_id=' . $result['area_zone_id'] . $url, true)
			);
		}

		$data['filter_area_zone_name'] = $filter_area_zone_name;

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

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_name'] = $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . '&sort=name' . $url, true);
		$data['sort_sort_order'] = $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . '&sort=sort_order' . $url, true);

		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $area_zone_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($area_zone_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($area_zone_total - $this->config->get('config_limit_admin'))) ? $area_zone_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $area_zone_total, ceil($area_zone_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/area_zone_list', $data));
	}

	protected function getForm() {
		$data['text_form'] = !isset($this->request->get['area_zone_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['name'])) {
			$data['error_name'] = $this->error['name'];
		} else {
			$data['error_name'] = array();
		}

		if (isset($this->error['meta_title'])) {
			$data['error_meta_title'] = $this->error['meta_title'];
		} else {
			$data['error_meta_title'] = array();
		}

		if (isset($this->error['keyword'])) {
			$data['error_keyword'] = $this->error['keyword'];
		} else {
			$data['error_keyword'] = '';
		}

		if (isset($this->error['parent'])) {
			$data['error_parent'] = $this->error['parent'];
		} else {
			$data['error_parent'] = '';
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
			'href' => $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		if (!isset($this->request->get['area_zone_id'])) {
			$data['action'] = $this->url->link('company/area_zone/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		} else {
			$data['action'] = $this->url->link('company/area_zone/edit', 'user_token=' . $this->session->data['user_token'] . '&area_zone_id=' . $this->request->get['area_zone_id'] . $url, true);
		}

		$data['cancel'] = $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['area_zone_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$area_zone_info = $this->model_company_area_zone->getAreaZone($this->request->get['area_zone_id']);
		}

		$data['user_token'] = $this->session->data['user_token'];

		if (isset($this->request->post['area_zone_name'])) {
			$data['area_zone_name'] = $this->request->post['area_zone_name'];
		} elseif (!empty($area_zone_info)) {
			$data['area_zone_name'] = $area_zone_info['area_zone_name'];
		} else {
			$data['area_zone_name'] = '';
		}

		if (isset($this->request->post['path'])) {
			$data['path'] = $this->request->post['path'];
		} elseif (!empty($area_zone_info)) {
			$data['path'] = $area_zone_info['path'];
		} else {
			$data['path'] = '';
		}

		if (isset($this->request->post['parent_id'])) {
			$data['parent_id'] = $this->request->post['parent_id'];
		} elseif (!empty($area_zone_info)) {
			$data['parent_id'] = $area_zone_info['parent_id'];
		} else {
			$data['parent_id'] = 0;
		}

		if (isset($this->request->post['sort_order'])) {
			$data['sort_order'] = $this->request->post['sort_order'];
		} elseif (!empty($area_zone_info)) {
			$data['sort_order'] = $area_zone_info['sort_order'];
		} else {
			$data['sort_order'] = 0;
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/area_zone_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/area_zone')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if (isset($this->request->get['area_zone_id']) && $this->request->post['parent_id']) {
			$results = $this->model_company_area_zone->getAreaZonePath($this->request->post['parent_id']);

			foreach ($results as $result) {
				if ($result['path_id'] == $this->request->get['area_zone_id']) {
					$this->error['parent'] = $this->language->get('error_parent');

					break;
				}
			}
		}

		if ($this->error && !isset($this->error['warning'])) {
			$this->error['warning'] = $this->language->get('error_warning');
		}

		return !$this->error;
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'company/area_zone')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	public function autocomplete() {
		$json = array();
		if (isset($this->request->get['filter_name'])) {
			$filter_area_zone_name = $this->request->get['filter_name'];
		} else {
			$filter_area_zone_name = '';
		}

		if (isset($this->request->get['filter_limit'])) {
			$filter_limit = $this->request->get['filter_limit'];
		} else {
			$filter_limit = 500;
		}
		
		$this->load->model('company/area_zone');

		$filter_data = array(
			'filter_name' => $filter_area_zone_name,
			'sort'        => 'area_zone_name',
			'order'       => 'ASC',
			'start'       => 0,
			'limit'       => $filter_limit
		);
		
		$results = $this->model_company_area_zone->getAreaZones($filter_data);

		foreach ($results as $result) {
			$json[] = array(
				'area_zone_id' => $result['area_zone_id'],
				'area_zone_name'        => strip_tags(html_entity_decode($result['area_zone_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$sort_order = array();

		foreach ($json as $key => $value) {
			$sort_order[$key] = $value['area_zone_name'];
		}

		array_multisort($sort_order, SORT_ASC, $json);

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
