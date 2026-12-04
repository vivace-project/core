/*!
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * ---------------------------------------------------------------
 *
 * Originally part of the Sonata Project package.
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */

jQuery(() => {
  jQuery('.sidebar-toggle').on('click', () => {
    if (document.cookie.includes('vivace_sidebar_hide=1')) {
      document.cookie = 'vivace_sidebar_hide=0;path=/';

      return;
    }

    document.cookie = 'vivace_sidebar_hide=1;path=/';
  });
});
