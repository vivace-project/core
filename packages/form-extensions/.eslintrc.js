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

module.exports = {
  parserOptions: {
    ecmaVersion: 'latest',
  },
  extends: ['airbnb-base', 'prettier'],
  env: {
    browser: true,
    jquery: true,
  },
  plugins: ['header'],
  rules: {
    'arrow-body-style': 'off',
    'class-methods-use-this': 'off',
    // Imported files carry two-part headers, which vivace-project/sonata-fork checks.
    'header/header': 'off',
    'import/no-webpack-loader-syntax': 'off',
    'lines-between-class-members': 'off',
    'no-param-reassign': ['error', { 'props': false }],
  },
};
