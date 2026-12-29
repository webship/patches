# Changelog — webship/patches (`11.0.x`)

All notable changes on the `11.0.x` branch of [`webship/patches`](https://github.com/webship/patches), newest first.
`11.0.x` is the only supported branch, and it targets Webship `11.0.x` on Drupal core `~11.4.0`.
Each release lists the commits — merged pull requests and the drupal.org issues they reference — since the previous release.
`#N` links to the pull request; 7-digit `#NNNNNNN` refs are drupal.org issues.

## [Unreleased]

## [11.0.5] - 2026-12-29

- Change the test project to require `drupal/core` `~11.4.0` instead of `drupal/core-recommended` `~11.4.0`: since 2026-12-28 every recent `drupal/core-recommended` release pins `masterminds/html5` `~2.12.0`, which Composer blocks for security advisories, so the test install no longer resolved. `drupal/core` allows the fixed `masterminds/html5` 2.15.1 ([#120](https://github.com/webship/patches/pull/120))
- Remove the Gin patch for [#3590827](https://www.drupal.org/i/3590827) MR !787: Gin 5.0.17 carries the fix (form IDs ending in `_confirm` get no sticky actions), and the file no longer applied to Gin 5.0.18; the weekly 11.0.x run had been red on it since 2026-12-21 ([#121](https://github.com/webship/patches/pull/121))
- Change the Redirect patch for [#2879648](https://www.drupal.org/i/2879648) to the MR !202 file re-rolled for Redirect 1.14.0, the one 12.0.x uses since 12.0.21: the 2026-07-05 file no longer applied to Redirect 1.14.0 (file in [#108](https://github.com/webship/patches/pull/108)) ([#122](https://github.com/webship/patches/pull/122))
  - The removed and replaced files stay on the `patches` branch, as the earlier removals keep theirs

## [11.0.4] - 2026-11-22

- Change the two Entity Embed feature patches ([#3070343](https://www.drupal.org/i/3070343), [#2679875](https://www.drupal.org/i/2679875)) to the files re-rolled for Entity Embed 1.8.0, which moved its hooks into a class, and remove the [#3531672](https://www.drupal.org/i/3531672) file 1.8.0 now carries: none of the three applied, which stopped `composer create-project drupal/webship_project:11.0.x-dev` ([#89](https://github.com/webship/patches/pull/89), patch files in [#85](https://github.com/webship/patches/pull/85))
  - The removed file stays on the `patches` branch, as the earlier removals keep theirs

## [11.0.3] - 2026-11-18

- Remove the Embed patch for [#3517882](https://www.drupal.org/i/3517882) (MR !26): Embed 1.11 and 1.12 carry the fix, and the file no longer applied, which stopped a Composer install with Embed 1.12 ([#82](https://github.com/webship/patches/pull/82))
  - The file stays on the `patches` branch, as the earlier removals keep theirs

## [11.0.2] - 2026-11-10

- Remove the Shield patch for [#3562392](https://www.drupal.org/i/3562392): Shield 1.9.0 rewrote the settings form, so the file no longer applies to any release Composer now resolves, and Shield 1.11.0 already declares the constructor parameter nullable, which the patch was for; the weekly 11.0.x run had been red on it since 2026-10-26 ([#62](https://github.com/webship/patches/pull/62))
  - The test project no longer installs `drupal/shield`; the patch file stays on the `patches` branch because released tags still point at it
- Remove the patches for the Display Builder module (`drupal/display_builder`), [#3623215](https://www.drupal.org/i/3623215) and [#3623217](https://www.drupal.org/i/3623217); the test project no longer requires `drupal/display_builder`, and the patch files stay on the `patches` branch because released tags still point at them ([#16](https://github.com/webship/patches/pull/16))

## [11.0.1] - 2026-09-15

- Add patches for the Display Builder and reCAPTCHA v3 modules ([#10](https://github.com/webship/patches/pull/10), patch files in [#9](https://github.com/webship/patches/pull/9))
  - `drupal/display_builder`: [#3623215](https://www.drupal.org/i/3623215) Keep the schema types of values saved from the Config panel
  - `drupal/display_builder`: [#3623217](https://www.drupal.org/i/3623217) Render the block label when it is set to show
  - `drupal/recaptcha_v3`: [#3622964](https://www.drupal.org/i/3622964) Add the missing langcode to `recaptcha_v3.settings`

[11.0.4]: https://github.com/webship/patches/compare/11.0.3...11.0.4
[11.0.3]: https://github.com/webship/patches/compare/11.0.2...11.0.3
[11.0.2]: https://github.com/webship/patches/compare/11.0.1...11.0.2
[11.0.1]: https://github.com/webship/patches/compare/11.0.0...11.0.1
