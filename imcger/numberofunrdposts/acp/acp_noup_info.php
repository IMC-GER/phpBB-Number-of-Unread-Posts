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

class acp_noup_info
{
	public function module()
	{
		return [
			'filename'	=> '\imcger\numberofunrdposts\acp\acp_noup_module',
			'title'		=> 'NOUP_TITLE',
			'modes'		=> [
				'settings'	=> [
					'title'	=> 'NOUP_SETTINGS',
					'auth'	=> 'ext_imcger/numberofunrdposts && acl_a_board',
					'cat'	=> ['NOUP_TITLE'],
				],
			],
		];
	}
}
