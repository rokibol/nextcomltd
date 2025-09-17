<?php
class ControllerClubClubBonusAdjustment extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('club/club_bonus_adjustment');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('club/club_bonus_adjustment');
		
		$this->getList();
	}

	protected function getList() {
		if (isset($this->request->get['sort'])) {
			$sort = $this->request->get['sort'];
		} else {
			$sort = 'cbal.id';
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
			'href' => $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		$data['add'] = $this->url->link('club/club_bonus_adjustment/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		$data['delete'] = $this->url->link('club/club_bonus_adjustment/delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

		$data['club_bonus_adjustment_list'] = array();

		$filter_data = array(
			'sort'  => $sort,
			'order' => $order,
			'start' => ($page - 1) * $this->config->get('config_limit_admin'),
			'limit' => $this->config->get('config_limit_admin')
		);

		$club_bonus_adjustment_total = $this->model_club_club_bonus_adjustment->getTotalBonusAdjustment($filter_data);

		$results = $this->model_club_club_bonus_adjustment->getBonusAdjustmentList($filter_data);

		foreach ($results as $result) {
			$data['club_bonus_adjustments'][] = array(
				'id' => $result['id'],
				'customer_id'            => $result['customer_id'],
				'club_serial'      => $result['club_serial'],
				'date_added'      => $result['date_added']
			);
		}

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

		if ($order == 'ASC') {
			$url .= '&order=DESC';
		} else {
			$url .= '&order=ASC';
		}

		if (isset($this->request->get['page'])) {
			$url .= '&page=' . $this->request->get['page'];
		}

		$data['sort_id'] = $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . '&sort=cbal.id' . $url, true);
		
		$url = '';

		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}

		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}

		$pagination = new Pagination();
		$pagination->total = $club_bonus_adjustment_total;
		$pagination->page = $page;
		$pagination->limit = $this->config->get('config_limit_admin');
		$pagination->url = $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

		$data['pagination'] = $pagination->render();

		$data['results'] = sprintf($this->language->get('text_pagination'), ($club_bonus_adjustment_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($club_bonus_adjustment_total - $this->config->get('config_limit_admin'))) ? $club_bonus_adjustment_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $club_bonus_adjustment_total, ceil($club_bonus_adjustment_total / $this->config->get('config_limit_admin')));

		$data['sort'] = $sort;
		$data['order'] = $order;

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('club/club_bonus_adjustment_list', $data));
	}

	public function add() {
		$this->load->language('club/club_bonus_adjustment');
		$this->load->model('club/club_bonus_adjustment');
		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
			$this->model_club_club_bonus_adjustment->addClubBonusAdjustment($this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$url = '';

			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$this->response->redirect($this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'], true));
		}

		$this->getForm();
	}

	protected function getForm() {
		$data['text_form'] = $this->language->get('text_add');

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if (isset($this->error['customer_id'])) {
			$data['error_customer_id'] = $this->error['customer_id'];
		} else {
			$data['error_customer_id'] = array();
		}

		if (isset($this->error['club_serial'])) {
			$data['error_club_serial'] = $this->error['club_serial'];
		} else {
			$data['error_club_serial'] = array();
		}

		$url = '';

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
			'href' => $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . $url, true)
		);

		
		$data['action'] = $this->url->link('club/club_bonus_adjustment/add', 'user_token=' . $this->session->data['user_token'] . $url, true);
		
		$data['cancel'] = $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . $url, true);
		
		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('club/club_bonus_adjustment_form', $data));
	}

	protected function validateForm() {
		if (!$this->user->hasPermission('modify', 'club/club_bonus_adjustment')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		if ((utf8_strlen($this->request->post['customer_id']) < 1) || (utf8_strlen($this->request->post['customer_id']) > 64)) {
			$this->error['customer_id'] = $this->language->get('error_customer_id');
		}

		if ((utf8_strlen($this->request->post['club_serial']) < 1) || (utf8_strlen($this->request->post['club_serial']) > 64)) {
			$this->error['club_serial'] = $this->language->get('error_club_serial');
		}

		return !$this->error;
	}

	public function delete() {
		$this->load->language('club/club_bonus_adjustment');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('club/club_bonus_adjustment');

		if (isset($this->request->post['selected']) && $this->validateDelete()) {
			foreach ($this->request->post['selected'] as $adjustment_id) {
				$this->model_club_club_bonus_adjustment->deleteBonusAdjustment($adjustment_id);
			}

			$this->session->data['success'] = $this->language->get('text_success');

			$url = '';

			if (isset($this->request->get['sort'])) {
				$url .= '&sort=' . $this->request->get['sort'];
			}

			if (isset($this->request->get['order'])) {
				$url .= '&order=' . $this->request->get['order'];
			}

			if (isset($this->request->get['page'])) {
				$url .= '&page=' . $this->request->get['page'];
			}

			$this->response->redirect($this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'] . $url, true));
		}

		$this->getList();
	}

	protected function validateDelete() {
		if (!$this->user->hasPermission('modify', 'club/club_bonus_adjustment')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	public function adjust_club_bonus() {
		$json = array();
		$this->load->model('club/club_member_list');
		$this->load->model('company/club_member_tree');
		$this->load->model('company/club_bonus_fund');
		$this->load->model('company/club_level_deposit_chart');
		$this->load->model('club/club_bonus_adjustment');
		
		$filter_data = array(
			'sort'  => 'cbal.id',
			'order' => 'ASC',
			'start' => 0,
			'limit' => 0
		);

		$adjustment_list = $this->model_club_club_bonus_adjustment->getBonusAdjustmentList($filter_data);
		
		foreach ($adjustment_list as $adjustment) {
			$this->processAdjustment($adjustment['customer_id'], $adjustment['club_serial']);
			$this->model_club_club_bonus_adjustment->updateClubBonusAdjustment($adjustment['id']);
		}
		
		$json['success'] = $this->language->get('text_success');
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	private function processAdjustment($customer_id, $club_serial) {
		$club_serial_info = $this->model_company_club_member_tree->GetClubTreeInfoByClubSerial($customer_id, $club_serial);
		if($club_serial_info) {
			$withdraw_report = $this->model_company_club_member_tree->getClubWithdrawReport($customer_id, $club_serial_info['id']);
			$last_report = end($withdraw_report);
			$tree_chain_parent_id = $last_report['id'];
			$club_bonus_fund_id = $last_report['club_bonus_fund_id'];

			$this->ClubGeneration($club_bonus_fund_id + 1, $customer_id, $tree_chain_parent_id, false);
			$this->AdjustLevelCompleteBonus($club_bonus_fund_id, $tree_chain_parent_id, $customer_id);

			//Set the Is Auto club member to true
			$total_member = $this->model_company_club_member_tree->GetTotalMemberInNode($club_bonus_fund_id, $tree_chain_parent_id);
			if($total_member == 0) {
				//Set the node as Auto Member, because the bonus will not hit again by the normal process if the bonus adjusted by manualy.
				$this->model_company_club_member_tree->UpdateNodeAsAutoMember($tree_chain_parent_id);
			}
		}
	}

	private function AdjustLevelCompleteBonus($club_id_as_level, $last_node_parent_id, $customer_id) {
		$withdraw_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($club_id_as_level);
		$withdraw_data = array();
		$withdraw_data['club_bonus_fund_id'] = $club_id_as_level;
		$withdraw_data['customer_id'] = $customer_id;
		$withdraw_data['withdraw_amount'] = $withdraw_amount;
		$withdraw_data['club_member_tree_id'] = $last_node_parent_id;
		$this->model_company_club_bonus_fund->WithdrawFundBalance($withdraw_data);
	}

    public function ClubGeneration($club_id_as_level, $customer_id, $tree_chain_parent_id, $is_recursive_club)
    {
        try {
            $last_node_parent_id = $this->model_company_club_member_tree->GetLastNodeParent($club_id_as_level);
            $total_member = $this->model_company_club_member_tree->GetTotalMemberInNode($club_id_as_level, $last_node_parent_id);
    
            if($total_member < 3)
            {
				$level_info = $this->model_company_club_member_tree->getTreeLevelInformation($club_id_as_level);
                $data_club_member = array();
                $data_club_member['club_bonus_fund_id'] = $club_id_as_level;
                $data_club_member['customer_id_as_club_member_id'] = $customer_id;
                $data_club_member['parent_id'] = $last_node_parent_id;
                $data_club_member['club_tree_chain_parent_id'] = $tree_chain_parent_id;
                $data_club_member['is_auto_member'] = 0;
                $data_club_member['level'] = $level_info['level'];
                $member_club_id = $this->model_company_club_member_tree->InsertClubMember($data_club_member);
    
                $this->model_company_club_member_tree->SaveClubMemberInList($customer_id);
    
                $withdraw_amount = $deposit_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($club_id_as_level);
                
                /*if($club_id_as_level > 4) {
                    $deposit_amount = $deposit_amount / 2;
                }*/

                $deposit_data = array();
                $deposit_data['club_bonus_fund_id'] = $club_id_as_level;
                $deposit_data['customer_id'] = $customer_id;
                $deposit_data['deposit_amount'] = $deposit_amount;
                $deposit_data['club_member_tree_id'] = $member_club_id;
                $this->model_company_club_bonus_fund->DepositFundBalance($deposit_data);
                
                if(($total_member + 1) == 3) {
                    $node_info = $this->model_company_club_member_tree->GetNodeInfo($last_node_parent_id);
    
                    $club_tree_chain_parent_id = $node_info['id'];
                    /*if($club_id_as_level > 4) {
                        $new_investment_amount = $withdraw_amount = $withdraw_amount / 2;
                        
                        $shop_keeper_id = 627; //Compnay Own Shopper ID.
                        $deposit_info = $this->model_company_club_bonus_fund->getDepositInformation($club_id_as_level, $node_info['customer_id_as_club_member_id'], $node_info['id']);
                        if($new_investment_amount*2 >= $deposit_info['deposit_amount']) {
                            $this->model_company_club_bonus_fund->updateDepositAfterAutoInvest($deposit_info['id'], $deposit_info['deposit_amount']/2);
                        }
                        //Invest the bonus amount automatically.
                        $this->model_account_shopkeeper_transaction->addTransactionToQue($shop_keeper_id, $node_info['customer_id_as_club_member_id'], $new_investment_amount);
                    }*/
                    $withdraw_data = array();
                    $withdraw_data['club_bonus_fund_id'] = $club_id_as_level;
                    $withdraw_data['customer_id'] = $node_info['customer_id_as_club_member_id'];
                    $withdraw_data['withdraw_amount'] = $withdraw_amount;
                    $withdraw_data['club_member_tree_id'] = $last_node_parent_id;
                    $this->model_company_club_bonus_fund->WithdrawFundBalance($withdraw_data);
    
                    $this->CreateNewClub($club_id_as_level + 1);
                    
                    $tree_first_node = $this->model_company_club_member_tree->GetTreeFirstNode($club_id_as_level);
                    
                    if($last_node_parent_id > $tree_first_node['id']) {
                        $this->ClubGeneration($club_id_as_level + 1, $node_info['customer_id_as_club_member_id'], $club_tree_chain_parent_id, true);
                    }
                }
            } else if($total_member) {
                $level_info = $this->model_company_club_member_tree->getTreeLevelInformation($club_id_as_level);
                $next_root_node_id = 0;
                //$is_level_completed = $this->model_company_club_member_tree->IsLevelCompleted($club_id_as_level, $level_info['level'], $last_node_parent_id);
				$is_level_completed = $this->model_company_club_member_tree->IsLevelCompleted_LeveInfo($club_id_as_level, $level_info['level'], $last_node_parent_id);
                $member_club_level = 0;
                if(!$is_level_completed) {
                    //Get the next root node and skip the Auto Generated ID
                    $member_club_level = $level_info['level'];
                    $next_root_node_id = $this->model_company_club_member_tree->GetNextRootNodeByLevel($club_id_as_level, ((int)$level_info['level'] - 1), $last_node_parent_id);
                } else {
                    //Get the first node in current level
                    $level_first_node_info = $this->model_company_club_member_tree->GetCurrentLevelFirstNode($club_id_as_level, $level_info['level']);
                    $next_root_node_id = $level_first_node_info['id'];
					$this->model_company_club_member_tree->updateLevelInfo($club_id_as_level, (int)$level_info['level'] + 1);
					$member_club_level = (int)$level_info['level'] + 1;
                }
    
                $customer_id_as_club_member_id = 0;
                $club_tree_chain_parent_id = 0;
                if($club_id_as_level == 1) {
                    $club_tree_chain_parent_id = 0;
                    $customer_id_as_club_member_id = $customer_id;
                } else {
					if($is_recursive_club) {
						$bonus_acheiver_info = $this->model_company_club_member_tree->GetLastBonusAcheiverInfo($club_id_as_level - 1);
						$club_tree_chain_parent_id = $bonus_acheiver_info['id'];
						$customer_id_as_club_member_id = $bonus_acheiver_info['customer_id_as_club_member_id'];
					} else {
						$club_tree_chain_parent_id = $tree_chain_parent_id;
						$customer_id_as_club_member_id = $customer_id;
					}
                }
    
                $data_club_member = array();
                $data_club_member['club_bonus_fund_id'] = $club_id_as_level;
                $data_club_member['customer_id_as_club_member_id'] = $customer_id_as_club_member_id;
                $data_club_member['parent_id'] = $next_root_node_id;
                $data_club_member['is_auto_member'] = 0;
                $data_club_member['club_tree_chain_parent_id'] = $club_tree_chain_parent_id;
				$data_club_member['level'] = $member_club_level;
                $member_club_id = $this->model_company_club_member_tree->InsertClubMember($data_club_member);
    
                $this->model_company_club_member_tree->SaveClubMemberInList($customer_id);
    
                $deposit_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($club_id_as_level);
                
                /*if($club_id_as_level > 4) {
                    $deposit_amount = $deposit_amount / 2;
                }*/

                $deposit_data = array();
                $deposit_data['club_bonus_fund_id'] = $club_id_as_level;
                $deposit_data['customer_id'] = $customer_id;
                $deposit_data['deposit_amount'] = $deposit_amount;
                $deposit_data['club_member_tree_id'] = $member_club_id;
                $this->model_company_club_bonus_fund->DepositFundBalance($deposit_data);
    
            }
        } catch (Exception $e) {
            $myfile = fopen("Exception.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
    }

	public function CreateNewClub($club_id_as_level)
    {
        try {
            $IsClubExists = $this->model_company_club_bonus_fund->IsClubExists($club_id_as_level);
            
            if(!$IsClubExists)
            {
                $new_club_id_as_level = $this->model_company_club_bonus_fund->CreateNewClubBonusFund();
                
                //Insert the root member of the new club
                $root_customer_id = 1; //Root customer ID
                $data_club_member = array();
                $data_club_member['club_bonus_fund_id'] = $new_club_id_as_level;
                $data_club_member['customer_id_as_club_member_id'] = $root_customer_id;
                $data_club_member['parent_id'] = 0;
                $data_club_member['club_tree_chain_parent_id'] = 0;
                $data_club_member['is_auto_member'] = 0;
				$data_club_member['level'] = 1;
                $member_club_id = $this->model_company_club_member_tree->InsertClubMember($data_club_member);
    
                if($new_club_id_as_level > 1) {
                    $deposit_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($new_club_id_as_level);

                    if($new_club_id_as_level > 4) {
                        $deposit_amount = $deposit_amount / 2;
                    }
    
                    $deposit_data = array();
                    $deposit_data['club_bonus_fund_id'] = $new_club_id_as_level;
                    $deposit_data['customer_id'] = $root_customer_id;
                    $deposit_data['deposit_amount'] = $deposit_amount;
                    $deposit_data['club_member_tree_id'] = $member_club_id;
                    $this->model_company_club_bonus_fund->DepositFundBalance($deposit_data);
                }
    
                $this->model_company_club_member_tree->SaveClubMemberInList($root_customer_id);
            }
        } catch (Exception $e) {
            $myfile = fopen("Exception.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
    }
}
