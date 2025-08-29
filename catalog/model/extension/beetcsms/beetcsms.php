<?php
class ModelExtensionbeetcsmsbeetcSms extends Model {

	public function sendSms($data){
		$beetcsmsurl = $this->config->get('beetc_sms_url');
		$beetcsmsstatus =  $this->config->get('beetc_sms_status');
		$method =  $this->config->get('beetc_sms_method');
		
		if(!empty($data['message']) && $beetcsmsstatus == 1 && $method != '') {
			$ch = curl_init( $beetcsmsurl );
			$api_token =  $this->config->get('beetc_sms_secretkey');
			$sid =  $this->config->get('beetc_sms_key');
			# Setup request to send json via POST.
			$sms_json_data = [
				'api_key' => $api_token,
				'type' => 'text',
				'contacts' =>$data['telephone'],
				'senderid' => $sid,
				'msg' => $data['message']
			];
			$sms_json_data_encoded = json_encode( $sms_json_data );
			curl_setopt( $ch, CURLOPT_POSTFIELDS, $sms_json_data_encoded );
			curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
			# Return response instead of printing.
			curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
			$ssl = $this->config->get('beetc_sms_ssl'); 
			if($ssl == 1){
				curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, 3);
			}
			# Send request.
			$result = curl_exec($ch);
			curl_close($ch);

			$this->db->query("INSERT INTO " . DB_PREFIX . "sms_log (mobile_number, sms_details, date_added) VALUES ('".$this->db->escape($data['telephone'])."', '".$this->db->escape($data['message'])."', NOW())");
			
			# Print response.
			$debug=$this->config->get('beetc_sms_debug'); 
			if($debug == 1){
				$this->log->write('Mobile No:-'.$data['telephone'].' Message:-'.$data['message'].' Encoded:-'.$sms_json_data_encoded.' Result:-'.$result);
			}
		}

	}
}
