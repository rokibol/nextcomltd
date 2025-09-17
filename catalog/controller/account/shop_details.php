<?php
class ControllerAccountShopDetails extends Controller {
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
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/shop_details');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('account/shooper');

		$data['shop_details'] = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shop_details'),
			'href' => $this->url->link('account/shop_details', '', true)
		);

		if($mobile_session) {
			$data['back'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
		} else {
			$data['back'] = $this->url->link('account/shopkeeper', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shop_details', $data));
	}

}