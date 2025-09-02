<?php
class ControllerCalculationsRankAndDistributionsBranch  extends Controller {
    public function index(&$route, &$args, $transaction_id) {
        $customer_id = $args[0]['customer_id'];
		
        $this->load->model('customer/customer');
        $this->load->model('company/club_bonus_fund');
        $this->load->model('company/club_member_tree');
        $this->load->model('company/club_level_deposit_chart');
        /*$customer_total_point = $this->model_customer_customer->getPointTotal($customer_id);

        if($customer_total_point >= 1000)
        {
            $rank_info = $this->model_customer_customer->getLastRankInfo($customer_id);
            if($rank_info['rank_id'] == 0) {
                //$is_jme = $this->model_customer_customer->IsJME($customer_id);
                //if($is_jme) {
                    //$new_rank_id = 1;
                    //$this->model_customer_customer->save_customer_rank($customer_id, $new_rank_id);
                //}
            } else if($rank_info['rank_id'] > 0) {
                if($rank_info['total_customer'] >= 4) {
                    $new_rank_id = $rank_info['rank_id'] + 1;
                    $this->model_customer_customer->save_customer_rank($customer_id, $new_rank_id);
                }
            }
        }*/
    }
}