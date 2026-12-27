# GoesWhere — recycling assistant

**What goes where?** A web product that answers one everyday question: *what do I do with this thing?*
Type an item — a microwave, a light bulb, a pizza box — and get a clear answer for your city:
which bin it goes in, whether it can be given away, sold or returned, and where the nearest collection point is.

The first working region is **Vilnius, Lithuania**. The data model is built so that other cities can be added.
The interface is available in four languages: Russian, Lithuanian, English and Ukrainian.

> Status: working prototype, developed locally. Not yet deployed publicly.

---

## The problem

Recycling rules are local, fragmented and hard to find. Information about containers, deposit machines,
hazardous waste sites and reuse stations is spread across municipal portals, operators and open-data sets,
often in only one language. People give up and throw things into general waste.

GoesWhere brings these sources together around the item, not around the organisation.

## What it does

**Answers per item, not per material**
- An answer page for each item, with the actions that actually make sense for it: **give away, sell, return, recycle, dispose**.
- Answers depend on the item's **condition** (working / broken) and **variant** (for example, the type of light bulb).
- Every local rule shows **where it comes from and when it was checked**.
- Warnings for hazardous items, what is and isn't accepted, tips and FAQ.

**Map of collection points**
- Containers, deposit machines, hazardous waste sites, shops and reuse stations on one map.
- Filters by waste stream (paper, packaging, glass, textile, electronics, batteries, bulky waste and more).
- Self-hosted vector map of Lithuania — no third-party map service or tracking.

**Search**
- Text search with word stemming and synonyms, leading straight to the item page.
- Photo and barcode search are designed in the interface; the AI recognition step is currently a mock.

**Reference pages**
- Container colours, bottle deposit, data sources, contacts, legal information.

## Data

Collection points are imported from public sources and normalised into one model:

| Source | What it provides |
| --- | --- |
| VASA | Vilnius container sites |
| Vilnius GIS | Textile containers, Dėk-ui reuse stations, bulky waste sites |
| ATVR / VAATC | Selected public facilities and waste streams |

Imports keep a reference to the original source, handle duplicates and conflicts conservatively,
and the public API exposes only cleaned fields.

**Licence rule:** before a new external dataset is imported or shown publicly, its source and reuse
licence are checked. A publicly accessible list is not assumed to be open data.
(For example, one lamp collection dataset was kept non-public until permission was clear.)

## How it is built

The data model separates **what the thing is** from **what the local rules say** and from **how the page is written**:

```text
Item (what is this object?)
  → Local rules for item + city (factual, language-independent, with source and check date)
  → Actions, providers and map points
  → Answer page (language-specific text, SEO, FAQ)
  → Frontend
```

This means one verified local rule serves all four languages, and editorial text can change without touching the facts.
A rule can exist even when no map points are linked to it yet.

Full description: [PROJECT_ARCHITECTURE.md](PROJECT_ARCHITECTURE.md).

## Tech

- WordPress theme (PHP), custom post types and a REST API (`/wp-json/recycle/v1/points`, `/search`)
- Advanced Custom Fields for editorial fields, Polylang for languages
- Interface strings in English with standard gettext translations (`languages/ru.po`, `languages/lt.po`)
- Vanilla JavaScript on the frontend
- MapLibre GL JS + PMTiles (self-hosted vector tiles of Lithuania, stored with Git LFS)
- Consent flow before any photo is sent for recognition

## Repository structure

```text
inc/                 data model, imports, REST endpoints, localisation
template-parts/      reusable page parts (map, cards, header search)
page-*.php           reference pages (map, sources, container colours, deposit…)
single-search_result.php   item answer page
assets/js/           search, map, consent
assets/css/          styles
assets/maps/         vector map of Lithuania (Git LFS)
languages/           interface translations (.po sources, compiled .mo)
.github/workflows/   automatic checks on every push: PHP syntax, JavaScript syntax, translation files
```

## Running locally

1. Install [Local](https://localwp.com/) and create a WordPress site.
2. Install [Git LFS](https://git-lfs.com/) — the map file is stored with it.
3. Clone this repository into `wp-content/themes/recycle-helper`.
4. Activate the theme, install Advanced Custom Fields and Polylang.

## Checks

Every push and pull request runs the GitHub Actions workflow in `.github/workflows/checks.yml`:
PHP syntax on PHP 7.4, 8.1 and 8.3, JavaScript syntax, and validation of the translation files.

## Status and next steps

- [x] Item, local rule and action model with source verification
- [x] Map with imported collection points
- [x] Four interface languages
- [ ] Real AI step for photo and free-text recognition (currently mocked)
- [ ] Barcode lookup
- [ ] Deposit machine locations
- [ ] Contact form
- [ ] Public deployment

## Author

Product, UX, information architecture, data model and content — **Alla Grigoreva**, product designer.

The code was written by AI coding agents (OpenAI Codex and Claude) from my specifications.
I defined the product logic, data rules and architecture, tested the results and made all product decisions.

## Credits and licences

- **Map data:** © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright), available under the [Open Database License (ODbL)](https://opendatacommons.org/licenses/odbl/1-0/). The file `assets/maps/lithuania.pmtiles` is derived from OpenStreetMap data.
- **Map libraries:** [MapLibre GL JS](https://github.com/maplibre/maplibre-gl-js), [PMTiles](https://github.com/protomaps/PMTiles) and [Protomaps Basemaps](https://github.com/protomaps/basemaps), BSD-3-Clause. Notices: [assets/lib/map/THIRD_PARTY_LICENSES.md](assets/lib/map/THIRD_PARTY_LICENSES.md).
- **Collection point data** comes from VASA, Vilnius GIS and ATVR / VAATC. It is imported into the running application and is not stored in this repository.
- **Everything else** (code, design, texts, illustrations) — © 2026 Alla Grigoreva. All rights reserved. See [LICENSE](LICENSE).
