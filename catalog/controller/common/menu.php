<?php
class ControllerCommonMenu extends Controller {
	public function index() {
		$this->load->language('common/menu');

		// Menu
		$this->load->model('catalog/category');

		$this->load->model('catalog/product');

		$data['categories'] = array();

		$data['contact'] = $this->url->link('information/contact');
		$data['outlet'] = $this->url->link('information/outlet');
		$data['customer_registration'] = $this->url->link('account/register');
		$data['shopper_registration'] = $this->url->link('account/shooper');
		$data['login_url'] = $this->url->link('account/login');
		$data['beetcshopping'] = BEETC_SHOPPING_LINK;
		$data['logged'] = $this->customer->isLogged();
		$data['logout'] = $this->url->link('account/logout', '', true);

		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		}

		$data['categories'][] = array(
			'name'     => '<i class="fa fa-home" style="font-size: 20px;"></i>',
			'children' => '',
			'column'   =>  1,
			'href'     => $this->url->link('common/home')
		);

		$categories = $this->model_catalog_category->getCategories(0);

		foreach ($categories as $category) {
			if ($category['top']) {
				// Level 2
				$children_data = array();

				$children = $this->model_catalog_category->getCategories($category['category_id']);

				foreach ($children as $child) {
					$filter_data = array(
						'filter_category_id'  => $child['category_id'],
						'filter_sub_category' => true
					);

					$children_data[] = array(
						'name'  => $child['name'] . ($this->config->get('config_product_count') ? ' (' . $this->model_catalog_product->getTotalProducts($filter_data) . ')' : ''),
						'href'  => $this->url->link('product/category', 'path=' . $category['category_id'] . '_' . $child['category_id'])
					);
				}

				// Level 1
				$data['categories'][] = array(
					'name'     => $category['name'],
					'children' => $children_data,
					'column'   => $category['column'] ? $category['column'] : 1,
					'href'     => $this->url->link('product/category', 'path=' . $category['category_id'])
				);
			}
		}

		$this->load->model('catalog/information');

		$informations = $this->model_catalog_information->getInformations(0);

		foreach ($informations as $information) {
			if ($information['top']) {
				$data['categories'][] = array(
					'name'     => $information['title'],
					'children' => '',
					'column'   =>  1,
					'href'     => $this->url->link('information/information', 'information_id=' . $information['information_id'])
				);
			}
		}

		return $this->load->view('common/menu', $data);
	}
}
