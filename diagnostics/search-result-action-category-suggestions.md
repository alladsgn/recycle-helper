# Search Result Action Category Suggestions

Generated: 2026-08-25

Scope: diagnostic only. No `search_result` records were updated and no action categories were assigned automatically.

## Summary

The current local database has 2 published `search_result` posts. Both are battery pages with `map_material_code = BATTERIES`.

`GENERAL_REUSABLE` is now a service wildcard only on the `rh_action_option` side. Editors should not assign it to `search_result` pages. If an item has at least one real reusable item category, options that accept `GENERAL_REUSABLE` can match it.

## Existing Search Results

| Post ID | Title | Current map material | Assigned item categories | Action options | Reason |
| ---: | --- | --- | --- | ---: | --- |
| 37 | Батарейка | BATTERIES | none | 0 | Battery pages stay connected to the existing material/map flow and should not receive reusable-item actions unless an editor assigns a real reusable category later. |
| 7418 | Kur išmesti baterijas Vilniuje? | BATTERIES | none | 0 | Battery pages stay connected to the existing material/map flow and should not receive reusable-item actions unless an editor assigns a real reusable category later. |

## Expected Matching Matrix

| Item category | Expected matched options |
| --- | --- |
| FURNITURE | DĖK'ui `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| CLOTHING | DĖK'ui `GIVE_AWAY / DROP_OFF`; Caritas `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| SHOES | Caritas `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| BEDDING | Caritas `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| HOUSEHOLD_ITEMS | Caritas `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| DISHES | DĖK'ui `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| BOOKS | DĖK'ui `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| TOYS | DĖK'ui `GIVE_AWAY / DROP_OFF`; Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |
| ELECTRONICS | Skelbiu `GIVE_AWAY / ONLINE`; Skelbiu `SELL / ONLINE`; Vinted `SELL / ONLINE` |

## Notes

`GENERAL_REUSABLE` remains stored as an `rh_item_category` term because existing universal action options use it. It is hidden from the normal `search_result` item-category selector and filtered out when saving `search_result` category assignments.

Explicit exclusion remains the highest-priority rule. If a page excludes Skelbiu, the `GENERAL_REUSABLE` wildcard will not re-add it.
