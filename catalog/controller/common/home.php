<?php
class ControllerCommonHome extends Controller {
	public function index() {
		/*if (!$this->customer->isLogged()) {
			$this->session->data['redirect'] = $this->url->link('account/account', '', true);

			$this->response->redirect($this->url->link('account/login', '', true));
		}
		else
		{
			$this->session->data['redirect'] = $this->url->link('account/account', '', true);

			$this->response->redirect($this->url->link('account/account', '', true));
		}*/

		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		}

		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}

		if ($this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/account', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/account', '', true);

				$this->response->redirect($this->url->link('account/account', '', true));
			}
		}

		$this->load->model('catalog/information');

		$watch_count = $this->model_catalog_information->getWatchCount();

		$data['watch_count'] = $watch_count;

		$data['logged'] = $this->customer->isLogged();

		$data['register'] = $this->url->link('account/register', '', true);
		$data['youtube_video_link'] = $this->url->link('information/watch', '', true);
		$data['register_shopper'] = $this->url->link('account/shooper', '', true);
		$data['login'] = $this->url->link('account/login', '', true);
		$data['login_co_ordinator'] = HTTPS_SERVER . 'admin';
		$data['ImageURL'] = HTTPS_SERVER . 'image/catalog/';
		
		$this->document->setTitle($this->config->get('config_meta_title'));
		$this->document->setDescription($this->config->get('config_meta_description'));
		$this->document->setKeywords($this->config->get('config_meta_keyword'));

		$data['download_apps_link'] = $server . 'image/catalog/BEECOM.apk';

		if (isset($this->request->get['route'])) {
			$this->document->addLink($this->config->get('config_url'), 'canonical');
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		if(!$mobile_session) {
			$data['content_top'] = $this->load->controller('common/content_top');
		}
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}

		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('common/home', $data));
	}
}
