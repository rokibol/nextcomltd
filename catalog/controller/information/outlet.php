<?php
class ControllerInformationOutlet extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('information/outlet');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addScript('catalog/view/javascript/select2.min.js');
		$this->document->addStyle('catalog/view/theme/default/stylesheet/select2.min.css');

		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('information/outlet')
		);

		$data['button_submit'] = $this->language->get('button_submit');
		$data['entry_shop_area'] = $this->language->get('entry_shop_area');

		$data['action'] = $this->url->link('information/outlet', '', true);

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('information/outlet', $data));
	}

	protected function validate() {
		
		return !$this->error;
	}

	public function search_outlet() {
		$json = array();
		
		$this->load->model('account/shooper');

		if (isset($this->request->post['filter_selected_area_id'])) {
			$filter_selected_area_id = $this->request->post['filter_selected_area_id'];
		} else {
			$filter_selected_area_id = 0;
		}

		$results = $this->model_account_shooper->search_outlet($filter_selected_area_id);

		foreach ($results as $result) {
			$area_paths = $this->model_account_shooper->getAreaPath($result['shop_area_zone_id']);
			$area_full_path_str = implode(",", array_column($area_paths, "shopper_area_zone_name"));
			$json[] = array(
				'shop_keeper_id' => $result['shop_keeper_id'],
				'shop_name' => $result['shop_name'],
				'shopper_area_zone_name'       => strip_tags(html_entity_decode($result['shopper_area_zone_name'], ENT_QUOTES, 'UTF-8')),
				'area_path' => $area_full_path_str,
				'shop_category'       => strip_tags(html_entity_decode($result['shop_category'], ENT_QUOTES, 'UTF-8')),
				'google_map_location'       => $result['google_map_location']
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
