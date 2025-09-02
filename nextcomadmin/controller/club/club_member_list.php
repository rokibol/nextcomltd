<?php
class ControllerClubClubMemberList extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('club/club_member_list');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('club/club_member_list');

		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['filter_customer_id'])) {
			$filter_customer_id = $this->request->get['filter_customer_id'];
		} else {
			$filter_customer_id = '';
		}

		if (isset($this->request->get['filter_name'])) {
			$filter_name = $this->request->get['filter_name'];
		} else {
			$filter_name = '';
		}

		if (isset($this->request->get['filter_telephone'])) {
			$filter_telephone = $this->request->get['filter_telephone'];
		} else {
			$filter_telephone = '';
		}

		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'c.customer_id';
		}

		if (isset($this->request->get['order'])) {
			$order = $this->request->get['order'];
		} else {
			$order = 'ASC';
		}

		if (isset($this->request->get['page'])) {
			$page = (int)$this->request->get['page'];
		} else {
			$page = 1;
		}

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_name'])) {
			$url .= '&filter_name=' . urlencode(html_entity_decode($this->request->get['filter_name'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_telephone'])) {
			$url .= '&filter_email=' . urlencode(html_entity_decode($this->request->get['filter_email'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('club/club_member_list', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['customers'] = array();

		$filter_data = array(
			'filter_customer_id'       => $filter_customer_id,
			'filter_name'              => $filter_name,
			'filter_telephone'         => $filter_telephone,
			'sort'                     => $sort,
			'order'                    => $order,
			'start'                    => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit'                    => $this->config->get('config_limit_admin')
		);

		$customer_total = $this->model_club_club_member_list->getTotalClubMembers($filter_data);

		$results = $this->model_club_club_member_list->getClubMembers($filter_data);

		foreach ($results as $result) {
			$data['customers'][] = array(
				'customer_id'    => $result['customer_id'],
				'telephone'   => $result['telephone'],
				'customer_name'           => $result['customer_name']
			);
		}

		$this->load->model('company/club_bonus_fund');

		$club_bonus_funds = $this->model_company_club_bonus_fund->getClubBonusFunds();

		$data['club_bonus_funds'] = $club_bonus_funds;

		$data['user_token'] = $this->session->data['user_token'];

		$user_group_id = $this->user->getGroupId();

		$data['is_club_repair_permitted'] = $user_group_id <= 1 ? 1 : 0;

		$slice_sort = 'cml.club_member_list_id';
		$slice_order = 'ASC';

		$slice_filter_data = array(
			'filter_club_member_list_id'       => 1,
			'sort'                     => $slice_sort,
			'order'                    => $slice_order,
			'start'                    => (1 - 1) * $this->config->get('config_limit_admin'),
			'limit'                    => 5000000
		);

		$club_members = $this->model_club_club_member_list->getClubMembers($slice_filter_data);

		$member_count_at_a_time = 500;

		$total_club_members = $this->model_club_club_member_list->getTotalClubMembers($slice_filter_data);
		$split_count = $total_club_members / $member_count_at_a_time;
		
		if($total_club_members%$member_count_at_a_time > 0) {
			$split_count = $split_count + 1;
		}

		$chunked_club_members = array_chunk($club_members, $member_count_at_a_time);
		
		$ranged_splitted_club_members = array();
		foreach($chunked_club_members as $each_chunked) {
			
			$start = $each_chunked[0]['club_member_list_id'];
			$end = $each_chunked[count($each_chunked) - 1]['club_member_list_id'];
			$ranged_splitted_club_members[] = array(
				'start' => $start,
				'end' => $end,
				'range' => 'From: ' . $start . ' To: ' . $end
			);
		}

		$data['range_array'] = $ranged_splitted_club_members;

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		if (isset($this->request->post['selected'])) {
			$data['selected'] = (array)$this->request->post['selected'];
		} else {
			$data['selected'] = array();
		}

		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_name'])) {
			$url .= '&filter_name=' . urlencode(html_entity_decode($this->request->get['filter_name'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_telephone'])) {
			$url .= '&filter_telephone=' . urlencode(html_entity_decode($this->request->get['filter_telephone'], ENT_QUOTES, 'UTF-8'));
		}

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_customer_id'] = $this->url->link('club/club_member_list', 'user_token=' . $this->session->data['user_token'] . '&sort=c.customer_id' . $url, true);
		$data['sort_name'] = $this->url->link('club/club_member_list', 'user_token=' . $this->session->data['user_token'] . '&sort=name' . $url, true);
		
		$url = '';

		if (isset($this->request->get['filter_customer_id'])) {
			$url .= '&filter_customer_id=' . urlencode(html_entity_decode($this->request->get['filter_customer_id'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_name'])) {
			$url .= '&filter_name=' . urlencode(html_entity_decode($this->request->get['filter_name'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['filter_telephone'])) {
			$url .= '&filter_email=' . urlencode(html_entity_decode($this->request->get['filter_email'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $customer_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('club/club_member_list', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($customer_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($customer_total - $this->config->get('config_limit_admin'))) ? $customer_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $customer_total, ceil($customer_total / $this->config->get('config_limit_admin')));

		$data['filter_customer_id'] = $filter_customer_id;
		$data['filter_name'] = $filter_name;
		$data['filter_telephone'] = $filter_telephone;

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('club/club_member_list', $data));
	}

	public function club_sort() {
		$json = array();

		$this->load->model('club/club_member_list');

		$club_bonus_fund_id = $this->request->post['club_bonus_fund_id'];
		//$reference_id = $this->request->post['reference_id'];

		$club_data_id_serial = $this->model_club_club_member_list->getClubTreeDataByIDSerial($club_bonus_fund_id);
		$club_data_club_serial = $this->model_club_club_member_list->getClubTreeDataByClubSerial($club_bonus_fund_id);
		
		$index = 0;
		foreach($club_data_id_serial as $club_data_id) {
			$id = $club_data_id['id'];
			$customer_id = $club_data_club_serial[$index]['customer_id_as_club_member_id'];
			$sql = "UPDATE btc_club_member_tree SET customer_id_as_club_member_id = ".$customer_id." WHERE id = " . $id . ";";
			
			$this->db->query($sql);
			$index = $index + 1;

			$this->repairClubHistory($customer_id);
		}
		
		$json['success'] = $this->language->get('text_success');
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function repair_history() {
		$json = array();
		$this->load->model('club/club_member_list');
		$customer_id = $this->request->post['customer_id'];
		
		$this->repairClubHistory($customer_id);

		//Repair Cross History
		$tree_data_list_first_club = $this->model_club_club_member_list->getCustomerTreeData($customer_id, 1);
		foreach($tree_data_list_first_club as $tree_data) {
			$tree_id = $tree_data['id'];
			$withdraw_report = $this->model_club_club_member_list->getClubWithdrawReport($customer_id, $tree_id);
			foreach($withdraw_report as $report) {
				$customer_id_as_club_member_id = $report['customer_id_as_club_member_id'];
				if($customer_id_as_club_member_id != $customer_id) {
					$this->repairClubHistory($customer_id_as_club_member_id);
				}
			}
		}

		$json['success'] = $this->language->get('text_success');
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function repair_all() {
		$json = array();
		$member_count_at_a_time = 500;
		$this->load->model('club/club_member_list');
		$start_from = $this->request->post['start_from'];
		$sort = 'cml.club_member_list_id';
		$order = 'ASC';
		//From 1760 id
		$filter_data = array(
			'filter_club_member_list_id'       => $start_from,
			'sort'                     => $sort,
			'order'                    => $order,
			'start'                    => (1 - 1) * $this->config->get('config_limit_admin'),
			'limit'                    => $member_count_at_a_time
		);

		$club_members = $this->model_club_club_member_list->getClubMembers($filter_data);
		
		foreach($club_members as $club_member) {
			$customer_id = $club_member['customer_id'];
			
			$this->repairClubHistory($customer_id);

			//Repair Cross History
			$tree_data_list_first_club = $this->model_club_club_member_list->getCustomerTreeData($customer_id, 1);
			foreach($tree_data_list_first_club as $tree_data) {
				$tree_id = $tree_data['id'];
				$withdraw_report = $this->model_club_club_member_list->getClubWithdrawReport($customer_id, $tree_id);
				foreach($withdraw_report as $report) {
					$customer_id_as_club_member_id = $report['customer_id_as_club_member_id'];
					if($customer_id_as_club_member_id != $customer_id) {
						$this->repairClubHistory($customer_id_as_club_member_id);
					}
				}
			}
		}

		$json['success'] = $this->language->get('text_success');
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	private function repairClubHistory($customer_id) {
		if($customer_id) {
			$max_count_club = $this->model_club_club_member_list->getCustomerLastClubBonusFund($customer_id);
			if($max_count_club) {
				//Loop from n,3,2,1....
				for($club = $max_count_club; $club > 1; $club--) {
					$tree_data_list_last_club = $this->model_club_club_member_list->getCustomerTreeData($customer_id, $club);
					if($tree_data_list_last_club) {
						$tree_data_list_prev_of_last_club = $this->model_club_club_member_list->getCustomerTreeData($customer_id, $club-1);
						$index = 0;
						foreach($tree_data_list_last_club as $tree_data) {
							$last_club_tree_id = $tree_data['id'];
							$prev_of_last_club_tree_id = $tree_data_list_prev_of_last_club[$index]['id'];
							$this->model_club_club_member_list->updateTreeChainParentId($last_club_tree_id, $prev_of_last_club_tree_id);
							$index++;
						}

						$index = 0;
						$club_deposit_data = $this->model_club_club_member_list->getClubDepositData($customer_id, $club);
						foreach($club_deposit_data as $deposit_data) {
							$deposit_id = $deposit_data['id'];
							$club_tree_id = $tree_data_list_last_club[$index]['id'];
							$this->model_club_club_member_list->updateDepositClubTreeId($deposit_id, $club_tree_id);
							$index++;
						}
					}
				}
			}
		}
	}
}
