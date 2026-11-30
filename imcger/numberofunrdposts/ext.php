<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\numberofunrdposts;

class ext extends \phpbb\extension\base
{
	public function is_enableable()
	{
		// If phpBB version 3.2 or less cancel
		if (phpbb_version_compare(PHPBB_VERSION, '3.3.0', '<'))
		{
			return false;
		}

		$config		 = $this->container->get('config');
		$ext_manager = $this->container->get('ext.manager');
		$language	 = $this->container->get('language');
		$path_helper = $this->container->get('path_helper');
		$language->add_lang('info_acp_numberofunrdposts', 'imcger/numberofunrdposts');

		$error_message 	= [];

		// "Enable server-side topic marking" must be active.
		if (!$config['load_db_lastread'])
		{
			$acp_url		 = $path_helper->get_phpbb_root_path() . ($path_helper->get_adm_relative_path() ?: 'adm/') . 'index.' . $path_helper->get_php_ext();
			$error_message[] = $language->lang('IMCGER_REQUIRE_SERVER_SIDE_MARKING', append_sid($acp_url, 'i=acp_board&amp;mode=load#load_db_lastread'));
		}

		// Check php and phpBB extension requirments
		$ext_requirements = new \imcger\numberofunrdposts\core\imcger_ext_requirements($ext_manager, $language, $this->extension_name);
		$requirements	  = $ext_requirements->check();

		if ($requirements !== true)
		{
			$error_message = array_merge($error_message, $requirements);
		}

		return empty($error_message) ? true : $error_message;
	}
}
