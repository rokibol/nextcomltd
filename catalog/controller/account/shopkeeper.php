<?php
class ControllerAccountShopkeeper extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/spinner.css');
		$this->document->addScript('catalog/view/javascript/select2.min.js');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/select2.min.css');

		$this->load->language('account/shopkeeper');

		$this->load->model('account/shooper');

		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/shopkeeper', '', true)
		);

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

		$data['shop_keeper_info'] = $shooper_info;

		$data['shop_area_zone_id'] = $shooper_info['shop_area_zone_id'];
		$data['shop_category_id'] = $shooper_info['shop_category_id'];

		if($mobile_session) {
			$data['edit'] = $this->url->link('account/edit', 'mobile_session=1', true);
			$data['password'] = $this->url->link('account/password', 'mobile_session=1', true);
			$data['shopkeeper_transaction'] = $this->url->link('account/shopkeeper_transaction', 'mobile_session=1', true);
			$data['shop_details'] = $this->url->link('account/shop_details', 'mobile_session=1', true);
			$data['shopkeeper_area'] = $this->url->link('account/shopper_area', 'mobile_session=1', true);
			$data['shopkeeper_transaction_history'] = $this->url->link('account/shopkeeper_transaction_history', 'mobile_session=1', true);
			$data['shopkeeper_transaction_income'] = $this->url->link('account/shopkeeper_transaction_income', '', true);
			if($shooper_info['shop_keeper_id'] == 627) {
				$data['shopkeeper_balance_recharge'] = $this->url->link('account/shopkeeper_balance_recharge', 'mobile_session=1', true);
			}
		} else {
			$data['edit'] = $this->url->link('account/edit', '', true);
			$data['password'] = $this->url->link('account/password', '', true);
			$data['shopkeeper_transaction'] = $this->url->link('account/shopkeeper_transaction', '', true);
			$data['shop_details'] = $this->url->link('account/shop_details', '', true);
			$data['shopkeeper_area'] = $this->url->link('account/shopper_area', '', true);
			$data['shopkeeper_transaction_history'] = $this->url->link('account/shopkeeper_transaction_history', '', true);
			$data['shopkeeper_transaction_income'] = $this->url->link('account/shopkeeper_transaction_income', '', true);
			if($shooper_info['shop_keeper_id'] == 627) {
				$data['shopkeeper_balance_recharge'] = $this->url->link('account/shopkeeper_balance_recharge', '', true);
			}
		}
		$data['welcome_message'] = sprintf("Welcome <b><span style='font-size: 15px;'> %s %s <span></b>!", $this->customer->getFirstName(), $this->customer->getLastName());
		$data['shop_name_message'] = sprintf("Shop Name: <b><span style='font-size: 13px;'> %s <span></b>", $shooper_info['shop_name']);
		
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');
		
		$this->response->setOutput($this->load->view('account/shopkeeper', $data));
	}

	public function country() {
		$json = array();

		$this->load->model('localisation/country');

		$country_info = $this->model_localisation_country->getCountry($this->request->get['country_id']);

		if ($country_info) {
			$this->load->model('localisation/zone');

			$json = array(
				'country_id'        => $country_info['country_id'],
				'name'              => $country_info['name'],
				'iso_code_2'        => $country_info['iso_code_2'],
				'iso_code_3'        => $country_info['iso_code_3'],
				'address_format'    => $country_info['address_format'],
				'postcode_required' => $country_info['postcode_required'],
				'zone'              => $this->model_localisation_zone->getZonesByCountryId($this->request->get['country_id']),
				'status'            => $country_info['status']
			);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function shooper_balance() {
		$json = array();
		
		$this->load->model('account/shooper');
		$total_income = $this->model_account_shooper->getShooperBalance($this->customer->getId());

		$json['balance'] = round($total_income, 3);
		$json['shooper_id'] = $this->customer->getId();
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function getShopCategories() {
		$json = array();

		$this->load->model('catalog/shop_category');
		$categories = $this->model_catalog_shop_category->getCategories();
		$json = $categories;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function updateShopCategory() {
		$json = array();
		$json['status'] = 'FAILED';
		if($this->customer->isLogged()) {
			$shop_category_id = $this->request->post['shop_category_id'];
			$this->load->model('account/shooper');
			$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());
			$shop_kepper_id = $shooper_info['shop_keeper_id'];
			$this->model_account_shooper->updateShopCategory($shop_kepper_id, $shop_category_id);
			$json['status'] = 'SUCCESS';
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function getShopAreaZones() {
		$json = array();

		$this->load->model('account/shooper');
		$area_zones = $this->model_account_shooper->getAreaZones();
		$json = $area_zones;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function updateShopAreaZone() {
		$json = array();
		$json['status'] = 'FAILED';
		if($this->customer->isLogged()) {
			$shopper_area_zone_id = $this->request->post['shopper_area_zone_id'];
			$this->load->model('account/shooper');
			$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());
			$shop_kepper_id = $shooper_info['shop_keeper_id'];
			
			$this->model_account_shooper->updateShopAreaZone($shop_kepper_id, $shopper_area_zone_id);
			$json['status'] = 'SUCCESS';
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
