# Changelog

The changes of `vivace-project/admin-bundle` by release. The packages of Vivace Core are developed in
[vivace-project/core](https://github.com/vivace-project/core) and released together.

## 1.1.0

### Added

- Add the label of the ODS export and document large exports ([c1e2d54](https://github.com/vivace-project/core/commit/c1e2d5418130297074202e99af9c6a816181a151))

### Changed

- Ignore a requested sort field that is neither a list field nor the default sort field ([0c180e7](https://github.com/vivace-project/core/commit/0c180e715061f5267820034b590de8112c92c4db))
- Resolve admin controller arguments only from the `_vivace_admin` request attribute, not from the query string or the body ([63b6dd2](https://github.com/vivace-project/core/commit/63b6dd2c8b19984731345e7b91097961f5b4372c))
- Limit the length of element ids and the number of parts tried as one property name in the admin helper ([d2c4134](https://github.com/vivace-project/core/commit/d2c4134bad8f8b548a7bab130c82bcfd66fdb80a))

### Fixed

- Fix the empty masks of the ACL permission map, which denied every permission with the ACL security handler ([a333463](https://github.com/vivace-project/core/commit/a3334638ea2f149a30096f7757819e71eea86248))
- Look for an existing owner in the object entries of an ACL instead of adding the same owner again ([9eb2fa7](https://github.com/vivace-project/core/commit/9eb2fa710b3a9015844eb2e4218c8739e5260837))
- Undo the preparation of the filter form on a list that the browser restores from its back/forward cache, which left the filter button disabled and the filter fields without their names ([e8e4730](https://github.com/vivace-project/core/commit/e8e4730df3a18e6d59ed27b0db6bd13454dbf8e7))
- Answer 404 instead of 500 when the object of a child admin belongs to another parent ([c22dddf](https://github.com/vivace-project/core/commit/c22dddf9a5ca74927bc9a98d377592e518d6d797))
- Use the object of the parent form as parent of new embedded objects instead of loading the parent by the id in the request ([26c47bb](https://github.com/vivace-project/core/commit/26c47bb9637be95346325d14d967ed971fb64094))
- Show the validation errors in the modal of a model list field as text ([779d4f1](https://github.com/vivace-project/core/commit/779d4f120b83594688e309ada8692dce79e334f3))
- Check the association with every parent of a nested child admin, not only the direct one, also in the list and create actions ([554a9a2](https://github.com/vivace-project/core/commit/554a9a29af18aad3a7d96f54aef7dc962b33b294))
- Select the rows in between when shift-clicking a checkbox above the one clicked before in a list ([0bbf683](https://github.com/vivace-project/core/commit/0bbf683bc89190517cce5f50c36eb0d489f00bb5))

### Security

- Do not evaluate the values of editable list fields as JavaScript ([42c3f9d](https://github.com/vivace-project/core/commit/42c3f9dcf030157e3c16785f6d4ff77cad69b4a0))
- Answer 404 in the batch and export actions of a child admin when the parent object does not exist ([e5d542a](https://github.com/vivace-project/core/commit/e5d542ae8e242dcd440dcb32b578dd2b697abfdb))
- Check the create and delete permissions of the embedded admin when an admin collection is submitted ([8d4f5fd](https://github.com/vivace-project/core/commit/8d4f5fd7c69dcaf2096e39dbb5925dcf8bc1526f))
- Do not insert the id of a selected object into HTML in the autocomplete type ([0177853](https://github.com/vivace-project/core/commit/017785352c7f2d6151be889e971c8034e3025415))
- Do not render RSS feed content as HTML on the dashboard ([dbd472a](https://github.com/vivace-project/core/commit/dbd472a45344979c2de4324d5592160b95316407))

### Documentation

- Point to vivace new in the installation chapter ([299f2f0](https://github.com/vivace-project/core/commit/299f2f08f166ee02796264f53d3d7afb36a66612))
- Document that ACL permissions are shared between admins of the same model ([fd91da5](https://github.com/vivace-project/core/commit/fd91da5cb068ded3da428a2625cd11dd43ca637a))
- Document how the ACL voter handles objects without an object identity ([bed94f1](https://github.com/vivace-project/core/commit/bed94f1c1c7c9401e76fe9f87560531a0c733388))
- Document the risks of exporting all fields and values entered by users ([06a938c](https://github.com/vivace-project/core/commit/06a938cb4c4352f7c8171fc699cc42c030293095))
- Bring the documentation in line with the fixed code ([56f7f52](https://github.com/vivace-project/core/commit/56f7f522c9630b42a754f06bd9934ba5e12dd27d))

<!-- release:changelog dbd472a45344979c2de4324d5592160b95316407 -->

## 1.0.0

First release.

<!-- release:changelog 39cc53f65d83186c31920505e77f532cfd70327a -->
