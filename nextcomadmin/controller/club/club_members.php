<?php
class ControllerClubClubMembers extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('club/club_bonus_funds');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addStyle('view/stylesheet/tree-style.css');

		$this->load->model('catalog/attribute_group');
		$this->load->model('company/club_bonus_fund');

		$this->club_members();
	}

	public function club_members() {
		$this->load->language('club/club_members');

		//$this->document->addStyle('view/stylesheet/club-tree.css');
		$this->document->addStyle('view/stylesheet/jquery.orgchartv2.css');
		$this->document->addStyle('view/stylesheet/style.css');

		$this->document->addScript('view/javascript/jquery.orgchart.js');

		$this->load->model('company/club_member_tree');

		$club_bonus_funds = $this->model_company_club_bonus_fund->getClubBonusFunds();

		foreach ($club_bonus_funds as $result) {
			$club_root_member_data = $this->model_company_club_member_tree->getCustomerClubMember($result['club_bonus_fund_id'], 0);
			$level_info = $this->model_company_club_member_tree->getTreeLevelInformation($result['club_bonus_fund_id']);
			
			$data['club_bonus_funds'][] = array(
				'club_bonus_fund_id' => $result['club_bonus_fund_id'],
				'fund_name'               => $result['fund_name'],
				'club_root_member_data' => $club_root_member_data[0],
				'club_total_level'	=> $level_info['level'],
				'club_member_link'               => $this->url->link('club/club_members/club_members', 'user_token=' . $this->session->data['user_token'] . '&club_bonus_fund_id=' . $result['club_bonus_fund_id'], true)
			);
		}

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('club/club_members', $data));
	}

	public function getMembersTree() {
		$json = array();

		$this->load->model('company/club_member_tree');

		$club_bonus_fund_id = $this->request->get['club_bonus_fund_id'];
		$filter_parent_id = $this->request->get['filter_parent_id'];

		$club_tree_data = $this->model_company_club_member_tree->getCustomerClubMember($club_bonus_fund_id, $filter_parent_id);
			
		foreach($club_tree_data as $club_tree)
		{
			$json[] = array(
				"id" => $club_tree['id'],
				"customer_id_as_club_member_id" => $club_tree['customer_id_as_club_member_id'],
				"parent_id" => $club_tree['parent_id']
			);
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	public function GetClubMembersTreeData() {
		$json = array();

		$this->load->model('company/club_member_tree');

		$club_bonus_fund_id = $this->request->get['club_bonus_fund_id'];

		//$club_tree_data = $this->model_company_club_member_tree->GetClubFundData($club_bonus_fund_id);

		$json = $this->model_company_club_member_tree->getCustomerClubMember($club_bonus_fund_id, 0);
		
		/*foreach($club_tree_data as $club_tree)
		{
			$json[] = array(
				"id" => $club_tree['id'],
				"customer_id" => $club_tree['customer_id_as_club_member_id'],
				"parent_id" => $club_tree['parent_id']
			);
		}*/

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	public function GetClubMembersTreeDataOnLevel() {
		$json = array();
		$this->load->model('company/club_member_tree');

		$club_bonus_fund_id = $this->request->get['club_bonus_fund_id'];
		$club_level = $this->request->get['club_level'];
		$last_loaded_id = $this->request->get['last_loaded_id'];

		$club_tree_data = $this->model_company_club_member_tree->GetClubFundDataByLevel($club_bonus_fund_id, $club_level, $last_loaded_id);
		
		foreach($club_tree_data as $club_tree)
		{
			$json[$club_tree['parent_id']][] = $club_tree;
			/*$json[] = array(
				"id" => $club_tree['id'],
				"customer_id" => $club_tree['customer_id_as_club_member_id'],
				"parent_id" => $club_tree['parent_id']
			);*/
		}

		

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	public function GetClubTreeArray() {
		$json = array();
		$this->load->model('company/club_member_tree');

		$club_bonus_fund_id = 9;
		
		$club_tree_data = $this->model_company_club_member_tree->GetClubFundData($club_bonus_fund_id);
		
		$fixed = $this->fixit($club_tree_data);

		$json = json_encode($fixed);

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}

	function fixit($yourArray) {
		$myArray = array();
		foreach ($yourArray as $itemKey => $itemObj) {
			$item = array();
			foreach ($itemObj as $key => $value) {
				if (strtolower($key) == 'parent_id') {
					$item[$key] = $this->fixit($value);
				} else {
					$item[$key] = $value;
				}
			}
			$myArray[] = $item;
		}
		return $myArray;
	}
}
