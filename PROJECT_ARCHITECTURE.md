# Recycle Helper / GoesWhere Architecture

This document describes the current theme architecture as it exists now. It is
not a product roadmap and not a migration plan.

Current working market: Lithuania / Vilnius. Public language routes currently
exist for `ru`, `lt`, `en`, and `uk`.

## 1. Canonical Item / `rh_item`

`rh_item` is the internal canonical "what is this object?" layer. It is not a
public page and does not own SEO copy. A public `search_result` page can link to
one canonical item through `rh_item_id`.

Main fields and relationships:

- WordPress CPT: `rh_item`.
- Public access: disabled; admin UI is enabled.
- Supported post fields: title and featured image.
- `item_code`: stable internal code, normalized with `sanitize_title()` and
  hyphens converted to underscores. Examples: `book`, `microwave`,
  `light_bulb`.
- Categories: taxonomy `rh_item_category`; category codes are stored in term
  meta as `rh_item_category_code`. This is the canonical item/action matching
  taxonomy.
- Allowed actions: post meta `rh_item_allowed_actions`, stored as a JSON list
  of action codes such as `GIVE_AWAY`, `SELL`, `RETURN`, `RECYCLE`, `DISPOSE`.
- Featured image: the canonical item can provide the image for linked
  `search_result` pages when the page has no own thumbnail.

Responsible files:

- `inc/cpt-item.php`
- `inc/action-options.php`
- `single-search_result.php`

## 2. Local Rules

`rh_local_rule_set` stores factual local rules for one pair:

`rh_item + jurisdiction`

It is intentionally language-independent. The same local rule set can serve RU,
LT, EN, and UK `search_result` pages linked to the same item and jurisdiction.

Main fields and relationships:

- WordPress CPT: `rh_local_rule_set`.
- Public access: disabled; admin UI is enabled.
- `rh_item_id`: points to the canonical `rh_item`.
- Jurisdiction: taxonomy `rh_jurisdiction`, currently used for `vilnius`.
- `disposal_routes`: JSON list of local factual routes.

A disposal route can store:

- `route_key`
- `title`
- `status`
- `description`
- `conditions`
- `source_url`
- `verified_at`
- `verification_status`
- `valid_from`
- `valid_to`
- optional map selector fields: `map_material_code`, `map_point_type`,
  `explicit_point_ids`

The current save logic treats `route_key` and `title` as the minimal required
fields for a non-empty route. Map selector fields are optional. A route may
exist and produce a factual action even when no map points are linked yet.

Responsible files:

- `inc/cpt-local-rule-set.php`
- `inc/cpt-search-result.php`
- `inc/action-options.php`
- `inc/jurisdiction.php`

## 3. Actions & Providers

Action codes describe what the user can do with an item:

- `GIVE_AWAY`
- `SELL`
- `RETURN`
- `RECYCLE`
- `DISPOSE`

`rh_provider` represents a service or organization, for example a reuse or
sales provider. `rh_action_option` represents a concrete provider-backed option
for an action and mode.

Current action modes:

- `DROP_OFF`
- `ONLINE`
- `PICKUP`

Provider and action option data can include source URL, checked date,
verification status, active flag, region/country metadata, accepted categories,
accepted conditions, point IDs, and include/exclude overrides for individual
`search_result` pages.

Resolution rules:

- Item-level `rh_item_allowed_actions` can restrict which actions are allowed.
- Canonical item categories are used first.
- If the canonical item has no categories, the resolver can fall back to legacy
  `search_result` category codes.
- Provider/action options are filtered by jurisdiction, provider status,
  verification status, category match, allowed action, and condition.
- `GIVE_AWAY` and `SELL` default to the `usable` condition when an option does
  not explicitly set accepted conditions.
- Local disposal routes currently resolve into `RECYCLE` actions when `RECYCLE`
  is allowed for the item and the condition matches.

The main resolver is:

- `rh_get_local_action_model_for_item()` in `inc/action-options.php`

## 4. Points & Map

`rh_point` stores physical collection/drop-off points for the public map. Points
are internal WordPress posts, not public standalone pages.

Main fields:

- `point_address`
- `point_lat`
- `point_lng`
- `point_type`
- `point_materials`
- `point_provider`
- `point_hours`
- `point_note`
- `point_source_url`
- `point_verified_at`
- `point_region_key`
- `point_source`
- import/source reference metadata

Current point types:

- `container`
- `deposit`
- `hazardous`
- `store`
- `site`
- `network`

Map material/capability codes are normalized from `point_materials`. Current
codes include common container streams and special streams such as `PAPER`,
`PACKAGING`, `STIKL`, `TEXTILE`, `COOKING_OIL`, `BULKY`, `REUSE`, `GREEN`,
`ELECTRONICS`, `LAMPS`, `BATTERIES`, `HAZARDOUS`, `TIRES`, and others used by
the current map config.

The public points endpoint is:

`/wp-json/recycle/v1/points`

It accepts filters such as `category`, `lang`, `compact`, `ids`, and
`jurisdiction`. Public JSON exposes only sanitized point fields, not raw import
technical fields.

A local route can get map points in two ways:

- `explicit_point_ids`: exact point IDs.
- `map_material_code` plus optional `map_point_type`: select all matching
  published points in the jurisdiction.

Important distinction: a factual disposal route is not the same as a map query.
The factual rule can exist without map fields. Map fields only control whether
the frontend can show concrete nearby places for that route.

Main map files:

- `inc/cpt-point.php`
- `inc/rest-points.php`
- `inc/setup.php`
- `template-parts/map/map-component.php`
- `assets/js/map.js`
- `assets/css/main.css`
- `assets/maps/lithuania.pmtiles`
- `assets/lib/map/`
- `page-map.php`

## 5. Data Imports

The main import/admin entry point is `inc/points-import.php`.

Existing import/source logic includes:

- VASA batch import for Vilnius container data.
- Vilnius GIS imports for textile containers, Dėk-ui/reuse stations, and bulky
  waste sites.
- ATVR / VAATC snapshot-based imports and service application for selected
  public facilities and waste streams.
- EPA lamp collection pilot logic for used lamp collection points, using source
  references and existing coordinates where available. EPA is treated as an
  official source for editorial verification only: no open-data licence has
  been confirmed, `data_license` is `unknown`, and public reproduction/import is
  disabled until written reuse permission or an explicit open-data licence is
  confirmed.

The project keeps source metadata on points. The common source-reference layer
uses `point_source_refs` and `point_source_ref_keys`, with helpers for source
ref keys, updates, and lookups. Importers also keep source-specific technical
fields where needed.

Deduplication and conflict handling exist in import-specific code. VASA has
grouping/conflict logic for shared container sites. Vilnius GIS / Dėk-ui /
bulky and ATVR / VAATC import paths also use source refs, address/location
matching, and conservative conflict checks.

The public sources page is implemented by:

- `page-sources.php`
- `inc/setup.php`

## 6. Search Result / Editorial / SEO

`search_result` is the public editorial/SEO page for an item query, for example
`/dispose/book/` and language variants under `/ru/`, `/lt/`, `/en/`, `/uk/`.

Its role is presentation, not canonical item identity.

Current responsibilities:

- Public URL and page template.
- Language-specific title/content/excerpt.
- Editorial/content grouping through `material_category`, used for category
  chips and related content. It does not participate in the action resolver.
- Editorial warning title/text.
- Accepts/rejects/tips editorial fields.
- FAQ rows and FAQ schema output.
- Search/editorial metadata such as synonyms where configured in ACF or search
  data.
- Link to canonical `rh_item` through `rh_item_id`.
- Jurisdiction through `rh_jurisdiction`.
- Image fallback: `search_result` thumbnail -> linked `rh_item` thumbnail ->
  placeholder/no image behavior in the template.

What should not live primarily in this layer for new architecture work:

- Canonical item identity.
- Cross-language factual local rules.
- Provider/action eligibility rules that belong to `rh_action_option`.
- Physical collection point data.

Legacy `search_result` disposal fields still exist for compatibility, but new
shared local rules should use `rh_local_rule_set` where possible.

Responsible files:

- `inc/cpt-search-result.php`
- `inc/cpt-item.php`
- `inc/acf-fields.php`
- `single-search_result.php`
- `inc/setup.php`
- `inc/rest-search.php`

## 7. Localization

Current public language codes:

- `ru`
- `lt`
- `en`
- `uk`

Localization is currently implemented with local PHP dictionaries and existing
WordPress/Polylang language context.

Main places:

- `inc/setup.php`: map UI strings, source page strings, virtual language routes,
  map material config for JS.
- `single-search_result.php`: search-result page labels, action-card labels,
  disposal route action titles.
- `inc/action-options.php`: action codes, modes, item category labels, condition
  labels, provider/action-option admin labels.
- `inc/rest-points.php`: public point/source labels.
- `inc/acf-fields.php`: ACF/admin field labels and choices.

Language-independent layers:

- `rh_item.item_code`
- canonical item categories and allowed actions
- `rh_local_rule_set`
- disposal `route_key`
- factual route source/verification metadata
- point source refs and import IDs

Public action-card titles should be localized from action code / route
semantics. A raw local rule route title is only a fallback.

## 8. Legacy

The following still exist for compatibility and migration support. Editors
should avoid using them for new architecture work unless a task explicitly says
otherwise.

- `search_result` legacy `map_material_code`.
- `search_result` legacy `disposal_options`.
- `search_result` legacy `disposal_routes` when no shared local rule set exists.
- `search_result` legacy `rh_item_category_codes`.
- `rh_item_category` assignments on `search_result`; in the current
  architecture they are only a legacy resolver fallback. Canonical item/action
  matching categories should be edited on `rh_item` and `rh_action_option`.
- `search_result` action include/exclude overrides.
- The public `material` CPT and material templates, which are separate from the
  newer canonical `rh_item` model and map material codes.
- Region defaults in `inc/region.php`, while jurisdiction is the newer explicit
  taxonomy layer.

## 9. Data Flow

```text
rh_item
  -> rh_item + jurisdiction / Local Rule Set
  -> action / provider / point
  -> search_result
  -> frontend
```

`rh_item` defines the object itself. The local rule set defines factual disposal
rules for that object in a jurisdiction. The resolver combines local routes with
provider/action options and optional map point selectors. `search_result` adds
language-specific editorial and SEO presentation. The frontend renders the
result page, action cards, and map only when relevant points/selectors exist.

## 10. Where to Change What

| If the task concerns... | Start with... |
| --- | --- |
| Properties of the thing itself | `inc/cpt-item.php`, `inc/action-options.php` |
| Canonical categories or allowed actions | `inc/cpt-item.php`, `inc/action-options.php` |
| Local disposal rule for item + jurisdiction | `inc/cpt-local-rule-set.php`, `inc/cpt-search-result.php` |
| Route source / verification metadata | `inc/cpt-search-result.php`, `single-search_result.php` |
| Actions and providers | `inc/action-options.php` |
| Condition handling | `inc/action-options.php`, `inc/cpt-search-result.php` |
| Map points and point types | `inc/cpt-point.php`, `inc/rest-points.php` |
| Map frontend behavior | `template-parts/map/map-component.php`, `assets/js/map.js`, `assets/css/main.css` |
| PMTiles / map assets | `inc/setup.php`, `assets/maps/`, `assets/lib/map/` |
| VASA / GIS / ATVR / EPA imports | `inc/points-import.php`, `inc/cpt-point.php` |
| SEO/editorial public page | `inc/cpt-search-result.php`, `single-search_result.php`, `inc/acf-fields.php`, `inc/setup.php` |
| Search endpoint | `inc/rest-search.php`, `assets/js/search.js` |
| Translations | `inc/setup.php`, `single-search_result.php`, `inc/action-options.php`, `inc/rest-points.php` |

## 11. Rules for Future Codex Tasks

- Change only the module needed for the task.
- Do not use legacy fields unless the task explicitly needs compatibility or
  migration behavior.
- Do not make the existence of a factual local rule depend on the existence of a
  map selector.
- Preserve backward compatibility for current public URLs and REST endpoints.
- Before relevant architecture changes, regression-check Book, Microwave, and
  Light bulb examples.
- Before importing or publicly exposing a new external dataset, verify its
  source and reuse/licence status. Do not assume that a publicly accessible list
  is open data.
- Do not do a broad refactor without a separate explicit task.
