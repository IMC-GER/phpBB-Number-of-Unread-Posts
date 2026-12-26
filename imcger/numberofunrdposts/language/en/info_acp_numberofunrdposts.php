<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (! defined( 'IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, [
	// Language pack author
	'NOUP_LANG_DESC'			=> 'English',
	'NOUP_LANG_EXT_VER'			=> '1.1.0',
	'NOUP_LANG_AUTHOR'			=> 'IMC-Ger',

	// ACP settings
	'NOUP_TITLE'				=> 'Number of unread posts',
	'NOUP_TITLE_EXPLAIN'		=> 'Settings for displaying the number of unread topics and posts.',
	'NOUP_SETTINGS'				=> 'Settings',
	'NOUP_SETTING_SAVED'		=> 'Settings saved successfully.',
	'NOUP_TOOLTIP_DSPL'			=> 'Display as tooltip',
	'NOUP_TOOLTIP_DSPL_EXPLAIN'	=> 'The number of unread topics and posts is displayed as a tooltip of the topics title in the forums and topics list.',
	'NOUP_BADGE_DSPL'			=> 'Display as badge',
	'NOUP_BADGE_DSPL_EXPLAIN'	=> 'The number of unread topics and posts is displayed as an badge next to the forum or topic icon.',
	'NOUP_TEXT_DSPL'			=> 'Display as text',
	'NOUP_TEXT_DSPL_EXPLAIN'	=> 'The number of unread topics and posts is displayed in the “Topics/Replies” column in the forums and topic lists.',

	// Check php and phpBB extension requirments
	'IMCGER_REQUIRE_SERVER_SIDE_MARKING' => 'For this extension to work, <u><a href="%s">Server-Side topic marking</a></u> must be enabled.<br>Please update your settings.',
	'IMCGER_REQUIRE_PHP'				 => 'Your php Version is %1$s. Version %2$s is required.',
	'IMCGER_REQUIRE_PHPBB'				 => 'Your phpBB Version is %1$s. Version %2$s is required.',
]);
