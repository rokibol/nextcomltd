<?php
class ControllerAccountMyClubs extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/team_point', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/team_point', '', true);

				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/spinner.css');
		
		$this->load->language('account/myclubs');

		$this->document->setTitle($this->language->get('heading_title'));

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
			'text' => $this->language->get('text_team_point'),
			'href' => $this->url->link('account/team_point', '', true)
		);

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

		$this->response->setOutput($this->load->view('account/myclubs', $data));
	}

	public function getMyClubs()
	{
		$this->load->model('account/customer');
		$club_table = array();
		if($this->customer->getId() != '' && $this->customer->getId() > 0) {
			$club_table = $this->model_account_customer->getClubList($this->customer->getId());
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($club_table));
	}

	public function getClubWithdrawReport()
	{
		$this->load->model('account/customer');
		$club_tree_id = $this->request->post['club_tree_id'];
		$withdraw_report_table = array();
		$withdraw_report_table = $this->model_account_customer->getClubWithdrawReport($this->customer->getId(), $club_tree_id);

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($withdraw_report_table));
	}
}