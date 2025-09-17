<?php
class ControllerCompanyBranch extends Controller {
	public function autocomplete() {
		$json = array();
		
		$this->load->model('company/branch');

		if (isset($this->request->post['filter_branch_name'])) {
			$filter_branch_name = $this->request->post['filter_branch_name'];
		} else {
			$filter_branch_name = '';
		}

		$filter_data = array(
			'filter_branch_name' => $filter_branch_name
		);
		
		$results = $this->model_company_branch->getBranches();

		foreach ($results as $result) {
			$json[] = array(
				'branch_id' => $result['branch_id'],
				'branch_name'       => strip_tags(html_entity_decode($result['branch_name'], ENT_QUOTES, 'UTF-8'))
			);
		}
		
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
