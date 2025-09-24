<?php
class ControllerCalculationsClubAndDistributions  extends Controller {
    public function index(&$route, &$args, $transaction_id) {
        try {
    		$customer_id = $args[1]['customer_code'];
    
    		/*$reference_customer_id = $args[1]['reference_customer_id'];*/
    		
            $this->load->model('account/customer');
            $this->load->model('company/club_bonus_fund');
            $this->load->model('company/club_member_tree');
            $this->load->model('account/shopkeeper_transaction');
            $this->load->model('company/club_level_deposit_chart');
            $customer_total_point = $this->model_account_customer->getPointEarningTotal($customer_id);
            
            if($customer_total_point >= 100 && !$this->IsClubListedInLastOneMonth($customer_id))
            {
                $club_id_as_level = $this->model_company_club_bonus_fund->getFirstClubBonusFunds();
                $IsNewClubCreated = $this->CreateNewClub($club_id_as_level, 0, 0);
                if($IsNewClubCreated == 1 && $club_id_as_level == 1) {
                    $this->AddFirstClubMemberToFirstClub($customer_id, $club_id_as_level);
                } else {
                    $this->ClubGeneration($club_id_as_level, $customer_id, 0);
                }
                
                $used_club_point_data = array();
                $used_club_point_data['customer_id'] = $customer_id;
                $used_club_point_data['used_club_point'] = 100;
                $this->model_account_customer->addUsedClubPoint($used_club_point_data);
                $this->model_account_customer->removeTemporaryCustomerPoint($customer_id);
            }
        } catch (Exception $e) {
            $myfile = fopen("Exception.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
    }

    private function IsClubListedInLastOneMonth($customer_id) {
        $is_added = $this->model_company_club_member_tree->IsCustomerAddedToClubInLast30Days($customer_id);
        if($is_added == 1) {
            return true;
        } else {
            return false;
        }
    }

    public function AddFirstClubMemberToFirstClub($customer_id, $club_id_as_level) {
        try {
            $last_node_parent_id = $this->model_company_club_member_tree->GetLastNodeParent($club_id_as_level);

            $data_club_member = array();
            $data_club_member['club_bonus_fund_id'] = $club_id_as_level;
            $data_club_member['customer_id_as_club_member_id'] = $customer_id;
            $data_club_member['parent_id'] = $last_node_parent_id;
            $data_club_member['club_tree_chain_parent_id'] = 0;
            $data_club_member['is_auto_member'] = 0;
            $data_club_member['level'] = 2;
            $member_club_id = $this->model_company_club_member_tree->InsertClubMember($data_club_member);

            $this->model_company_club_member_tree->updateLevelInfo($club_id_as_level, 2);

            $this->model_company_club_member_tree->SaveClubMemberInList($customer_id);

            $deposit_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($club_id_as_level);
            
            $deposit_data = array();
            $deposit_data['club_bonus_fund_id'] = $club_id_as_level;
            $deposit_data['customer_id'] = $customer_id;
            $deposit_data['deposit_amount'] = $deposit_amount;
            $deposit_data['club_member_tree_id'] = $member_club_id;
            $this->model_company_club_bonus_fund->DepositFundBalance($deposit_data);
        } catch (Exception $e) {
            $myfile = fopen("Exception.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
    }

    public function CreateNewClub($club_id_as_level, $tree_chain_parent_id, $is_recursive_call)
    {
        try {
            $IsClubExists = $this->model_company_club_bonus_fund->IsClubExists($club_id_as_level);
            $IsNewClubCreated = 0;
            
            if(!$IsClubExists)
            {
                $new_club_id_as_level = $this->model_company_club_bonus_fund->CreateNewClubBonusFund();

                $this->model_company_club_bonus_fund->addClubTreeLevel($club_id_as_level);
                if($is_recursive_call) {
                    $this->model_company_club_member_tree->updateLevelInfo($club_id_as_level, 2);
                }
                
                //Insert the root member of the new club
                $root_customer_id = 1; //Root customer ID
                $data_club_member = array();
                $data_club_member['club_bonus_fund_id'] = $new_club_id_as_level;
                $data_club_member['customer_id_as_club_member_id'] = $root_customer_id;
                $data_club_member['parent_id'] = 0;
                $data_club_member['club_tree_chain_parent_id'] = $tree_chain_parent_id;
                $data_club_member['is_auto_member'] = 0;
                $data_club_member['level'] = 1;
                $member_club_id = $this->model_company_club_member_tree->InsertClubMember($data_club_member);
    
                if($new_club_id_as_level > 0) {
                    $deposit_amount = $this->model_company_club_level_deposit_chart->GetDepositAmount($new_club_id_as_level);

                    /*if($new_club_id_as_level > 4) {
                        $deposit_amount = $deposit_amount / 2;
                    }*/
    
                    $deposit_data = array();
                    $deposit_data['club_bonus_fund_id'] = $new_club_id_as_level;
                    $deposit_data['customer_id'] = $root_customer_id;
                    $deposit_data['deposit_amount'] = $deposit_amount;
                    $deposit_data['club_member_tree_id'] = $member_club_id;
                    $this->model_company_club_bonus_fund->DepositFundBalance($deposit_data);
                }
    
                $this->model_company_club_member_tree->SaveClubMemberInList($root_customer_id);

                $IsNewClubCreated = 1;
            }

            return $IsNewClubCreated;
        } catch (Exception $e) {
            $myfile = fopen("Exception.txt", "a+");
            fwrite($myfile, $e->getMessage() . PHP_EOL);
            fwrite($myfile, print_r($e->getTraceAsString(), true) . PHP_EOL);
            fclose($myfile);
        }
    }

    public function ClubGeneration($club_id_as_level, $customer_id, $tree_chain_parent_id)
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
                    
                    $tree_first_node = $this->model_company_club_member_tree->GetTreeFirstNode($club_id_as_level);
                    //
                    $this->CreateNewClub($club_id_as_level + 1, $tree_first_node['id'], 1);

                    if($last_node_parent_id > $tree_first_node['id']) {
                        $this->ClubGeneration($club_id_as_level + 1, $node_info['customer_id_as_club_member_id'], $club_tree_chain_parent_id);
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
                    $level_first_node_info = $this->model_company_club_member_tree->GetCurrentLevelFirstNodeByLevel($club_id_as_level, $level_info['level']);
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
                    $bonus_acheiver_info = $this->model_company_club_member_tree->GetLastBonusAcheiverInfo($club_id_as_level - 1);
                    $club_tree_chain_parent_id = $bonus_acheiver_info['id'];
                    $customer_id_as_club_member_id = $bonus_acheiver_info['customer_id_as_club_member_id'];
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
}