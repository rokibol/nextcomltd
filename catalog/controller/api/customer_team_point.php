<?php
class ControllerApiCustomerTeamPoint extends Controller {
	public function index() {
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			
			$this->load->model('account/customer');

			if( !$data['error'] ) {

				//First get the team members which has no update record in Team Point Record Table.
				$data = $this->model_account_customer->getTeamPointTable($customer_id);

				//Insert them into the Team Point Record Table.
				$this->model_account_customer->insert_team_point_record($data, $customer_id);

				//Get the team members again which has the record id also.
				$data = $this->model_account_customer->getTeamPointTable($customer_id);
			}

		}
		$this->response->addHeader('Content-type: text/json');
        $this->response->addHeader('Content-Type: application/json');
        $this->response->addHeader('Access-Control-Allow-Origin: *');
        $this->response->setOutput(json_encode($data));
	}

	public function refresh_team()
	{
		$data = array();

		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$data['error'] = 'Invalid token!';
		} else {
			
			$this->load->model('account/customer');

			$this->model_account_customer->saveTeamToTemporaryTable($customer_id);

			//First get the team members which has no update record in Team Point Record Table.
			$team_table = $this->model_account_customer->getTeamPointTable($customer_id);

			//Insert them into the Team Point Record Table.
			$this->model_account_customer->insert_team_point_record($team_table, $customer_id);

			//Update the points which are temporarilly saved to Temporary table.
			$team_table = $this->model_account_customer->getRefreshedTeamPointTable($customer_id);

			//Get the team members again which has the record id also.
			$team_table = $this->model_account_customer->getTeamPointTable($customer_id);

			$data = $team_table;
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($data));
	}

	public function team_member_update_point() {
		$json = array();
		$customer_id = $this->customer_api_auth->getCustomerIdFromHeader();
        if (!$customer_id) {
			
			$json['error'] = 'Invalid token!';

		} else {
			
			if ((utf8_strlen(html_entity_decode($this->request->post['record_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['record_id'], ENT_QUOTES, 'UTF-8')) > 11)) {
                $json['error'][] = $this->language->get('error_record_id');
            }

			if ((utf8_strlen(html_entity_decode($this->request->post['team_member_customer_id'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['team_member_customer_id'], ENT_QUOTES, 'UTF-8')) > 11)) {
                $json['error'][] = $this->language->get('error_team_member_customer_id');
            }

			if( !$json['error'] ) {

				$record_id = $this->request->post['record_id'];
				$team_member_customer_id = $this->request->post['team_member_customer_id'];
				
				$this->load->model('account/customer');

				$team_member_rank_info = $this->model_account_customer->getLastRankInfo($team_member_customer_id);
				
				$point_or_rank = '';
				if($team_member_rank_info && $team_member_rank_info['rank_id'] > 0) {
					$point_or_rank = $team_member_rank_info['rank_code'];
					$this->model_account_customer->updateTeamMemberRankRecord($record_id, $team_member_rank_info['rank_id'], $team_member_rank_info['rank_code']);
				} else {
					$team_member_point = $this->model_account_customer->getTeamMemberUpdatePoint($team_member_customer_id);
					$point_or_rank = $team_member_point;
					$this->model_account_customer->updateTeamMemberPointRecord($record_id, $team_member_point);
				}

				$point_total = $this->model_account_customer->getTeamPointRecordSummery($customer_id);

				$json['team_member_point'] = $point_or_rank;
				$json['is_new_rank'] = 0;
				$json['rank_name'] = '';

				$rank_info = $this->model_account_customer->getLastRankInfo($customer_id);

				if($rank_info['rank_id'] == 0) {
					$is_jme = $point_total >= 16000 ? true : false;
					if($is_jme) {
						$next_rank_info = $this->model_account_customer->getNextRankInfo(0);
						$new_rank_id = $next_rank_info['rank_id'];
						$this->model_account_customer->save_customer_rank($customer_id, $new_rank_id);
						$json['is_new_rank'] = 1;
						$json['rank_name'] = 'Congratulations! You are now ' . $next_rank_info['rank_name'] . '( ' . $next_rank_info['rank_code'] . ' )!';
					} else {
						//Find bottom line ranks for 4 JME but Customer itself not yet acheived any ranks.
						//So that the customer will promotted to ME.
						$team_rank_acheivers = $this->model_account_customer->getTeamRankAcheiverData($team_member_customer_id);

						if($team_rank_acheivers) {
							$this->model_account_customer->updateTeamLinkRankId($record_id, $team_rank_acheivers['rank_id']);
							$next_rank_info = $this->model_account_customer->getNextRankInfo($rank_info['rank_id']);
							$jme_rank_id = $next_rank_info['rank_id'];
							$total_rank_acheivers_info = $this->model_account_customer->getTeamTotalSameRankAcheived($customer_id, $jme_rank_id);
							if($total_rank_acheivers_info) {
								$total_rank_acheived = $total_rank_acheivers_info['total_rank_acheiver'];
								if($total_rank_acheived >= 4) {
									$next_rank_info = $this->model_account_customer->getNextRankInfo($jme_rank_id);
									$new_rank_id = $next_rank_info['rank_id'];
									//The customer is not yet listed for any rank acheiver but he got ME by overcoming the JME. So need to insert his rank directly as an ME.
									$this->model_account_customer->save_customer_rank($customer_id, $new_rank_id);
									$json['is_new_rank'] = 1;
									$json['rank_name'] = 'Congratulations! You are now ' . $next_rank_info['rank_name'] . '( ' . $next_rank_info['rank_code'] . ' )!';
								}
							}
						}
					}
					
				} else if($rank_info['rank_id'] > 0) {
					$team_rank_acheivers = $this->model_account_customer->getTeamRankAcheiverData($team_member_customer_id);

					if($team_rank_acheivers) {
						$this->model_account_customer->updateTeamLinkRankId($record_id, $team_rank_acheivers['rank_id']);
						$total_rank_acheivers_info = $this->model_account_customer->getTeamTotalSameRankAcheived($customer_id, $rank_info['rank_id']);
						if($total_rank_acheivers_info) {
							$total_rank_acheived = $total_rank_acheivers_info['total_rank_acheiver'];
							if($total_rank_acheived >= 4) {
								$next_rank_info = $this->model_account_customer->getNextRankInfo($rank_info['rank_id']);
								$new_rank_id = $next_rank_info['rank_id'];
								$this->model_account_customer->update_customer_rank($customer_id, $new_rank_id);
								$json['is_new_rank'] = 1;
								$json['rank_name'] = 'Congratulations! You are now ' . $next_rank_info['rank_name'] . '( ' . $next_rank_info['rank_code'] . ' )!';
							}
						}
					}
				}
			}
		}
		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}
}
