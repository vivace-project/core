# Governance

This document describes how decisions are made in the Vivace project and who holds which rights. It exists because projects without working governance stall, even with active contributors.

## Roles

**Owners** administer the `vivace-project` organization: members, repositories, the GitHub Apps, Packagist, the domain and DNS. There are always at least two owners.

**Maintainers** review and merge pull requests, triage issues and prepare releases for the repositories they are responsible for.

**Contributors** are everybody who contributes through issues, pull requests, reviews or documentation.

## Decisions

Everyday decisions are made by lazy consensus in pull requests and issues: a change can be merged by a maintainer once it is reviewed and nobody with a reasoned objection has spoken up. Breaking changes, new packages in the core and changes to this document need an RFC as a pull request and the approval of at least two maintainers, one of them an owner. Accepted architectural decisions are recorded as ADRs in `doc/adr/`.

## Inactivity

An owner or maintainer who has not reacted for twelve months (no reviews, commits, comments or replies to direct requests) is asked by the other owners through GitHub and email whether they want to keep their role. Without an answer within 30 days, the role and the related rights are removed. Removal is not a judgement; former owners and maintainers can return at any time through the usual process. Every change of roles is documented in this repository.

## Critical access

No critical access depends on a single person. This covers the organization itself, the GitHub Apps used for automation, the Packagist vendor, the domain and DNS, and any signing or release credentials. At least two owners hold every such access. Automation uses GitHub Apps, never personal tokens. Credentials are rotated at least once a year and whenever a person with access leaves. An emergency procedure is kept in a private runbook known to all owners.

## Automation

Automated processes (CI, splitting, releases, synchronization) must fail visibly. A job that cannot do its work turns red; it never reports success after an error.
