"""Select public records without turning protected content into public content."""

PUBLIC_TYPES = {'page', 'attachment', 'nav_menu_item', 'custom_css',
                'wp_global_styles', 'wp_navigation', 'wp_template'}


def select_public_posts(records):
    by_id = {row['ID']: row for row in records}

    def public(row, seen):
        if row['ID'] in seen or row.get('post_password'):
            return False
        if row.get('post_status') not in ('publish', 'inherit'):
            return False
        parent = row.get('post_parent', 0)
        if parent:
            ancestor = by_id.get(parent)
            return ancestor is not None and public(ancestor, seen | {row['ID']})
        return True

    return [dict(row) for row in records
            if row.get('post_type') in PUBLIC_TYPES and public(row, set())]
