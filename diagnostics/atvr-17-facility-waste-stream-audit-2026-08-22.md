# ATVR 17 additional VAATC facilities — waste stream diagnostic audit

- Source CSV: `wp-content/uploads/imports/atvr-patvirtinta-atlieka.csv`
- Facility set: `other_vaatc_electronics_facilities` from local `atvr-vaatc-electronics-report.json`
- Facilities checked: 17
- Active/current row rule used here: `tvarkymo_vietos_busena = Patvirtinta`, no facility deregistration date, and no expired `iki_kada_atliekos_patvirtintos` as of 2026-08-22.
- External network requests: 0
- WordPress DB changed: NO
- Import/snapshot changed: NO

Important: YES below is only a facility waste-stream characteristic in ATVR. It is not proof of public DGAS access.

## Summary matrix

| ATVR facility ID | facility name | address | status | lat | lng | name signals | valid from | valid until | BATTERIES | battery codes | ELECTRONICS | electronics codes | HAZARDOUS | hazardous codes | TIRES | tire codes | CONSTRUCTION | construction codes |
|---|---|---|---|---:|---:|---|---|---|---|---|---|---|---|---|---|---|---|---|
| GVL-000009022 | UAB „VAATC“ Didelių gabaritų atliekų surinkimo aikštelė, Geranionių g. 44A, Dieveniškės, Šalčininkų raj. | Geranionų g. 44,Dieveniškių mstl.,Šalčininkų rajono sav.,Lietuva | Patvirtinta | 54.1857206 | 25.6260409 | didelių gabaritų, atliekų surinkimo aikštelė | 2025-07-25 | none | YES | 16 06 05, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 01, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| GVL-000010121 | Didelių gabaritų atliekų surinkimo aikštelė, J. Kazlausko g. 1A, Vilnius | Jono Kazlausko g. 1,Vilnius,Vilniaus miesto sav.,Lietuva | Patvirtinta | 54.7228601 | 25.2761448 | didelių gabaritų, atliekų surinkimo aikštelė | 2025-09-26 | none | YES | 16 06 05, 20 01 34 | YES | 20 01 36 | NO | none | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 04, 17 08 02, 17 09 04 |
| RVL-000000763 | Vilniaus regioninis nepavojingųjų atliekų sąvartynas | Tiesioji g. ,Vidugirių k.,Elektrėnų sav.,Lietuva | Patvirtinta | 54.8022956 | 24.809583 | sąvartynas | 2016-06-16, 2018-07-02, 2019-03-29, 2019-10-31, 2020-01-14, 2023-05-03, 2024-11-25 | none | NO | 16 06 01 | YES | 20 01 36 | NO | 15 02 02 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 03, 17 05 04, 17 06 01, 17 06 04, 17 06 05, 17 09 04 |
| RVL-000000764 | Uždaroji akcinė bendrovė "VAATC" | Pliauškių k.,Švenčionių rajono sav. | Patvirtinta | 55.1139665 | 26.0176565 | none | 2016-06-16, 2019-03-29, 2020-06-26, 2020-07-07, 2023-10-31 | none | YES | 16 06 01, 16 06 02, 16 06 03, 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000000880 | Uždaroji akcinė bendrovė "VAATC" | Jašiūnų k.,Šalčininkų rajono sav. | Patvirtinta | 54.316317 | 25.2731677 | none | 2016-09-30, 2023-10-31 | none | YES | 16 06 01, 16 06 02, 16 06 03, 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 05 06, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000000881 | Uždaroji akcinė bendrovė "VAATC" | Šniponių k.,Širvintų rajono sav. | Patvirtinta | 55.0340585 | 24.9192947 | none | 2016-09-30, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000000882 | Uždaroji akcinė bendrovė "VAATC" | Pakryžės k.,Vilniaus rajono sav. | Patvirtinta | 54.7453743 | 25.5396387 | none | 2016-09-30, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000001767 | Uždaroji akcinė bendrovė "VAATC" | Elektrinės g. 14A,Elektrėnų m.,Elektrėnų sav. | Patvirtinta | 54.7781426 | 24.6464913 | none | 2013-11-28, 2016-09-30, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 03, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000001771 | Uždaroji akcinė bendrovė "VAATC" | nenurodyta | Patvirtinta | 55.2668888 | 24.7602043 | none | 2013-01-03, 2016-09-30, 2018-09-24, 2023-10-31 | none | YES | 16 06 05, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 27 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 01, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000001776 | Uždaroji akcinė bendrovė "VAATC" | Vėliučionių k.,Vilniaus rajono sav. | Patvirtinta | 54.7453743 | 25.5396387 | none | 2013-03-06, 2013-06-11, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 03, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000001777 | Uždaroji akcinė bendrovė "VAATC" | Grikienių k.,Vilniaus rajono sav. | Patvirtinta | 54.7453743 | 25.5396387 | none | 2013-03-06, 2013-06-11, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 03, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000001780 | Uždaroji akcinė bendrovė "VAATC" | Trikampio g. 1A,Lentvario m.,Trakų rajono sav. | Patvirtinta | 54.6439554 | 25.0287317 | none | 2011-07-13, 2013-06-10, 2018-09-24, 2022-03-21, 2023-10-31 | none | YES | 16 06 05, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 20 01 27 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 01, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000001781 | Uždaroji akcinė bendrovė "VAATC" | V. A. Graičiūno g. 36,Vilnius,Vilniaus miesto sav. | Patvirtinta | 54.6084151 | 25.1601592 | none | 2012-10-18, 2013-06-10, 2013-06-11, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 03, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000001784 | Uždaroji akcinė bendrovė "VAATC" | Vilniaus g. 3,Šalčininkų m.,Šalčininkų rajono sav. | Patvirtinta | 54.3194321 | 25.3789144 | none | 2013-07-15, 2016-09-30, 2019-03-29, 2023-10-31 | none | YES | 16 06 01, 16 06 02, 16 06 03, 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 07, 17 02 02, 17 02 03, 17 04 01, 17 04 02, 17 04 03, 17 04 04, 17 04 05, 17 04 06, 17 04 07, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000001785 | Uždaroji akcinė bendrovė "VAATC" | Malūno g. 20,Eišiškių m.,Šalčininkų rajono sav. | Patvirtinta | 54.1712676 | 24.9888619 | none | 2013-07-15, 2016-09-30, 2023-10-31 | none | YES | 16 06 01, 16 06 02, 16 06 03, 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 01 07, 17 02 02, 17 02 03, 17 04 01, 17 04 02, 17 04 03, 17 04 04, 17 04 05, 17 04 06, 17 04 07, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |
| RVL-000005376 | Uždaroji akcinė bendrovė "VAATC" | Maleikėnų k.,Švenčionių rajono sav. | Patvirtinta | 55.1139665 | 26.0176565 | none | 2018-11-26, 2023-10-31 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 15 02 02, 20 01 13, 20 01 14, 20 01 15, 20 01 19, 20 01 27, 20 01 29 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 02 04, 17 04 05, 17 04 07, 17 05 06, 17 06 01, 17 06 03, 17 06 04, 17 06 05, 17 08 01, 17 08 02, 17 09 04 |
| RVL-000005723 | Vilniaus m. didelių gabaritų ir kitų atliekų surinkimo aikštelė | V. A. Graičiūno g. 36D,Vilnius,Vilniaus miesto sav.,Lietuva | Patvirtinta | 54.6078136 | 25.162913 | didelių gabaritų, atliekų surinkimo aikštelė | 2020-07-07, 2022-03-21, 2024-05-24, 2024-11-25, 2025-05-12, 2025-07-01, 2025-07-03, 2025-08-06 | none | YES | 16 06 05, 20 01 33, 20 01 34 | YES | 20 01 23, 20 01 35, 20 01 36 | YES | 15 01 10, 20 01 27 | YES | 16 01 03 | YES | 17 01 01, 17 01 02, 17 02 01, 17 02 02, 17 02 03, 17 04 05, 17 04 07, 17 06 01, 17 06 04, 17 06 05, 17 08 02, 17 09 04 |

## Facility details

### GVL-000009022

- facility name: UAB „VAATC“ Didelių gabaritų atliekų surinkimo aikštelė, Geranionių g. 44A, Dieveniškės, Šalčininkų raj.
- address: Geranionų g. 44,Dieveniškių mstl.,Šalčininkų rajono sav.,Lietuva
- status: Patvirtinta
- lat/lng: 54.1857206, 25.6260409
- name signals: didelių gabaritų, atliekų surinkimo aikštelė
- valid from: 2025-07-25
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: NO
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2025-07-25; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2025-07-25; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2025-07-25; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2025-07-25; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2025-07-25; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2025-07-25; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2025-07-25; valid_until: none
  - 20 01 19: NO
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2025-07-25; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2025-07-25; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2025-07-25; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### GVL-000010121

- facility name: Didelių gabaritų atliekų surinkimo aikštelė, J. Kazlausko g. 1A, Vilnius
- address: Jono Kazlausko g. 1,Vilnius,Vilniaus miesto sav.,Lietuva
- status: Patvirtinta
- lat/lng: 54.7228601, 25.2761448
- name signals: didelių gabaritų, atliekų surinkimo aikštelė
- valid from: 2025-09-26
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: NO
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2025-09-26; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: NO
  - 20 01 35: NO
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2025-09-26; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: NO
  - 20 01 14: NO
  - 20 01 15: NO
  - 20 01 19: NO
  - 20 01 27: NO
  - 20 01 29: NO
- HAZARDOUS diagnostic 15xx codes: none
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2025-09-26; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000000763

- facility name: Vilniaus regioninis nepavojingųjų atliekų sąvartynas
- address: Tiesioji g. ,Vidugirių k.,Elektrėnų sav.,Lietuva
- status: Patvirtinta
- lat/lng: 54.8022956, 24.809583
- name signals: sąvartynas
- valid from: 2016-06-16, 2018-07-02, 2019-03-29, 2019-10-31, 2020-01-14, 2023-05-03, 2024-11-25
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: NO
  - 20 01 34: NO
- BATTERIES diagnostic accumulator codes: 16 06 01 — švino akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: NO
  - 20 01 35: NO
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2016-06-16; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: NO
  - 20 01 14: NO
  - 20 01 15: NO
  - 20 01 19: NO
  - 20 01 27: NO
  - 20 01 29: NO
- HAZARDOUS diagnostic 15xx codes: 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2016-06-16, 2020-01-14; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 03 — čerpės ir keramika; 17 05 04 — gruntas ir akmenys, nenurodyti 17 05 03; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000000764

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Pliauškių k.,Švenčionių rajono sav.
- status: Patvirtinta
- lat/lng: 55.1139665, 26.0176565
- name signals: none
- valid from: 2016-06-16, 2019-03-29, 2020-06-26, 2020-07-07, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2020-06-26; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2016-06-16; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 01 — švino akumuliatoriai; 16 06 02 — nikelio-kadmio akumuliatoriai; 16 06 03 — baterijos, kuriose yra gyvsidabrio; 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-06-16; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2019-03-29; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2016-06-16; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-06-16; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-06-16; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-06-16; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2020-06-26; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-06-16; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-06-16; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2016-06-16; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000000880

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Jašiūnų k.,Šalčininkų rajono sav.
- status: Patvirtinta
- lat/lng: 54.316317, 25.2731677
- name signals: none
- valid from: 2016-09-30, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2016-09-30; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 01 — švino akumuliatoriai; 16 06 02 — nikelio-kadmio akumuliatoriai; 16 06 03 — baterijos, kuriose yra gyvsidabrio; 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2016-09-30; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 05 06 — išsiurbtas dumblas, nenurodytas 17 05 05; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000000881

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Šniponių k.,Širvintų rajono sav.
- status: Patvirtinta
- lat/lng: 55.0340585, 24.9192947
- name signals: none
- valid from: 2016-09-30, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2016-09-30; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2016-09-30; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000000882

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Pakryžės k.,Vilniaus rajono sav.
- status: Patvirtinta
- lat/lng: 54.7453743, 25.5396387
- name signals: none
- valid from: 2016-09-30, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2016-09-30; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2016-09-30; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001767

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Elektrinės g. 14A,Elektrėnų m.,Elektrėnų sav.
- status: Patvirtinta
- lat/lng: 54.7781426, 24.6464913
- name signals: none
- valid from: 2013-11-28, 2016-09-30, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-11-28; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-11-28; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-11-28; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 03 — čerpės ir keramika; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001771

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: nenurodyta
- status: Patvirtinta
- lat/lng: 55.2668888, 24.7602043
- name signals: none
- valid from: 2013-01-03, 2016-09-30, 2018-09-24, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: NO
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-01-03; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-01-03; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: NO
  - 20 01 14: NO
  - 20 01 15: NO
  - 20 01 19: NO
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: NO
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-01-03; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001776

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Vėliučionių k.,Vilniaus rajono sav.
- status: Patvirtinta
- lat/lng: 54.7453743, 25.5396387
- name signals: none
- valid from: 2013-03-06, 2013-06-11, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2013-06-11; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-03-06; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2013-06-11; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2013-06-11; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-03-06; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2013-06-11; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2013-06-11; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2013-06-11; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2013-06-11; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-11; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-11; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-03-06; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 03 — čerpės ir keramika; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001777

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Grikienių k.,Vilniaus rajono sav.
- status: Patvirtinta
- lat/lng: 54.7453743, 25.5396387
- name signals: none
- valid from: 2013-03-06, 2013-06-11, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2013-06-11; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-03-06; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2013-06-11; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2013-06-11; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-03-06; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2013-06-11; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2013-06-11; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2013-06-11; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2013-06-11; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-11; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-11; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-03-06; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 03 — čerpės ir keramika; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001780

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Trikampio g. 1A,Lentvario m.,Trakų rajono sav.
- status: Patvirtinta
- lat/lng: 54.6439554, 25.0287317
- name signals: none
- valid from: 2011-07-13, 2013-06-10, 2018-09-24, 2022-03-21, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: NO
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2018-09-24; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2018-09-24; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2013-06-10; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2011-07-13; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: NO
  - 20 01 14: NO
  - 20 01 15: NO
  - 20 01 19: NO
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2018-09-24; valid_until: none
  - 20 01 29: NO
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2011-07-13; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001781

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: V. A. Graičiūno g. 36,Vilnius,Vilniaus miesto sav.
- status: Patvirtinta
- lat/lng: 54.6084151, 25.1601592
- name signals: none
- valid from: 2012-10-18, 2013-06-10, 2013-06-11, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2013-06-10; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2012-10-18; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2013-06-10; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2013-06-10; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2012-10-18; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2013-06-10; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2013-06-10; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2013-06-10; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2013-06-10; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-10; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2013-06-10; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2012-10-18; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 03 — čerpės ir keramika; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001784

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Vilniaus g. 3,Šalčininkų m.,Šalčininkų rajono sav.
- status: Patvirtinta
- lat/lng: 54.3194321, 25.3789144
- name signals: none
- valid from: 2013-07-15, 2016-09-30, 2019-03-29, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-07-15; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 01 — švino akumuliatoriai; 16 06 02 — nikelio-kadmio akumuliatoriai; 16 06 03 — baterijos, kuriose yra gyvsidabrio; 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-07-15; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-07-15; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 07 — betono, plytų, čerpių ir keramikos gaminių mišiniai, nenurodyti 17 01 06; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 01 — varis, bronza, žalvaris; 17 04 02 — aliuminis; 17 04 03 — švinas; 17 04 04 — cinkas; 17 04 05 — geležis ir plienas; 17 04 06 — alavas; 17 04 07 — metalų mišiniai; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000001785

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Malūno g. 20,Eišiškių m.,Šalčininkų rajono sav.
- status: Patvirtinta
- lat/lng: 54.1712676, 24.9888619
- name signals: none
- valid from: 2013-07-15, 2016-09-30, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2016-09-30; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2013-07-15; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 01 — švino akumuliatoriai; 16 06 02 — nikelio-kadmio akumuliatoriai; 16 06 03 — baterijos, kuriose yra gyvsidabrio; 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2016-09-30; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2016-09-30; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2013-07-15; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2016-09-30; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2016-09-30; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2016-09-30; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2016-09-30; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2016-09-30; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2013-07-15; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 01 07 — betono, plytų, čerpių ir keramikos gaminių mišiniai, nenurodyti 17 01 06; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 01 — varis, bronza, žalvaris; 17 04 02 — aliuminis; 17 04 03 — švinas; 17 04 04 — cinkas; 17 04 05 — geležis ir plienas; 17 04 06 — alavas; 17 04 07 — metalų mišiniai; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000005376

- facility name: Uždaroji akcinė bendrovė "VAATC"
- address: Maleikėnų k.,Švenčionių rajono sav.
- status: Patvirtinta
- lat/lng: 55.1139665, 26.0176565
- name signals: none
- valid from: 2018-11-26, 2023-10-31
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2018-11-26; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2018-11-26; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2018-11-26; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2018-11-26; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2018-11-26; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: YES — 20 01 13 — tirpikliai; valid_from: 2018-11-26; valid_until: none
  - 20 01 14: YES — 20 01 14 — rūgštys; valid_from: 2018-11-26; valid_until: none
  - 20 01 15: YES — 20 01 15 — šarmai; valid_from: 2018-11-26; valid_until: none
  - 20 01 19: YES — 20 01 19 — pesticidai; valid_from: 2018-11-26; valid_until: none
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2018-11-26; valid_until: none
  - 20 01 29: YES — 20 01 29 — plovikliai, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2018-11-26; valid_until: none
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos; 15 02 02 — absorbentai, filtrų medžiagos (įskaitant kitaip neapibrėžtus tepalų filtrus), pašluostės, apsauginiai drabužiai, užteršti pavojingomis cheminėmis medžiagomis
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2018-11-26; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 02 04 — stiklas, plastikas ir mediena, kuriuose yra pavojingų cheminių medžiagų arba kurie yra jomis užteršti; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 05 06 — išsiurbtas dumblas, nenurodytas 17 05 05; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 03 — kitos izoliacinės medžiagos, sudarytos iš pavojingų cheminių medžiagų arba jų turinčios; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 01 — gipso izoliacinės statybinės medžiagos, užterštos pavojingomis cheminėmis medžiagomis; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03

### RVL-000005723

- facility name: Vilniaus m. didelių gabaritų ir kitų atliekų surinkimo aikštelė
- address: V. A. Graičiūno g. 36D,Vilnius,Vilniaus miesto sav.,Lietuva
- status: Patvirtinta
- lat/lng: 54.6078136, 25.162913
- name signals: didelių gabaritų, atliekų surinkimo aikštelė
- valid from: 2020-07-07, 2022-03-21, 2024-05-24, 2024-11-25, 2025-05-12, 2025-07-01, 2025-07-03, 2025-08-06
- valid until: none

- BATTERIES household target codes:
  - 20 01 33: YES — 20 01 33 — baterijos ir akumuliatoriai, nurodyti 16 06 01, 16 06 02 arba 16 06 03, nerūšiuotos baterijos ar akumuliatoriai, kuriuose yra tos baterijos; valid_from: 2020-07-07; valid_until: none
  - 20 01 34: YES — 20 01 34 — baterijos ir akumuliatoriai, nenurodyti 20 01 33; valid_from: 2020-07-07; valid_until: none
- BATTERIES diagnostic accumulator codes: 16 06 05 — kitos baterijos ir akumuliatoriai
- ELECTRONICS target codes:
  - 20 01 23: YES — 20 01 23 — nebenaudojama įranga, kurioje yra chlorfluorangliavandenilių; valid_from: 2020-07-07; valid_until: none
  - 20 01 35: YES — 20 01 35 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21 ir 20 01 23, kurioje yra pavojingų sudedamųjų dalių[6]; valid_from: 2020-07-07; valid_until: none
  - 20 01 36: YES — 20 01 36 — nebenaudojama elektros ir elektroninė įranga, nenurodyta 20 01 21, 20 01 23 ir 20 01 35; valid_from: 2020-07-07; valid_until: none
- HAZARDOUS household target codes:
  - 20 01 13: NO
  - 20 01 14: NO
  - 20 01 15: NO
  - 20 01 19: NO
  - 20 01 27: YES — 20 01 27 — dažai, rašalas, klijai ir dervos, kuriuose yra pavojingų cheminių medžiagų; valid_from: 2020-07-07; valid_until: none
  - 20 01 29: NO
- HAZARDOUS diagnostic 15xx codes: 15 01 10 — pakuotės, kuriose yra pavojingų cheminių medžiagų likučių arba kurios yra jomis užterštos
- TIRES target code:
  - 16 01 03: YES — 16 01 03 — naudotos padangos; valid_from: 2020-07-07, 2024-11-25; valid_until: none
- CONSTRUCTION group 17 codes: 17 01 01 — betonas; 17 01 02 — plytos; 17 02 01 — medis; 17 02 02 — stiklas; 17 02 03 — plastikas; 17 04 05 — geležis ir plienas; 17 04 07 — metalų mišiniai; 17 06 01 — izoliacinės medžiagos, kuriose yra asbesto; 17 06 04 — izoliacinės medžiagos, nenurodytos 17 06 01 ir 17 06 03; 17 06 05 — statybinės medžiagos, turinčios asbesto; 17 08 02 — gipso izoliacinės statybinės medžiagos, nenurodytos 17 08 01; 17 09 04 — mišrios statybinės ir griovimo atliekos, nenurodytos 17 09 01, 17 09 02 ir 17 09 03
