<?php
/**
 * Number of unread posts
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, Thorsten Ahlers
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace imcger\numberofunrdposts\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class noup_main_listener implements EventSubscriberInterface
{
	protected array $num_unrd_posts;
	protected array	$num_unrd_topics;
	protected array	$search_num_unrd_posts;
	protected array	$recenttopics_num_unrd_posts;
	protected array $js_subforums_title;
	protected array|null $passworded_forums = null;

	public function __construct
	(
		protected \phpbb\db\driver\driver_interface $db,
		protected \phpbb\content_visibility $content_visibility,
		protected \phpbb\template\template $template,
		protected \phpbb\language\language $language,
		protected \phpbb\config\config $config,
		protected \phpbb\user $user,
		protected \phpbb\auth\auth $auth,
	)
	{
		$this->num_unrd_posts	  			= [];
		$this->num_unrd_topics	  			= [];
		$this->search_num_unrd_posts		= [];
		$this->recenttopics_num_unrd_posts	= [];
		$this->js_subforums_title			= [];
	}

	public static function getSubscribedEvents(): array
	{
		return [
			'core.user_setup_after'					   => 'user_setup_after',
			'core.viewforum_modify_topics_data'		   => 'viewforum_modify_topics_data',
			'core.viewforum_modify_topicrow'		   => 'viewforum_modify_topicrow',
			'core.display_forums_before'			   => 'display_forums_before',
			'core.display_forums_modify_template_vars' => 'display_forums_modify_template_vars',
			'core.display_forums_after'				   => 'display_forums_after',
			'core.search_modify_rowset'				   => 'search_modify_rowset',
			'core.search_modify_tpl_ary'			   => 'modify_tpl_ary',
			'imcger.recenttopicsng.modify_topics_list' => 'recenttopics_get_topics_list',
			'imcger.recenttopicsng.modify_tpl_ary'	   => 'modify_tpl_ary',
			'avathar.recenttopics.modify_topics_list'  => 'recenttopics_get_topics_list',
			'avathar.recenttopics.modify_tpl_ary'	   => 'modify_tpl_ary',
		];
	}

	/**
	 * Set the language vars
	 */
	public function user_setup_after(): void
	{
		$this->language->add_lang('noup_common', 'imcger/numberofunrdposts');

		$this->template->assign_vars([
			'S_NOUP_ACTIVE'		  => $this->user->data['is_registered'] && $this->config['load_db_lastread'] && ($this->config['imcger_noup_tooltip_dspl'] || $this->config['imcger_noup_badge_dspl'] || $this->config['imcger_noup_text_dspl']),
			'S_NOUP_TOOLTIP_DSPL' => (bool) $this->config['imcger_noup_tooltip_dspl'],
			'S_NOUP_BADGE_DSPL'	  => (bool) $this->config['imcger_noup_badge_dspl'],
			'S_NOUP_TEXT_DSPL'	  => (bool) $this->config['imcger_noup_text_dspl'],
		]);
	}

	/**
	 * Get the number of unread topics
	 */
	public function display_forums_before(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'])
		{
			$this->num_unrd_topics = $this->get_num_unrd_topics(array_column($event['forum_rows'], 'forum_id'));
		}
	}

	/**
	 * Get the number of unread posts
	 */
	public function viewforum_modify_topics_data(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'])
		{
			$this->num_unrd_posts = $this->get_num_unrd_posts($event['topic_list']);
		}
	}

	/**
	 * Get the number of unread topics in search mode
	 */
	public function search_modify_rowset(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'] && $event['show_results'] == 'topics')
		{
			$topic_list = array_keys($event['rowset']);

			if (count($topic_list))
			{
				$this->search_num_unrd_posts = $this->get_num_unrd_posts($topic_list);
			}
		}
	}

	/**
	 * Get the number of unread topic for "Recent Topics NG"
	 */
	public function recenttopics_get_topics_list(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'])
		{
			$this->recenttopics_num_unrd_posts = $this->get_num_unrd_posts($event['topic_list']);
		}
	}

	/**
	 * Set template vars for forum index and forum category
	 */
	public function display_forums_modify_template_vars(object $event): void
	{
		if (!$this->user->data['is_registered'] || !$this->config['load_db_lastread'])
		{
			return;
		}

		$forum_row		= $event['forum_row'];
		$subforums_row	= $this->config['imcger_noup_tooltip_dspl'] ? $event['subforums_row'] : [];
		$forum_id		= $forum_row['FORUM_ID'];
		$num_unrd_topic = $this->num_unrd_topics[$forum_id] ?? 0;

		foreach ($subforums_row as $subforum)
		{
			$subforum_id		= 0;
			$num_subforum_topic = 0;
			$subforum_url		= htmlspecialchars_decode($subforum['U_SUBFORUM'], ENT_COMPAT);
			parse_str((string) parse_url($subforum_url, PHP_URL_QUERY), $query_ary);

			if (isset($query_ary['f']))
			{
				$subforum_id		= (int) $query_ary['f'];
				$num_subforum_topic = $this->num_unrd_topics[$subforum_id] ?? 0;
			}

			$this->js_subforums_title[] = [
				'URL'	=> $subforum_url,
				'TITLE' => in_array($subforum_id, $this->get_passworded_forums()) ? $this->language->lang('NOUP_PASSWORDED_FORUMS') : $this->language->lang('NOUP_UNREAD_TOPICS', (int) $num_subforum_topic),
			];
		}

		if (in_array($forum_id, $this->get_passworded_forums()) && $this->config['imcger_noup_tooltip_dspl'])
		{
			$forum_row['FORUM_FOLDER_IMG_ALT'] = $this->language->lang('NOUP_PASSWORDED_FORUMS');
		}
		else
		{
			if ($this->config['imcger_noup_tooltip_dspl'])
			{
				// Unread post in a tooltip in the topic list
				$forum_row['FORUM_FOLDER_IMG_ALT'] = $this->language->lang('NOUP_UNREAD_TOPICS', (int) $num_unrd_topic);
			}

			if ($num_unrd_topic > 0)
			{
				if ($this->config['imcger_noup_badge_dspl'])
				{
					// Unread topics in a badge in the forum list
					$forum_row['NOUP_FORUM_TOPICS_COUNTER'] = $num_unrd_topic < 100 ? $num_unrd_topic : '99+';
				}

				if ($this->config['imcger_noup_text_dspl'])
				{
					// Unread topics in the forum list
					$forum_row['TOPICS'] = $this->build_html_output($forum_row['TOPICS'], $num_unrd_topic);
				}
			}
		}

		$event['forum_row'] = $forum_row;
	}

	/**
	 * Set template vars for topics
	 */
	public function viewforum_modify_topicrow(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'])
		{
			$topic_row = $event['topic_row'];

			if (isset($topic_row['TOPIC_IMG_STYLE']) && !in_array($topic_row['TOPIC_IMG_STYLE'], ['forum_link', 'topic_moved']))
			{
				$num_unrd_post = $this->num_unrd_posts[$topic_row['TOPIC_ID']] ?? 0;

				if ($this->config['imcger_noup_tooltip_dspl'])
				{
					// Unread post in a tooltip in the topic list
					$topic_row['TOPIC_FOLDER_IMG_ALT'] = $this->language->lang('NOUP_UNREAD_POSTS', (int) $num_unrd_post);
				}

				if ($num_unrd_post > 0)
				{
					if ($this->config['imcger_noup_badge_dspl'])
					{
						// Unread post in a badge in the topic list
						$topic_row['NOUP_TOPIC_POSTS_COUNTER'] = $num_unrd_post < 100 ? $num_unrd_post : '99+';
					}

					if ($this->config['imcger_noup_text_dspl'])
					{
						// Unread replies in the topic list
						$unrd_replies = min($topic_row['REPLIES'], $num_unrd_post);
						if ($unrd_replies > 0)
						{
							$topic_row['REPLIES'] = $this->build_html_output($topic_row['REPLIES'], $unrd_replies, $topic_row['U_NEWEST_POST']);
						}
					}
				}
			}

			$event['topic_row'] = $topic_row;
		}
	}

	/**
	 * Set template vars for "Recent Topics NG" and topics in search mode
	 */
	public function modify_tpl_ary(object $event): void
	{
		if ($this->user->data['is_registered'] && $this->config['load_db_lastread'])
		{
			$row			= $event['row'];
			$tpl_ary		= $event['tpl_ary'];
			$num_unrd_posts = $this->search_num_unrd_posts[$row['topic_id']] ?? $this->recenttopics_num_unrd_posts[$row['topic_id']] ?? 0;

			if (isset($tpl_ary['TOPIC_IMG_STYLE']) && !in_array($tpl_ary['TOPIC_IMG_STYLE'], ['forum_link', 'topic_moved']))
			{
				if ($this->config['imcger_noup_tooltip_dspl'])
				{
					// Unread post in a tooltip in the topic list
					$tpl_ary['TOPIC_FOLDER_IMG_ALT'] = $this->language->lang('NOUP_UNREAD_POSTS', (int) $num_unrd_posts);
				}

				if ($num_unrd_posts > 0)
				{
					if ($this->config['imcger_noup_badge_dspl'])
					{
						// Unread post in a badge in the topic list
						$tpl_ary['NOUP_TOPIC_POSTS_COUNTER'] = $num_unrd_posts < 100 ? $num_unrd_posts : '99+';
					}

					if ($this->config['imcger_noup_text_dspl'])
					{
						// Unread replies in the topic list
						$topic_replies = $tpl_ary['REPLIES'] ?? $tpl_ary['TOPIC_REPLIES'] ?? 0;
						$unrd_replies  = min($topic_replies, $num_unrd_posts);
						if ($unrd_replies > 0)
						{
							if (isset($tpl_ary['REPLIES']))
							{
								$tpl_ary['REPLIES'] = $this->build_html_output($topic_replies, $unrd_replies, $tpl_ary['U_NEWEST_POST']);
							}
							else
							{
								$tpl_ary['TOPIC_REPLIES'] = $this->build_html_output($topic_replies, $unrd_replies, $tpl_ary['U_NEWEST_POST']);
							}
						}
					}
				}
			}

			$event['tpl_ary'] = $tpl_ary;
		}
	}

	/**
	 * Set JS to customize the title attribute of subforums
	 */
	public function display_forums_after(): void
	{
		if (count($this->js_subforums_title))
		{
			$this->template->assign_vars([
				'noup_subforums_title' => $this->js_subforums_title,
			]);
		}
	}

	/**
	 * Get the number of unread posts
	 */
	public function get_num_unrd_posts(array $topic_list): array
	{
		$allowed_forum_ids = $this->get_allowed_forum_ids();
		$topic_list		   = array_map('intval', $topic_list);

		if (empty($allowed_forum_ids) || empty($topic_list))
		{
			return [];
		}

		$user_id	= (int) $this->user->data['user_id'];
		$last_mark	= (int) $this->user->data['user_lastmark'];

		$sql_array = [
			'SELECT'	=> 'p.topic_id, COUNT(p.topic_id) AS unread_post_counter',
			'FROM'		=> [POSTS_TABLE => 'p',	],
			'LEFT_JOIN' => [
				[
					'FROM' => [TOPICS_TRACK_TABLE => 'tt', ],
					'ON'   => "tt.user_id = {$user_id}
							AND tt.topic_id = p.topic_id",
				],
				[
					'FROM' => [FORUMS_TRACK_TABLE => 'ft', ],
					'ON'   => "ft.user_id = {$user_id}
							AND ft.forum_id = p.forum_id",
				],
			],
			'WHERE'		=> $this->db->sql_in_set('p.topic_id', $topic_list) . '
						AND ' . $this->db->sql_in_set('p.forum_id', $allowed_forum_ids) . '
						AND ' . (string) $this->content_visibility->get_global_visibility_sql('post', [], 'p.') . "
						AND p.post_time > COALESCE(tt.mark_time, ft.mark_time, {$last_mark}, 0)",
			'GROUP_BY'	=> 'p.topic_id',
		];

		$sql	 = $this->db->sql_build_query('SELECT', $sql_array);
		$result	 = $this->db->sql_query($sql);
		$row_set = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return array_combine(array_column($row_set, 'topic_id'), array_column($row_set, 'unread_post_counter'));
	}

	/**
	 * Get the number of unread topics
	 */
	public function get_num_unrd_topics(array $forum_ids): array
	{
		$allowed_forum_ids = $this->get_allowed_forum_ids();
		$forum_ids		   = array_map('intval', $forum_ids);

		if (empty($allowed_forum_ids) || empty($forum_ids))
		{
			return [];
		}

		// Add allowed subforums to the forum list
		$sql_array_forum_ids = [
			'SELECT'	=> 'f1.forum_id, f1.parent_id, f1.right_id',
			'FROM'		=> [FORUMS_TABLE => 'f1', ],
			'LEFT_JOIN' => [
				[
					'FROM' => [FORUMS_TABLE => 'f2', ],
					'ON'   => $this->db->sql_in_set('f2.forum_id', $forum_ids),
				],
			],
			'WHERE'		=> '(f1.forum_id = f2.forum_id
						OR (f1.left_id > f2.left_id
							AND f1.right_id < f2.right_id))',
			'ORDER_BY'	=> 'f1.right_id ASC',
		];

		$sql		= $this->db->sql_build_query('SELECT_DISTINCT', $sql_array_forum_ids);
		$result		= $this->db->sql_query($sql);
		$forum_ids	= $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$count_forum_ids = array_intersect(array_map('intval', array_column($forum_ids, 'forum_id')), $allowed_forum_ids);

		if (empty($count_forum_ids))
		{
			return [];
		}

		$user_id   = (int) $this->user->data['user_id'];
		$last_mark = (int) $this->user->data['user_lastmark'];

		$sql_array = [
			'SELECT'	=> 't.forum_id, COUNT(t.topic_id) AS unread_topics_counter ',
			'FROM'		=> [TOPICS_TABLE => 't', ],
			'LEFT_JOIN' => [
				[
					'FROM' => [TOPICS_TRACK_TABLE => 'tt', ],
					'ON'   => "tt.user_id = {$user_id}
							AND tt.topic_id = t.topic_id",
				],
				[
					'FROM' => [FORUMS_TRACK_TABLE => 'ft', ],
					'ON'   => "ft.user_id = {$user_id}
							AND ft.forum_id = t.forum_id",
				],
			],
			'WHERE'		=> $this->db->sql_in_set('t.forum_id', $count_forum_ids) . '
						AND t.topic_moved_id = 0
						AND ' . (string) $this->content_visibility->get_global_visibility_sql('topic', [], 't.') . "
						AND t.topic_last_post_time > COALESCE(tt.mark_time, ft.mark_time, {$last_mark}, 0)",
			'GROUP_BY'	=> 't.forum_id',
		];

		$sql	 = $this->db->sql_build_query('SELECT', $sql_array);
		$result	 = $this->db->sql_query($sql);
		$row_set = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$unread_topics_counter = array_combine(array_column($row_set, 'forum_id'), array_column($row_set, 'unread_topics_counter'));

		// Add the number of unread topics of the children to the parent forum
		foreach ($forum_ids as $forum_id)
		{
			if ($forum_id['parent_id'])
			{
				if (!isset($unread_topics_counter[$forum_id['parent_id']]))
				{
					$unread_topics_counter[$forum_id['parent_id']] = 0;
				}

				$unread_topics_counter[$forum_id['parent_id']] += $unread_topics_counter[$forum_id['forum_id']] ?? 0;
			}
		}

		return $unread_topics_counter;
	}

	/**
	 * Get the IDs of all forums the user is allowed to read
	 */
	protected function get_allowed_forum_ids(): array
	{
		$allowed_forum_ids = [];

		foreach ($this->auth->acl_getf('f_read') as $forum_id => $allowed)
		{
			if (!empty($allowed['f_read']))
			{
				$allowed_forum_ids[] = (int) $forum_id;
			}
		}

		$allowed_forum_ids = array_diff($allowed_forum_ids, $this->get_passworded_forums());

		return $allowed_forum_ids;
	}

	/**
	 * Get the IDs of the password-protected forums
	 */
	protected function get_passworded_forums(): array
	{
		if ($this->passworded_forums === null)
		{
			$this->passworded_forums = $this->user->get_passworded_forums();
		}

		return $this->passworded_forums;
	}

	/**
	 * Build the html output for the display in the TOPICS and REPLIES column
	 */
	protected function build_html_output(int $replies, int $unrd_replies, string|bool $url = false): string
	{
		$link	= ($url == false) ? $unrd_replies : ('<a href="' . $url . '">' . $unrd_replies . '</a>');
		$lang	= ($url == false) ? $this->language->lang('NOUP_UNREAD_TOPICS', (int) $unrd_replies) : $this->language->lang('NOUP_UNREAD_REPLIES', (int) $unrd_replies);

		$output	= '<span  class="noup-tooltip" title="' . $lang . '">' . $replies . '<span  class="noup-replies"><span class="noup-delimiter">|</span>' . $link . '</span></span>';

		return $output;
	}
}
