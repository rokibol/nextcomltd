<?php
class ControllerCommonColumnLeft extends Controller {
	public function index() {
		if (isset($this->request->get['user_token']) && isset($this->session->data['user_token']) && ($this->request->get['user_token'] == $this->session->data['user_token'])) {
			$this->load->language('common/column_left');

			// Create a 3 level menu array
			// Level 2 can not have children

			// Menu
			$data['menus'][] = array(
				'id'       => 'menu-dashboard',
				'icon'	   => 'fa-dashboard',
				'name'	   => $this->language->get('text_dashboard'),
				'href'     => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
				'children' => array()
			);

			// Company
			$company = array();

			if ($this->user->hasPermission('access', 'company/area_zone')) {
				$company[] = array(
					'name'	   => $this->language->get('text_area_zone'),
					'href'     => $this->url->link('company/area_zone', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/branch')) {
				$company[] = array(
					'name'	   => $this->language->get('text_branch'),
					'href'     => $this->url->link('company/branch', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/co_ordinator')) {
				$company[] = array(
					'name'	   => $this->language->get('text_co_ordinator'),
					'href'     => $this->url->link('company/co_ordinator', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/receive_method')) {
				$company[] = array(
					'name'	   => $this->language->get('text_receive_method'),
					'href'     => $this->url->link('company/receive_method', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/branch_to_company_balance_receive')) {
				$company[] = array(
					'name'	   => $this->language->get('text_branch_to_company_balance_receive'),
					'href'     => $this->url->link('company/branch_to_company_balance_receive', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/company_to_branch_balance_transfer')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_to_branch_balance_transfer'),
					'href'     => $this->url->link('company/company_to_branch_balance_transfer', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/company_to_admin_balance_transfer')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_to_admin_balance_transfer'),
					'href'     => $this->url->link('company/company_to_admin_balance_transfer', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/company_admin_balance')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_admin_balance'),
					'href'     => $this->url->link('company/company_admin_balance', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/branch_balance_receive_from_company')) {
				$company[] = array(
					'name'	   => $this->language->get('text_branch_balance_receive_from_company'),
					'href'     => $this->url->link('company/branch_balance_receive_from_company', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/branch_transactions')) {
				$company[] = array(
					'name'	   => $this->language->get('text_branch_transactions'),
					'href'     => $this->url->link('company/branch_transactions', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/funds')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_funds'),
					'href'     => $this->url->link('company/funds', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/ranks')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_ranks'),
					'href'     => $this->url->link('company/ranks', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'company/company_profit')) {
				$company[] = array(
					'name'	   => $this->language->get('text_company_profit'),
					'href'     => $this->url->link('company/company_profit', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($company) {
				$data['menus'][] = array(
					'id'       => 'menu-catalog',
					'icon'	   => 'fa-tags',
					'name'	   => $this->language->get('text_company'),
					'href'     => '',
					'children' => $company
				);
			}

			$co_ordinator = array();

			// Withdraw
			$co_withdraw = array();

			if ($this->user->hasPermission('access', 'coordinator/withdraw_request_central')) {
				$co_withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_central'),
					'href'     => $this->url->link('coordinator/withdraw_request_central', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'coordinator/withdraw_request_division')) {
				$co_withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_division'),
					'href'     => $this->url->link('coordinator/withdraw_request_division', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'coordinator/withdraw_request_district')) {
				$co_withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_district'),
					'href'     => $this->url->link('coordinator/withdraw_request_district', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'coordinator/withdraw_request_thana')) {
				$co_withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_thana'),
					'href'     => $this->url->link('coordinator/withdraw_request_thana', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($co_withdraw) {
				$co_ordinator[] = array(
					'name'	   => $this->language->get('text_withdraw'),
					'href'     => '',
					'children' => $co_withdraw
				);
			}

			if ($this->user->hasPermission('access', 'coordinator/withdraw_report')) {
				$co_ordinator[] = array(
					'name'	   => $this->language->get('text_withdraw_report'),
					'href'     => $this->url->link('coordinator/withdraw_report', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($co_ordinator) {
				$data['menus'][] = array(
					'id'       => 'menu-catalog',
					'icon'	   => 'fa-tags',
					'name'	   => $this->language->get('text_co_ordinator'),
					'href'     => '',
					'children' => $co_ordinator
				);
			}
			//Withdraw

			// Shop Keeper
			$shop_keeper = array();
			$user_branch_info = $this->session->data['user_branch_info'];
			$branch_id = $user_branch_info['branch_id'];
			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/register_request_to_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_register_request_to_branch'),
						'href'     => $this->url->link('shopkeeper/register_request_to_branch', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/register_request')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_register_request'),
						'href'     => $this->url->link('shopkeeper/register_request', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/approved_shoppers_to_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_approved_shoppers_to_branch'),
						'href'     => $this->url->link('shopkeeper/approved_shoppers_to_branch', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/approved_shoppers_to_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_approved_shoppers'),
						'href'     => $this->url->link('shopkeeper/approved_shoppers', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_request_to_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_request_to_branch'),
						'href'     => $this->url->link('shopkeeper/balance_request_to_branch', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_request')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_request'),
						'href'     => $this->url->link('shopkeeper/balance_request', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_receive_to_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_receive_to_branch'),
						'href'     => $this->url->link('shopkeeper/balance_receive_to_branch', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_receive')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_receive'),
						'href'     => $this->url->link('shopkeeper/balance_receive', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_transfer_from_branch')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_transfer_from_branch'),
						'href'     => $this->url->link('shopkeeper/balance_transfer_from_branch', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}

				if ($this->user->hasPermission('access', 'shopkeeper/balance_transfer_from_company')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_transfer_from_company'),
						'href'     => $this->url->link('shopkeeper/balance_transfer_from_company', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/balance_transfer')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_balance_transfer'),
						'href'     => $this->url->link('shopkeeper/balance_transfer', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if($branch_id == 0)
			{
				if ($this->user->hasPermission('access', 'shopkeeper/transaction_history_company_view')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_transaction_history'),
						'href'     => $this->url->link('shopkeeper/transaction_history_company_view', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}
			else
			{
				if ($this->user->hasPermission('access', 'shopkeeper/transaction_history_branch_view')) {
					$shop_keeper[] = array(
						'name'	   => $this->language->get('text_transaction_history'),
						'href'     => $this->url->link('shopkeeper/transaction_history_branch_view', 'user_token=' . $this->session->data['user_token'], true),
						'children' => array()
					);
				}
			}

			if ($this->user->hasPermission('access', 'shopkeeper/shopper_area_zone')) {
				$shop_keeper[] = array(
					'name'	   => $this->language->get('text_shopper_area_zone'),
					'href'     => $this->url->link('shopkeeper/shopper_area_zone', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($shop_keeper) {
				$data['menus'][] = array(
					'id'       => 'menu-catalog',
					'icon'	   => 'fa-tags',
					'name'	   => $this->language->get('text_shop_keeper'),
					'href'     => '',
					'children' => $shop_keeper
				);
			}

			// Catalog
			$catalog = array();

			if ($this->user->hasPermission('access', 'catalog/category')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_category'),
					'href'     => $this->url->link('catalog/category', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/shop_category')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_shop_category'),
					'href'     => $this->url->link('catalog/shop_category', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/watch')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_you_tube_video'),
					'href'     => $this->url->link('catalog/watch', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/product')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_product'),
					'href'     => $this->url->link('catalog/product', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/recurring')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_recurring'),
					'href'     => $this->url->link('catalog/recurring', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/filter')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_filter'),
					'href'     => $this->url->link('catalog/filter', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			// Attributes
			$attribute = array();

			if ($this->user->hasPermission('access', 'catalog/attribute')) {
				$attribute[] = array(
					'name'     => $this->language->get('text_attribute'),
					'href'     => $this->url->link('catalog/attribute', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/attribute_group')) {
				$attribute[] = array(
					'name'	   => $this->language->get('text_attribute_group'),
					'href'     => $this->url->link('catalog/attribute_group', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($attribute) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_attribute'),
					'href'     => '',
					'children' => $attribute
				);
			}

			if ($this->user->hasPermission('access', 'catalog/option')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_option'),
					'href'     => $this->url->link('catalog/option', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/manufacturer')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_manufacturer'),
					'href'     => $this->url->link('catalog/manufacturer', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/download')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_download'),
					'href'     => $this->url->link('catalog/download', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/review')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_review'),
					'href'     => $this->url->link('catalog/review', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'catalog/information')) {
				$catalog[] = array(
					'name'	   => $this->language->get('text_information'),
					'href'     => $this->url->link('catalog/information', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($catalog) {
				$data['menus'][] = array(
					'id'       => 'menu-catalog',
					'icon'	   => 'fa-tags',
					'name'	   => $this->language->get('text_catalog'),
					'href'     => '',
					'children' => $catalog
				);
			}

			// Extension
			$marketplace = array();

			if ($this->user->hasPermission('access', 'marketplace/marketplace')) {
				$marketplace[] = array(
					'name'	   => $this->language->get('text_marketplace'),
					'href'     => $this->url->link('marketplace/marketplace', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketplace/installer')) {
				$marketplace[] = array(
					'name'	   => $this->language->get('text_installer'),
					'href'     => $this->url->link('marketplace/installer', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketplace/extension')) {
				$marketplace[] = array(
					'name'	   => $this->language->get('text_extension'),
					'href'     => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketplace/modification')) {
				$marketplace[] = array(
					'name'	   => $this->language->get('text_modification'),
					'href'     => $this->url->link('marketplace/modification', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketplace/event')) {
				$marketplace[] = array(
					'name'	   => $this->language->get('text_event'),
					'href'     => $this->url->link('marketplace/event', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($marketplace) {
				$data['menus'][] = array(
					'id'       => 'menu-extension',
					'icon'	   => 'fa-puzzle-piece',
					'name'	   => $this->language->get('text_extension'),
					'href'     => '',
					'children' => $marketplace
				);
			}

			// Design
			$design = array();

			if ($this->user->hasPermission('access', 'design/layout')) {
				$design[] = array(
					'name'	   => $this->language->get('text_layout'),
					'href'     => $this->url->link('design/layout', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'design/theme')) {
				$design[] = array(
					'name'	   => $this->language->get('text_theme'),
					'href'     => $this->url->link('design/theme', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'design/translation')) {
				$design[] = array(
					'name'	   => $this->language->get('text_language_editor'),
					'href'     => $this->url->link('design/translation', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'design/banner')) {
				$design[] = array(
					'name'	   => $this->language->get('text_banner'),
					'href'     => $this->url->link('design/banner', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'design/seo_url')) {
				$design[] = array(
					'name'	   => $this->language->get('text_seo_url'),
					'href'     => $this->url->link('design/seo_url', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($design) {
				$data['menus'][] = array(
					'id'       => 'menu-design',
					'icon'	   => 'fa-television',
					'name'	   => $this->language->get('text_design'),
					'href'     => '',
					'children' => $design
				);
			}

			// Sales
			$sale = array();

			if ($this->user->hasPermission('access', 'sale/order')) {
				$sale[] = array(
					'name'	   => $this->language->get('text_order'),
					'href'     => $this->url->link('sale/order', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'sale/recurring')) {
				$sale[] = array(
					'name'	   => $this->language->get('text_order_recurring'),
					'href'     => $this->url->link('sale/recurring', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'sale/return')) {
				$sale[] = array(
					'name'	   => $this->language->get('text_return'),
					'href'     => $this->url->link('sale/return', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			// Voucher
			$voucher = array();

			if ($this->user->hasPermission('access', 'sale/voucher')) {
				$voucher[] = array(
					'name'	   => $this->language->get('text_voucher'),
					'href'     => $this->url->link('sale/voucher', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'sale/voucher_theme')) {
				$voucher[] = array(
					'name'	   => $this->language->get('text_voucher_theme'),
					'href'     => $this->url->link('sale/voucher_theme', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($voucher) {
				$sale[] = array(
					'name'	   => $this->language->get('text_voucher'),
					'href'     => '',
					'children' => $voucher
				);
			}

			if ($sale) {
				$data['menus'][] = array(
					'id'       => 'menu-sale',
					'icon'	   => 'fa-shopping-cart',
					'name'	   => $this->language->get('text_sale'),
					'href'     => '',
					'children' => $sale
				);
			}

			// Customer
			$customer = array();

			if ($this->user->hasPermission('access', 'customer/customer')) {
				$customer[] = array(
					'name'	   => $this->language->get('text_customer'),
					'href'     => $this->url->link('customer/customer', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/customer_group')) {
				$customer[] = array(
					'name'	   => $this->language->get('text_customer_group'),
					'href'     => $this->url->link('customer/customer_group', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/customer_approval')) {
				$customer[] = array(
					'name'	   => $this->language->get('text_customer_approval'),
					'href'     => $this->url->link('customer/customer_approval', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/custom_field')) {
				$customer[] = array(
					'name'	   => $this->language->get('text_custom_field'),
					'href'     => $this->url->link('customer/custom_field', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			

			// Withdraw
			$withdraw = array();

			if ($this->user->hasPermission('access', 'customer/withdraw_request_from_branch')) {
				$withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_from_branch'),
					'href'     => $this->url->link('customer/withdraw_request_from_branch', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/withdraw_request_mobile_banking')) {
				$withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_mobile_banking'),
					'href'     => $this->url->link('customer/withdraw_request_mobile_banking', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/withdraw_request_mobile_banking_disbursments')) {
				$withdraw[] = array(
					'name'	   => $this->language->get('text_withdraw_mobile_banking_disbursments'),
					'href'     => $this->url->link('customer/withdraw_request_mobile_banking_disbursments', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($withdraw) {
				$customer[] = array(
					'name'	   => $this->language->get('text_withdraw'),
					'href'     => '',
					'children' => $withdraw
				);
			}
			//Withdraw

			// Denied
			$Denied = array();

			if ($this->user->hasPermission('access', 'customer/denied_request_from_branch')) {
				$Denied[] = array(
					'name'	   => $this->language->get('text_denied_from_branch'),
					'href'     => $this->url->link('customer/denied_request_from_branch', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/denied_request_mobile_banking')) {
				$Denied[] = array(
					'name'	   => $this->language->get('text_denied_mobile_banking'),
					'href'     => $this->url->link('customer/denied_request_mobile_banking', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($Denied) {
				$customer[] = array(
					'name'	   => $this->language->get('text_denied'),
					'href'     => '',
					'children' => $Denied
				);
			}
			//Denied

			// Payment History
			$payment_history = array();

			if ($this->user->hasPermission('access', 'customer/payment_history_from_branch')) {
				$payment_history[] = array(
					'name'	   => $this->language->get('text_payment_history_from_branch'),
					'href'     => $this->url->link('customer/payment_history_from_branch', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/payment_history_mobile_banking')) {
				$payment_history[] = array(
					'name'	   => $this->language->get('text_payment_history_mobile_banking'),
					'href'     => $this->url->link('customer/payment_history_mobile_banking', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($payment_history) {
				$customer[] = array(
					'name'	   => $this->language->get('text_payment_history'),
					'href'     => '',
					'children' => $payment_history
				);
			}
			//Payment History

			// Withdraw
			$upay = array();

			if ($this->user->hasPermission('access', 'customer/upay_numbers')) {
				$upay[] = array(
					'name'	   => $this->language->get('text_upay_raw_numbers'),
					'href'     => $this->url->link('customer/upay_numbers', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/upay_numbers_verification')) {
				$upay[] = array(
					'name'	   => $this->language->get('text_upay_numbers_verification'),
					'href'     => $this->url->link('customer/upay_numbers_verification', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'customer/verified_upay_numbers')) {
				$upay[] = array(
					'name'	   => $this->language->get('text_verified_upay_numbers'),
					'href'     => $this->url->link('customer/verified_upay_numbers', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($upay) {
				$customer[] = array(
					'name'	   => $this->language->get('text_upay'),
					'href'     => '',
					'children' => $upay
				);
			}
			//Withdraw

			if ($this->user->hasPermission('access', 'customer/card_registration')) {
				$customer[] = array(
					'name'	   => $this->language->get('text_card_registration'),
					'href'     => $this->url->link('customer/card_registration', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($customer) {
				$data['menus'][] = array(
					'id'       => 'menu-customer',
					'icon'	   => 'fa-user',
					'name'	   => $this->language->get('text_customer'),
					'href'     => '',
					'children' => $customer
				);
			}

			// Club Tree
			$club = array();

			if ($this->user->hasPermission('access', 'club/club_members')) {
				$club[] = array(
					'name'	   => $this->language->get('text_club_members'),
					'href'     => $this->url->link('club/club_members', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'club/club_member_list')) {
				$club[] = array(
					'name'	   => $this->language->get('text_club_member_list'),
					'href'     => $this->url->link('club/club_member_list', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'club/club_bonus_adjustment')) {
				$club[] = array(
					'name'	   => $this->language->get('text_club_bonus_adjustment'),
					'href'     => $this->url->link('club/club_bonus_adjustment', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($club) {
				$data['menus'][] = array(
					'id'       => 'menu-club',
					'icon'	   => 'fa-user',
					'name'	   => $this->language->get('text_club'),
					'href'     => '',
					'children' => $club
				);
			}

			// Marketing
			$marketing = array();

			if ($this->user->hasPermission('access', 'marketing/marketing')) {
				$marketing[] = array(
					'name'	   => $this->language->get('text_marketing'),
					'href'     => $this->url->link('marketing/marketing', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketing/coupon')) {
				$marketing[] = array(
					'name'	   => $this->language->get('text_coupon'),
					'href'     => $this->url->link('marketing/coupon', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'marketing/contact')) {
				$marketing[] = array(
					'name'	   => $this->language->get('text_contact'),
					'href'     => $this->url->link('marketing/contact', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($marketing) {
				$data['menus'][] = array(
					'id'       => 'menu-marketing',
					'icon'	   => 'fa-share-alt',
					'name'	   => $this->language->get('text_marketing'),
					'href'     => '',
					'children' => $marketing
				);
			}

			//Withdraw Report
			$branch_report = array();

			// Payment History
			$branch_withdraw = array();

			if ($this->user->hasPermission('access', 'branchreport/fromcompany')) {
				$branch_withdraw[] = array(
					'name'	   => $this->language->get('text_fromcompany'),
					'href'     => $this->url->link('branchreport/fromcompany', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'branchreport/branchtobank')) {
				$branch_withdraw[] = array(
					'name'	   => $this->language->get('text_tobank'),
					'href'     => $this->url->link('branchreport/branchtobank', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($branch_withdraw) {
				$branch_report[] = array(
					'name'	   => $this->language->get('text_withdraw'),
					'href'     => '',
					'children' => $branch_withdraw
				);
			}

			if ($this->user->hasPermission('access', 'branchreport/rechargebalance')) {
				$branch_report[] = array(
					'name'	   => $this->language->get('text_rechargebalance'),
					'href'     => $this->url->link('branchreport/rechargebalance', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($branch_report) {
				$data['menus'][] = array(
					'id'       => 'menu-branchreport',
					'icon'	   => 'fa-cog',
					'name'	   => $this->language->get('text_branchreport'),
					'href'     => '',
					'children' => $branch_report
				);
			}

			// System
			$system = array();

			if ($this->user->hasPermission('access', 'setting/setting')) {
				$system[] = array(
					'name'	   => $this->language->get('text_setting'),
					'href'     => $this->url->link('setting/store', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			// Users
			$user = array();

			if ($this->user->hasPermission('access', 'user/user')) {
				$user[] = array(
					'name'	   => $this->language->get('text_users'),
					'href'     => $this->url->link('user/user', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'user/user_permission')) {
				$user[] = array(
					'name'	   => $this->language->get('text_user_group'),
					'href'     => $this->url->link('user/user_permission', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'user/api')) {
				$user[] = array(
					'name'	   => $this->language->get('text_api'),
					'href'     => $this->url->link('user/api', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($user) {
				$system[] = array(
					'name'	   => $this->language->get('text_users'),
					'href'     => '',
					'children' => $user
				);
			}

			// Users
			$sms_setting = array();

			if ($this->user->hasPermission('access', 'extension/setting')) {
				$sms_setting[] = array(
					'name'	   => $this->language->get('text_sms_setting'),
					'href'     => $this->url->link('extension/setting', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($sms_setting) {
				$system[] = array(
					'name'	   => $this->language->get('text_sms_setting'),
					'href'     => '',
					'children' => $sms_setting
				);
			}

			// Localisation
			$localisation = array();

			if ($this->user->hasPermission('access', 'localisation/location')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_location'),
					'href'     => $this->url->link('localisation/location', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/language')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_language'),
					'href'     => $this->url->link('localisation/language', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/currency')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_currency'),
					'href'     => $this->url->link('localisation/currency', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/stock_status')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_stock_status'),
					'href'     => $this->url->link('localisation/stock_status', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/order_status')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_order_status'),
					'href'     => $this->url->link('localisation/order_status', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			// Returns
			$return = array();

			if ($this->user->hasPermission('access', 'localisation/return_status')) {
				$return[] = array(
					'name'	   => $this->language->get('text_return_status'),
					'href'     => $this->url->link('localisation/return_status', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/return_action')) {
				$return[] = array(
					'name'	   => $this->language->get('text_return_action'),
					'href'     => $this->url->link('localisation/return_action', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/return_reason')) {
				$return[] = array(
					'name'	   => $this->language->get('text_return_reason'),
					'href'     => $this->url->link('localisation/return_reason', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($return) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_return'),
					'href'     => '',
					'children' => $return
				);
			}

			if ($this->user->hasPermission('access', 'localisation/country')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_country'),
					'href'     => $this->url->link('localisation/country', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/zone')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_zone'),
					'href'     => $this->url->link('localisation/zone', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/geo_zone')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_geo_zone'),
					'href'     => $this->url->link('localisation/geo_zone', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			// Tax
			$tax = array();

			if ($this->user->hasPermission('access', 'localisation/tax_class')) {
				$tax[] = array(
					'name'	   => $this->language->get('text_tax_class'),
					'href'     => $this->url->link('localisation/tax_class', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/tax_rate')) {
				$tax[] = array(
					'name'	   => $this->language->get('text_tax_rate'),
					'href'     => $this->url->link('localisation/tax_rate', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($tax) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_tax'),
					'href'     => '',
					'children' => $tax
				);
			}

			if ($this->user->hasPermission('access', 'localisation/length_class')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_length_class'),
					'href'     => $this->url->link('localisation/length_class', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'localisation/weight_class')) {
				$localisation[] = array(
					'name'	   => $this->language->get('text_weight_class'),
					'href'     => $this->url->link('localisation/weight_class', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($localisation) {
				$system[] = array(
					'name'	   => $this->language->get('text_localisation'),
					'href'     => '',
					'children' => $localisation
				);
			}

			// Tools
			$maintenance = array();

			if ($this->user->hasPermission('access', 'tool/upgrade')) {
				$maintenance[] = array(
					'name'	   => $this->language->get('text_upgrade'),
					'href'     => $this->url->link('tool/upgrade', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'tool/backup')) {
				$maintenance[] = array(
					'name'	   => $this->language->get('text_backup'),
					'href'     => $this->url->link('tool/backup', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'tool/upload')) {
				$maintenance[] = array(
					'name'	   => $this->language->get('text_upload'),
					'href'     => $this->url->link('tool/upload', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'tool/log')) {
				$maintenance[] = array(
					'name'	   => $this->language->get('text_log'),
					'href'     => $this->url->link('tool/log', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($maintenance) {
				$system[] = array(
					'id'       => 'menu-maintenance',
					'icon'	   => 'fa-cog',
					'name'	   => $this->language->get('text_maintenance'),
					'href'     => '',
					'children' => $maintenance
				);
			}

			if ($system) {
				$data['menus'][] = array(
					'id'       => 'menu-system',
					'icon'	   => 'fa-cog',
					'name'	   => $this->language->get('text_system'),
					'href'     => '',
					'children' => $system
				);
			}

			$report = array();

			if ($this->user->hasPermission('access', 'report/report')) {
				$report[] = array(
					'name'	   => $this->language->get('text_reports'),
					'href'     => $this->url->link('report/report', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'report/online')) {
				$report[] = array(
					'name'	   => $this->language->get('text_online'),
					'href'     => $this->url->link('report/online', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($this->user->hasPermission('access', 'report/statistics')) {
				$report[] = array(
					'name'	   => $this->language->get('text_statistics'),
					'href'     => $this->url->link('report/statistics', 'user_token=' . $this->session->data['user_token'], true),
					'children' => array()
				);
			}

			if ($report) {
				$data['menus'][] = array(
					'id'       => 'menu-report',
					'icon'	   => 'fa-bar-chart',
					'name'	   => $this->language->get('text_reports'),
					'href'     => '',
					'children' => $report
				);
			}

			// Stats
			/*if ($this->user->hasPermission('access', 'report/statistics')) {
				$this->load->model('sale/order');

				$order_total = (float)$this->model_sale_order->getTotalOrders();

				$this->load->model('report/statistics');

				$complete_total = (float)$this->model_report_statistics->getValue('order_complete');

				if ($complete_total && $order_total) {
					$data['complete_status'] = round(($complete_total / $order_total) * 100);
				} else {
					$data['complete_status'] = 0;
				}

				$processing_total = (float)$this->model_report_statistics->getValue('order_processing');

				if ($processing_total && $order_total) {
					$data['processing_status'] = round(($processing_total / $order_total) * 100);
				} else {
					$data['processing_status'] = 0;
				}

				$other_total = (float)$this->model_report_statistics->getValue('order_other');

				if ($other_total && $order_total) {
					$data['other_status'] = round(($other_total / $order_total) * 100);
				} else {
					$data['other_status'] = 0;
				}

				$data['statistics_status'] = true;
			} else {*/
				$data['statistics_status'] = false;
			//}

			return $this->load->view('common/column_left', $data);
		}
	}
}
