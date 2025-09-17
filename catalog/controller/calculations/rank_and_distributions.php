<?php
class ControllerCalculationsRankAndDistributions  extends Controller {
    public function index(&$route, &$args, $transaction_id) {
        $customer_id = $args[1]['customer_code'];
		
        $this->load->model('account/customer');
        
        /*$customer_total_point = $this->model_account_customer->getPointTotal($customer_id);

        if($customer_total_point >= 1000)
        {
            $rank_info = $this->model_account_customer->getLastRankInfo($customer_id);
            
            if($rank_info['rank_id'] == 0) {
                $is_jme_exists = $this->model_account_customer->IsJMEExists($customer_id);
                
                if(!$is_jme_exists) {
                    //$is_jme = $this->model_account_customer->IsJME($customer_id);
                    //if($is_jme) {
                        //$new_rank_id = 1;
                        //$this->model_account_customer->save_customer_rank($customer_id, $new_rank_id);
                    //}
                }
            } else if($rank_info['rank_id'] > 0) {
                if($rank_info['total_customer'] >= 4) {
                    $new_rank_id = $rank_info['rank_id'] + 1;
                    //$this->model_account_customer->save_customer_rank($customer_id, $new_rank_id);
                }
            }
        }*/

    }
}