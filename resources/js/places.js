// Worldwide destination search for the enquiry forms.
// <input data-places="airports|countries|cities|trips"> gets a suggestion list as the client types.
// Free text is always allowed, so a place missing from the suggestions can still be entered.

// ISO 3166-1 alpha-2 codes; names come from the browser (Intl.DisplayNames)
const COUNTRY_CODES =
    'AF AL DZ AD AO AG AR AM AU AT AZ BS BH BD BB BY BE BZ BJ BT BO BA BW BR BN BG BF BI CV KH CM CA CF TD CL CN CO KM CG CD CR CI HR CU CY CZ DK DJ DM DO EC EG SV GQ ER EE SZ ET FJ FI FR GA GM GE DE GH GR GD GT GN GW GY HT HN HK HU IS IN ID IR IQ IE IL IT JM JP JO KZ KE KI KW KG LA LV LB LS LR LY LI LT LU MO MG MW MY MV ML MT MH MR MU MX FM MD MC MN ME MA MZ MM NA NR NP NL NZ NI NE NG KP MK NO OM PK PW PS PA PG PY PE PH PL PT PR QA RO RU RW KN LC VC WS SM ST SA SN RS SC SL SG SK SI SB SO ZA KR SS ES LK SD SR SE CH SY TW TJ TZ TH TL TG TO TT TN TR TM TV UG UA AE GB US UY UZ VU VA VE VN YE ZM ZW'.split(' ');

const regionNames = new Intl.DisplayNames(['en'], { type: 'region' });
const countryName = (code) => {
    try {
        return regionNames.of(code);
    } catch {
        return code;
    }
};

export const COUNTRIES = COUNTRY_CODES.map((code) => ({ code, name: countryName(code) })).sort((a, b) =>
    a.name.localeCompare(b.name),
);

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

export const AIRPORTS = AIRPORT_DATA.trim()
    .split('\n')
    .map((line) => {
        const [iata, city, airport, cc] = line.split('|');
        return { iata, city, airport, country: countryName(cc) };
    });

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

const normalise = (text) =>
    text
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .trim();

// Ranks matches: starts-with beats contains
function rank(items, query, fields) {
    const q = normalise(query);
    if (!q) return [];
    return items
        .map((item) => {
            let best = Infinity;
            fields(item).forEach((value, i) => {
                const v = normalise(value);
                if (v === q) best = Math.min(best, i);
                else if (v.startsWith(q)) best = Math.min(best, 10 + i);
                else if (v.includes(` ${q}`)) best = Math.min(best, 20 + i);
                else if (v.includes(q)) best = Math.min(best, 30 + i);
            });
            return [best, item];
        })
        .filter(([score]) => score < Infinity)
        .sort((a, b) => a[0] - b[0])
        .map(([, item]) => item);
}

const airportOption = (a) => ({
    value: `${a.city} (${a.iata}), ${a.country}`,
    label: `${a.city} (${a.iata})`,
    detail: `${a.airport}, ${a.country}`,
    icon: 'plane',
});
const countryOption = (c) => ({ value: c.name, label: c.name, detail: 'Country', icon: 'flag' });
const tripOption = (name) => ({ value: name, label: name, detail: 'Aventra package', icon: 'star' });

// Cities worldwide from the free Open-Meteo geocoding API (no key needed).
// Results are cached; if the lookup fails, the offline lists still work.
const cityCache = new Map();
async function searchCities(query, signal) {
    const key = normalise(query);
    if (key.length < 2) return [];
    if (cityCache.has(key)) return cityCache.get(key);
    const url = `https://geocoding-api.open-meteo.com/v1/search?count=8&language=en&format=json&name=${encodeURIComponent(query.trim())}`;
    const response = await fetch(url, { signal });
    if (!response.ok) return [];
    const { results = [] } = await response.json();
    const seen = new Set();
    const cities = results
        .filter((r) => r.country)
        .map((r) => ({
            value: `${r.name}, ${r.country}`,
            label: r.name,
            detail: [r.admin1, r.country].filter((part) => part && part !== r.name).join(', '),
            icon: 'pin',
        }))
        .filter((option) => !seen.has(option.value) && seen.add(option.value));
    cityCache.set(key, cities);
    return cities;
}

const unique = (options) => {
    const seen = new Set();
    return options.filter((o) => !seen.has(normalise(o.value)) && seen.add(normalise(o.value)));
};

/**
 * Suggestions for a source. Returns { now, later }: `now` is the instant offline list;
 * `later(signal)`, when present, fetches the fuller list including worldwide cities.
 */
export function suggest(source, query) {
    const airports = () => rank(AIRPORTS, query, (a) => [a.iata, a.city, a.airport, a.country]).map(airportOption);
    const countries = () => rank(COUNTRIES, query, (c) => [c.name, c.code]).map(countryOption);
    const hasQuery = normalise(query).length >= 2;

    switch (source) {
        case 'countries':
            return { now: countries().slice(0, 8) };

        case 'airports': {
            const now = airports().slice(0, 8);
            // Add worldwide cities when the airport list has few matches
            const later =
                hasQuery && now.length < 5
                    ? (signal) => searchCities(query, signal).then((cities) => unique([...now, ...cities]).slice(0, 8))
                    : null;
            return { now, later };
        }

        case 'trips': {
            const featured = normalise(query)
                ? rank(FEATURED_TRIPS, query, (name) => [name]).map(tripOption)
                : FEATURED_TRIPS.map(tripOption);
            const now = unique([...featured, ...countries()]).slice(0, 10);
            const later = hasQuery
                ? (signal) => searchCities(query, signal).then((cities) => unique([...now, ...cities]).slice(0, 12))
                : null;
            return { now, later };
        }

        case 'cities':
        default: {
            // Offline: cities that have a major airport, then countries
            const airportCities = rank(AIRPORTS, query, (a) => [a.city, a.country]).map((a) => ({
                value: `${a.city}, ${a.country}`,
                label: a.city,
                detail: a.country,
                icon: 'pin',
            }));
            const now = unique([...airportCities, ...countries()]).slice(0, 6);
            const later = hasQuery
                ? (signal) => searchCities(query, signal).then((cities) => unique([...cities, ...now]).slice(0, 10))
                : null;
            return { now, later };
        }
    }
}
