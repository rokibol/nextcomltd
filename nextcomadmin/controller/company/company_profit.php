<?php
class ControllerCompanyCompanyProfit extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('company/company_profit');
		
		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('company/company_profit', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['income_history_link'] = $this->url->link('company/company_profit_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link'] = $this->url->link('company/company_profit_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_one_percent'] = $this->url->link('company/company_profit_one_percent_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_one_percent'] = $this->url->link('company/company_profit_one_percent_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_after_death_benefit'] = $this->url->link('company/company_profit_after_death_benefit_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_after_death_benefit'] = $this->url->link('company/company_profit_after_death_benefit_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_social_development'] = $this->url->link('company/company_profit_social_development_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_social_development'] = $this->url->link('company/company_profit_social_development_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_super_shop_development'] = $this->url->link('company/company_profit_super_shop_development_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_super_shop_development'] = $this->url->link('company/company_profit_super_shop_development_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_own_building'] = $this->url->link('company/company_profit_own_building_development_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_own_building'] = $this->url->link('company/company_profit_own_building_development_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_training_department'] = $this->url->link('company/company_profit_training_department_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_training_department'] = $this->url->link('company/company_profit_training_department_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['income_history_link_management'] = $this->url->link('company/company_profit_management_income_history', 'user_token=' . $this->session->data['user_token'], true);
		$data['withdraw_history_link_management'] = $this->url->link('company/company_profit_management_withdraw_history', 'user_token=' . $this->session->data['user_token'], true);

		$data['user_token'] = $this->session->data['user_token'];

		$user_group_id = $this->user->getGroupId();

		$data['one_withdraw_user_permission'] = $user_group_id < 2 ? 1 : 0;

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('company/company_profit', $data));
	}

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/dashboard/company_profit')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	public function company_profit_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit');

		$balance = $this->model_company_company_profit->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_one_percent_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_one_percent');

		$balance = $this->model_company_company_profit_one_percent->getBalance();
		
		$json['balance'] = 0;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_after_death_benefit_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_after_death_benefit');

		$balance = $this->model_company_company_profit_after_death_benefit->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_social_development_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_social_development');

		$balance = $this->model_company_company_profit_social_development->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_super_shop_development_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_super_shop_development');

		$balance = $this->model_company_company_profit_super_shop_development->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_company_own_building_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_company_own_building');

		$balance = $this->model_company_company_profit_company_own_building->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_training_department_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_training_department');

		$balance = $this->model_company_company_profit_training_department->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function company_profit_management_get_update()
	{
		$json = array();

		$company_profit_user_id = $this->user->getId();

		$this->load->model('company/company_profit_management');

		$balance = $this->model_company_company_profit_management->getBalance();
		
		$json['balance'] = $balance;

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit');
		
		$balance = $this->model_company_company_profit->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_one_percent_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_one_percent');
		
		$balance = $this->model_company_company_profit_one_percent->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_one_percent->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_after_death_benefit_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_after_death_benefit');
		
		$balance = $this->model_company_company_profit_after_death_benefit->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_after_death_benefit->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_social_development_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_social_development');
		
		$balance = $this->model_company_company_profit_social_development->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_social_development->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_supershop_development_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_supershop_development');
		
		$balance = $this->model_company_company_profit_supershop_development->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_supershop_development->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_own_building_development_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_own_building');
		
		$balance = $this->model_company_company_profit_own_building->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_own_building->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_training_department_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_training_department');
		
		$balance = $this->model_company_company_profit_training_department->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_training_department->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	function withdraw_profit_management_from_company()
	{
		$json = array();

		$withdraw_amount = $this->request->post['withdraw_amount'];
		$company_user_id = $this->user->getId();

		$balance = 0;

		$this->load->model('company/company_profit_management');
		
		$balance = $this->model_company_company_profit_management->getBalance();

		if($withdraw_amount > $balance)
		{
			$json['error'] = 'Invalid Amount!';
		}
		else
		{
			$data = array();
			
			$data['withdraw_amount'] = $withdraw_amount;
			$data['withdraw_by'] = $company_user_id;

			$this->model_company_company_profit_management->addWithdrawAmountFromCompany($data);

			$json['success'] = 'Success';

			$json['New_Balance'] = ROUND($balance - $withdraw_amount, 2);
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
