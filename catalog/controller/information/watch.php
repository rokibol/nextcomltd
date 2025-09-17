<?php
class ControllerInformationWatch extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		$this->load->language('information/watch');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addStyle('catalog/view/theme/default/stylesheet/watch.css');

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array (
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('information/watch')
		);

		$this->load->model('catalog/information');

		$this->load->model('account/customer');

		//$this->model_account_customer->OTP_Sending_Test();

		$watches = $this->model_catalog_information->getWatchList();

		$data['watches'] = $watches;

		$data['button_submit'] = $this->language->get('button_submit');
		$data['entry_shop_area'] = $this->language->get('entry_shop_area');

		if($mobile_session) {
			$data['action'] = $this->url->link('information/watch', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('information/watch', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('information/watch', $data));
	}
}
