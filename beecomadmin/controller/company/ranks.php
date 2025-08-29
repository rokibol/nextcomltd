<?php
class ControllerCompanyRanks extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/ranks');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/ranks');
		$this->load->model('company/area_zone');

		$this->getList();
	}

	public function edit_badge() {
		$this->load->language('company/ranks');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('company/ranks');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_company_ranks->editBadge($this->request->get['rank_id'], $this->request->post);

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

			$this->response->redirect($this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getForm();
	}

	protected function getList() {
		
		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$url = '';

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['user_token'] = $this->session->data['user_token'];

		$data['rankses'] = array();

		$ranks_total = $this->model_company_ranks->getTotalRanks();
		$results = $this->model_company_ranks->getRanks();

		$this->load->model('tool/image');

		foreach ($results as $result) {
			if (is_file(DIR_IMAGE . $result['badge'])) {
				$badge = $this->model_tool_image->resize($result['badge'], 40, 40);
			} else {
				$badge = $this->model_tool_image->resize('no_image.png', 40, 40);
			}
			$data['rankses'][] = array(
				'rank_id' => $result['rank_id'],
				'rank_code'               => $result['rank_code'],
				'rank_name'               => $result['rank_name'],
				'rank_value'               => $result['rank_value'],
				'badge'               => $badge,
				'edit_badge'               => $this->url->link('company/ranks/edit_badge', 'user_token=' . $this->session->data['user_token'] . '&rank_id=' . $result['rank_id'] . $url, true)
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

		$pagination = new Pagination();
		$pagination->total = $ranks_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($ranks_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($ranks_total - $this->config->get('config_limit_admin'))) ? $ranks_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $ranks_total, ceil($ranks_total / $this->config->get('config_limit_admin')));

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/ranks_list', $data));
	}

	protected function getForm() {
		
		$data['text_form'] = !isset($this->request->get['rank_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');
		$data['rank_id'] = isset($this->request->get['rank_id']) ? $this->request->get['rank_id'] : 0;

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$url = '';

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['action'] = $this->url->link('company/ranks/edit_badge', 'user_token=' . $this->session->data['user_token'] . '&rank_id=' . $this->request->get['rank_id'] . $url, true);
		
		$data['cancel'] = $this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'] . $url, true);

		if (isset($this->request->get['rank_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
			$ranks_info = $this->model_company_ranks->getRanksById($this->request->get['rank_id']);
		}

		if (isset($this->request->post['rank_code'])) {
			$data['rank_code'] = $this->request->post['rank_code'];
		} elseif (isset($this->request->get['rank_id'])) {
			$data['rank_code'] = $ranks_info['rank_code'];
		} else {
			$data['rank_code'] = '';
		}

		if (isset($this->request->post['rank_name'])) {
			$data['rank_name'] = $this->request->post['rank_name'];
		} elseif (isset($this->request->get['rank_id'])) {
			$data['rank_name'] = $ranks_info['rank_name'];
		} else {
			$data['rank_name'] = '';
		}

		if (isset($this->request->post['rank_value'])) {
			$data['rank_value'] = $this->request->post['rank_value'];
		} elseif (isset($this->request->get['rank_id'])) {
			$data['rank_value'] = $ranks_info['rank_value'];
		} else {
			$data['rank_value'] = '';
		}

		//badge_thumb
		$this->load->model('tool/image');

		if (isset($this->request->post['badge']) && is_file(DIR_IMAGE . $this->request->post['badge'])) {
			$data['badge'] = $this->model_tool_image->resize($this->request->post['badge'], 100, 100);
		} elseif (!empty($ranks_info) && is_file(DIR_IMAGE . $ranks_info['badge'])) {
			$data['badge'] = $this->model_tool_image->resize($ranks_info['badge'], 100, 100);
		} else {
			$data['badge'] = $this->model_tool_image->resize('no_image.png', 100, 100);
		}

		$data['placeholder'] = $this->model_tool_image->resize('no_image.png', 100, 100);

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/ranks_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'company/ranks')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['badge']) < 1) || (utf8_strlen($this->request->post['badge']) > 64)) {
			$this->error['badge'] = $this->language->get('error_badge');
		}

		return !$this->error;
	}

}
