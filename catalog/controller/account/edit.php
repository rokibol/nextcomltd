<?php
class ControllerAccountEdit extends Controller {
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
			}
			else {
				$this->session->data['redirect'] = $this->url->link('account/edit', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/edit');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/moment/moment-with-locales.min.js');
		$this->document->addScript('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.js');
		$this->document->addStyle('catalog/view/javascript/jquery/datetimepicker/bootstrap-datetimepicker.min.css');

		$this->document->addScript('catalog/view/javascript/select2.min.js');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/select2.min.css');

		$this->load->model('account/customer');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			$this->model_account_customer->editCustomer($this->customer->getId(), $this->request->post);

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

		if (isset($this->error['firstname'])) {
			$data['error_firstname'] = $this->error['firstname'];
		} else {
			$data['error_firstname'] = '';
		}

		if (isset($this->error['lastname'])) {
			$data['error_lastname'] = $this->error['lastname'];
		} else {
			$data['error_lastname'] = '';
		}

		if (isset($this->error['email'])) {
			$data['error_email'] = $this->error['email'];
		} else {
			$data['error_email'] = '';
		}

		if (isset($this->error['telephone'])) {
			$data['error_telephone'] = $this->error['telephone'];
		} else {
			$data['error_telephone'] = '';
		}

		if (isset($this->error['customer_identification_number'])) {
			$data['error_customer_identification_number'] = $this->error['customer_identification_number'];
		} else {
			$data['error_customer_identification_number'] = '';
		}

		if (isset($this->error['nominee_identification_number'])) {
			$data['error_nominee_identification_number'] = $this->error['nominee_identification_number'];
		} else {
			$data['error_nominee_identification_number'] = '';
		}

		if (isset($this->error['custom_field'])) {
			$data['error_custom_field'] = $this->error['custom_field'];
		} else {
			$data['error_custom_field'] = array();
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/edit', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/edit', '', true);
		}

		if ($this->request->server['REQUEST_METHOD'] != 'POST') {
			$customer_info = $this->model_account_customer->getCustomer($this->customer->getId());
		}

		if (!empty($customer_info)) {
			$data['countryname'] = $customer_info['name'];
		} else {
			$data['countryname'] = $this->customer->getCountryName();
		}

		if (isset($this->request->post['customer_identification_number'])) {
			$data['customer_identification_number'] = $this->request->post['customer_identification_number'];
			$data['is_customer_identification_editable'] = $this->customer->getCustomerIdentificationNumber() == '' ? true : false;
		} elseif (!empty($customer_info['customer_identification_number'])) {
			$data['customer_identification_number'] = $customer_info['customer_identification_number'];
			$data['is_customer_identification_editable'] = false;
		} else {
			$data['customer_identification_number'] = '';
			$data['is_customer_identification_editable'] = true;
		}

		if (isset($this->request->post['nominee_identification_number'])) {
			$data['nominee_identification_number'] = $this->request->post['nominee_identification_number'];
			$data['is_nominee_identification_editable'] = $this->customer->getNomineeIdentificationNumber() == '' ? true : false;
		} elseif (!empty($customer_info['nominee_identification_number'])) {
			$data['nominee_identification_number'] = $customer_info['nominee_identification_number'];
			$data['is_nominee_identification_editable'] = false;
		} else {
			$data['nominee_identification_number'] = '';
			$data['is_nominee_identification_editable'] = true;
		}

		if (isset($this->request->post['nominee_name'])) {
			$data['nominee_name'] = $this->request->post['nominee_name'];
			$data['is_nominee_name_editable'] = $this->customer->getNomineeName() == '' ? true : false;
		} elseif (!empty($customer_info['nominee_name'])) {
			$data['nominee_name'] = $customer_info['nominee_name'];
			$data['is_nominee_name_editable'] = false;
		} else {
			$data['nominee_name'] = '';
			$data['is_nominee_name_editable'] = true;
		}

		if (isset($this->request->post['nominee_relation'])) {
			$data['nominee_relation'] = $this->request->post['nominee_relation'];
			$data['is_nominee_relation'] = $this->customer->getNomineeRelation() == '' ? true : false;
		} elseif (!empty($customer_info['nominee_relation'])) {
			$data['nominee_relation'] = $customer_info['nominee_relation'];
			$data['is_nominee_relation'] = false;
		} else {
			$data['nominee_relation'] = '';
			$data['is_nominee_relation'] = true;
		}

		if (isset($this->request->post['firstname'])) {
			$data['firstname'] = $this->request->post['firstname'];
		} elseif (!empty($customer_info)) {
			$data['firstname'] = $customer_info['firstname'];
		} else {
			$data['firstname'] = '';
		}

		if (isset($this->request->post['lastname'])) {
			$data['lastname'] = $this->request->post['lastname'];
		} elseif (!empty($customer_info)) {
			$data['lastname'] = $customer_info['lastname'];
		} else {
			$data['lastname'] = '';
		}

		if (isset($this->request->post['email'])) {
			$data['email'] = $this->request->post['email'];
		} elseif (!empty($customer_info)) {
			$data['email'] = $customer_info['email'];
		} else {
			$data['email'] = '';
		}

		if (isset($this->request->post['telephone'])) {
			$data['telephone'] = $this->request->post['telephone'];
		} elseif (!empty($customer_info)) {
			$data['telephone'] = $customer_info['telephone'];
		} else {
			$data['telephone'] = '';
		}

		if (isset($this->request->post['custom_field']['account'])) {
			$data['account_custom_field'] = $this->request->post['custom_field']['account'];
		} elseif (isset($customer_info)) {
			$data['account_custom_field'] = json_decode($customer_info['custom_field'], true);
		} else {
			$data['account_custom_field'] = array();
		}

		// Custom Fields
		$data['custom_fields'] = array();

		$this->load->model('tool/upload');
		$this->load->model('account/custom_field');

		$custom_fields = $this->model_account_custom_field->getCustomFields($this->config->get('config_customer_group_id'));

		foreach ($custom_fields as $custom_field) {
			if ($custom_field['location'] == 'account') {
				if($custom_field['type'] == 'file' && isset($data['account_custom_field'][$custom_field['custom_field_id']])) {
					$code = $data['account_custom_field'][$custom_field['custom_field_id']];

					$data['account_custom_field'][$custom_field['custom_field_id']] = array();

					$upload_result = $this->model_tool_upload->getUploadByCode($code);
					
					if($upload_result) {
						$data['account_custom_field'][$custom_field['custom_field_id']]['name'] = $upload_result['name'];
						$data['account_custom_field'][$custom_field['custom_field_id']]['code'] = $upload_result['code'];
					} else {
						$data['account_custom_field'][$custom_field['custom_field_id']]['name'] = "";
						$data['account_custom_field'][$custom_field['custom_field_id']]['code'] = $code;
					}
					$data['custom_fields'][] = $custom_field;
				} else {
					$data['custom_fields'][] = $custom_field;
				}
			}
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

		$this->response->setOutput($this->load->view('account/edit', $data));
	}

	protected function validate() {
		if ((utf8_strlen(trim($this->request->post['firstname'])) < 1) || (utf8_strlen(trim($this->request->post['firstname'])) > 32)) {
			$this->error['firstname'] = $this->language->get('error_firstname');
		}

		if ((utf8_strlen(trim($this->request->post['lastname'])) < 1) || (utf8_strlen(trim($this->request->post['lastname'])) > 32)) {
			$this->error['lastname'] = $this->language->get('error_lastname');
		}

		if ((utf8_strlen($this->request->post['email']) > 96) || !filter_var($this->request->post['email'], FILTER_VALIDATE_EMAIL)) {
			$this->error['email'] = $this->language->get('error_email');
		}

		if (($this->customer->getEmail() != $this->request->post['email']) && $this->model_account_customer->getTotalCustomersByEmail($this->request->post['email'])) {
			$this->error['warning'] = $this->language->get('error_exists');
		}

		if ((utf8_strlen($this->request->post['telephone']) < 3) || (utf8_strlen($this->request->post['telephone']) > 32)) {
			$this->error['telephone'] = $this->language->get('error_telephone');
		}

		if (utf8_strlen($this->request->post['customer_identification_number']) > 0 && ($this->customer->getCustomerIdentificationNumber() != $this->request->post['customer_identification_number']) && $this->model_account_customer->getTotalCustomersByCustomerIdentificationNumber($this->request->post['customer_identification_number'])) {
			$this->error['customer_identification_number'] = $this->language->get('error_exists_customer_identification_number');
		}

		if (utf8_strlen($this->request->post['nominee_identification_number']) > 0 && ($this->customer->getNomineeIdentificationNumber() != $this->request->post['nominee_identification_number']) && $this->model_account_customer->getTotalCustomersByNomineeIdentificationNumber($this->request->post['nominee_identification_number'])) {
			$this->error['nominee_identification_number'] = $this->language->get('error_exists_nominee_identification_number');
		}

		// Custom field validation
		$this->load->model('account/custom_field');

		$custom_fields = $this->model_account_custom_field->getCustomFields($this->config->get('config_customer_group_id'));

		foreach ($custom_fields as $custom_field) {
			if ($custom_field['location'] == 'account') {
				if ($custom_field['required'] && empty($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']])) {
					$this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
				} elseif (($custom_field['type'] == 'text') && !empty($custom_field['validation']) && !filter_var($this->request->post['custom_field'][$custom_field['location']][$custom_field['custom_field_id']], FILTER_VALIDATE_REGEXP, array('options' => array('regexp' => $custom_field['validation'])))) {
					$this->error['custom_field'][$custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
				}
			}
		}

		return !$this->error;
	}
}