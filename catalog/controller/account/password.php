<?php
class ControllerAccountPassword extends Controller {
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
				$this->session->data['redirect'] = $this->url->link('account/password', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/password', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/password');

		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			$this->load->model('account/customer');

			$this->model_account_customer->editPassword($this->customer->getEmail(), $this->request->post['password']);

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
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('account/password', '', true)
		);

		if (isset($this->error['password'])) {
			$data['error_password'] = $this->error['password'];
		} else {
			$data['error_password'] = '';
		}

		if (isset($this->error['confirm'])) {
			$data['error_confirm'] = $this->error['confirm'];
		} else {
			$data['error_confirm'] = '';
		}
		
		if($mobile_session) {
			$data['action'] = $this->url->link('account/password', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/password', '', true);
		}

		if (isset($this->request->post['password'])) {
			$data['password'] = $this->request->post['password'];
		} else {
			$data['password'] = '';
		}

		if (isset($this->request->post['confirm'])) {
			$data['confirm'] = $this->request->post['confirm'];
		} else {
			$data['confirm'] = '';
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

		$this->response->setOutput($this->load->view('account/password', $data));
	}

	protected function validate() {
		if ((utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) < 4) || (utf8_strlen(html_entity_decode($this->request->post['password'], ENT_QUOTES, 'UTF-8')) > 40)) {
			$this->error['password'] = $this->language->get('error_password');
		} else {
			$is_valid_current_password = $this->customer->isValidCurrentPassword($this->customer->getEmail(), $this->request->post['current_password']);
			
			if(!$is_valid_current_password) {
				$this->error['password'] = $this->language->get('error_password_not_matched');
			}
		}

		if ($this->request->post['confirm'] != $this->request->post['password']) {
			$this->error['confirm'] = $this->language->get('error_confirm');
		}

		return !$this->error;
	}

	public function change_password() {
		$json = array();

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			$this->load->model('account/customer');

			$this->model_account_customer->editPassword($this->customer->getEmail(), $this->request->post['password']);

			$redirect_to_account = $this->url->link('account/account');

			if($customer_id > 0)
			{
				$json['status'] = 'SUCCESS';
				$json['redirect'] = $redirect_to_account;
			}
			else
			{
				$json['status'] = 'ERROR!';
			}
		} else {
			$json['status'] = 'ERROR!';
			$json['msg'] = $this->error;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}