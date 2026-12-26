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
// ’ « » “ ” …
//

$lang = array_merge($lang, [
	// Tooltips
	'NOUP_UNREAD_REPLIES' => [
		1 => 'There is one unread reply in this topic.',
		2 => 'There are %d unread replies in this topic.',
	],
	'NOUP_UNREAD_POSTS' => [
		0 => 'This topic has no unread posts.',
		1 => 'There is one unread post in this topic.',
		2 => 'There are %d unread posts in this topic.',
	],
	'NOUP_UNREAD_TOPICS' => [
		0 => 'There are no unread posts.',
		1 => 'There is one topic with unread posts.',
		2 => 'There are %d topics with unread posts.',
	],
	'NOUP_PASSWORDED_FORUMS' => 'This forum is password-protected.',
]);
