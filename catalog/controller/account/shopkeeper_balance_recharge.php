<?php
class ControllerAccountShopkeeperBalanceRecharge extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_balance_recharge', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_balance_recharge', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->model('setting/extension');
		$this->load->model('setting/setting');

		$this->load->language('account/shopkeeper_balance_recharge');
		
		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shopkeeper_balance_recharge'),
			'href' => $this->url->link('account/shopkeeper_balance_recharge', '', true)
		);

		if($mobile_session) {
			$data['back'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/shopkeeper', '', true);
		}

		$enabled_payment_ext_list = array();

		$extensions = $this->model_setting_extension->getExtensions('payment');
		foreach ($extensions as $extension) {
			$ext_setting_status = $this->model_setting_setting->getSettingValue($extension['type'] . '_' . $extension['code'] . '_status');
			if($ext_setting_status) {
				$ext_settings = $this->model_setting_setting->getSetting($extension['type'] . '_' . $extension['code']);
				$ext_settings['action'] = $this->url->link('extension/payment/' . $extension['code'], '', true);
				$ext_settings['logo'] = $server . 'image/payment/' . $extension['code'] . '.png';
				$ext_settings['code'] = $extension['code'];
				$enabled_payment_ext_list[] = $ext_settings;
			}
		}

		$data['payment_extensions'] = $enabled_payment_ext_list;

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shopkeeper_balance_recharge', $data));
	}

}