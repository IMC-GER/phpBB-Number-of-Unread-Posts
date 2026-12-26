<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\numberofunrdposts\migrations;

class v_1_1_0 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['imcger_noup_badge_dspl']);
	}

	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v33x\v331'];
	}

	public function update_data()
	{
		return [
			['config.add', ['imcger_noup_badge_dspl', 1]],
			['config.add', ['imcger_noup_text_dspl', 1]],
			['config.add', ['imcger_noup_tooltip_dspl', 1]],

			['module.add', [
				'acp',
				'ACP_CAT_DOT_MODS',
				'NOUP_TITLE',
			]],
			['module.add', [
				'acp',
				'NOUP_TITLE',
				[
					'module_basename'	=> '\imcger\numberofunrdposts\acp\acp_noup_module',
					'modes'				=> ['settings'],
				],
			]],
		];
	}
}
