<?php
class ControllerAccountShopkeeperTransaction extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/shopkeeper_transaction');

		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			$this->load->model('account/shopkeeper_transaction');

			if((float)$this->request->post['transaction_amount'] > 0) {
				$customer_id = $this->request->post['customer_code'];
				$transaction_amount = $this->request->post['transaction_amount'];
				$this->session->data['transaction_customer_id'] = $customer_id;
				$this->session->data['transaction_transaction_amount'] = $transaction_amount;
				if($mobile_session) {
					$this->response->redirect($this->url->link('account/shopkeeper_transaction/shopkeeper_transaction_forward', 'mobile_session=1', true));
				} else {
					$this->response->redirect($this->url->link('account/shopkeeper_transaction/shopkeeper_transaction_forward', '', true));
				}
			}
		}

		$data['in_maintenance_mode'] = 0;

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shopkeeper_transaction'),
			'href' => $this->url->link('account/shopkeeper_transaction', '', true)
		);

		$data['shopper_home'] = $this->url->link('common/home', '', true);

		if (isset($this->error['customer_id'])) {
			$data['error_customer_id'] = $this->error['customer_id'];
		} else {
			$data['error_customer_id'] = '';
		}

		if (isset($this->error['transaction_amount'])) {
			$data['error_transaction_amount'] = $this->error['transaction_amount'];
		} else {
			$data['error_transaction_amount'] = '';
		}

		if (isset($this->request->post['customer_code'])) {
			$data['customer_code'] = $this->request->post['customer_code'];
		} else {
			$data['customer_code'] = '';
		}

		if (isset($this->request->post['transaction_amount'])) {
			$data['transaction_amount'] = $this->request->post['transaction_amount'];
		} else {
			$data['transaction_amount'] = '';
		}

		if (isset($this->error['transaction_duration'])) {
			$data['error_transaction_duration'] = $this->error['transaction_duration'];
		} else {
			$data['error_transaction_duration'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/shopkeeper_transaction', 'mobile_session=1', true);
			$data['back'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/shopkeeper_transaction', '', true);
			$data['back'] = $this->url->link('account/shopkeeper', '', true);
		}

		$data['new_action'] = $this->url->link('account/shopkeeper_transaction/new_transaction', '', true);
		$data['balance_get_action'] = $this->url->link('account/shopkeeper_transaction/getShopperBalance', '', true);


		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shopkeeper_transaction', $data));
	}

	public function shopkeeper_transaction_forward() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/shopkeeper_transaction', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

		$this->load->language('account/shopkeeper_transaction');

		$this->document->setTitle($this->language->get('heading_title'));

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			$this->load->model('account/shopkeeper_transaction');

			if((float)$this->request->post['transaction_amount'] > 0) {

				$this->load->model('account/shooper');

				$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

				$total_amount_inputed = (float)$this->request->post['transaction_amount'];
				//Enter data to the QUE
				$this->model_account_shopkeeper_transaction->addTransactionToQue($shooper_info['shop_keeper_id'], $this->request->post['customer_code'], $total_amount_inputed);
				
				//Execute the CURL immediately if there has no transaction request in Que.

				$que_data_count = $this->model_account_shopkeeper_transaction->getTransactionQueDataCount();
				if($que_data_count <= 1) {
					// set post fields
					$stored_token = 'Vq3LWCvuwvZ8oqKaMchJ938xuUDBSRawwuLFamK4CxHiZDikEzWRG0GASIuj17SxeIjbodCMaLs7DZUlgK1FZmjIG5rX5D027V0QVDVcR0u74CAImgA7IVcBTMJW1dE7lAld9uD1AGfgVZApe71x7ToipL7EHrkoI1vrfBbVpdPeiIcPs9uFMrYwjBKrw70r7WiGeeca6R8lme7CtvcKAKQ3lapFaxhf41ff9EpgxidaoVRGHHtYEhwYjubfAIeZMw6xsJMRSrhuBg3vE0zpf8GTRXhgP6KecZwAKVTmq3DMzKS6xjEGgobOx9Pr2UwaZBKBWDbCCaQ2UoEmWS1syfLsxX6ouojoPvRF4Oq7lv89gY5S2EB5o6rO874DUYIm2jYiSZKgUWKRZhP2hGVyFgIAErcyPzxUAD1QAeKqZxCjKxisbzVVtGHbocab3MGRYxBeBIIQsw6DroA7ZqYS4WkALB0AtjjMjSd';
					$post = [
						'username' => 'user1',
						'password' => 'passuser1',
						'gender'   => 1,
						'cron_token' => $stored_token
					];
					
					$ch = curl_init(HTTPS_SERVER . 'index.php?route=account/crontransaction');
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
					
					// execute!
					$response = curl_exec($ch);
					
					// close the connection, release resources used
					curl_close($ch);
				}
			}

			$this->session->data['success'] = $this->language->get('text_success');
			if($mobile_session) {
				$this->response->redirect($this->url->link('account/shopkeeper', 'mobile_session=1', true));
			} else {
				$this->response->redirect($this->url->link('account/shopkeeper', '', true));
			}
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shopkeeper_transaction'),
			'href' => $this->url->link('account/shopkeeper_transaction', '', true)
		);

		if (isset($this->error['customer_id'])) {
			$data['error_customer_id'] = $this->error['customer_id'];
		} else {
			$data['error_customer_id'] = '';
		}

		if (isset($this->error['transaction_amount'])) {
			$data['error_transaction_amount'] = $this->error['transaction_amount'];
		} else {
			$data['error_transaction_amount'] = '';
		}

		if (isset($this->error['transaction_duration'])) {
			$data['error_transaction_duration'] = $this->error['transaction_duration'];
		} else {
			$data['error_transaction_duration'] = '';
		}

		if (isset($this->request->post['customer_code'])) {
			$data['customer_code'] = $this->request->post['customer_code'];
		} else {
			$data['customer_code'] = $this->session->data['transaction_customer_id'];
		}

		if (isset($this->request->post['transaction_amount'])) {
			$data['transaction_amount'] = $this->request->post['transaction_amount'];
		} else {
			$data['transaction_amount'] = $this->session->data['transaction_transaction_amount'];
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/shopkeeper_transaction/shopkeeper_transaction_forward', 'mobile_session=1', true);
			$data['back'] = $this->url->link('account/shopkeeper', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/shopkeeper_transaction/shopkeeper_transaction_forward', '', true);
			$data['back'] = $this->url->link('account/shopkeeper', '', true);
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/shopkeeper_transaction_forward', $data));
	}

	protected function validate() {
		$this->load->model('account/customer');
		$this->load->model('account/shooper');
		$transaction_amount = (float)$this->db->escape($this->request->post['transaction_amount']);
		$customer_id_validation = $this->validate_customer_code($this->request->post['customer_code']);
		if($this->request->post['customer_code'] && $customer_id_validation && $transaction_amount > 0) {
			$customer_info = $this->model_account_customer->getCustomer($this->request->post['customer_code']);
			
			if(!$customer_info){
				$this->error['customer_id'] = $this->language->get('error_customer_id');
			}

			if($customer_info && $customer_info['customer_group_id'] != 1) {
				$this->error['customer_id'] = $this->language->get('error_customer_id');
			}

			$available_balance = $this->model_account_shooper->getShooperBalance($this->customer->getId());
			
			
			$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());
			
			$calculation_type_id = $shooper_info['calculation_type_id'];
			
			if($calculation_type_id == 1) //Percent Type Calculation
			{
				$calculation_percent = $shooper_info['calculation_amount'];
				$calculation_amount = ($transaction_amount * $calculation_percent) / 100;
			}
			else
			{
				//Fixed Type Calculation
				$calculation_amount = $transaction_amount;
			}
			
			$customer_point = $calculation_amount / 6;
			
			if($calculation_amount <= 0 || $calculation_amount > $available_balance)
			{
				$this->error['transaction_amount'] = $this->language->get('error_transaction_amount');
			}

			$this->load->model('account/shopkeeper_transaction');
			
			$isTransactionOccuredInLast15Min = $this->model_account_shopkeeper_transaction->isTransactionOccuredInLast15Min($this->request->post['customer_code'], $transaction_amount);
			if($isTransactionOccuredInLast15Min) {
				$this->error['transaction_duration'] = 'Same amount not allowed within 15 minutes for a customer!';
			}
			
			if ((utf8_strlen(html_entity_decode($this->request->post['transaction_amount'], ENT_QUOTES, 'UTF-8')) < 1) || (utf8_strlen(html_entity_decode($this->request->post['transaction_amount'], ENT_QUOTES, 'UTF-8')) > 6)) {
				$this->error['transaction_amount'] = $this->language->get('error_transaction_amount');
			}
		} else {
			$this->error['transaction_duration'] = 'Customer ID or Transaction amount is invalid!';
		}

		return !$this->error;
	}

	public function getShopperBalance() {
		$json = array();

		if (!$this->customer->isLogged()) {
			$json['status'] = 'Session expired!';
			$json['redirect'] = $this->url->link('account/login', '', true);
		} else {
			$this->load->model('account/shooper');
			$available_balance = $this->model_account_shooper->getShooperBalance($this->customer->getId());
			$json['status'] = 'SUCCESS';
			$json['balance'] = $available_balance;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function new_transaction() {
		$json = array();

		if (!$this->customer->isLogged()) {
			$json['status'] = 'Session expired!';
			$json['redirect'] = $this->url->link('account/login', '', true);
		} else {

			$this->load->language('account/shopkeeper_transaction');

			if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
				
				$this->load->model('account/shopkeeper_transaction');

				if((float)$this->request->post['transaction_amount'] > 0) {

					$this->load->model('account/shooper');

					$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

					$total_amount_inputed = (float)$this->request->post['transaction_amount'];
					//Enter data to the QUE
					$this->model_account_shopkeeper_transaction->addTransactionToQue($shooper_info['shop_keeper_id'], $this->request->post['customer_code'], $total_amount_inputed);
					
					//Execute the CURL immediately if there has no transaction request in Que.

					$que_data_count = $this->model_account_shopkeeper_transaction->getTransactionQueDataCount();
					if($que_data_count <= 1) {
						// set post fields
						$stored_token = 'Vq3LWCvuwvZ8oqKaMchJ938xuUDBSRawwuLFamK4CxHiZDikEzWRG0GASIuj17SxeIjbodCMaLs7DZUlgK1FZmjIG5rX5D027V0QVDVcR0u74CAImgA7IVcBTMJW1dE7lAld9uD1AGfgVZApe71x7ToipL7EHrkoI1vrfBbVpdPeiIcPs9uFMrYwjBKrw70r7WiGeeca6R8lme7CtvcKAKQ3lapFaxhf41ff9EpgxidaoVRGHHtYEhwYjubfAIeZMw6xsJMRSrhuBg3vE0zpf8GTRXhgP6KecZwAKVTmq3DMzKS6xjEGgobOx9Pr2UwaZBKBWDbCCaQ2UoEmWS1syfLsxX6ouojoPvRF4Oq7lv89gY5S2EB5o6rO874DUYIm2jYiSZKgUWKRZhP2hGVyFgIAErcyPzxUAD1QAeKqZxCjKxisbzVVtGHbocab3MGRYxBeBIIQsw6DroA7ZqYS4WkALB0AtjjMjSd';
						$post = [
							'username' => 'user1',
							'password' => 'passuser1',
							'gender'   => 1,
							'cron_token' => $stored_token
						];
						
						$ch = curl_init(HTTPS_SERVER . 'index.php?route=account/crontransaction');
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
						
						// execute!
						$response = curl_exec($ch);
						
						// close the connection, release resources used
						curl_close($ch);
					}
				}

				$json['status'] = 'SUCCESS';
				$json['redirect'] = $this->url->link('account/shopkeeper', '', true);
			} else {
				$json['status'] = 'ERROR!';
				$json['MSG'] = $this->error;
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	private function validate_customer_code($customer_code) {
		$is_validated = false;
		$check_1 = false; $check_2 = false; $check_3 = false; $check_4 = false; $check_5 = false;
		if(ctype_digit($customer_code)) {
			$check_1 = true;
		}

		if(preg_match('/^[0-9]+$/', $customer_code)) {
			$check_2 = true;
		}

		if(is_numeric($customer_code)) {
			$check_3 = true;
		}

		if(filter_var($customer_code, FILTER_VALIDATE_INT) !== false) {
			$check_4 = true;
		}

		if (strspn($customer_code, '0123456789') == strlen($customer_code)) {
			$check_5 = true;
		}

		$is_validated = $check_1 && $check_2 && $check_3 && $check_4 && $check_5;
		return $is_validated;
	}

	public function transaction_que_check() {
		$json = array();
		
		//$this->load->model('account/shopkeeper_transaction');
		//$isExists = $this->model_account_shopkeeper_transaction->isExistsTransactionQue();
		
		$json['IsTransactionRunning'] = "FALSE";
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function sendTransactionToRabbitMQ() {
		$json = array();
		try {
			$this->quesend->sendMessage();
			$json['success'] = "Message Has been sent!";

		} catch (Exception $exp) {
			$json['error'] = $exp;
		}
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}