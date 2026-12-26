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
// ’ « » “ ” … „ “
//

$lang = array_merge($lang, [
	// Tooltips
	'NOUP_UNREAD_REPLIES' => [
		1 => 'Dieses Thema enthält eine ungelesene Antwort.',
		2 => 'Dieses Thema enthält %d ungelesene Antworten.',
	],
	'NOUP_UNREAD_POSTS' => [
		0 => 'Dieses Thema enthält keine ungelesenen Beiträge.',
		1 => 'Dieses Thema enthält einen ungelesenen Beitrag.',
		2 => 'Dieses Thema enthält %d ungelesene Beiträge.',
	],
	'NOUP_UNREAD_TOPICS' => [
		0 => 'Es gibt keine ungelesenen Beiträge.',
		1 => 'Es gibt ein Thema mit ungelesenen Beiträgen.',
		2 => 'Es gibt %d Themen mit ungelesenen Beiträgen.',
	],
	'NOUP_PASSWORDED_FORUMS' => 'Dies Forum ist passwortgeschützt.',
]);
