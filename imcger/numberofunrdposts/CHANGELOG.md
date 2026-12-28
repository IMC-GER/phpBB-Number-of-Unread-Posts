# Number of unread posts

## Changelog
- v1.1.0-rc2 28.12.2026
  - Added: A badge has been added to the forum icon displaying the number of unread topics.
  - Added: A badge has been added to the topic icon displaying the number of unread posts.
  - Added: The number of unread topics has been added to the 'TOPICS' column in the 'Index' and 'Forum' views.
  - Added: The number of unread posts has been added to the 'REPLIES' column in the topics list.
  - Added: Added an ACP module for settings.
  - Added: The display of the tooltip can be turned on or off.
  - Added: The display of the badge can be turned on or off.
  - Added: The display of the number of unread posts in the replies or topica column can be turned on or off.
  - Fixed: phpBB Debug Warning: Undefined variable $subforum_id.
  
- v1.0.4 22.12.2026
  - Added: Change title when forums or topics mark unread.
  - Fixed: Sometimes the list of passworded forums is read before the password is checked. 
  - Fixed: Don't count subforum when the parent is passworded.

- v1.0.3 30.11.2026
  - Changed: Checking variables in `noup_main_listener.php` to make the code more robust.
  - Changed: Escaping all JS variable in TWIG.
  - Changed: Don't count moved topics.
  - Changed: Don't count passworded forums.
  - Fixed: `trim()` Incorrect quotation marks corrected.
  - Fixed: Typos in `ext.php` and `README.md`.
  - Fixed: Issue with PostgreSQL.

- v1.0.2 26.10.2026
  - Fixed: The number of unread topics from grandchild forums are not included in the count.
  - Fixed: The number of unread topics/posts count from invisible posts.
  - Added: Check in `ext.php` that “Enable server-side topic marking” is enabled.
  - Changed: Check requirments with class `imcger_ext_requirements`.
  - Changed: Don't change title in links and moved topics.
  - Changed: Specifier in language string change to number.
  - Changed: Parse the subforum URL-query-parameters and extract the 'f' value.
  - Changed: Checking whether subforums are allowed for the user.
  - Changed: Only change tooltip when user is registered and “Enable server-side topic marking” is active.

- v1.0.1 24.09.2026
  - Changed: Use TWIG to build the JavaScript code in the template.

- v1.0.0 06.09.2026

## License
[GPLv2](https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html)
