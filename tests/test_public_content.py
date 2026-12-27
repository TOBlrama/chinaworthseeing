import sys
import unittest
from pathlib import Path
sys.path.insert(0, str(Path(__file__).resolve().parents[1] / 'recovery/sanitized-site'))
from public_content import select_public_posts

class PublicContentTests(unittest.TestCase):
    def test_protected_private_and_ancestor_records_are_excluded(self):
        def row(i, **changes):
            return dict(ID=i, post_type='page', post_status='publish', post_parent=0, post_password='', **changes)
        records=[row(i) for i in range(1, 10)]
        records[1]['post_password']='secret'
        records[2].update(post_type='attachment', post_status='inherit', post_parent=2)
        records[3]['post_status']='private'
        records[4]['post_parent']=4
        records[5]['post_parent']=99
        records[6]['post_parent']=8
        records[7]['post_parent']=7
        records[8].update(post_type='attachment', post_status='inherit', post_parent=1)
        self.assertEqual([r['ID'] for r in select_public_posts(records)], [1,9])
        self.assertEqual(records[1]['post_password'], 'secret')

if __name__ == '__main__': unittest.main()
