<?php
class ControllerAccountShopperArea extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/edit', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/edit', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/shopper_area');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment-with-locales.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');

		$this->document->addScript('catalog/view/javascript/select2.min.js');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/select2.min.css');

		$this->load->model('account/customer');
		$this->load->model('account/shooper');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_account_shooper->updateShopArea($this->customer->getId(), $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');
			if($mobile_session) {
				$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/account', '', true));
			}
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/account', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_edit'),
			'href' => $this->url->link('account/edit', '', true)
		);

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/shopper_area', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/shopper_area', '', true);
		}

		if ($this->request->server['REQUEST_METHOD'] != 'POST') {
			$area_info = $this->model_account_shooper->getShopperArea($this->customer->getId());
		}

		if (!empty($area_info)) {
			$data['google_map_location'] = $area_info['google_map_location'];
		} else {
			$data['google_map_location'] = '';
		}

		if (!empty($area_info)) {
			$data['shop_area_path'] = $area_info['shop_area_path'];
		} else {
			$data['shop_area_path'] = array();
		}

		if (!empty($area_info)) {
			$data['shop_category_path'] = $area_info['shop_category_path'];
		} else {
			$data['shop_category_path'] = array();
		}

		if (!empty($area_info)) {
			$data['shop_category_id'] = $area_info['shop_category_id'];
		} else {
			$data['shop_category_id'] = 0;
		}

		if (!empty($area_info)) {
			$data['shop_area_id'] = $area_info['shop_area_zone_id'];
		} else {
			$data['shop_area_id'] = 0;
		}

		if($mobile_session) {
			$data['back'] = $this->url->link('account/account', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/account', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shopper_area', $data));
	}

	protected function validate() {
		if ((utf8_strlen(trim($this->request->post['google_map_location'])) < 1)) {
			$this->error['google_map_location'] = $this->language->get('error_google_map_location');
		}

		return !$this->error;
	}
}