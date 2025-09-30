<?php
class ControllerAccountGeneration extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/generation', 'mobile_session=1', true);

				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/generation', '', true);

				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/style.min.css');
		//$this->document->addStyle('catalog/view/theme/default/stylesheet/easyTree.css');
		$this->document->addScript('catalog/view/javascript/jstree.min.js');

		$this->load->language('account/generation');

		$this->document->setTitle($this->language->get('heading_title'));

		/*if ($this->request->server['REQUEST_METHOD'] == 'POST') {
			$this->load->model('account/customer');

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('account/account', '', true));
		}*/

		$this->load->model('account/customer');

		$first_generation = $this->model_account_customer->getCustomerFirstGeneration($this->customer->getId());

		$data['first_generations'] = $first_generation;

		$data['team_leader_id'] = $this->customer->getId();

		$data['customer_name'] = $this->customer->getFirstName() . " " . $this->customer->getLastName();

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
			'text' => $this->language->get('text_generation'),
			'href' => $this->url->link('account/generation', '', true)
		);

		//$data['action'] = $this->url->link('account/newsletter', '', true);

		//$data['newsletter'] = $this->customer->getNewsletter();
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

		$this->response->setOutput($this->load->view('account/generation', $data));
	}

	public function getGeneration()
	{
		$json = array();

		$this->load->model('account/customer');

		if (isset($this->request->get['parent']) && $this->request->get['parent'] != '0') {
			$customer_id = $this->request->get['parent'];
		
			$generation_data = $this->model_account_customer->getCustomerFirstGeneration($customer_id);
			
			foreach($generation_data as $generation)
			{
				$json[] = array(
					"id" => $generation['customer_id'],
					"text" => '(' . $generation['customer_id'] . ') ' . $generation['firstname'] . ' ' . $generation['lastname'] . ' (<b><i>' . $generation['telephone'] . '</i></b>)',
					"name" => $generation['firstname'] . ' ' . $generation['lastname'],
					"telephone" => $generation['telephone'],
					"icon" => "fa fa-user icon-lg",
					"children" => true,
					"type" => "root"
				);
			}
		}
		else
		{
			$generation_data = $this->model_account_customer->getCustomerFirstGeneration($this->customer->getId());
			
			foreach($generation_data as $generation)
			{
				$json[] = array(
					"id" => $generation['customer_id'],
					"text" => '(' . $generation['customer_id'] . ') ' . $generation['firstname'] . ' ' . $generation['lastname'] . ' (<b><i>' . $generation['telephone'] . '</i></b>)',
					"name" => $generation['firstname'] . ' ' . $generation['lastname'],
					"telephone" => $generation['telephone'],
					"icon" => "fa fa-user icon-lg",
					"children" => true,
					"type" => "root"
				);
			}
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	public function myteam() {
		$json = array();

		$this->load->model('account/customer');

		$team = $this->model_account_customer->getTeam($this->customer->getId());

		$json['team_leader_id'] = $this->customer->getId();
		$json['team_members'] = array();

		if ($team) {
			foreach($team as $team_member) {
				$json['team_members'][] = array(
					'customer_id'        => $team_member['customer_id'],
					'reference_id'              => $team_member['reference_id'],
					'customer_name'        => $team_member['customer_name'],
					'team'        => $team_member['team'],
					'telephone'    => $team_member['telephone']
				);
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function myTeamSummery() {
		$json = array();

		$this->load->model('account/customer');

		$team_summery = $this->model_account_customer->getTeamSummery($this->customer->getId());

		$json['team_leader_id'] = $this->customer->getId();
		$json['team_summery'] = array();

		if ($team_summery) {
			foreach($team_summery as $summery) {
				$json['team_summery'][] = array(
					'team'        => $summery['team'],
					'total_member'              => $summery['total_member']
				);
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function myTeamSearchResult() {
		$json = array();

		$this->load->model('account/customer');
		$id_or_phone = $this->request->post['person'];

		$json_post_keywords = json_decode(file_get_contents("php://input"));
		$keywords = $json_post_keywords->id_or_phone;

		$generation_data = $this->model_account_customer->getTeamMemberBySearchKeywords($this->customer->getId(), $keywords);
		
		foreach($generation_data as $key => $generation)
		{
			if($key == 0) {
				$json[] = array(
					"id" => $generation['customer_id'],
					"parent" => "#",
					"text" => $generation['customer_name']
				);
			} else {
				if(($key + 1) == count($generation_data)) {
					$json[] = array(
						"id" => $generation['customer_id'],
						"parent" => $generation['reference_id'],
						"text" => $generation['customer_name'],
						"state" => array(
							"opened" => true,
							"selected" => true
						)
					);
				} else {
					$json[] = array(
						"id" => $generation['customer_id'],
						"parent" => $generation['reference_id'],
						"text" => $generation['customer_name']
					);
				}
			}
		}
		
		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}
}