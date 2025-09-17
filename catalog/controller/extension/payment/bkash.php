<?php

class ControllerExtensionPaymentBkash extends Controller
{
    var $BASE_URL;
    var $USER_NAME;
    var $PASSWORD;
    var $APP_KEY;
    var $APP_SECRECT_KEY;

    public function index(){
        $mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		} else {
			$data['mobile_session'] = 0;
		}

		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}

		if (!$this->customer->isLogged()) {
			if($mobile_session) {
				$this->session->data['redirect'] = $this->url->link('account/extension/payment/bkash', 'mobile_session=1', true);
				$this->response->redirect($this->url->link('account/login', 'mobile_session=1', true));
			} else {
				$this->session->data['redirect'] = $this->url->link('account/extension/payment/bkash', '', true);
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}

        $this->load->model('setting/setting');
        $this->load->model('account/shooper');

        $shooper_info = $this->model_account_shooper->getShooperByCustomerMapping($this->customer->getId());

        $ext_settings = $this->model_setting_setting->getSetting('payment_bkash');
        
        if($ext_settings['payment_bkash_transaction_mode'] == 0) {
            $this->BASE_URL = $ext_settings['payment_bkash_url_sandbox'];
            $this->USER_NAME = $ext_settings['payment_bkash_user_name_sandbox'];
            $this->PASSWORD = htmlspecialchars_decode($ext_settings['payment_bkash_password_sandbox']);
            $this->APP_KEY = $ext_settings['payment_bkash_app_key_sandbox'];
            $this->APP_SECRECT_KEY = $ext_settings['payment_bkash_app_secret_sandbox'];
        } else {
            $this->BASE_URL = $ext_settings['payment_bkash_url_live'];
            $this->USER_NAME = $ext_settings['payment_bkash_user_name_live'];
            $this->PASSWORD = htmlspecialchars_decode($ext_settings['payment_bkash_password_live']);
            $this->APP_KEY = $ext_settings['payment_bkash_app_key_live'];
            $this->APP_SECRECT_KEY = $ext_settings['payment_bkash_app_secret_live'];
        }

        //token verify
        $this->tokenGenerate();

        $auth = $this->session->data['bkash_token'];

        $payment_number = '#BTC'.str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);

        $callbackURL= 'https://beecombd.com/index.php?route=extension/payment/bkash/callbackResponse';

        $requestbody = array(
            'mode' => '0011',
            'amount' => $this->request->post['recharge_amount'],
            'currency' => 'BDT',
            'intent' => 'sale',
            'payerReference' => $shooper_info['mobile_number'],
            'merchantInvoiceNumber' => $payment_number,
            'callbackURL' => $callbackURL
        );

        $url = curl_init($this->BASE_URL.'/v1.2.0-beta/tokenized/checkout/create');
        $requestbodyJson = json_encode($requestbody);

        $header = array(
            'Content-Type:application/json',
            'Authorization:' . $auth,
            'X-APP-Key:'.$this->APP_KEY
        );

        curl_setopt($url, CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
        curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        $resultdata = curl_exec($url);
        $obj = json_decode($resultdata);
        $curl_error = curl_error($url);
        curl_close($url);

        if($curl_error != ""){
            echo '<pre>';
            print_r($curl_error);
            die();
        }

        $myfile = fopen("redirectbkash.txt", "a+");
        fwrite($myfile, print_r($obj, true) . PHP_EOL);
        fclose($myfile);

        header("Location: " . $obj->{'bkashURL'});
    }


    public function callbackResponse(){

        $this->load->language('account/shopkeeper_balance_recharge');

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/home')
        );

        $data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_shopkeeper_balance_recharge'),
			'href' => $this->url->link('account/shopkeeper_balance_recharge', '', true)
		);

        $data['heading_title'] = $this->language->get('heading_title');
        $data['heading_failed'] = $this->language->get('text_shopkeeper_balance_recharge_failed');
        $data['heading_success'] = $this->language->get('text_shopkeeper_balance_recharge_success');

        $data['button_continue'] = $this->language->get('button_continue');

        $this->language->load('extension/payment/bkash');

        $data['title'] = sprintf($this->language->get('heading_title'), $this->config->get('config_name'));

        if (!isset($this->request->server['HTTPS']) || ($this->request->server['HTTPS'] != 'on')) {
            $data['base'] = HTTP_SERVER;
        } else {
            $data['base'] = HTTPS_SERVER;
        }

        $data['language'] = $this->language->get('code');
        $data['direction'] = $this->language->get('direction');

        $data['text_response'] = $this->language->get('text_response');
        $data['text_success'] = $this->language->get('text_success');
        $data['text_success_wait'] = sprintf($this->language->get('text_success_wait'), $this->url->link('account/shopkeeper'));
        $data['text_failure'] = $this->language->get('text_failure');
        $data['text_failure_wait'] = sprintf($this->language->get('text_failure_wait'), $this->url->link('account/shopkeeper'));

        if(isset($this->request->get['status']) && $this->request->get['status'] == 'success') {
            $api_response_raw = $this->executePayment($this->request->get['paymentID']);

            $api_response = json_decode(json_encode($api_response_raw), true);

            if($api_response['statusCode'] == "0000") {

                $message = '';
                $message .= 'Payment Status = ' . $this->request->get['status'] . "\n";
                $message .= 'Bank txnid = ' . $api_response['trxID'] . "\n";
                
                $error='';
                $data['text_message'] = 'Your payment was successfully received';

                $data['continue'] = $this->url->link('account/shopkeeper', '', true);

                $data['column_left'] = $this->load->controller('common/column_left');
                $data['column_right'] = $this->load->controller('common/column_right');
                $data['content_top'] = $this->load->controller('common/content_top');
                $data['content_bottom'] = $this->load->controller('common/content_bottom');
                $data['footer'] = $this->load->controller('common/footer');
                $data['header'] = $this->load->controller('common/header');

                $this->response->setOutput($this->load->view('extension/payment/bkash_success', $data));

            } else {

                $data['text_message'] = 'Your payment is failed!';

                $data['continue'] = $this->url->link('account/shopkeeper', '', true);

                $data['column_left'] = $this->load->controller('common/column_left');
                $data['column_right'] = $this->load->controller('common/column_right');
                $data['content_top'] = $this->load->controller('common/content_top');
                $data['content_bottom'] = $this->load->controller('common/content_bottom');
                $data['footer'] = $this->load->controller('common/footer');
                $data['header'] = $this->load->controller('common/header');

                $data['continue'] = $this->url->link('account/shopkeeper','', true);
                $this->response->setOutput($this->load->view('extension/payment/bkash_failure', $data));
            }
        }
        else if(isset($this->request->get['status']) && ($this->request->get['status'] == 'failure' || $this->request->get['status'] == 'cancel')){

            $data['text_message'] = 'Your payment is failed!';

            $data['continue'] = $this->url->link('account/shopkeeper', '', true);

            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $data['continue'] = $this->url->link('account/shopkeeper','',true);
            $this->response->setOutput($this->load->view('extension/payment/bkash_failure', $data));

        } else {
            $data['text_message'] = 'Your payment is failed!';

            $data['continue'] = $this->url->link('account/shopkeeper', '', true);
            
            $data['continue'] = $this->url->link('account/order');
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['column_right'] = $this->load->controller('common/column_right');
            $data['content_top'] = $this->load->controller('common/content_top');
            $data['content_bottom'] = $this->load->controller('common/content_bottom');
            $data['footer'] = $this->load->controller('common/footer');
            $data['header'] = $this->load->controller('common/header');

            $data['continue'] = $this->url->link('account/shopkeeper','&payment=bkash',true);
            $this->response->setOutput($this->load->view('extension/payment/bkash_failure', $data));
        }
    }



    public function executePayment($paymentID){

        $paymentID = $paymentID;
        $auth = $this->session->data['bkash_token'];

        $post_token = array(
            'paymentID' => $paymentID
        );
        $url = curl_init($this->BASE_URL.'/v1.2.0-beta/tokenized/checkout/execute');
        $posttoken = json_encode($post_token);

        $header = array(
            'Content-Type:application/json',
            'Authorization:' . $auth,
            'X-APP-Key:'.$this->APP_KEY,
        );
        curl_setopt($url, CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url, CURLOPT_POSTFIELDS, $posttoken);
        curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        $resultdata = curl_exec($url);
        $curl_error = curl_error($url);
        curl_close($url);
        if($curl_error != ""){
            echo '<pre>';
            print_r($curl_error);
            die();
        }
        return json_decode($resultdata);
    }



    public function tokenGenerate(){

        $request_data = array(
            'app_key'=>$this->APP_KEY,
            'app_secret'=>$this->APP_SECRECT_KEY
	    );

        $url = curl_init($this->BASE_URL.'/v1.2.0-beta/tokenized/checkout/token/grant');
        $request_data_json=json_encode($request_data);
        $header = array(
                'Content-Type:application/json',
                'username:'.$this->USER_NAME,
                'password:'.$this->PASSWORD
        );

        $myfile = fopen("tokens.txt", "a+");
        fwrite($myfile, print_r($url, true) . PHP_EOL);
        fwrite($myfile, print_r($request_data_json, true) . PHP_EOL);
        fwrite($myfile, print_r($header, true) . PHP_EOL);
        fclose($myfile);

        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url,CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url,CURLOPT_POSTFIELDS, $request_data_json);
        curl_setopt($url,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
       // curl_exec($url);

        $content = curl_exec($url);
        $jsonResponse = json_decode($content, true);
        $curl_error = curl_error($url);
        curl_close($url);

        if($curl_error != ""){
            print_r($curl_error);
            unset($this->session->data['bkash_token']);
            die();
        }else{
            $this->session->data['bkash_token'] = $jsonResponse['id_token'];
        }
    }
}