# Changelog 

[Unreleased changes](https://github.com/rapidez/statamic/compare/8.5.1...8.5.1)
## [8.5.1](https://github.com/rapidez/statamic/releases/tag/8.5.1) - 2026-12-22

### Removed

- Removed static path overwriting (#244)

### Fixed

- Set the blueprint on entries created from a Runway resource (#249)



## [8.5.0](https://github.com/rapidez/statamic/releases/tag/8.5.0) - 2026-12-08

### Changed

- Use link fieldtype in navigation (#224)
- Update blade-component / slideover (#240)

### Fixed

- Set Rapidez store from selected site in CP (#232, #235)
- Fix localized fields of Runway entries saved from the CP (#238)
- Update Eventy constraint to allow 0.9 (#239)
- Avoid doing count() on null (#241)



## [8.4.0](https://github.com/rapidez/statamic/releases/tag/8.4.0) - 2026-11-18

### Changed

- Augment values in entries properly for relations (#230)

### Fixed

- Check if runwayResource exists so we don't run it incorrectly (#228)
- Exclude frontend build files from dist (#233)

## [8.3.1](https://github.com/rapidez/statamic/releases/tag/8.3.1) - 2026-11-05

### Fixed

- Invalidate category and products static caches correctly (#225)
- Form field fallbacks (#227)
- Avoid N+1 in lazy loading of entry content (#220)

## [8.3.0](https://github.com/rapidez/statamic/releases/tag/8.3.0) - 2026-10-20

### Added

- Control panel indexer widget (#218)
- Added the nocacheScoped directive (#219)

### Fixed

- Fix sitemap url (#217)
- Fix setStore issue (#221)
- Bugfixes: notifications, product slider, tree cache clear and category cache invalidation (#222)

## [8.2.0](https://github.com/rapidez/statamic/releases/tag/8.2.0) - 2026-08-11

### Added

- Product and category custom links types (#213)

### Changed

- Added form input labels (#211)

### Fixed

- Form conditions Vue 3 fix (#214)

## [8.1.1](https://github.com/rapidez/statamic/releases/tag/8.1.1) - 2026-07-08

### Fixed

- Also flush application cache on global flush (#201)
- Also flush cache on form change (#203)
- Open details accordions when there are errors (#205)
- Fix replicators not working from Runway resource blueprints (#208)
- Support non-integer key types (#209)
- Added form fields checkboxes and radio's (#210)

## [8.1.0](https://github.com/rapidez/statamic/releases/tag/8.1.0) - 2026-06-02

### Changed

- Use brand collection instead of Runway model (#194)

### Fixed

- Fix for 4.1.0 of glide directive and above (#196)

## [8.0.1](https://github.com/rapidez/statamic/releases/tag/8.0.1) - 2026-05-19

### Fixed

- Fix url from entries with Rapidez 5.x (#192)

## [8.0.0](https://github.com/rapidez/statamic/releases/tag/8.0.0) - 2026-05-19

### Added

- Magento pages migration options (#189)

### Changed

- Statamic 6 upgrade (#191)
- Tailwind 4 update (#186)

### Fixed

- Minimize memory usage for retrieving product rewrite URLs (#181)
- Fix response typehint in boot (#184)
- Added Support for OptionalDeep in determineEntryUrl (#188)

## [7.0.0](https://github.com/rapidez/statamic/releases/tag/7.0.0) - 2026-02-13

### Added

- Rapidez v5 support (#178)

## [6.3.1](https://github.com/rapidez/statamic/releases/tag/6.3.1) - 2026-01-23

### Fixed

- Fix N+1 query by using relation data (#179)

## [6.3.0](https://github.com/rapidez/statamic/releases/tag/6.3.0) - 2025-12-10

### Added

- Support uncacheable middleware (#171)

### Fixed

- Use the correct site from Statamic (#173)
- Fixed broken invalidate command (#175)
- Also invalidate on NavTree changes (#177)

## [6.2.2](https://github.com/rapidez/statamic/releases/tag/6.2.2) - 2025-11-04

### Fixed

- Include the base url in menu item urls (#170)

## [6.2.1](https://github.com/rapidez/statamic/releases/tag/6.2.1) - 2025-10-30

### Fixed

- Hide brands collection and search fix (#169)

## [6.2.0](https://github.com/rapidez/statamic/releases/tag/6.2.0) - 2025-10-28

### Changed

- Updated justbetter/statamic-glide-directive (#168)

## [6.1.1](https://github.com/rapidez/statamic/releases/tag/6.1.1) - 2025-09-30

### Fixed

- Fix missing Arr import (#164)
- Improve filtering of attributes on retrieved models (#166)
- Allow for arbitrary link keys instead of just the primary key (#159)
- Add translations to labels in forms (#167)

## [6.1.0](https://github.com/rapidez/statamic/releases/tag/6.1.0) - 2025-09-25

### Added

- Dictionary form field type (#157)

### Changed

- Forms with ajax (#153)

### Fixed

- Brands data fix (#160)
- Brands blueprint fix (#161)
- Merge conflicting fields correctly (#163)

## [6.0.0](https://github.com/rapidez/statamic/releases/tag/6.0.0) - 2025-08-26

### Added

- Rapidez v4 support (#158)

## [5.8.0](https://github.com/rapidez/statamic/releases/tag/5.8.0) - 2025-08-26

### Added

- Searchable base model (#155)

### Changed

- Upgrade color names (#154)
- Secondary button on forms (#156)
- Undo Rapidez v4 support (d1a6fac)

## [5.7.3](https://github.com/rapidez/statamic/releases/tag/5.7.3) - 2025-07-30

### Fixed

- Use input.select instead of select (#152)

## [5.7.2](https://github.com/rapidez/statamic/releases/tag/5.7.2) - 2025-07-29

### Fixed

- Do not invalidate cache from disabled stores (#150)
- Use new form labels (#151)

## [5.7.1](https://github.com/rapidez/statamic/releases/tag/5.7.1) - 2025-07-25

### Fixed

- Move try/catch around cache (#149)

## [5.7.0](https://github.com/rapidez/statamic/releases/tag/5.7.0) - 2025-07-22

### Changed

- Replaced install script with starter kit (#145)

### Fixed

- Filter out brands with no products (#143)
- Remove json helper (#146)
- Fix db query running on composer install (#147)
- Runway blueprint namespace fix (#148)

## [5.6.0](https://github.com/rapidez/statamic/releases/tag/5.6.0) - 2025-06-05

### Added

- Rapidez v4 support (beab982)

## [5.5.0](https://github.com/rapidez/statamic/releases/tag/5.5.0) - 2025-05-21

### Changed

- Forms with Ajax (#137)

### Fixed

- Redirect domains ending with a dot (#140)

## [5.4.1](https://github.com/rapidez/statamic/releases/tag/5.4.1) - 2025-05-13

### Fixed

- Invalidate cache command error fix (#138)

## [5.4.0](https://github.com/rapidez/statamic/releases/tag/5.4.0) - 2025-05-01

### Fixed

- Invalidate cache command multistore compatibility (#133)

### Removed

- Remove unused brands utility (#135)

## [5.3.1](https://github.com/rapidez/statamic/releases/tag/5.3.1) - 2025-04-25

### Fixed

- Replace CSRF token in the Vue form (#131)

## [5.3.0](https://github.com/rapidez/statamic/releases/tag/5.3.0) - 2025-04-17

### Added

- Invalidate product pages on stock changes (#130)

## [5.2.0](https://github.com/rapidez/statamic/releases/tag/5.2.0) - 2025-04-11

### Added

- Custom cache invalidator (#127)
- Compile assets from the install command (#128)

## [5.1.0](https://github.com/rapidez/statamic/releases/tag/5.1.0) - 2025-04-08

### Changed

- Install command: extend user model if it already exists (#114)
- Updated statamic/cms dependency (#117)
- Use retrieved event instead of overwriting getAttributes (#126)

### Fixed

- Set absolute url for sitemap entries (#118)
- Persistent latest check with cache invalidation (#125)

## [5.0.0](https://github.com/rapidez/statamic/releases/tag/5.0.0) - 2025-01-29

### Added

- Rapidez v3 support (5a6d2b3)
- Automatic sites config (#81)
- Automatically set the static caching paths config (#102)
- Attribute and attribute option Runway models (#97)

### Changed

- Hybrid Runway (#80)
- Improved install command (#111)
- Load Statamic fallback controller directly (#89)

### Fixed

- Arrayable link fix (#88)


## [4.4.0](https://github.com/rapidez/statamic/releases/tag/4.4.0) - 2024-11-06

### Added

- Default responsive menu with caching (#79)

## [4.3.1](https://github.com/rapidez/statamic/releases/tag/4.3.1) - 2024-11-05

### Fixed

- Typos (#86, #87)

## [4.3.0](https://github.com/rapidez/statamic/releases/tag/4.3.0) - 2024-10-30

### Changed

- Removed justbetter/statamic-eloquent-driver-globalset-migration-generator (#83)

### Fixed

- Performance optimizations (#77)

## [4.2.0](https://github.com/rapidez/statamic/releases/tag/4.2.0) - 2024-09-26

### Changed

- License change GPL-3.0 > GPL-3.0-or-later (59b86c5)
- Replaced spatie/statamic-responsive-images with justbetter/statamic-glide-directive (#75)

### Fixed

- Don't load removed views (#76)



## [4.1.0](https://github.com/rapidez/statamic/releases/tag/4.1.0) - 2024-09-09

### Changed

- Cache the globals in memory (#73)

### Fixed

- Page builder form template error fix (#72)

## [4.0.1](https://github.com/rapidez/statamic/releases/tag/4.0.1) - 2024-08-27

### Fixed

- Clear the correct site cache when globals change (#70)

## [4.0.0](https://github.com/rapidez/statamic/releases/tag/4.0.0) - 2024-08-13

In this release we've added compatibility with Statamic 5. This forces you to configure your sites in the new `resources/sites.yaml`. You can still use your old config by referencing it in the `resources/sites.yaml`, see: https://github.com/rapidez/statamic#magento-store-id

### Added

- Statamic 5 support + install command (#69)

## [3.5.1](https://github.com/rapidez/statamic/releases/tag/3.5.1) - 2024-07-09

### Fixed

- Brand page container (#64)
- Use the selected site in the control panel (#66)

## [3.5.0](https://github.com/rapidez/statamic/releases/tag/3.5.0) - 2024-05-14

### Changed

- Get site based on Magento store ID (#65)

## [3.4.2](https://github.com/rapidez/statamic/releases/tag/3.4.2) - 2024-05-02

### Fixed

- Only push head when not running in console (#63)

## [3.4.1](https://github.com/rapidez/statamic/releases/tag/3.4.1) - 2024-05-02

### Changed

- Move globals to getGlobals function instead of constructor (#62)

## [3.4.0](https://github.com/rapidez/statamic/releases/tag/3.4.0) - 2024-05-01

### Changed

- Brandlist styling (#61)

## [3.3.0](https://github.com/rapidez/statamic/releases/tag/3.3.0) - 2024-04-12

### Added

 - Download images from Amasty brands if they're present (#60)

## [3.2.0](https://github.com/rapidez/statamic/releases/tag/3.2.0) - 2024-03-25

### Added

- Brand pages and overview (#59)

## [3.1.0](https://github.com/rapidez/statamic/releases/tag/3.1.0) - 2024-02-27

### Changed

- Moved responsive image observer to head stack (#52)

## [3.0.2](https://github.com/rapidez/statamic/releases/tag/3.0.2) - 2024-02-22

### Fixed

- Guarantee includeFirstSafe receives array (#56)

## [3.0.1](https://github.com/rapidez/statamic/releases/tag/3.0.1) - 2024-02-20

### Fixed

- Make sure the page collection has the site configured (#55)

## [3.0.0](https://github.com/rapidez/statamic/releases/tag/3.0.0) - 2024-02-14

See the upgrade notes: https://github.com/rapidez/statamic#upgrading

### Changed

- Implement optionalDeep (#53)

### Fixed

- Correct config path location (#54)

## [2.9.0](https://github.com/rapidez/statamic/releases/tag/2.9.0) - 2024-01-16

If you're listening to the events you should now use Eventy:
```diff
-Event::listen('rapidez-statamic:category-entry-data', fn($category) => [
+Eventy::addFilter('rapidez.statamic.category.entry.data', fn($category) => [

-Event::listen('rapidez-statamic:product-entry-data', fn($product) => [
+Eventy::addFilter('rapidez.statamic.product.entry.data', fn($product) => [

-Event::listen('rapidez-statamic:brand-entry-data', fn($brand) => [
+Eventy::addFilter('rapidez.statamic.brand.entry.data', fn($brand) => [
```

### Changed

- Use Eventy for import commands (#50)

## [2.8.2](https://github.com/rapidez/statamic/releases/tag/2.8.2) - 2024-01-04

### Fixed

- Use Rapidez core select component (#49)

## [2.8.1](https://github.com/rapidez/statamic/releases/tag/2.8.1) - 2024-01-02

### Fixed

- Use the current site instead of the selected site (#48)

## [2.8.0](https://github.com/rapidez/statamic/releases/tag/2.8.0) - 2023-12-20

### Changed

- Move config file to Rapidez folder (#44)

## [2.7.0](https://github.com/rapidez/statamic/releases/tag/2.7.0) - 2023-12-15

### Added

- Brands collection and import (#47)

## [2.6.0](https://github.com/rapidez/statamic/releases/tag/2.6.0) - 2023-12-12

### Added

- Product import command & add utility to start imports (#46)

### Changed

- Remove deprecated HasMany table mode (#45)

## [2.5.0](https://github.com/rapidez/statamic/releases/tag/2.5.0) - 2023-11-28

### Added

- Disabled site option (#43)

## [2.4.2](https://github.com/rapidez/statamic/releases/tag/2.4.2) - 2023-10-26

### Fixed

- Remove ambiguous keys from query (#41)

## [2.4.1](https://github.com/rapidez/statamic/releases/tag/2.4.1) - 2023-10-25

### Fixed

- Only use the base site url for the homepage (f1d331d)

## [2.4.0](https://github.com/rapidez/statamic/releases/tag/2.4.0) - 2023-10-25

### Added

- Command to import Magento categories into Statamic (#38)
- Always alternate href lang tags on home and filter option by group (0512f42)

## [2.3.0](https://github.com/rapidez/statamic/releases/tag/2.3.0) - 2023-09-22

### Added

- Honeypot to form template (#40)

## [2.2.0](https://github.com/rapidez/statamic/releases/tag/2.2.0) - 2023-07-06

### Added

- Automatic alternate hreflang link tags (9613e21)

## [2.1.2](https://github.com/rapidez/statamic/releases/tag/2.1.2) - 2023-07-04

### Fixed

- Overwrite the findByUrl method as it used on multiple places (589708e)

## [2.1.1](https://github.com/rapidez/statamic/releases/tag/2.1.1) - 2023-07-04

### Fixed

- Enabled localizable and propagate everywhere by default (871912d)
- Use url helpers (#37)

## [2.1.0](https://github.com/rapidez/statamic/releases/tag/2.1.0) - 2023-06-29

### Changed

- Use Blade directives from `rapidez/blade-directives` (#36)
- Determine the site by `MAGE_RUN_CODE` (7342d7e)

## [2.0.0](https://github.com/rapidez/statamic/releases/tag/2.0.0) - 2023-06-26

### Added

- Statamic 4 compatibility (#35)

## [1.2.0](https://github.com/rapidez/statamic/releases/tag/1.2.0) - 2023-06-07

### Added

- Conditional fields support (#34)

## [1.1.1](https://github.com/rapidez/statamic/releases/tag/1.1.1) - 2023-06-06

### Fixed

- Fallback when validation doesn't exist & rename forms to form (#33)

## [1.1.0](https://github.com/rapidez/statamic/releases/tag/1.1.0) - 2023-05-25

### Added

- Forms integration (0b6eca3)

## [1.0.2](https://github.com/rapidez/statamic/releases/tag/1.0.2) - 2023-05-04

### Fixed

- Page builder include fallback fix (1023025, 1929cb3)

## [1.0.1](https://github.com/rapidez/statamic/releases/tag/1.0.1) - 2023-05-04

### Fixed

- @includeFirst fallback (f7fcb88)

## [1.0.0](https://github.com/rapidez/statamic/releases/tag/1.0.0) - 2023-05-04

### Changed

- Refactor (#28)

## [0.9.6](https://github.com/rapidez/statamic/releases/tag/0.9.6) - 2023-03-06

### Fixed

- Fix locale -> site (#26)

## [0.9.5](https://github.com/rapidez/statamic/releases/tag/0.9.5) - 2023-02-24

### Fixed

- Query instead of using a collection (#25)

## [0.9.4](https://github.com/rapidez/statamic/releases/tag/0.9.4) - 2023-02-17

### Fixed

- Query with site instead of locale (#24)

## [0.9.3](https://github.com/rapidez/statamic/releases/tag/0.9.3) - 2023-02-08

### Fixed

- Slugs should not start/end with a slash (521a0b2)

## [0.9.2](https://github.com/rapidez/statamic/releases/tag/0.9.2) - 2023-02-08

### Fixed

- Removed unused uses (#23)
- Query with site instead of locale (d7705ef)
- Refactored deletes (641739e)

## [0.9.1](https://github.com/rapidez/statamic/releases/tag/0.9.1) - 2023-02-08

### Fixed

- Use trait instead of overwriting the entry repository (bf44710)
- Removed unique from CreateProducts Job (#22)

## [0.9.0](https://github.com/rapidez/statamic/releases/tag/0.9.0) - 2023-02-07

### Changed

- Add product visibility to product import and optimized updateOrCreate (#21)

### Fixed

- Use Cache::forever (#20)

## [0.8.2](https://github.com/rapidez/statamic/releases/tag/0.8.2) - 2023-02-06

### Fixed

- Fixed cache not actually updating on save (#19)

## [0.8.1](https://github.com/rapidez/statamic/releases/tag/0.8.1) - 2023-01-30

### Fixed

- Fixed bug with route cache and return of statamic view (#18)

## [0.8.0](https://github.com/rapidez/statamic/releases/tag/0.8.0) - 2023-01-27

### Added

- Added caching for product page entries (#17)

## [0.7.0](https://github.com/rapidez/statamic/releases/tag/0.7.0) - 2023-01-27

### Changed

- Refactored Product import and added separate delete job (#16)

## [0.6.0](https://github.com/rapidez/statamic/releases/tag/0.6.0) - 2022-12-01

### Changed

- Refactored routing (#15)

## [0.5.0](https://github.com/rapidez/statamic/releases/tag/0.5.0) - 2022-11-28

### Changed

- Only index indexable products (#14)

### Fixed

- Fixed url path name (#12)
- Fixed override bug (#13)

## [0.4.0](https://github.com/rapidez/statamic/releases/tag/0.4.0) - 2022-11-17

### Added

- Product sync (#7)
- Added Magento product and category imports (#9)

### Fixed

- Globals everywhere via singleton (#10)
- Cleaner syntax (dbb95ec)
- Product collection data for the correct locale (ca4131e)

## [0.3.0](https://github.com/rapidez/statamic/releases/tag/0.3.0) - 2022-10-20

### Changed

- Improved readability of code and data collection that is returned (#6)

## [0.2.1](https://github.com/rapidez/statamic/releases/tag/0.2.1) - 2022-10-03

### Fixed

- Give data as a Statamic values object to templates (#5)

## [0.2.0](https://github.com/rapidez/statamic/releases/tag/0.2.0) - 2022-08-10

### Added

- Globals support (#4)

## [0.1.0](https://github.com/rapidez/statamic/releases/tag/0.1.0) - 2022-07-28

Initial release

