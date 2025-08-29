<?php
class ControllerAccountCardRegistration extends Controller {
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
				$this->session->data['redirect'] = $this->url->link('account/card_registration', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/card_registration', '', true);

				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/card_registration.css');
		$this->document->addScript('catalog/view/javascript/card_registration.js');

		$this->load->language('account/card_registration');
		$this->load->model('account/card_registration');

		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$image = '';
			if(isset($this->request->files['image']) && is_array($this->request->files['image'])) {
				$image = $this->filemanager->save_file($this->request->files);
			}

			$this->model_account_card_registration->addCardRegistration($this->request->post, $image);

			$this->session->data['success'] = $this->language->get('text_success');
			if($mobile_session) {
				$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/account', '', true));
			}
		}

		$is_exists = $this->model_account_card_registration->isExistsCustomer($this->customer->getId());
		
		if($is_exists) {
			$data['error_exists'] = $this->language->get('error_exists_card_registration');
		}

		$data['exists'] = $is_exists;
		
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
			'href' => $this->url->link('account/card_registration', '', true)
		);

		if (isset($this->error['name'])) {
			$data['error_name'] = $this->error['name'];
		} else {
			$data['error_name'] = '';
		}

		if (isset($this->error['id_number'])) {
			$data['error_id_number'] = $this->error['id_number'];
		} else {
			$data['error_id_number'] = '';
		}

		if (isset($this->error['mobile_number'])) {
			$data['error_mobile_number'] = $this->error['mobile_number'];
		} else {
			$data['error_mobile_number'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/card_registration', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/card_registration', '', true);
		}

		if (isset($this->request->post['name'])) {
			$data['name'] = $this->request->post['name'];
		} else {
			$data['name'] = '';
		}

		if (isset($this->request->post['father_name'])) {
			$data['father_name'] = $this->request->post['father_name'];
		} else {
			$data['father_name'] = '';
		}

		if (isset($this->request->post['mother_name'])) {
			$data['mother_name'] = $this->request->post['mother_name'];
		} else {
			$data['mother_name'] = '';
		}

		$data['id_number'] = $this->customer->getId();

		if (isset($this->request->post['occupation'])) {
			$data['occupation'] = $this->request->post['occupation'];
		} else {
			$data['occupation'] = '';
		}

		if (isset($this->request->post['position'])) {
			$data['position'] = $this->request->post['position'];
		} else {
			$data['position'] = '';
		}

		if (isset($this->request->post['blood_group'])) {
			$data['blood_group'] = $this->request->post['blood_group'];
		} else {
			$data['blood_group'] = '';
		}

		if (isset($this->request->post['mobile_number'])) {
			$data['mobile_number'] = $this->request->post['mobile_number'];
		} else {
			$data['mobile_number'] = '';
		}

		if (isset($this->request->post['email'])) {
			$data['email'] = $this->request->post['email'];
		} else {
			$data['email'] = '';
		}

		if (isset($this->request->post['birth_date'])) {
			$data['birth_date'] = $this->request->post['birth_date'];
		} else {
			$data['birth_date'] = '';
		}

		if (isset($this->request->post['gender'])) {
			$data['gender'] = $this->request->post['gender'];
		} else {
			$data['gender'] = '';
		}

		if (isset($this->request->post['nid_number'])) {
			$data['nid_number'] = $this->request->post['nid_number'];
		} else {
			$data['nid_number'] = '';
		}

		if (isset($this->request->post['nationality'])) {
			$data['nationality'] = $this->request->post['nationality'];
		} else {
			$data['nationality'] = '';
		}

		if (isset($this->request->post['religion'])) {
			$data['religion'] = $this->request->post['religion'];
		} else {
			$data['religion'] = '';
		}

		if (isset($this->request->post['present_village'])) {
			$data['present_village'] = $this->request->post['present_village'];
		} else {
			$data['present_village'] = '';
		}

		if (isset($this->request->post['present_post_office'])) {
			$data['present_post_office'] = $this->request->post['present_post_office'];
		} else {
			$data['present_post_office'] = '';
		}

		if (isset($this->request->post['present_police_station'])) {
			$data['present_police_station'] = $this->request->post['present_police_station'];
		} else {
			$data['present_police_station'] = '';
		}

		if (isset($this->request->post['present_district'])) {
			$data['present_district'] = $this->request->post['present_district'];
		} else {
			$data['present_district'] = '';
		}

		if (isset($this->request->post['permanent_village'])) {
			$data['permanent_village'] = $this->request->post['permanent_village'];
		} else {
			$data['permanent_village'] = '';
		}

		if (isset($this->request->post['permanent_post_office'])) {
			$data['permanent_post_office'] = $this->request->post['permanent_post_office'];
		} else {
			$data['permanent_post_office'] = '';
		}

		if (isset($this->request->post['permanent_police_station'])) {
			$data['permanent_police_station'] = $this->request->post['permanent_police_station'];
		} else {
			$data['permanent_police_station'] = '';
		}

		if (isset($this->request->post['permanent_district'])) {
			$data['permanent_district'] = $this->request->post['permanent_district'];
		} else {
			$data['permanent_district'] = '';
		}
		
		if (isset($this->request->post['referral_name'])) {
			$data['referral_name'] = $this->request->post['referral_name'];
		} else {
			$data['referral_name'] = '';
		}

		if (isset($this->request->post['referral_mobile_no'])) {
			$data['referral_mobile_no'] = $this->request->post['referral_mobile_no'];
		} else {
			$data['referral_mobile_no'] = '';
		}

		if (isset($this->request->post['image'])) {
			$data['image'] = $this->request->post['image'];
		} else {
			$data['image'] = '';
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

		$this->response->setOutput($this->load->view('account/card_registration', $data));
	}

	protected function validate() {
		$this->load->model('account/card_registration');

		$is_exists = $this->model_account_card_registration->isExistsCustomer($this->customer->getId());
		if($is_exists) {
			$this->error['exists'] = $this->language->get('error_exists_card_registration');
		}

		if ((utf8_strlen($this->request->post['name']) < 4) || (utf8_strlen($this->request->post['name']) > 40)) {
			$this->error['name'] = $this->language->get('error_name');
		}

		if ((utf8_strlen($this->request->post['mobile_number']) < 11) || (utf8_strlen($this->request->post['mobile_number']) > 12)) {
			$this->error['mobile_number'] = $this->language->get('error_mobile_number');
		}

		return !$this->error;
	}
}