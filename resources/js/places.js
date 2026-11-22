// Worldwide destination search for the enquiry forms.
// <input data-places="airports|countries|cities|trips"> gets a suggestion list as the client types.
// Free text is always allowed, so a place missing from the suggestions can still be entered.
// Short forms work too: country codes (UG, UGA, UK, UAE), airport codes (EBB) and town nicknames (Ebbs, KLA),
// a country after the place ("Jinja, Ug" or "Jinja Uganda"), and one mistyped letter ("Entebe").

// ISO 3166-1 alpha-2 codes; names come from the browser (Intl.DisplayNames)
const COUNTRY_CODES =
    'AF AL DZ AD AO AG AR AM AU AT AZ BS BH BD BB BY BE BZ BJ BT BO BA BW BR BN BG BF BI CV KH CM CA CF TD CL CN CO KM CG CD CR CI HR CU CY CZ DK DJ DM DO EC EG SV GQ ER EE SZ ET FJ FI FR GA GM GE DE GH GR GD GT GN GW GY HT HN HK HU IS IN ID IR IQ IE IL IT JM JP JO KZ KE KI KW KG LA LV LB LS LR LY LI LT LU MO MG MW MY MV ML MT MH MR MU MX FM MD MC MN ME MA MZ MM NA NR NP NL NZ NI NE NG KP MK NO OM PK PW PS PA PG PY PE PH PL PT PR QA RO RU RW KN LC VC WS SM ST SA SN RS SC SL SG SK SI SB SO ZA KR SS ES LK SD SR SE CH SY TW TJ TZ TH TL TG TO TT TN TR TM TV UG UA AE GB US UY UZ VU VA VE VN YE ZM ZW'.split(' ');

// Plain names where the browser's wording is unusual or differs between browsers
const COUNTRY_NAMES = {
    CD: 'DR Congo',
    CG: 'Republic of the Congo',
    CI: "Côte d'Ivoire",
    CZ: 'Czech Republic',
    HK: 'Hong Kong',
    MM: 'Myanmar',
    MO: 'Macau',
    PS: 'Palestine',
    TR: 'Turkey',
};

// Other ways people write a country, besides its name and two-letter code
const COUNTRY_ALIASES = {
    AE: 'ARE, UAE, Emirates, United Arab Emirates',
    AR: 'ARG',
    AT: 'AUT',
    AU: 'AUS, Oz',
    BD: 'BGD',
    BE: 'BEL',
    BH: 'BHR',
    BI: 'BDI',
    BR: 'BRA',
    BW: 'BWA',
    CA: 'CAN',
    CD: 'COD, DRC, Congo Kinshasa, Democratic Republic of the Congo, Zaire',
    CG: 'COG, Congo, Congo Brazzaville',
    CH: 'CHE, Swiss',
    CI: 'CIV, Ivory Coast',
    CM: 'CMR',
    CN: 'CHN, PRC',
    CV: 'Cape Verde',
    CY: 'CYP',
    CZ: 'CZE, Czechia, Czech',
    DE: 'DEU, GER, Deutschland',
    DJ: 'DJI',
    DK: 'DNK',
    DZ: 'DZA',
    EG: 'EGY',
    ER: 'ERI',
    ES: 'ESP',
    ET: 'ETH',
    FI: 'FIN',
    FR: 'FRA',
    GB: 'GBR, UK, Britain, Great Britain, England, Scotland, Wales, Northern Ireland',
    GE: 'GEO',
    GH: 'GHA',
    GR: 'GRC',
    HK: 'HKG',
    ID: 'IDN',
    IE: 'IRL',
    IL: 'ISR, Holy Land',
    IN: 'IND',
    IQ: 'IRQ',
    IR: 'IRN, Persia',
    IT: 'ITA',
    JO: 'JOR',
    JP: 'JPN',
    KE: 'KEN',
    KP: 'PRK, North Korea',
    KR: 'KOR, Korea, South Korea',
    KW: 'KWT',
    LB: 'LBN',
    LK: 'LKA, Ceylon',
    LS: 'LSO',
    LY: 'LBY',
    MA: 'MAR',
    MG: 'MDG',
    MK: 'MKD, Macedonia',
    MM: 'MMR, Burma',
    MT: 'MLT',
    MU: 'MUS',
    MV: 'MDV',
    MW: 'MWI',
    MX: 'MEX',
    MY: 'MYS',
    MZ: 'MOZ',
    NA: 'NAM',
    NG: 'NGA, Naija',
    NL: 'NLD, Holland, The Netherlands',
    NO: 'NOR',
    NP: 'NPL',
    NZ: 'NZL',
    OM: 'OMN',
    PH: 'PHL',
    PK: 'PAK',
    PL: 'POL',
    PS: 'PSE, Palestinian Territories',
    PT: 'PRT',
    QA: 'QAT',
    RU: 'RUS',
    RW: 'RWA',
    SA: 'SAU, KSA, Saudi',
    SC: 'SYC',
    SD: 'SDN',
    SE: 'SWE',
    SG: 'SGP',
    SN: 'SEN',
    SO: 'SOM',
    SS: 'SSD',
    SY: 'SYR',
    SZ: 'SWZ, Swaziland, eSwatini',
    TH: 'THA',
    TL: 'East Timor',
    TN: 'TUN',
    TR: 'TUR, Türkiye, Turkiye',
    TZ: 'TZA, Tanzania',
    UA: 'UKR',
    UG: 'UGA',
    US: 'USA, America, United States of America',
    VN: 'VNM',
    YE: 'YEM',
    ZA: 'ZAF, RSA',
    ZM: 'ZMB',
    ZW: 'ZWE, Zim',
};

const regionNames = new Intl.DisplayNames(['en'], { type: 'region' });
const browserCountryName = (code) => {
    try {
        return regionNames.of(code);
    } catch {
        return code;
    }
};
const countryName = (code) => COUNTRY_NAMES[code] ?? browserCountryName(code);

// Accents, dots and apostrophes are ignored, so "U.K.", "Jo'burg" and "Kigali" match "uk", "joburg" and "kigali"
const normalise = (text) =>
    String(text)
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/[.'’]/g, '')
        .toLowerCase()
        .replace(/\s+/g, ' ')
        .trim();

const splitList = (text) => (text ? text.split(',').map((part) => part.trim()) : []);

export const COUNTRIES = COUNTRY_CODES.map((code) => {
    const name = countryName(code);
    return { code, cc: code, name, keys: [name, code, browserCountryName(code), ...splitList(COUNTRY_ALIASES[code])] };
}).sort((a, b) => a.name.localeCompare(b.name));

const COUNTRY_BY_KEY = new Map(COUNTRIES.flatMap((country) => country.keys.map((key) => [normalise(key), country])));

// Towns and cities shown straight away (no internet lookup needed): name | country code | nicknames and short forms
const TOWN_DATA = `
Kampala|UG|KLA, Kla
Entebbe|UG|Ebbs, Ebb
Jinja|UG|
Mukono|UG|
Wakiso|UG|
Mbarara|UG|
Gulu|UG|
Mbale|UG|
Masaka|UG|
Fort Portal|UG|Fortportal
Kabale|UG|
Kisoro|UG|
Kasese|UG|
Hoima|UG|
Masindi|UG|
Arua|UG|
Lira|UG|
Soroti|UG|
Tororo|UG|
Busia|UG|
Iganga|UG|
Lugazi|UG|
Bushenyi|UG|
Ntungamo|UG|
Rukungiri|UG|
Kitgum|UG|
Moroto|UG|
Nairobi|KE|Nrb, Nai
Mombasa|KE|Msa
Kisumu|KE|
Nakuru|KE|
Eldoret|KE|
Dar es Salaam|TZ|Dar, DSM
Arusha|TZ|
Moshi|TZ|
Mwanza|TZ|
Dodoma|TZ|
Zanzibar|TZ|
Kigali|RW|
Musanze|RW|Ruhengeri
Addis Ababa|ET|Addis
Johannesburg|ZA|Joburg, Jozi, JHB
Cape Town|ZA|
London|GB|Ldn
New York|US|NYC, NY
Los Angeles|US|LA
San Francisco|US|SF
Washington, D.C.|US|DC, Washington
Kuala Lumpur|MY|KL
Mumbai|IN|Bombay
Chennai|IN|Madras
Kolkata|IN|Calcutta
Bengaluru|IN|Bangalore
Beijing|CN|Peking
Guangzhou|CN|Canton
Ho Chi Minh City|VN|Saigon, HCMC
Mecca|SA|Makkah
Medina|SA|Madinah
Jerusalem|IL|
Bethlehem|PS|
`;

const TOWNS = TOWN_DATA.trim()
    .split('\n')
    .map((line) => {
        const [city, cc, aliases] = line.split('|');
        const nicknames = splitList(aliases);
        return { city, cc, country: countryName(cc), nicknames, keys: [city, ...nicknames] };
    });

// Nickname → full town name, so the worldwide lookup searches "Kampala" rather than "kla"
const TOWN_BY_NICKNAME = new Map(TOWNS.flatMap((town) => town.nicknames.map((nickname) => [normalise(nickname), town.city])));

// Major airports: IATA | city | airport | country code
const AIRPORT_DATA = `
EBB|Entebbe|Entebbe International|UG
NBO|Nairobi|Jomo Kenyatta International|KE
WIL|Nairobi|Wilson|KE
MBA|Mombasa|Moi International|KE
KIS|Kisumu|Kisumu International|KE
KGL|Kigali|Kigali International|RW
DAR|Dar es Salaam|Julius Nyerere International|TZ
JRO|Kilimanjaro|Kilimanjaro International|TZ
ZNZ|Zanzibar|Abeid Amani Karume International|TZ
BJM|Bujumbura|Melchior Ndadaye International|BI
JUB|Juba|Juba International|SS
ADD|Addis Ababa|Bole International|ET
KRT|Khartoum|Khartoum International|SD
MGQ|Mogadishu|Aden Adde International|SO
JIB|Djibouti|Djibouti–Ambouli International|DJ
FIH|Kinshasa|N'djili International|CD
GOM|Goma|Goma International|CD
CAI|Cairo|Cairo International|EG
HRG|Hurghada|Hurghada International|EG
SSH|Sharm El Sheikh|Sharm El Sheikh International|EG
JNB|Johannesburg|O. R. Tambo International|ZA
CPT|Cape Town|Cape Town International|ZA
DUR|Durban|King Shaka International|ZA
LUN|Lusaka|Kenneth Kaunda International|ZM
HRE|Harare|Robert Gabriel Mugabe International|ZW
VFA|Victoria Falls|Victoria Falls|ZW
LLW|Lilongwe|Kamuzu International|MW
MPM|Maputo|Maputo International|MZ
WDH|Windhoek|Hosea Kutako International|NA
GBE|Gaborone|Sir Seretse Khama International|BW
TNR|Antananarivo|Ivato International|MG
MRU|Mauritius|Sir Seewoosagur Ramgoolam International|MU
SEZ|Mahé|Seychelles International|SC
LOS|Lagos|Murtala Muhammed International|NG
ABV|Abuja|Nnamdi Azikiwe International|NG
ACC|Accra|Kotoka International|GH
DKR|Dakar|Blaise Diagne International|SN
ABJ|Abidjan|Félix-Houphouët-Boigny International|CI
CMN|Casablanca|Mohammed V International|MA
RAK|Marrakesh|Menara|MA
TUN|Tunis|Tunis–Carthage International|TN
ALG|Algiers|Houari Boumediene|DZ
DXB|Dubai|Dubai International|AE
DWC|Dubai|Al Maktoum International|AE
AUH|Abu Dhabi|Zayed International|AE
SHJ|Sharjah|Sharjah International|AE
DOH|Doha|Hamad International|QA
BAH|Manama|Bahrain International|BH
MCT|Muscat|Muscat International|OM
KWI|Kuwait City|Kuwait International|KW
RUH|Riyadh|King Khalid International|SA
JED|Jeddah|King Abdulaziz International|SA
MED|Medina|Prince Mohammad bin Abdulaziz|SA
AMM|Amman|Queen Alia International|JO
TLV|Tel Aviv|Ben Gurion|IL
BEY|Beirut|Rafic Hariri International|LB
IST|Istanbul|Istanbul Airport|TR
SAW|Istanbul|Sabiha Gökçen|TR
AYT|Antalya|Antalya|TR
TBS|Tbilisi|Tbilisi International|GE
BUS|Batumi|Batumi International|GE
EVN|Yerevan|Zvartnots International|AM
GYD|Baku|Heydar Aliyev International|AZ
LHR|London|Heathrow|GB
LGW|London|Gatwick|GB
STN|London|Stansted|GB
MAN|Manchester|Manchester|GB
BHX|Birmingham|Birmingham|GB
EDI|Edinburgh|Edinburgh|GB
GLA|Glasgow|Glasgow|GB
DUB|Dublin|Dublin|IE
AMS|Amsterdam|Schiphol|NL
BRU|Brussels|Brussels Airport|BE
CDG|Paris|Charles de Gaulle|FR
ORY|Paris|Orly|FR
NCE|Nice|Côte d'Azur|FR
FRA|Frankfurt|Frankfurt am Main|DE
MUC|Munich|Munich|DE
BER|Berlin|Brandenburg|DE
HAM|Hamburg|Hamburg|DE
DUS|Düsseldorf|Düsseldorf|DE
ZRH|Zurich|Zurich|CH
GVA|Geneva|Geneva|CH
VIE|Vienna|Vienna International|AT
CPH|Copenhagen|Copenhagen Kastrup|DK
ARN|Stockholm|Arlanda|SE
GOT|Gothenburg|Landvetter|SE
OSL|Oslo|Gardermoen|NO
HEL|Helsinki|Helsinki-Vantaa|FI
WAW|Warsaw|Chopin|PL
KRK|Kraków|John Paul II International|PL
PRG|Prague|Václav Havel|CZ
BUD|Budapest|Ferenc Liszt International|HU
OTP|Bucharest|Henri Coandă International|RO
SOF|Sofia|Sofia|BG
ATH|Athens|Athens International|GR
FCO|Rome|Fiumicino|IT
MXP|Milan|Malpensa|IT
VCE|Venice|Marco Polo|IT
MAD|Madrid|Adolfo Suárez Madrid–Barajas|ES
BCN|Barcelona|El Prat|ES
LIS|Lisbon|Humberto Delgado|PT
MLA|Malta|Malta International|MT
LCA|Larnaca|Larnaca International|CY
SVO|Moscow|Sheremetyevo|RU
JFK|New York|John F. Kennedy International|US
EWR|New York|Newark Liberty International|US
IAD|Washington, D.C.|Dulles International|US
BOS|Boston|Logan International|US
ATL|Atlanta|Hartsfield–Jackson|US
ORD|Chicago|O'Hare International|US
DFW|Dallas|Dallas/Fort Worth International|US
IAH|Houston|George Bush Intercontinental|US
MIA|Miami|Miami International|US
LAX|Los Angeles|Los Angeles International|US
SFO|San Francisco|San Francisco International|US
SEA|Seattle|Seattle–Tacoma International|US
YYZ|Toronto|Pearson International|CA
YVR|Vancouver|Vancouver International|CA
YUL|Montréal|Trudeau International|CA
YYC|Calgary|Calgary International|CA
YOW|Ottawa|Macdonald–Cartier International|CA
MEX|Mexico City|Benito Juárez International|MX
GRU|São Paulo|Guarulhos International|BR
EZE|Buenos Aires|Ezeiza International|AR
BOM|Mumbai|Chhatrapati Shivaji Maharaj International|IN
DEL|New Delhi|Indira Gandhi International|IN
BLR|Bengaluru|Kempegowda International|IN
MAA|Chennai|Chennai International|IN
CMB|Colombo|Bandaranaike International|LK
MLE|Malé|Velana International|MV
KTM|Kathmandu|Tribhuvan International|NP
DAC|Dhaka|Hazrat Shahjalal International|BD
KHI|Karachi|Jinnah International|PK
BKK|Bangkok|Suvarnabhumi|TH
DMK|Bangkok|Don Mueang|TH
HKT|Phuket|Phuket International|TH
KUL|Kuala Lumpur|Kuala Lumpur International|MY
SIN|Singapore|Changi|SG
CGK|Jakarta|Soekarno–Hatta International|ID
DPS|Bali|Ngurah Rai International|ID
MNL|Manila|Ninoy Aquino International|PH
SGN|Ho Chi Minh City|Tan Son Nhat International|VN
HAN|Hanoi|Noi Bai International|VN
HKG|Hong Kong|Hong Kong International|HK
PEK|Beijing|Capital International|CN
PKX|Beijing|Daxing International|CN
PVG|Shanghai|Pudong International|CN
CAN|Guangzhou|Baiyun International|CN
SZX|Shenzhen|Bao'an International|CN
CTU|Chengdu|Tianfu International|CN
CKG|Chongqing|Jiangbei International|CN
WUH|Wuhan|Tianhe International|CN
HGH|Hangzhou|Xiaoshan International|CN
TPE|Taipei|Taoyuan International|TW
ICN|Seoul|Incheon International|KR
NRT|Tokyo|Narita International|JP
HND|Tokyo|Haneda|JP
KIX|Osaka|Kansai International|JP
SYD|Sydney|Kingsford Smith|AU
MEL|Melbourne|Melbourne|AU
BNE|Brisbane|Brisbane|AU
PER|Perth|Perth|AU
AKL|Auckland|Auckland|NZ
`;

// Towns that have a major airport; their nicknames also find the airport ("Ebbs" → Entebbe (EBB))
const NICKNAMES_BY_CITY = new Map(TOWNS.map((town) => [`${town.city}|${town.cc}`, town.nicknames]));

export const AIRPORTS = AIRPORT_DATA.trim()
    .split('\n')
    .map((line) => {
        const [iata, city, airport, cc] = line.split('|');
        const nicknames = NICKNAMES_BY_CITY.get(`${city}|${cc}`) ?? [];
        return { iata, city, airport, cc, country: countryName(cc), keys: [iata, city, ...nicknames, airport] };
    });

const AIRPORT_CITIES = new Set(AIRPORTS.map((a) => `${a.city}|${a.cc}`));

// Featured tours and safaris shown first in the trip form
export const FEATURED_TRIPS = [
    'Zanzibar',
    'Uganda Holidays',
    'Dubai',
    'Maldives',
    'Seychelles',
    'Thailand',
    'Egypt',
    'Mauritius',
    'Georgia',
    'Namugongo Martyrs Shrine',
    'Mecca and Medina',
    'Jerusalem and Bethlehem',
    'Murchison Falls National Park',
    'Queen Elizabeth National Park',
    'Bwindi Impenetrable National Park',
    'Pian Upe Wildlife Reserve',
    'Masai Mara, Kenya',
    'Rwanda Wildlife Safaris',
];

/**
 * Splits off a country written after the place: "Jinja, Ug", "Jinja Uganda", or just "UG".
 * `loose` marks a country found without a comma, which may really be part of the name ("Queen Elizabeth NP").
 */
function parse(query) {
    const text = normalise(query);
    const whole = COUNTRY_BY_KEY.get(text);
    if (whole) return { text, place: '', cc: whole.code, loose: false };

    const comma = text.lastIndexOf(',');
    const country = comma > 0 && COUNTRY_BY_KEY.get(text.slice(comma + 1).trim());
    if (country) return { text, place: text.slice(0, comma).trim(), cc: country.code, loose: false };

    const space = text.lastIndexOf(' ');
    const trailing = space > 0 && COUNTRY_BY_KEY.get(text.slice(space + 1));
    if (trailing) return { text, place: text.slice(0, space).trim(), cc: trailing.code, loose: true };

    return { text, place: text, cc: null, loose: false };
}

// True when the two words differ by at most one letter (added, missing or wrong)
function withinOneEdit(a, b) {
    if (Math.abs(a.length - b.length) > 1) return false;
    let i = 0;
    let j = 0;
    let edits = 0;
    while (i < a.length && j < b.length) {
        if (a[i] === b[j]) {
            i++;
            j++;
            continue;
        }
        if (++edits > 1) return false;
        if (a.length > b.length) i++;
        else if (b.length > a.length) j++;
        else {
            i++;
            j++;
        }
    }
    return edits + (a.length - i) + (b.length - j) <= 1;
}

// Scores below EXACT mean the typed text is exactly one of the item's names or short forms
const EXACT = 100;
const IN_COUNTRY = 150;
const TYPO = 500;
const ONLINE = 600;

/**
 * Scores each item against the query: exact name or short form, then starts-with,
 * then a later word starting with it, then contains, then one mistyped letter.
 */
function score(keys, q) {
    let best = Infinity;
    keys.forEach((key, i) => {
        const v = normalise(key);
        if (v === q) best = Math.min(best, i);
        else if (v.startsWith(q)) best = Math.min(best, 200 + i);
        else if (v.includes(` ${q}`)) best = Math.min(best, 300 + i);
        else if (q.length >= 3 && v.includes(q)) best = Math.min(best, 400 + i);
        else if (q.length >= 4 && withinOneEdit(v.slice(0, q.length), q)) best = Math.min(best, TYPO + i);
    });
    return best;
}

const ranked = (items, q, toOption) =>
    q
        ? items
              .map((item) => ({ score: score(item.keys, q), option: toOption(item) }))
              .filter((entry) => entry.score < Infinity)
        : [];

/**
 * Items matching the place, kept to the named country when one was given.
 * A bare country ("UG") lists everything in it, plus normal matches ("Ma" is Morocco's code but also starts Masaka).
 * A loose country that finds nothing is treated as part of the name.
 */
function inPlace(items, parsed, toOption) {
    if (!parsed.cc) return ranked(items, parsed.place, toOption);

    const local = items.filter((item) => item.cc === parsed.cc);
    if (!parsed.place) {
        return [...ranked(items, parsed.text, toOption), ...local.map((item) => ({ score: IN_COUNTRY, option: toOption(item) }))];
    }

    const found = ranked(local, parsed.place, toOption);
    return found.length || !parsed.loose ? found : ranked(items, parsed.text, toOption);
}

const airportOption = (a) => ({
    value: `${a.city} (${a.iata}), ${a.country}`,
    label: `${a.city} (${a.iata})`,
    detail: `${a.airport}, ${a.country}`,
    icon: 'plane',
});
const townOption = (t) => ({ value: `${t.city}, ${t.country}`, label: t.city, detail: t.country, icon: 'pin' });
const countryOption = (c) => ({ value: c.name, label: c.name, detail: 'Country', icon: 'flag' });
const tripOption = (name) => ({ value: name, label: name, detail: 'Aventra package', icon: 'star' });

/**
 * Best matches first, without repeats. Each option is marked `exact` when the typed text was its name or short form.
 * Typo guesses only appear when nothing matches properly ("jinja" should not also offer Jinnah airport).
 */
function best(entries, limit) {
    const seen = new Set();
    const hasProperMatch = entries.some((entry) => entry.score < TYPO);
    return entries
        .filter((entry) => !hasProperMatch || entry.score < TYPO || entry.score >= ONLINE)
        .map((entry, order) => ({ ...entry, order }))
        .sort((a, b) => a.score - b.score || a.order - b.order)
        .filter(({ option }) => !seen.has(normalise(option.value)) && seen.add(normalise(option.value)))
        .slice(0, limit)
        .map(({ score: points, option }) => ({ ...option, exact: points < EXACT }));
}

// Cities worldwide from the free Open-Meteo geocoding API (no key needed).
// Short forms are expanded first ("kla" → Kampala) and a named country narrows the search.
// Results are cached; if the lookup fails, the offline lists still work.
const cityCache = new Map();
async function fetchCities(name, cc, signal) {
    const key = `${normalise(name)}|${cc ?? ''}`;
    if (cityCache.has(key)) return cityCache.get(key);
    const url =
        'https://geocoding-api.open-meteo.com/v1/search?count=8&language=en&format=json' +
        `&name=${encodeURIComponent(name)}${cc ? `&countryCode=${cc}` : ''}`;
    const response = await fetch(url, { signal });
    if (!response.ok) return [];
    const { results = [] } = await response.json();
    const cities = results
        .filter((r) => r.country)
        .map((r) => ({
            score: ONLINE,
            option: {
                value: `${r.name}, ${r.country}`,
                label: r.name,
                detail: [r.admin1, r.country].filter((part) => part && part !== r.name).join(', '),
                icon: 'pin',
            },
        }));
    cityCache.set(key, cities);
    return cities;
}

async function searchCities(parsed, signal) {
    // A bare country ("Ma") is searched as typed, since it may also start a town name
    if (!parsed.place) return fetchCities(parsed.text, null, signal);

    const name = TOWN_BY_NICKNAME.get(parsed.place) ?? parsed.place;
    const cities = await fetchCities(name, parsed.cc, signal);
    // "Queen Elizabeth NP": NP was part of the name, not Nepal
    return cities.length || !parsed.loose ? cities : fetchCities(parsed.text, null, signal);
}

/**
 * Suggestions for a source. Returns { now, later }: `now` is the instant offline list;
 * `later(signal)`, when present, fetches the fuller list including worldwide cities.
 */
export function suggest(source, query) {
    const parsed = parse(query);
    const countries = () => ranked(COUNTRIES, parsed.text, countryOption);
    const towns = () => inPlace(TOWNS, parsed, townOption);
    const canSearchOnline = (parsed.place || parsed.text).length >= 2;
    const withOnline = (entries, limit) =>
        canSearchOnline
            ? (signal) => searchCities(parsed, signal).then((cities) => best([...entries, ...cities], limit))
            : null;

    switch (source) {
        case 'countries':
            return { now: best(countries(), 8) };

        case 'airports': {
            // Towns without a major airport ("Jinja") are offered too; towns with one show as their airport
            const townsWithoutAirport = inPlace(
                TOWNS.filter((t) => !AIRPORT_CITIES.has(`${t.city}|${t.cc}`)),
                parsed,
                townOption,
            );
            const entries = [...inPlace(AIRPORTS, parsed, airportOption), ...townsWithoutAirport, ...countries()];
            const now = best(entries, 8);
            // Add worldwide cities when the offline lists have few matches
            return { now, later: now.length < 5 ? withOnline(entries, 8) : null };
        }

        case 'trips': {
            const featured = parsed.text
                ? ranked(
                      FEATURED_TRIPS.map((name) => ({ name, keys: [name] })),
                      parsed.text,
                      (trip) => tripOption(trip.name),
                  )
                : FEATURED_TRIPS.map((name, i) => ({ score: i, option: tripOption(name) }));
            const entries = [...featured, ...countries(), ...towns()];
            return { now: best(entries, 10), later: withOnline(entries, 12) };
        }

        case 'cities':
        default: {
            // Offline: known towns and cities that have a major airport, then countries
            const entries = [...towns(), ...inPlace(AIRPORTS, parsed, townOption), ...countries()];
            return { now: best(entries, 6), later: withOnline(entries, 10) };
        }
    }
}

/**
 * The standard spelling of a short form, so enquiries read the same whichever way the client typed:
 * "ug" → "Uganda", "ebbs" → "Entebbe (EBB), Uganda", "kla" → "Kampala, Uganda".
 * Returns null when the text is not exactly one known place (e.g. "London" has several airports).
 */
export function standardise(source, text) {
    if (!normalise(text)) return null;
    const exact = [...new Set(suggest(source, text).now.filter((option) => option.exact).map((option) => option.value))];
    return exact.length === 1 ? exact[0] : null;
}
