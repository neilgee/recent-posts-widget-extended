# Recent Posts Widget Extended

Community-maintained security build of [Recent Posts Widget Extended](https://wordpress.org/plugins/recent-posts-widget-extended/), originally developed by Ga Satrya. The plugin retains its original GPL-3.0-or-later license, WordPress plugin folder, widget ID, and `[rpwe]` shortcode.

## Version 2.0.3-local.1

This build addresses CVE-2025-6757. It escapes the Read More label and sanitizes shortcode output. The shortcode displays only published, password-free posts from publicly viewable post types.

When packaging the source for WordPress, place the plugin files in a folder named `recent-posts-widget-extended` before zipping it. Use that folder name when replacing an existing installation so WordPress can continue to load the same plugin entry point.
