<?php
class ControllerCalculationsGenerationEarningDistribution extends Controller {
	public function index(&$route, &$args, $shop_keeper_transaction_id) {
		
		$shooper_customer_id = $args[0];
		$customer_id = $args[1]['customer_code'];
		$shopper_id = $args[1]['shopper_id'];
		$transaction_amount = $args[1]['calculation_amount'];

		$this->load->model('account/customer');
		$this->load->model('account/shooper');
		$this->load->model('company/club_member_tree');
		$this->load->model('calculations/company_income_record');
		$this->load->model('calculations/company_generation_income_record');
		$this->load->model('calculations/club_bonus_income_record');
		$this->load->model('calculations/customer_generation_income_record');
		$this->load->model('calculations/club_generation_income_record');
		$this->load->model('calculations/royalty_income_record');
		$this->load->model('calculations/central_co_ordinator_income_record');
		$this->load->model('calculations/divisional_co_ordinator_income_record');
		$this->load->model('calculations/district_co_ordinator_income_record');
		$this->load->model('calculations/shopper_introducer_income_record');
		$this->load->model('calculations/shopper_customer_income_record');
		
		$generation_limit = 10;
		$reverse_generation = $this->model_account_customer->getCustomerReverseGeneration($customer_id, $generation_limit);

		//$shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($shooper_customer_id);
		$shooper_info = $this->model_account_shooper->getShooper($shopper_id);
		

		if($shooper_info)
		{
			$calculation_type_id = $shooper_info['calculation_type_id'];
			$calculation_amount = 0;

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
			
			$generation_distribution_chart = $this->model_account_customer->getGenerationDistributionChart();

			$each_distributed_amount = $calculation_amount / 5;

			$generation_amount = $each_distributed_amount * 1.6; //Team

			$club_amount = $each_distributed_amount * 1.5; //Community Bonus

			$company_amount = $each_distributed_amount * .7;

			$after_death_benefit = $each_distributed_amount * .05;

			$social_development = $each_distributed_amount * .05;

			$super_shop_development = $each_distributed_amount * .15;

			$company_own_building = $each_distributed_amount * .15;

			$trainning_department = $each_distributed_amount * .05;

			$management = $each_distributed_amount * .15;

			$company_amount_for_engineer = $each_distributed_amount * .1;

			$official_amount = $each_distributed_amount * 1; //Royalty

			//Community Income
			//Agent Income
			//Shop Income
			//Bold Community Guardian
			//Bold Community Officer
			//Agent Reffer
			//Shop Reffer
			$others_for_community = $each_distributed_amount * .2;  //Others 0.20

			$generation_counted = 0;

			//Start Saving 2 taka to Community Bonus income fund
			$club_bonus_income_data = array();
			$club_bonus_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$club_bonus_income_data['income_amount'] = $club_amount;
			$this->model_calculations_club_bonus_income_record->addClubBonusIncomeRecord($club_bonus_income_data);
			/*******************************************************************/

			//Start distributing 1.6 taka to the Generation.
			foreach($generation_distribution_chart as $distribution_chart)
			{
				foreach($reverse_generation as $generation)
				{
					if($generation['level'] > 0)
					{
						if($distribution_chart['generation_number'] == $generation['level'])
						{
							$distribution_percent = $distribution_chart['percent'];

							$income_amount = ($generation_amount * $distribution_percent) / 100;

							$data = array();
							$data['customer_id'] = $generation['customer_id'];
							$data['income_amount'] = $income_amount;
							$data['child_customer_id'] = $customer_id;
							$data['transaction_id'] = $shop_keeper_transaction_id;
							$this->model_calculations_customer_generation_income_record->addCustomerGenerationIncomeRecord($data);

							$generation_counted += 1;

							break;
						}
					}
				}
			}

			if($generation_counted < 10)
			{
				//Start remaining generation income saving to the company generation income.
				for($index = $generation_counted; $index < count($generation_distribution_chart); $index++)
				{
					$distribution_percent = $generation_distribution_chart[$index]['percent'];
					$income_amount = ($generation_amount * $distribution_percent) / 100;
					$generation_level = $generation_distribution_chart[$index]['generation_number'];

					$data = array();
					$data['customer_id'] = $customer_id;
					$data['generation_level'] = $generation_level;
					$data['income_amount'] = $income_amount;
					$data['transaction_id'] = $shop_keeper_transaction_id;
					$this->model_calculations_company_generation_income_record->addCompanyGenerationIncomeRecord($data);
				}
			}

			//Saving Customer Royalty Income
			$ranks = $this->model_account_customer->get_ranks();
			foreach($ranks as $rank) {
				$this->model_account_customer->save_customer_royalty_income_bulk($official_amount, $rank['rank_id']);
			}

			//Company Income Funding
			//Start Saving 1 taka to company income fund
			$company_income_data = array();
			$company_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$company_income_data['income_amount'] = $company_amount;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewise($company_income_data);

			//After Death Benefit
			$after_death_benefit_income_data = array();
			$after_death_benefit_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$after_death_benefit_income_data['income_amount'] = $after_death_benefit;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseAfterDeathBenefit($after_death_benefit_income_data);

			//Social Development
			$social_development_income_data = array();
			$social_development_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$social_development_income_data['income_amount'] = $social_development;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseSocialDevelopment($social_development_income_data);

			//Super Shop Development
			$super_shop_development_income_data = array();
			$super_shop_development_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$super_shop_development_income_data['income_amount'] = $super_shop_development;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseSuperShopDevelopment($super_shop_development_income_data);

			//Company Own Building
			$company_own_building_income_data = array();
			$company_own_building_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$company_own_building_income_data['income_amount'] = $company_own_building;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseCompanyOwnBuilding($company_own_building_income_data);

			//Trainning Department
			$trainning_department_income_data = array();
			$trainning_department_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$trainning_department_income_data['income_amount'] = $trainning_department;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseTrainningDepartment($trainning_department_income_data);

			//Management
			$management_income_data = array();
			$management_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$management_income_data['income_amount'] = $management;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseManagement($management_income_data);

			//Engineer
			$company_eng_income_data = array();
			$company_eng_income_data['transaction_id'] = $shop_keeper_transaction_id;
			$company_eng_income_data['income_amount'] = $company_amount_for_engineer;
			$this->model_calculations_company_income_record->addCompanyIncomeRecordDatewiseForEngineer($company_eng_income_data);

			//Community Income
			$community_income_percent = 20; //Community income 20% (percent) from 0.20
			$club_income_amount = ($others_for_community * $community_income_percent) / 100;
			$total_club_members = $this->model_company_club_member_tree->GetClubMemberCount();
			if($total_club_members > 0) {
				$club_members_distributed_amount = $club_income_amount / $total_club_members;
				$this->model_company_club_member_tree->addClubIncomeForCustomerBulk($club_members_distributed_amount);
			}

			$shop_income_percent = 20; //Shop Income 20% (Percent) from 0.20
			//These Shop Inocme data will store in addShopKeeperTransactionMethod

			//Bold Community Guardian Income
			$bold_community_guardian_income_percent = 25; //Bold community guardian income 25% (Percent) from 0.20
			$bold_community_guardian_income = ($others_for_community * $bold_community_guardian_income_percent) / 100;

			$centralCoOrdinators = $this->model_calculations_central_co_ordinator_income_record->getCentralCoOrdinators();
			if(COUNT($centralCoOrdinators) > 0)
			{
    			$each_central_co_ordinator_income_amount = $bold_community_guardian_income / COUNT($centralCoOrdinators);
    			foreach($centralCoOrdinators as $cco) {
    				//Insert distributted central co-ordinator income
    				$data = array();
    				$data['co_ordinator_id'] = $cco['co_ordinator_id'];
    				$data['income_amount'] = $each_central_co_ordinator_income_amount;
    
    				$this->model_calculations_central_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_Central($data);
    			}
			}

			//Bold Community Officer Income
			$bold_community_officer_income_percent = 25; //Bold community guardian income 25% (Percent) from 0.20
			$bold_community_officer_income = ($others_for_community * $bold_community_officer_income_percent) / 100;

			$districtCoOrdinators = $this->model_calculations_district_co_ordinator_income_record->getDistrictCoOrdinators();
			if(COUNT($districtCoOrdinators) > 0)
			{
    			$each_district_co_ordinator_income_amount = $bold_community_officer_income / COUNT($districtCoOrdinators);
				$tracking_number = rand(1000000, 99999999);
    			foreach($districtCoOrdinators as $co) {
    				//Insert distributted divisional co-ordinator income
    				$data = array();
    				$data['co_ordinator_id'] = $co['co_ordinator_id'];
    				$data['income_amount'] = $each_district_co_ordinator_income_amount;
					$data['tracking_number'] = $tracking_number;
    				$this->model_calculations_district_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_District($data);
    			}
				$this->model_calculations_district_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_DistrictFromSource($tracking_number);
				$this->model_calculations_district_co_ordinator_income_record->deleteCoOrdinatorIncomeDistribution_DistrictSourceTracked($tracking_number);
			}


			//Shopper Refferer income
			$bold_community_shop_referrer_income_percent = 10; //Bold community agent referrer income 10% (Percent) from 0.20
			$bold_community_shop_referrer_income = ($others_for_community * $bold_community_shop_referrer_income_percent) / 100;

			if(isset($shooper_info['introducer_customer_id'])) {
				$introducer_customer_id = (int)$shooper_info['introducer_customer_id'];
				if($introducer_customer_id > 0) {
					$shopper_introducer_income_data = array();
					$shopper_introducer_income_data['introducer_customer_id'] = $introducer_customer_id;
					$shopper_introducer_income_data['transaction_id'] = $shop_keeper_transaction_id;
					$shopper_introducer_income_data['income_amount'] = $bold_community_shop_referrer_income;
					$this->model_calculations_shopper_introducer_income_record->addShopperIntroducerIncomeRecord($shopper_introducer_income_data);
				}
			}
		}
	}
}
