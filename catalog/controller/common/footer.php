<?php
class ControllerCommonFooter extends Controller {
	public function index() {
		$this->load->language('common/footer');

		$this->load->model('catalog/information');

		$data['informations'] = array();

		foreach ($this->model_catalog_information->getInformations() as $result) {
			if ($result['bottom']) {
				$data['informations'][] = array(
					'title' => $result['title'],
					'href'  => $this->url->link('information/information', 'information_id=' . $result['information_id'])
				);
			}
		}
		$data['logged'] = $this->customer->isLogged();
		$data['logout'] = $this->url->link('account/logout', '', true);
		$data['contact'] = $this->url->link('information/contact');
		$data['return'] = $this->url->link('account/return/add', '', true);
		$data['sitemap'] = $this->url->link('information/sitemap');
		$data['tracking'] = $this->url->link('information/tracking');
		$data['manufacturer'] = $this->url->link('product/manufacturer');
		$data['voucher'] = $this->url->link('account/voucher', '', true);
		$data['affiliate'] = $this->url->link('affiliate/login', '', true);
		$data['special'] = $this->url->link('product/special');
		$data['account'] = $this->url->link('account/account', '', true);
		$data['balance'] = $this->url->link('account/balance', '', true);
		$data['customer_transaction_history'] = $this->url->link('account/customer_transaction_history', '', true);
		$data['profile'] = $this->url->link('account/edit', '', true);
		$data['order'] = $this->url->link('account/order', '', true);
		$data['wishlist'] = $this->url->link('account/wishlist', '', true);
		$data['newsletter'] = $this->url->link('account/newsletter', '', true);
		$data['register'] = $this->url->link('account/register', '', true);
		$data['youtube_video_link'] = $this->url->link('information/watch', '', true);
		$data['register_shopper'] = $this->url->link('account/shooper', '', true);
		$data['login'] = $this->url->link('account/login', '', true);
		
		$data['powered'] = sprintf($this->language->get('text_powered'), $this->config->get('config_name'), date('Y', time()));

		// Whos Online
		if ($this->config->get('config_customer_online')) {
			$this->load->model('tool/online');

			if (isset($this->request->server['REMOTE_ADDR'])) {
				$ip = $this->request->server['REMOTE_ADDR'];
			} else {
				$ip = '';
			}

			if (isset($this->request->server['HTTP_HOST']) && isset($this->request->server['REQUEST_URI'])) {
				$url = ($this->request->server['HTTPS'] ? 'https://' : 'http://') . $this->request->server['HTTP_HOST'] . $this->request->server['REQUEST_URI'];
			} else {
				$url = '';
			}

			if (isset($this->request->server['HTTP_REFERER'])) {
				$referer = $this->request->server['HTTP_REFERER'];
			} else {
				$referer = '';
			}

			$this->model_tool_online->addOnline($ip, $this->customer->getId(), $url, $referer);
		}

		$data['current_route'] = isset($this->request->get['route']) ? $this->request->get['route'] : 'common/home';

		$data['scripts'] = $this->document->getScripts('footer');
		$data['styles'] = $this->document->getStyles('footer');
		if($this->customer->isLogged() && $this->customer->getGroupId() == 3) {
			$data['shop_details'] = $this->url->link('account/shop_details', '', true);
			$data['shopkeeper_transaction_history'] = $this->url->link('account/shopkeeper_transaction_history', '', true);
			$data['shopper_area'] = $this->url->link('account/shopper_area', '', true);
			return $this->load->view('common/footer_shopper', $data);
		} else {
			return $this->load->view('common/footer', $data);
		}
	}
}
