<?php
/**
 * Sign in Settings
 *
 * @package    apps
 * @author     miniOrange <info@miniorange.com>
 * @license    Expat
 * @link       https://miniorange.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Display Sign in Settings UI
 */
function mooauth_client_sign_in_settings_ui() {
	$appslist                     = get_option( 'mo_oauth_apps_list', array() );
	$first_app                    = ! empty( $appslist ) ? reset( $appslist ) : null;
	$first_app_name               = ! empty( $appslist ) ? (string) key( $appslist ) : '';
	// Same URL the login widget / shortcode buttons send users to (handled in mooauth_login_validate()).
	$mo_oauth_sso_link          = '' !== $first_app_name ? site_url( '/?option=oauthredirect&app_name=' . rawurlencode( $first_app_name ) ) : '';
	$mo_oauth_sso_redirect_link = $mo_oauth_sso_link . '&redirect_to=';
	?>
<div class="mo_oauth_card">
	<div class="mo_oauth_card_header"><h3><?php esc_html_e( 'Login Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?></h3></div>
	<div class="mo_oauth_card_body">
<div  id="wid-shortcode" class="mo_table_layout mo_oauth_attribute_page_font mo_oauth_outer_div">
<div class="mo_oauth_customization_header"><div class="mo_oauth_attribute_map_heading mo_oauth_x_signinsettings_1"><b class="mo_oauth_position"><?php esc_html_e( 'Sign in options', 'miniorange-login-with-eve-online-google-facebook' ); ?></b></div><div class="mo_oauth_tooltip mo_oauth_tooltip_float_right"><span class="mo_tooltiptext"  >Know how this is useful</span><a class="mo_oauth_x_signinsettings_2" target="_blank" href="https://developers.miniorange.com/docs/oauth/wordpress/client/login-options" rel="noopener noreferrer">
		<img class="mo_oauth_guide_img" src="<?php echo esc_url( dirname( plugin_dir_url( __FILE__ ) ) ); ?>/images/mo_oauth_info-icon.png" alt="miniOrange Premium Plans Logo" aria-hidden="true"></a></div></div>
	<h4><?php esc_html_e( 'Option 1: Use a Widget', 'miniorange-login-with-eve-online-google-facebook' ); ?></h4>
	<ol>
		<li><?php esc_html_e( 'Go to Appearances > Widgets.', 'miniorange-login-with-eve-online-google-facebook' ); ?></li>
		<li>Select <b>"<?php echo esc_attr( MO_OAUTH_ADMIN_MENU ); ?>"</b>.
			<?php esc_html_e( 'Drag and drop to your favourite location and save.', 'miniorange-login-with-eve-online-google-facebook' ); ?>
		</li>
	</ol>

	<h4><?php esc_html_e( 'Option 2: Use a Shortcode', 'miniorange-login-with-eve-online-google-facebook' ); ?></h4>
	<ul>
		<li><?php esc_html_e( 'Place shortcode', 'miniorange-login-with-eve-online-google-facebook' ); ?>
			<b>[mo_oauth_login]</b>
			<?php esc_html_e( 'in WordPress pages or posts.', 'miniorange-login-with-eve-online-google-facebook' ); ?>
		</li>
	</ul>

	<h4><?php esc_html_e( 'Option 3: Use SSO Links', 'miniorange-login-with-eve-online-google-facebook' ); ?></h4>
	<div class="mo_oauth_sso_links">
	<?php if ( '' !== $mo_oauth_sso_link ) : ?>
		<p><?php esc_html_e( 'Add the following link to your HTML pages, menus or buttons for users to initiate SSO from the site:', 'miniorange-login-with-eve-online-google-facebook' ); ?></p>
		<div class="mo_oauth_sso_link_row">
			<code class="mo_oauth_sso_link_box"><?php echo esc_html( $mo_oauth_sso_link ); ?></code>
			<button type="button" class="mo_oauth_sso_link_copy" data-mo-copy="<?php echo esc_attr( $mo_oauth_sso_link ); ?>" aria-label="<?php esc_attr_e( 'Copy SSO link', 'miniorange-login-with-eve-online-google-facebook' ); ?>">
				<i class="fa fa-clipboard" aria-hidden="true"></i>
				<span class="mo_oauth_sso_link_copied" role="status"><?php esc_html_e( 'Copied!', 'miniorange-login-with-eve-online-google-facebook' ); ?></span>
			</button>
		</div>

		<p><b><?php esc_html_e( 'Note:', 'miniorange-login-with-eve-online-google-facebook' ); ?></b> <?php esc_html_e( 'If you want to redirect the user to a page after authentication, use the SSO link as given below:', 'miniorange-login-with-eve-online-google-facebook' ); ?></p>
		<div class="mo_oauth_sso_link_row">
			<code class="mo_oauth_sso_link_box"><?php echo esc_html( $mo_oauth_sso_redirect_link ); ?><span class="mo_oauth_sso_link_placeholder">page_url</span></code>
			<button type="button" class="mo_oauth_sso_link_copy" data-mo-copy="<?php echo esc_attr( $mo_oauth_sso_redirect_link . 'page_url' ); ?>" aria-label="<?php esc_attr_e( 'Copy SSO link with redirect', 'miniorange-login-with-eve-online-google-facebook' ); ?>">
				<i class="fa fa-clipboard" aria-hidden="true"></i>
				<span class="mo_oauth_sso_link_copied" role="status"><?php esc_html_e( 'Copied!', 'miniorange-login-with-eve-online-google-facebook' ); ?></span>
			</button>
		</div>
		<p class="mo_oauth_sso_links_hint">
			<?php
			printf(
				/* translators: %s: the "page_url" placeholder in the SSO link. */
				esc_html__( 'Replace %s with the URL of a page on this site. Links to other domains are ignored and the user is sent to the home page instead.', 'miniorange-login-with-eve-online-google-facebook' ),
				'<span class="mo_oauth_sso_link_placeholder">page_url</span>'
			);
			?>
		</p>
	<?php else : ?>
		<p class="description">
			<?php esc_html_e( 'Configure an OAuth / OpenID Connect application first to generate the SSO links.', 'miniorange-login-with-eve-online-google-facebook' ); ?>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=mo_oauth_settings&tab=config' ) ); ?>"><?php esc_html_e( 'Configure Application', 'miniorange-login-with-eve-online-google-facebook' ); ?></a>
		</p>
	<?php endif; ?>
	</div>

	<?php if ( ! empty( $appslist ) ) : ?>
	<form id="mo_oauth_woocommerce_login_form" name="mo_oauth_woocommerce_login_form" method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=mo_oauth_settings&tab=signinsettings' ) ); ?>">
		<?php wp_nonce_field( 'mo_oauth_woocommerce_login_form', 'mo_oauth_woocommerce_login_form_field' ); ?>
		<input type="hidden" name="option" value="mo_oauth_woocommerce_login_settings" />
		<h4><?php esc_html_e( 'Option 4: WooCommerce Login', 'miniorange-login-with-eve-online-google-facebook' ); ?></h4>
		<ul>
			<li>
				<input type="checkbox" name="mo_oauth_show_on_woocommerce_login_form" class="mo_input_checkbox" id="mo_oauth_woocommerce_checkbox" value="true"
				<?php
				if ( ! class_exists( 'WooCommerce' ) ) {
					echo 'disabled';
				} elseif ( isset( $first_app['mo_oauth_show_on_woocommerce_login_form'] ) && 'true' === $first_app['mo_oauth_show_on_woocommerce_login_form'] ) {
					echo 'checked';
				}
				?>
				/>
				<label for="mo_oauth_woocommerce_checkbox"><?php esc_html_e( 'Show a SSO button on WooCommerce login form', 'miniorange-login-with-eve-online-google-facebook' ); ?></label>
				<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
					<p class="description"><?php esc_html_e( 'WooCommerce is not installed/active. Install and activate WooCommerce to enable this option.', 'miniorange-login-with-eve-online-google-facebook' ); ?></p>
				<?php endif; ?>
			</li>
		</ul>
		<table class="mo_settings_table">
			<tr>
				<td>
					<input type="submit" class="button button-primary button-large" value="<?php esc_html_e( 'Save Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>" <?php disabled( ! class_exists( 'WooCommerce' ) ); ?>>
				</td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</form>
	<?php endif; ?>
</div>

<div id="advanced_settings_sso" class="mo_table_layout mo_oauth_outer_div">
	<form id="signing_setting_form" name="f" method="post" action="">
		<?php wp_nonce_field( 'mo_oauth_role_mapping_form_nonce', 'mo_oauth_role_mapping_form_field' ); ?>
		<div class="mo_oauth_customization_header mo_oauth_x_signinsettings_7"><div class="mo_oauth_attribute_map_heading mo_oauth_x_signinsettings_1">
							<?php esc_html_e( 'WordPress User Profile Sync-up Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?></div><div class="mo_oauth_tooltip mo_oauth_tooltip_float_right"><span class="mo_tooltiptext"  >About Auto Create Users</span><a class="mo_oauth_x_signinsettings_2" target="_blank" href="https://developers.miniorange.com/docs/oauth/wordpress/client/auto-register-users" rel="noopener noreferrer">
							<img class="mo_oauth_guide_img" src="<?php echo esc_url( dirname( plugin_dir_url( __FILE__ ) ) ); ?>/images/mo_oauth_info-icon.png" alt="miniOrange Premium Plans Logo" aria-hidden="true"></a></div>
						</div>
		<table class="mo_oauth_client_mapping_table mo_oauth_x_signinsettings_8">
			<tbody>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_9">
							<?php esc_html_e( 'Auto register Users', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font>  <small><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >STANDARD</span><a
							href="https://developers.miniorange.com/docs/oauth/wordpress/client/auto-register-users"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small>
							<br><?php esc_html_e( '(If unchecked, only existing users will be able to log-in)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled" checked></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Keep Existing Users', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >PREMIUM</span> <a href="https://developers.miniorange.com/docs/oauth/wordpress/client/account-linking#keep-existing-users"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small><br><?php esc_html_e( '(If checked, existing users\' attributes will NOT be overwritten when they log-in)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Keep Existing Email Attribute', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >PREMIUM</span> <a href="https://developers.miniorange.com/docs/oauth/wordpress/client/account-linking#keep-existing-email-attr"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small><br><?php esc_html_e( '(If checked, existing users\' only email attribute will NOT be overwritten when they log-in)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr class="mo-divider">
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>
						<h3 class="mo_oauth_signing_heading mo_oauth_x_signinsettings_3">
							<?php esc_html_e( 'Login Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</h3>
					</td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Custom redirect URL after login', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >STANDARD</span><a
							href="https://developers.miniorange.com/docs/oauth/wordpress/client/custom-redirection#post-login-redirection"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small><br><?php esc_html_e( '(Keep blank in case you want users to redirect to page from where SSO originated)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" class="mo_oauth_input_disabled mo_oauth_x_signinsettings_11" type="text"></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Hide & Disable WP Login / Block WordPress Login', 'miniorange-login-with-eve-online-google-facebook' ); ?>
							</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >ENTERPRISE</span><a
							href="https://developers.miniorange.com/docs/oauth/wordpress/client/hide-and-disable"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small><br><?php esc_html_e( '(Keep blank in case you want users to redirect to page from where SSO originated)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr class="mo-divider">
					<td>&nbsp;</td>

				</tr>
				<tr>
					<td>
						<h3 class="mo_oauth_signing_heading mo_oauth_x_signinsettings_3">
							<?php esc_html_e( 'Logout Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</h3>
					</td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Custom redirect URL after logout', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >STANDARD</span><a
							href="https://developers.miniorange.com/docs/oauth/wordpress/client/custom-redirection#post-logout-redirection"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small>
					</td>
					<td><input disabled="true" class="mo_oauth_input_disabled mo_oauth_x_signinsettings_11" type="text"></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Confirm when logging out', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font>	<small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >STANDARD</span>
						<i class="fa fa-info-circle mo_oauth_info"></i></div></small><br><?php esc_html_e( '(If checked, users will be ASKED to confirm if they want to log-out, when they click the widget/shortcode logout button)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr class="mo-divider">
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>
						<h3 class="mo_oauth_signing_heading mo_oauth_x_signinsettings_3">
							<?php esc_html_e( 'WordPress Site Access Control (Security Settings)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</h3>
					</td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Restrict site to logged in users', 'miniorange-login-with-eve-online-google-facebook' ); ?>
							<small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >PREMIUM</span><a href="https://developers.miniorange.com/docs/oauth/wordpress/client/forced-authentication"
								target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a>
								</div></small>
						</font>
						<br><?php esc_html_e( '(Users will be auto redirected to OAuth login if not logged in)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Allowed Domains / Whitelisted Domains', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font> <small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >PREMIUM</span><a href="https://developers.miniorange.com/docs/oauth/wordpress/client/domain-restriction"
								target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a>
								</div></small><br>(Comma separated domains ex.
						domain1.com,domain2.com etc)</p>
					</td>
					<td><input disabled="true" class="mo_oauth_input_disabled mo_oauth_x_signinsettings_11" type="text" placeholder="domain1.com,domain2.com">
					</td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Restricted Domains / Blacklisted Domains', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font> <small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >PREMIUM</span><a href="https://developers.miniorange.com/docs/oauth/wordpress/client/domain-restriction"
								target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a>
								</div></small><br>(Comma separated domains ex.
						domain1.com,domain2.com etc)</p>
					</td>
					<td><input disabled="true" class="mo_oauth_input_disabled mo_oauth_x_signinsettings_11" type="text" placeholder="domain1.com,domain2.com">
					</td>
				</tr>
				<tr class="mo-divider">
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>
						<h3 class="mo_oauth_signing_heading mo_oauth_x_signinsettings_3">
							<?php esc_html_e( 'SSO Window Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</h3>
					</td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Open login window in Popup', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >STANDARD</span><a
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small>
								<br><?php esc_html_e( '(Keep blank in case you want users to redirect to page from where SSO originated)', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</p>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr>
					<td>
						<font class="mo_oauth_x_signinsettings_10">
							<?php esc_html_e( 'Enable Single Login Flow', 'miniorange-login-with-eve-online-google-facebook' ); ?>
						</font>
						</font><small class=""><div class="mo_oauth_tooltip"  ><span class="mo_oauth_tooltiptext mo_oauth_extra_tooltip"  >ENTERPRISE</span><a
							href="https://developers.miniorange.com/docs/oauth/wordpress/client/enable-single-sign-in-flow"
							target="_blank" rel="noopener"><i class="fa fa-info-circle mo_oauth_info"></i></a></div></small>
					</td>
					<td><input disabled="true" type="checkbox" class="mo_input_checkbox mo_oauth_input_disabled"></td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td><input disabled type="submit" class="button button-primary button-large mo_disabled_btn"
							value="<?php esc_html_e( 'Save Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>">
					</td>
					<td>&nbsp;</td>
				</tr>
			</tbody>
		</table>
	</form>
</div>
	</div>
	</div>
	<?php
}

/**
 * Display the "Advance Security Settings" box (email-verified check).
 * Shown on the Configure OAuth tab, above "JWT Validation & PKCE".
 */
function mooauth_client_email_verify_settings_ui() {
	$mo_oauth_email_verify_config = get_option( 'mo_oauth_login_settings_option' );
	$mo_oauth_email_verify_config = is_array( $mo_oauth_email_verify_config ) ? $mo_oauth_email_verify_config : array();
	$mo_oauth_email_verify_check  = isset( $mo_oauth_email_verify_config['mo_oauth_email_verify_check'] ) ? $mo_oauth_email_verify_config['mo_oauth_email_verify_check'] : '';
	$mo_oauth_email_verify_key    = isset( $mo_oauth_email_verify_config['mo_oauth_idp_email_verified_key'] ) ? $mo_oauth_email_verify_config['mo_oauth_idp_email_verified_key'] : '';
	$mo_oauth_email_verify_value  = isset( $mo_oauth_email_verify_config['mo_oauth_idp_email_verified_value'] ) ? $mo_oauth_email_verify_config['mo_oauth_idp_email_verified_value'] : '';
	// The free plugin has a single app; the "missing claim" option is stored on it.
	$appslist                     = get_option( 'mo_oauth_apps_list', array() );
	$first_app                    = is_array( $appslist ) && ! empty( $appslist ) ? reset( $appslist ) : null;
	$mo_oauth_trust_missing_claim = mooauth_app_trusts_email_without_claim( $first_app );
	?>
<div id="mo_oauth_advance_security_settings" class="mo_table_layout mo_oauth_attribute_page_font mo_oauth_outer_div">
	<form id="mo_oauth_email_verified_settings_form" name="mo_oauth_email_verified_settings_form" method="post" action="">
		<?php wp_nonce_field( 'mo_oauth_email_verified_form', 'mo_oauth_email_verified_form_field' ); ?>
		<input type="hidden" name="option" value="mo_oauth_email_verified" />
		<table class="mo_settings_table mo_oauth_client_mapping_table">
			<tbody>
			<tr class="mo_oauth_configure_table_rows">
				<td>
				<div>
				<h3 class="mo_oauth_attribute_map_heading mo_oauth_x_signinsettings_3">
				<?php esc_html_e( 'Advance Security Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?></h3></div>
				</td>
			</tr>
			<tr>
			<td class="mo_oauth_x_signinsettings_4">
			<span>
				<?php esc_html_e( 'Allow login to Verified IDP Account', 'miniorange-login-with-eve-online-google-facebook' ); ?>
			</span>
			<br>
			<span class="mo_oauth_checkbox-disclaimer">
				<?php esc_html_e( '(  Allow SSO login to existing WordPress accounts only when the IdP marks the field below as verified. )', 'miniorange-login-with-eve-online-google-facebook' ); ?>
			</span>
			</td>
			<td class="mo_oauth_contact_heading">
			<input type="checkbox" name="mo_oauth_email_verify_check" class="mo_input_checkbox" id="email-verified-checkbox" value ="true" 
				<?php
				if ( isset( $mo_oauth_email_verify_check ) ) {
					if ( 'true' === $mo_oauth_email_verify_check ) {
						echo 'checked';
					}
				};
				?>
				/>
			</td>
		</tr>
			</tbody></table>
			<table class="mo_settings_table mo_oauth_configure_table mo_oauth_client_mapping_table"> <tbody>
		<tr id="email-verified-keys-row" class="mo_oauth_x_signinsettings_5">
		<td >
			<label for="email-input1"><strong class="mo_strong"><?php esc_html_e( 'Key', 'miniorange-login-with-eve-online-google-facebook' ); ?> <span class="mo_oauth_x_demo_3">*</span>: </strong></label>
			</td> <td>
			<input 
	class="mo_oauth_input mo_oauth_x_signinsettings_6"
	name="mo_oauth_idp_email_verified_key"
	type="text"
	placeholder="Enter the attribute Key to be verified"
	value="<?php echo isset( $mo_oauth_email_verify_key ) ? esc_attr( $mo_oauth_email_verify_key ) : ''; ?>" 
/>

			</td>
		</tr>
		<tr id="email-verified-values-row" class="mo_oauth_x_signinsettings_5">
		<td>
			<label for="email-input2"><strong class="mo_strong"><?php esc_html_e( 'Value', 'miniorange-login-with-eve-online-google-facebook' ); ?> <span class="mo_oauth_x_demo_3">*</span>: </strong></label> </td> <td>
			<input 
	name="mo_oauth_idp_email_verified_value"
	class="mo_oauth_input mo_oauth_x_signinsettings_6"
	type="text"
	placeholder="Enter the attribute Value to be verified"
	value="<?php echo isset( $mo_oauth_email_verify_value ) ? esc_attr( $mo_oauth_email_verify_value ) : ''; ?>"
/>

		</td>
		</tr>
		<tr id="email-verified-missing-claim-row" class="mo_oauth_x_signinsettings_5">
		<td>
			<label for="mo_oauth_trust_idp_email_without_claim"><strong class="mo_strong"><?php esc_html_e( 'Allow login when the IdP does not send this claim', 'miniorange-login-with-eve-online-google-facebook' ); ?>:</strong></label>
			<br>
			<span class="mo_oauth_checkbox-disclaimer">
				<?php esc_html_e( '( Not recommended. Enable only if your IdP never sends an email-verified claim AND users cannot choose an arbitrary email there, e.g. a single-tenant company directory. Otherwise anyone who can register that email at the IdP can log in to the matching WordPress account. )', 'miniorange-login-with-eve-online-google-facebook' ); ?>
			</span>
		</td>
		<td>
			<input type="checkbox" name="mo_oauth_trust_idp_email_without_claim" id="mo_oauth_trust_idp_email_without_claim" class="mo_input_checkbox" value="true" <?php checked( $mo_oauth_trust_missing_claim ); ?> <?php disabled( empty( $first_app ) ); ?> />
		</td>
		</tr>
		</tbody>
	</table>
	<table class="mo_settings_table">
		<tr>
			<td>
				<input type="submit" class="button button-primary button-large" value="<?php esc_html_e( 'Save Settings', 'miniorange-login-with-eve-online-google-facebook' ); ?>">
			</td>
			<td>&nbsp;</td>
		</tr>
	</table>
	</form>
</div>
	<?php
}
