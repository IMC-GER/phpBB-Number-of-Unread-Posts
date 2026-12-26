<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\numberofunrdposts\acp;

class acp_noup_module
{
	public $page_title;
	public $tpl_name;
	public $u_action;

	public function main($id, $mode)
	{
		global $phpbb_container;

		$language = $phpbb_container->get('language');
		$language->add_lang('info_acp_numberofunrdposts', 'imcger/numberofunrdposts');

		switch ($mode)
		{
			case 'settings':
				$admin_controller = $phpbb_container->get('imcger.numberofunrdposts.admin.controller');

				$admin_controller->set_page_url($this->u_action);

				$this->tpl_name = 'acp_noup_body';
				$this->page_title = $language->lang('NOUP_TITLE');

				$admin_controller->display_options();
			break;
		}
	}
}
