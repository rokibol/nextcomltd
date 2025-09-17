<?php
class ControllerCalculationsGenerationEarningDistributionBranch extends Controller {
	public function index(&$route, &$args) {
		$company_branch_id = $args[0]['company_branch_id'];
		$customer_id = $args[0]['customer_id'];
		$transaction_amount = $args[0]['transaction_amount'];
		
		$transaction_id = 0;
		$this->load->model('company/branch');
		$this->load->model('customer/customer');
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
		$this->load->model('calculations/thana_co_ordinator_income_record');
		$this->load->model('calculations/union_co_ordinator_income_record');
		$this->load->model('calculations/branch_income_record');
		$this->load->model('calculations/incentive_generation_income_record');
		$this->load->model('calculations/customer_point_earning_record');
		$this->load->model('calculations/branch_reference_income_record');
		$generation_limit = 30;
		$reverse_generation = $this->model_customer_customer->getCustomerReverseGeneration($customer_id, $generation_limit);
		
		$branch_info = $this->model_company_branch->getBranch($company_branch_id);
		
		$calculation_amount = 0;

		//Fixed Type Calculation
		$calculation_amount = $transaction_amount;
		
		$customer_point = $calculation_amount / 6;
		
		$each_distributed_amount = $calculation_amount / 6;

		$generation_distribution_chart = $this->model_customer_customer->getGenerationDistributionChart();

		$generation_counted = 0;

		$generation_amount = $each_distributed_amount * 2;

		$club_amount = $each_distributed_amount * 2.1;

		$company_amount = $each_distributed_amount * .9;

		//District Co-Ordinator changed to Co-Ordinator
		$co_ordinator_amount = $each_distributed_amount * .1;

		$official_amount = $each_distributed_amount * 1;

		//Start distributing 2 taka to the Generation.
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
						$data['shop_keeper_transaction_id'] = $transaction_id;
						$this->model_calculations_customer_generation_income_record->addCustomerGenerationIncomeRecord($data);


						$generation_counted += 1;

						break;
					}
				}
			}
		}

		if($generation_counted < 30)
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
				$this->model_calculations_company_generation_income_record->addCompanyGenerationIncomeRecord($data);
			}
		}

		//Start saving 5% (0.10) to Club Generation Income fund
		$club_generation_percent = 5;
		$club_income_amount = ($generation_amount * $club_generation_percent) / 100;
		$club_data = array();
		$club_data['income_amount'] = $club_income_amount;
		$this->model_calculations_club_generation_income_record->addClubGenerationIncomeRecord($club_data);

		//Distribute the Club Income to all club members.
		$club_members = $this->model_company_club_member_tree->GetClubMemberList();
		if(is_array($club_members) && count($club_members) > 0) {
			$total_club_members = count($club_members);
			$club_members_distributed_amount = $club_income_amount / $total_club_members;
			$tracking_number = rand(1000000, 99999999);	
			foreach($club_members as $club_member) {
				$income_data = array(
					'customer_id' => $club_member['customer_id'],
					'income_amount' => $club_members_distributed_amount,
					'tracking_number' => $tracking_number
				);
				$this->model_company_club_member_tree->addClubIncomeForCustomer($income_data);
			}
			$this->model_company_club_member_tree->addClubIncomeForCustomerFromSource($tracking_number);
			$this->model_company_club_member_tree->deleteClubIncomeForCustomerSourceTracked($tracking_number);
		}

		//Start saving 1%(0.02) to Incentive Income fund
		$incentive_generation_percent = 1;
		$incentive_income_amount = ($generation_amount * $incentive_generation_percent) / 100;
		$incentive_data = array();
		$incentive_data['income_amount'] = $incentive_income_amount;
		$this->model_calculations_incentive_generation_income_record->addIncentiveGenerationIncomeRecord($incentive_data);
		//End of the 2 taka calculation of Generation Income
		

		//Start Saving 1 taka to company income fund
		$company_income_data = array();
		$company_income_data['income_amount'] = $company_amount;
		$this->model_calculations_company_income_record->addCompanyIncomeRecord($company_income_data);
		

		//Start Saving 2 taka to Club Bonus income fund
		$club_bonus_income_data = array();
		$club_bonus_income_data['income_amount'] = $club_amount;
		$this->model_calculations_club_bonus_income_record->addClubBonusIncomeRecord($club_bonus_income_data);
		

		//Start calculation 1 taka distribution

		//Start Saving 0.54 taka to Royalty Income Fund
		$royalty_amount = 0.54;

		$total_used_royalty = 0.00;
		$ranks = $this->model_customer_customer->get_ranks();

		foreach($ranks as $rank) {
			$rank_id = $rank['rank_id'];
			$rank_code = $rank['rank_code'];
			$rank_value = $rank['rank_value'];
			$rank_customers = $this->model_customer_customer->getCustomersByRank($rank_id);
			if(count($rank_customers) > 0) {
				$rank_income_amount = ($official_amount * ($rank_value * 100)) / 100;
				$total_used_royalty += $rank_value;
				$each_customer_royalty_income = $rank_income_amount / count($rank_customers);
				foreach($rank_customers as $each_rank_customer) {
					$data = array(
						'customer_id' => $each_rank_customer['customer_id'],
						'income_amount' => $each_customer_royalty_income
					);
					$this->model_customer_customer->save_customer_royalty_income($data);
				}
			}
		}
		
		$royalty_income_data = array();
		$royalty_income_data['income_amount'] = ($official_amount * (($royalty_amount - $total_used_royalty) * 100)) / 100;
		$this->model_calculations_royalty_income_record->addRoyaltyIncomeRecord($royalty_income_data);


		//Start saving 0.08 taka to Central Co-Ordinator Income fund
		$central_co_ordination_income_data = array();
		$central_co_ordinator_income_amount = ($official_amount * 8) / 100;
		$central_co_ordination_income_data['income_amount'] = $central_co_ordinator_income_amount;
		$this->model_calculations_central_co_ordinator_income_record->addCentralCoOrdinatorIncomeRecord($central_co_ordination_income_data);

		$centralCoOrdinators = $this->model_calculations_central_co_ordinator_income_record->getCentralCoOrdinators();
		if(COUNT($centralCoOrdinators) > 0)
		{
			$each_central_co_ordinator_income_amount = $central_co_ordinator_income_amount / COUNT($centralCoOrdinators);
			foreach($centralCoOrdinators as $cco) {
				//Insert distributted central co-ordinator income
				$data = array();
				$data['co_ordinator_id'] = $cco['co_ordinator_id'];
				$data['income_amount'] = $each_central_co_ordinator_income_amount;

				$this->model_calculations_central_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_Central($data);
			}
		}

		//Start saving 0.01 taka to Division Co-Ordinator Income fund
		/*$division_co_ordinator_income_data = array();
		$division_co_ordinator_income_data['income_amount'] = $divisional_co_ordinator_income_amount = ($official_amount * 1) / 100;
		$this->model_calculations_divisional_co_ordinator_income_record->addDivisionalCoOrdinatorIncomeRecord($division_co_ordinator_income_data);

		$divisionalCoOrdinators = $this->model_calculations_divisional_co_ordinator_income_record->getDivisionalCoOrdinators();
		if(COUNT($divisionalCoOrdinators) > 0)
		{
			$each_divisional_co_ordinator_income_amount = $divisional_co_ordinator_income_amount / COUNT($divisionalCoOrdinators);
			foreach($divisionalCoOrdinators as $co) {
				//Insert distributted divisional co-ordinator income
				$data = array();
				$data['co_ordinator_id'] = $co['co_ordinator_id'];
				$data['income_amount'] = $each_divisional_co_ordinator_income_amount;

				$this->model_calculations_divisional_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_Division($data);
			}
		}*/

		//Start saving 0.03 taka to District Co-Ordinator Income fund
		$district_co_ordinator_income_data = array();
		$district_co_ordinator_income_data['income_amount'] = $co_ordinator_amount;
		$this->model_calculations_district_co_ordinator_income_record->addDistrictCoOrdinatorIncomeRecord($district_co_ordinator_income_data);

		$districtCoOrdinators = $this->model_calculations_district_co_ordinator_income_record->getDistrictCoOrdinators();
		if(COUNT($districtCoOrdinators) > 0)
		{
			$each_district_co_ordinator_income_amount = $co_ordinator_amount / COUNT($districtCoOrdinators);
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

		//Start saving 0.10 taka to Thana/Pourashava Co-ordinator Income fund
		/*$thana_co_ordinator_income_data = array();
		$thana_co_ordinator_income_data['income_amount'] = $thana_co_ordinator_income_amount = ($official_amount * 10) / 100;
		$this->model_calculations_thana_co_ordinator_income_record->addThanaCoOrdinatorIncomeRecord($thana_co_ordinator_income_data);

		$thanaCoOrdinators = $this->model_calculations_thana_co_ordinator_income_record->getThanaCoOrdinators();
		if(COUNT($thanaCoOrdinators) > 0) {
			$each_thana_co_ordinator_income_amount = $thana_co_ordinator_income_amount / COUNT($thanaCoOrdinators);
			foreach($thanaCoOrdinators as $co) {
				//Insert distributted thana co-ordinator income
				$data = array();
				$data['co_ordinator_id'] = $co['co_ordinator_id'];
				$data['income_amount'] = $each_thana_co_ordinator_income_amount;

				$this->model_calculations_thana_co_ordinator_income_record->addCoOrdinatorIncomeDistribution_Thana($data);
			}
		}*/

		//Start Saving 0.20 taka to Union/Word Co-Ordinator Income fund
		$union_co_ordinator_income_data = array();
		$union_co_ordinator_income_data['income_amount'] = ($official_amount * 20) / 100;
		$this->model_calculations_union_co_ordinator_income_record->addUnionCoOrdinatorIncomeRecord($union_co_ordinator_income_data);

		//Start Saving 0.07 taka to Branch Income Fund
		$branch_income_data = array();
		$branch_income_data['income_amount'] = ($official_amount * 7) / 100;
		$branch_income_data['branch_id'] = $company_branch_id;
		$this->model_calculations_branch_income_record->addBranchIncomeRecord($branch_income_data);

		//Start saving 0.02 taka to Branch Reference Income fund
		if(isset($branch_info['reference_customer_id'])) {
			$reference_customer_id = (int)$branch_info['reference_customer_id'];
			if($reference_customer_id > 0) {
				$branch_reference_income_data = array();
				$branch_reference_income_data['reference_customer_id'] = $reference_customer_id;
				$branch_reference_income_data['transaction_id'] = 0;
				$branch_reference_income_data['income_amount'] = ($official_amount * 2) / 100;
				$this->model_calculations_branch_reference_income_record->addBranchReferenceIncomeRecord($branch_reference_income_data);
			}
		}

		if(isset($branch_info['introducer_customer_id'])) {
			$introducer_customer_id = $branch_info['introducer_customer_id'];
			$introducer_reverse_generation = $this->model_customer_customer->getCustomerReverseGeneration($introducer_customer_id, $generation_limit);

			$introducer_customer_generation_amount = ($official_amount * 1) / 100;

			//Start distributing 0.01 taka to the Generation.
			foreach($generation_distribution_chart as $distribution_chart)
			{
				foreach($introducer_reverse_generation as $generation)
				{
					if($generation['level'] > 0)
					{
						if($distribution_chart['generation_number'] == $generation['level'])
						{
							$distribution_percent = $distribution_chart['percent'];

							$income_amount = ($introducer_customer_generation_amount * $distribution_percent) / 100;

							$data = array();
							$data['customer_id'] = $generation['customer_id'];
							$data['income_amount'] = $income_amount;
							$data['child_customer_id'] = $introducer_customer_id;
							$data['shop_keeper_transaction_id'] = 0;
							$this->model_calculations_customer_generation_income_record->addCustomerGenerationIncomeRecord($data);

							$generation_counted += 1;

							break;
						}
					}
				}
			}

			if($generation_counted < 30)
			{
				//Start remaining generation income saving to the company generation income.
				for($index = $generation_counted; $index < count($generation_distribution_chart); $index++)
				{
					$distribution_percent = $generation_distribution_chart[$index]['percent'];
					$income_amount = ($introducer_customer_generation_amount * $distribution_percent) / 100;
					$generation_level = $generation_distribution_chart[$index]['generation_number'];

					$data = array();
					$data['customer_id'] = $introducer_customer_id;
					$data['generation_level'] = $generation_level;
					$data['income_amount'] = $income_amount;
					$this->model_calculations_company_generation_income_record->addCompanyGenerationIncomeRecord($data);
				}
			}
		}
	}
}
