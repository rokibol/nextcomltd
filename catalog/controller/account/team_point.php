<?php
class ControllerAccountTeamPoint extends Controller {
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
		
		$this->load->language('account/team_point');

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
			'text' => 'Point',
			'href' => $this->url->link('account/team_point', '', true)
		);

		$data['back'] = $this->url->link('account/balance', '', true);

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/team_point', $data));
	}

	public function getMyTeam()
	{
		$this->load->model('account/customer');

		//First get the team members which has no update record in Team Point Record Table.
		$team_table = $this->model_account_customer->getTeamPointTable($this->customer->getId());

		//Insert them into the Team Point Record Table.
		$this->model_account_customer->insert_team_point_record($team_table, $this->customer->getId());

		//Get the team members again which has the record id also.
		$team_table = $this->model_account_customer->getTeamPointTable($this->customer->getId());

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($team_table));
	}

	public function getMyRefreshedTeam()
	{
		$this->load->model('account/customer');

		$this->model_account_customer->saveTeamToTemporaryTable($this->customer->getId());

		//First get the team members which has no update record in Team Point Record Table.
		$team_table = $this->model_account_customer->getTeamPointTable($this->customer->getId());

		//Insert them into the Team Point Record Table.
		$this->model_account_customer->insert_team_point_record($team_table, $this->customer->getId());

		//Update the points which are temporarilly saved to Temporary table.
		$team_table = $this->model_account_customer->getRefreshedTeamPointTable($this->customer->getId());

		//Get the team members again which has the record id also.
		$team_table = $this->model_account_customer->getTeamPointTable($this->customer->getId());

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($team_table));
	}

	public function getTeamMemberUpdatePoint() {
		$json = array();

		$record_id = $this->request->get['record_id'];
		$team_member_customer_id = $this->request->get['team_member_customer_id'];
		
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

		$point_total = $this->model_account_customer->getTeamPointRecordSummery($this->customer->getId());

		$json['team_member_point'] = $point_or_rank;
		$json['is_new_rank'] = 0;
		$json['rank_name'] = '';

		$rank_info = $this->model_account_customer->getLastRankInfo($this->customer->getId());

		if($rank_info['rank_id'] == 0) {
			$is_jme = $point_total >= 16000 ? true : false;
			if($is_jme) {
				$next_rank_info = $this->model_account_customer->getNextRankInfo(0);
				$new_rank_id = $next_rank_info['rank_id'];
				$this->model_account_customer->save_customer_rank($this->customer->getId(), $new_rank_id);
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
					$total_rank_acheivers_info = $this->model_account_customer->getTeamTotalSameRankAcheived($this->customer->getId(), $jme_rank_id);
					if($total_rank_acheivers_info) {
						$total_rank_acheived = $total_rank_acheivers_info['total_rank_acheiver'];
						if($total_rank_acheived >= 4) {
							$next_rank_info = $this->model_account_customer->getNextRankInfo($jme_rank_id);
							$new_rank_id = $next_rank_info['rank_id'];
							//The customer is not yet listed for any rank acheiver but he got ME by overcoming the JME. So need to insert his rank directly as an ME.
							$this->model_account_customer->save_customer_rank($this->customer->getId(), $new_rank_id);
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
				$total_rank_acheivers_info = $this->model_account_customer->getTeamTotalSameRankAcheived($this->customer->getId(), $rank_info['rank_id']);
				if($total_rank_acheivers_info) {
					$total_rank_acheived = $total_rank_acheivers_info['total_rank_acheiver'];
					if($total_rank_acheived >= 4) {
						$next_rank_info = $this->model_account_customer->getNextRankInfo($rank_info['rank_id']);
						$new_rank_id = $next_rank_info['rank_id'];
						$this->model_account_customer->update_customer_rank($this->customer->getId(), $new_rank_id);
						$json['is_new_rank'] = 1;
						$json['rank_name'] = 'Congratulations! You are now ' . $next_rank_info['rank_name'] . '( ' . $next_rank_info['rank_code'] . ' )!';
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