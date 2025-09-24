<?php
class ControllerAccountLogin extends Controller {
	private $error = array();

	public function index() {
		$mobile_session = $this->request->get['mobile_session'];
		if($mobile_session) {
			$data['mobile_session'] = 1;
		}

		$this->load->model('account/customer');

		// Login override for admin users
		if (!empty($this->request->get['token'])) {
			$this->customer->logout();
			$this->cart->clear();

			unset($this->session->data['order_id']);
			unset($this->session->data['payment_address']);
			unset($this->session->data['payment_method']);
			unset($this->session->data['payment_methods']);
			unset($this->session->data['shipping_address']);
			unset($this->session->data['shipping_method']);
			unset($this->session->data['shipping_methods']);
			unset($this->session->data['comment']);
			unset($this->session->data['coupon']);
			unset($this->session->data['reward']);
			unset($this->session->data['voucher']);
			unset($this->session->data['vouchers']);

			$customer_info = $this->model_account_customer->getCustomerByToken($this->request->get['token']);

			if ($customer_info && $this->customer->login($customer_info['email'], '', true)) {
				// Default Addresses
				$this->load->model('account/address');

				if ($this->config->get('config_tax_customer') == 'payment') {
					$this->session->data['payment_address'] = $this->model_account_address->getAddress($this->customer->getAddressId());
				}

				if ($this->config->get('config_tax_customer') == 'shipping') {
					$this->session->data['shipping_address'] = $this->model_account_address->getAddress($this->customer->getAddressId());
				}

				if(!empty($this->request->get['redirect']) && $this->request->get['redirect'] == 'balance') {
					if($mobile_session) {
						$this->response->redirect($this->url->link('account/balance', 'mobile_session=1', true));
					} else {
						$this->response->redirect($this->url->link('account/balance', '', true));
					}
				} else {
					if($mobile_session) {
						$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
					} else {
						$this->response->redirect($this->url->link('account/account', '', true));
					}
				}
			}
		}

		if ($this->customer->isLogged()) {
			if(!empty($this->request->get['redirect']) && $this->request->get['redirect'] == 'balance') {
				if($mobile_session) {
					$this->response->redirect($this->url->link('account/balance', 'mobile_session=1', true));
				} else {
					$this->response->redirect($this->url->link('account/balance', '', true));
				}
			} else {
				if($mobile_session) {
					$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
				} else {
					$this->response->redirect($this->url->link('account/account', '', true));
				}
			}
		}

		$this->load->language('account/login');

		$this->document->setTitle($this->language->get('heading_title'));
		
		$this->load->model('tool/image');

		//$event_image = $this->model_tool_image->resize('event/WhatsApp_Image_2024_03_20_at_19_28_24_c91b7211.jpg', 600, 400);

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			// Unset guest
			unset($this->session->data['guest']);

			// Default Shipping Address
			$this->load->model('account/address');

			if ($this->config->get('config_tax_customer') == 'payment') {
				$this->session->data['payment_address'] = $this->model_account_address->getAddress($this->customer->getAddressId());
			}

			if ($this->config->get('config_tax_customer') == 'shipping') {
				$this->session->data['shipping_address'] = $this->model_account_address->getAddress($this->customer->getAddressId());
			}

			// Wishlist
			if (isset($this->session->data['wishlist']) && is_array($this->session->data['wishlist'])) {
				$this->load->model('account/wishlist');

				foreach ($this->session->data['wishlist'] as $key => $product_id) {
					$this->model_account_wishlist->addWishlist($product_id);

					unset($this->session->data['wishlist'][$key]);
				}
			}

			if (isset($this->request->post['redirect']) && $this->request->post['redirect'] != $this->url->link('account/logout', '', true) && (strpos($this->request->post['redirect'], $this->config->get('config_url')) !== false || strpos($this->request->post['redirect'], $this->config->get('config_ssl')) !== false)) {
				$this->response->redirect(str_replace('&amp;', '&', $this->request->post['redirect']));
			} else {
				if($mobile_session) {
					$this->response->redirect($this->url->link('account/account', 'mobile_session=1', true));
				} else {
					$this->response->redirect($this->url->link('account/account', '', true));
				}
			}
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_account'),
			'href' => $this->url->link('account/account', '', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_login'),
			'href' => $this->url->link('account/login', '', true)
		);

		if (isset($this->session->data['error'])) {
			$data['error_warning'] = $this->session->data['error'];

			unset($this->session->data['error']);
		} elseif (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		if($mobile_session) {
			$data['action'] = $this->url->link('account/login', 'mobile_session=1', true);
		} else {
			$data['action'] = $this->url->link('account/login', '', true);
		}
		$data['register'] = $this->url->link('account/register', '', true);
		$data['shooper'] = $this->url->link('account/shooper', '', true);
		$data['forgotten'] = $this->url->link('account/forgotten', '', true);

		//$data['btc_event_image'] = HTTPS_CATALOG . 'image/event/WhatsApp_Image_2024_03_20_at_19_28_24_c91b7211.jpg';

		// Added strpos check to pass McAfee PCI compliance test (http://forum.opencart.com/viewtopic.php?f=10&t=12043&p=151494#p151295)
		if (isset($this->request->post['redirect']) && (strpos($this->request->post['redirect'], $this->config->get('config_url')) !== false || strpos($this->request->post['redirect'], $this->config->get('config_ssl')) !== false)) {
			$data['redirect'] = $this->request->post['redirect'];
		} elseif (isset($this->session->data['redirect'])) {
			$data['redirect'] = $this->session->data['redirect'];

			unset($this->session->data['redirect']);
		} else {
			$data['redirect'] = '';
		}

		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}

		if (isset($this->request->post['email'])) {
			$data['email'] = $this->request->post['email'];
		} else {
			$data['email'] = '';
		}

		if (isset($this->request->post['password'])) {
			$data['password'] = $this->request->post['password'];
		} else {
			$data['password'] = '';
		}

		$data['mainstatus'] = $this->config->get('beetc_sms_status');
		$data['beetc_sms_loginbtnstatus'] = $this->config->get('beetc_sms_loginbtnstatus');

		$tmdsmsotplogin = $this->config->get('beetc_sms_loginotp');

		if($tmdsmsotplogin){
			$data['entry_loginotp'] = $tmdsmsotplogin[$this->config->get('config_language_id')]['loginbtntext'];
		} else {
			$data['entry_loginotp'] = $this->language->get('entry_loginotp');
		}

		$data['beetc_otplogin'] = $this->load->controller('extension/beetcsms/beetc_otplogin');
		
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		if(!$mobile_session) {
			$data['footer'] = $this->load->controller('common/footer');
		}
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('account/login', $data));
	}

	protected function validate() {
		// Check how many login attempts have been made.
		$login_user_name_value = $this->request->post['email'];

		if (!filter_var($login_user_name_value, FILTER_VALIDATE_EMAIL)) {
			$login_user_name_value = $login_user_name_value . '@gmail.com';
		}
		
		$login_info = $this->model_account_customer->getLoginAttempts($login_user_name_value);

		if ($login_info && ($login_info['total'] >= $this->config->get('config_login_attempts')) && strtotime('-1 hour') < strtotime($login_info['date_modified'])) {
			$this->error['warning'] = $this->language->get('error_attempts');
		}

		// Check if customer has been approved.
		$customer_info = $this->model_account_customer->getCustomerByEmail($login_user_name_value);

		if ($customer_info && !$customer_info['status']) {
			$this->error['warning'] = $this->language->get('error_approved');
		}

		if (!$this->error) {
			if (!$this->customer->login($login_user_name_value, $this->request->post['password'])) {
				$this->error['warning'] = $this->language->get('error_login');

				$this->model_account_customer->addLoginAttempt($login_user_name_value);
			} else {
				$this->model_account_customer->deleteLoginAttempts($login_user_name_value);
			}
		}

		return !$this->error;
	}

	public function customer_login() {
		$json = array();
		$this->load->model('account/customer');
		$this->load->language('account/login');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			// Unset guest
			unset($this->session->data['guest']);

			// Default Shipping Address
			$this->load->model('account/address');

			if (isset($this->request->post['redirect']) && $this->request->post['redirect'] != $this->url->link('account/logout', '', true) && (strpos($this->request->post['redirect'], $this->config->get('config_url')) !== false || strpos($this->request->post['redirect'], $this->config->get('config_ssl')) !== false)) {
				$json['redirect'] = str_replace('&amp;', '&', $this->request->post['redirect']);
			} else {
				$json['redirect'] = $this->url->link('account/account', '', true);
			}
		} else {
			$json['error'] = $this->error;
			$json['redirect'] = '';
		}

		$this->response->addHeader('Content-type: text/json');
		$this->response->addHeader('Content-Type: application/json');
		$this->response->addHeader('Access-Control-Allow-Origin: *');
		$this->response->setOutput(json_encode($json));
	}
}
