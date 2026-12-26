<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\numberofunrdposts\controller;

class noup_admin_controller
{
	protected string $u_action = '';

	public function __construct(
		protected \phpbb\config\config $config,
		protected \phpbb\template\template $template,
		protected \phpbb\language\language $language,
		protected \phpbb\request\request $request,
		protected \phpbb\extension\manager $ext_manager
	)
	{
	}

	public function display_options(): void
	{
		$this->language->add_lang('info_acp_numberofunrdposts', 'imcger/numberofunrdposts');

		add_form_key('imcger/numberofunrdposts');

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('imcger/numberofunrdposts'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$this->config->set('imcger_noup_tooltip_dspl', $this->request->variable('imcger_noup_tooltip_dspl', false));
			$this->config->set('imcger_noup_badge_dspl', $this->request->variable('imcger_noup_badge_dspl', false));
			$this->config->set('imcger_noup_text_dspl', $this->request->variable('imcger_noup_text_dspl', false));

			trigger_error($this->language->lang('NOUP_SETTING_SAVED') . adm_back_link($this->u_action));
		}

		$metadata_manager = $this->ext_manager->create_extension_metadata_manager('imcger/numberofunrdposts');

		$this->template->assign_vars([
			'U_ACTION'			=> $this->u_action,
			'NOUP_TOOLTIP_DSPL'	=> (bool) $this->config['imcger_noup_tooltip_dspl'],
			'NOUP_BADGE_DSPL'	=> (bool) $this->config['imcger_noup_badge_dspl'],
			'NOUP_TEXT_DSPL'	=> (bool) $this->config['imcger_noup_text_dspl'],
			'NOUP_TITLE'		=> $metadata_manager->get_metadata('display-name'),
			'NOUP_EXT_VER'		=> $metadata_manager->get_metadata('version'),
		]);
	}

	public function set_page_url(string $u_action): void
	{
		$this->u_action = $u_action;
	}
}
