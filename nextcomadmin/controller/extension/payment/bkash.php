<?php 

class ControllerExtensionPaymentBkash extends Controller {

	private $error = array(); 



	public function index() {

		$this->language->load('extension/payment/bkash');



		$this->document->setTitle($this->language->get('heading_title'));

		

		$this->load->model('setting/setting');

			

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {

			$this->model_setting_setting->editSetting('payment_bkash', $this->request->post);				

			

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true));

		}


        $data['text_edit'] = $this->language->get('text_edit');
		$data['heading_title'] = $this->language->get('heading_title');
        $data['help_total'] = $this->language->get('help_total');
		$data['text_enabled'] = $this->language->get('text_enabled');

		$data['text_disabled'] = $this->language->get('text_disabled');

		$data['text_all_zones'] = $this->language->get('text_all_zones');

		$data['entry_instruction'] = $this->language->get('entry_instruction');
		$data['keywords_hints'] = $this->language->get('keywords_hints');
		$data['token'] =$this->session->data['user_token'];


		$data['entry_total'] = $this->language->get('entry_total');	

		$data['entry_order_status'] = $this->language->get('entry_order_status');		

		$data['entry_geo_zone'] = $this->language->get('entry_geo_zone');

		$data['entry_status'] = $this->language->get('entry_status');
		$data['entry_total'] = $this->language->get('entry_total');

		$data['entry_sort_order'] = $this->language->get('entry_sort_order');
      
		$data['button_save'] = $this->language->get('button_save');

		$data['button_cancel'] = $this->language->get('button_cancel');

 		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

 		if (isset($this->error['error_url'])) {
			$data['error_url'] = $this->error['error_url'];
		} else {
			$data['error_url'] = '';
		}

		if (isset($this->error['error_user_name'])) {
			$data['error_user_name'] = $this->error['error_user_name'];
		} else {
			$data['error_user_name'] = '';
		}

		if (isset($this->error['error_password'])) {
			$data['error_password'] = $this->error['error_password'];
		} else {
			$data['error_password'] = '';
		}

		if (isset($this->error['error_app_key'])) {
			$data['error_app_key'] = $this->error['error_app_key'];
		} else {
			$data['error_app_key'] = '';
		}

		if (isset($this->error['error_app_secret'])) {
			$data['error_app_secret'] = $this->error['error_app_secret'];
		} else {
			$data['error_app_secret'] = '';
		}

   		$data['breadcrumbs'] = array();

   		$data['breadcrumbs'][] = array(
       		'text'      => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
   		);

   		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
		);



   		$data['breadcrumbs'][] = array(

       		'text'      => $this->language->get('heading_title'),

			'href'      => $this->url->link('extension/payment/bkash', 'user_token=' . $this->session->data['user_token'], true),

      		'separator' => ' :: '

   		);

				

		$data['action'] = $this->url->link('extension/payment/bkash', 'user_token=' . $this->session->data['user_token'], true);
		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=payment', true);

		if (isset($this->request->post['payment_bkash_url_sandbox'])) {
			$data['payment_bkash_url_sandbox'] = $this->request->post['payment_bkash_url_sandbox'];
		} else {
			$data['payment_bkash_url_sandbox'] = $this->config->get('payment_bkash_url_sandbox');
		}

		if (isset($this->request->post['payment_bkash_url_live'])) {
			$data['payment_bkash_url_live'] = $this->request->post['payment_bkash_url_live'];
		} else {
			$data['payment_bkash_url_live'] = $this->config->get('payment_bkash_url_live');
		}

		if (isset($this->request->post['payment_bkash_user_name_sandbox'])) {
			$data['payment_bkash_user_name_sandbox'] = $this->request->post['payment_bkash_user_name_sandbox'];
		} else {
			$data['payment_bkash_user_name_sandbox'] = $this->config->get('payment_bkash_user_name_sandbox');
		}

		if (isset($this->request->post['payment_bkash_user_name_live'])) {
			$data['payment_bkash_user_name_live'] = $this->request->post['payment_bkash_user_name_live'];
		} else {
			$data['payment_bkash_user_name_live'] = $this->config->get('payment_bkash_user_name_live');
		}

		if (isset($this->request->post['payment_bkash_password_sandbox'])) {
			$data['payment_bkash_password_sandbox'] = $this->request->post['payment_bkash_password_sandbox'];
		} else {
			$data['payment_bkash_password_sandbox'] = $this->config->get('payment_bkash_password_sandbox');
		}

		if (isset($this->request->post['payment_bkash_password_live'])) {
			$data['payment_bkash_password_live'] = $this->request->post['payment_bkash_password_live'];
		} else {
			$data['payment_bkash_password_live'] = $this->config->get('payment_bkash_password_live');
		}

		if (isset($this->request->post['payment_bkash_app_key_sandbox'])) {
			$data['payment_bkash_app_key_sandbox'] = $this->request->post['payment_bkash_app_key_sandbox'];
		} else {
			$data['payment_bkash_app_key_sandbox'] = $this->config->get('payment_bkash_app_key_sandbox');
		}

		if (isset($this->request->post['payment_bkash_app_key_live'])) {
			$data['payment_bkash_app_key_live'] = $this->request->post['payment_bkash_app_key_live'];
		} else {
			$data['payment_bkash_app_key_live'] = $this->config->get('payment_bkash_app_key_live');
		}

		if (isset($this->request->post['payment_bkash_app_secret_sandbox'])) {
			$data['payment_bkash_app_secret_sandbox'] = $this->request->post['payment_bkash_app_secret_sandbox'];
		} else {
			$data['payment_bkash_app_secret_sandbox'] = $this->config->get('payment_bkash_app_secret_sandbox');
		}

		if (isset($this->request->post['payment_bkash_app_secret_live'])) {
			$data['payment_bkash_app_secret_live'] = $this->request->post['payment_bkash_app_secret_live'];
		} else {
			$data['payment_bkash_app_secret_live'] = $this->config->get('payment_bkash_app_secret_live');
		}
		
		if (isset($this->request->post['payment_bkash_status'])) {
			$data['payment_bkash_status'] = $this->request->post['payment_bkash_status'];
		} else {
			$data['payment_bkash_status'] = $this->config->get('payment_bkash_status');
		}

		$data['payment_bkash_transaction_mode'] = 0;
		if (isset($this->request->post['payment_bkash_transaction_mode'])) {
			$data['payment_bkash_transaction_mode'] = $this->request->post['payment_bkash_transaction_mode'];
		} else {
			$data['payment_bkash_transaction_mode'] = $this->config->get('payment_bkash_transaction_mode');
		}

		if (isset($this->request->post['payment_bkash_sort_order'])) {
			$data['payment_bkash_sort_order'] = $this->request->post['payment_bkash_sort_order'];
		} else {
			$data['payment_bkash_sort_order'] = $this->config->get('payment_bkash_sort_order');
		}

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/payment/bkash', $data));
	}



	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/payment/bkash')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ($this->request->post['payment_bkash_transaction_mode'] && $this->request->post['payment_bkash_transaction_mode'] == 1) {
			if(!$this->request->post['payment_bkash_url_live'])
				$this->error['error_url'] = $this->language->get('error_url');
			if(!$this->request->post['payment_bkash_user_name_live'])
				$this->error['error_user_name'] = $this->language->get('error_user_name');
			if(!$this->request->post['payment_bkash_password_live'])
				$this->error['error_password'] = $this->language->get('error_password');
			if(!$this->request->post['payment_bkash_app_key_live'])
				$this->error['error_app_key'] = $this->language->get('error_app_key');
			if(!$this->request->post['payment_bkash_app_secret_live'])
				$this->error['error_app_secret'] = $this->language->get('error_app_secret');
		} else {
			if(!$this->request->post['payment_bkash_url_sandbox'])
				$this->error['error_url'] = $this->language->get('error_url');
			if(!$this->request->post['payment_bkash_user_name_sandbox'])
				$this->error['error_user_name'] = $this->language->get('error_user_name');
			if(!$this->request->post['payment_bkash_password_sandbox'])
				$this->error['error_password'] = $this->language->get('error_password');
			if(!$this->request->post['payment_bkash_app_key_sandbox'])
				$this->error['error_app_key'] = $this->language->get('error_app_key');
			if(!$this->request->post['payment_bkash_app_secret_sandbox'])
				$this->error['error_app_secret'] = $this->language->get('error_app_secret');
		}
		

		if (!$this->error) {

			return true;

		} else {

			return false;

		}	

	}

}

?>