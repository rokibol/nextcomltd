<?php
class ControllerAccountAccount extends Controller {
	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/account', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/account', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}
		elseif($this->customer->isLogged() && $this->customer->getGroupId() == 3)  //Here 3 is the ID of Shop Keeper group in Customer Group Table
		{
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/shopkeeper', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper', '', true);
				$this->response->redirect($this->url->link('account/shopkeeper', '', true));
			}
		}

		$this->document->addStyle('catalog/view/theme/default/stylesheet/spinner.css');

		$this->load->language('account/account');
		$this->load->model('account/customer');
		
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

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		} 
		
		$total_point = $this->model_account_customer->getPointEarningTotal($this->customer->getId());
		$temp_total_point = $this->model_account_customer->getCustomerTempPoint($this->customer->getId());

		$data['total_point'] = $total_point + $temp_total_point;

		$data['balance'] = $this->url->link('account/balance', '', true);
		$data['team_point'] = $this->url->link('account/team_point', '', true);
		$data['edit'] = $this->url->link('account/edit', '', true);
		$data['transaction_history'] = $this->url->link('account/customer_transaction_history', '', true);
		$data['password'] = $this->url->link('account/password', '', true);
		$data['card_registration'] = $this->url->link('account/card_registration', '', true);
		$data['address'] = $this->url->link('account/address', '', true);
		$data['withdraw_from_branch'] = $this->url->link('account/withdraw_from_branch', '', true);
		$data['withdraw_by_mobile_bank'] = $this->url->link('account/withdraw_mobile_banking', '', true);

		$data['beetcshopping'] = BEETC_SHOPPING_LINK;
		
		$data['credit_cards'] = array();
		
		$files = glob(DIR_APPLICATION . 'controller/extension/credit_card/*.php');
		
		foreach ($files as $file) {
			$code = basename($file, '.php');
			
			if ($this->config->get('payment_' . $code . '_status') && $this->config->get('payment_' . $code . '_card')) {
				$this->load->language('extension/credit_card/' . $code, 'extension');

				$data['credit_cards'][] = array(
					'name' => $this->language->get('extension')->get('heading_title'),
					'href' => $this->url->link('extension/credit_card/' . $code, '', true)
				);
			}
		}
		
		$data['wishlist'] = $this->url->link('account/wishlist');
		$data['order'] = $this->url->link('account/order', '', true);
		$data['download'] = $this->url->link('account/download', '', true);
		
		if ($this->config->get('total_reward_status')) {
			$data['reward'] = $this->url->link('account/reward', '', true);
		} else {
			$data['reward'] = '';
		}		
		
		$data['return'] = $this->url->link('account/return', '', true);
		$data['transaction'] = $this->url->link('account/transaction', '', true);
		$data['newsletter'] = $this->url->link('account/newsletter', '', true);
		$data['my_generation'] = $this->url->link('account/generation', '', true);
		$data['recurring'] = $this->url->link('account/recurring', '', true);
		$data['myclubs'] = $this->url->link('account/myclubs', '', true);
		
		$data['my_id'] = $this->customer->getId();

		$data['register_reference'] = $this->url->link('account/register', 'ref=' . $this->customer->getId(), true);
		
		$is_club_member = $this->model_account_customer->IsClubMember($this->customer->getId());
		$data['IsClubMember'] = $is_club_member;

		$rank_info = $this->model_account_customer->getCustomerRank($this->customer->getID());

		$data['RankInfo'] = $rank_info;
		
		$data['outlet'] = $this->url->link('information/outlet');
		$data['ImageDIR'] = HTTPS_SERVER . 'image/';
		$data['ImageURL'] = HTTPS_SERVER . 'image/catalog/';
		//$data['youtube_video_link'] = $this->url->link('information/watch', '', true);

		$total_point = $this->model_account_customer->getPointEarningTotal($this->customer->getId());

		$is_special_club = $this->model_account_customer->isSpecialClubMember($this->customer->getId());

		$data['total_point'] = $total_point;

		$data['is_special_club'] = $is_special_club;
		
		$affiliate_info = $this->model_account_customer->getAffiliate($this->customer->getId());

		$data['welcome_message'] = sprintf("<h3>Welcome <b><span style='font-size: 15px;'> %s %s <span></b>, Enjoy the community!</h3>", $this->customer->getFirstName(), $this->customer->getLastName());
		
		if (!$affiliate_info) {	
			$data['affiliate'] = $this->url->link('account/affiliate/add', '', true);
		} else {
			$data['affiliate'] = $this->url->link('account/affiliate/edit', '', true);
		}
		
		if ($affiliate_info) {		
			$data['tracking'] = $this->url->link('account/tracking', '', true);
		} else {
			$data['tracking'] = '';
		}
		
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');
		
		$this->response->setOutput($this->load->view('account/account', $data));
	}

	public function country() {
		$json = array();

		$this->load->model('localisation/country');

		$country_info = $this->model_localisation_country->getCountry($this->request->get['country_id']);

		if ($country_info) {
			$this->load->model('localisation/zone');

			$json = array(
				'country_id'        => $country_info['country_id'],
				'name'              => $country_info['name'],
				'iso_code_2'        => $country_info['iso_code_2'],
				'iso_code_3'        => $country_info['iso_code_3'],
				'address_format'    => $country_info['address_format'],
				'postcode_required' => $country_info['postcode_required'],
				'zone'              => $this->model_localisation_zone->getZonesByCountryId($this->request->get['country_id']),
				'status'            => $country_info['status']
			);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function earned_balance() {
		$json = array();
		
		$this->load->model('account/customer');
		$total_income = $this->model_account_customer->getGenerationEarningTotal($this->customer->getId());
		$total_point = $this->model_account_customer->getPointEarningTotal($this->customer->getId());

		$json['balance'] = $total_income;
		$json['point'] = $total_point;
		$json['customer_id'] = $this->customer->getId();
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
