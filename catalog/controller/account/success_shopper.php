<?php
class ControllerAccountSuccessShopper extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		$this->load->language('account/success_shopper');

		$this->document->setTitle($this->language->get('heading_title'));

		$shopper_id = $this->request->get['shopper_id'];

		$data['shopper_id'] = $shopper_id;
		
		$data['account_home'] = $this->url->link('account/account', '', true);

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
			'text' => $this->language->get('text_success'),
			'href' => $this->url->link('account/success')
		);

		if ($this->customer->isLogged()) {
			if($mobile_session) {
				$data['text_message'] = sprintf($this->language->get('text_message'), $this->url->link('information/contact', 'mobile_session=1', true));
			} else {
				$data['text_message'] = sprintf($this->language->get('text_message'), $this->url->link('information/contact'));
			}
		} else {
			if($mobile_session) {
				$data['text_message'] = sprintf($this->language->get('text_approval'), $this->config->get('config_name'), $this->url->link('information/contact', 'mobile_session=1', true));
			} else {
				$data['text_message'] = sprintf($this->language->get('text_approval'), $this->config->get('config_name'), $this->url->link('information/contact'));
			}
		}

		if ($this->cart->hasProducts()) {
			$data['continue'] = $this->url->link('checkout/cart');
		} else {
			if($mobile_session) {
				$data['continue'] = $this->url->link('account/account', 'mobile_session=1', true);
			} else {
				$data['continue'] = $this->url->link('account/account', '', true);
			}
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('common/success_shopper', $data));
	}
}