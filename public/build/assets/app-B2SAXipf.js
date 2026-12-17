var e=`AF AL DZ AD AO AG AR AM AU AT AZ BS BH BD BB BY BE BZ BJ BT BO BA BW BR BN BG BF BI CV KH CM CA CF TD CL CN CO KM CG CD CR CI HR CU CY CZ DK DJ DM DO EC EG SV GQ ER EE SZ ET FJ FI FR GA GM GE DE GH GR GD GT GN GW GY HT HN HK HU IS IN ID IR IQ IE IL IT JM JP JO KZ KE KI KW KG LA LV LB LS LR LY LI LT LU MO MG MW MY MV ML MT MH MR MU MX FM MD MC MN ME MA MZ MM NA NR NP NL NZ NI NE NG KP MK NO OM PK PW PS PA PG PY PE PH PL PT PR QA RO RU RW KN LC VC WS SM ST SA SN RS SC SL SG SK SI SB SO ZA KR SS ES LK SD SR SE CH SY TW TJ TZ TH TL TG TO TT TN TR TM TV UG UA AE GB US UY UZ VU VA VE VN YE ZM ZW`.split(` `),t={CD:`DR Congo`,CG:`Republic of the Congo`,CI:`Côte d'Ivoire`,CZ:`Czech Republic`,HK:`Hong Kong`,MM:`Myanmar`,MO:`Macau`,PS:`Palestine`,TR:`Turkey`},n={AE:`ARE, UAE, Emirates, United Arab Emirates`,AR:`ARG`,AT:`AUT`,AU:`AUS, Oz`,BD:`BGD`,BE:`BEL`,BH:`BHR`,BI:`BDI`,BR:`BRA`,BW:`BWA`,CA:`CAN`,CD:`COD, DRC, Congo Kinshasa, Democratic Republic of the Congo, Zaire`,CG:`COG, Congo, Congo Brazzaville`,CH:`CHE, Swiss`,CI:`CIV, Ivory Coast`,CM:`CMR`,CN:`CHN, PRC`,CV:`Cape Verde`,CY:`CYP`,CZ:`CZE, Czechia, Czech`,DE:`DEU, GER, Deutschland`,DJ:`DJI`,DK:`DNK`,DZ:`DZA`,EG:`EGY`,ER:`ERI`,ES:`ESP`,ET:`ETH`,FI:`FIN`,FR:`FRA`,GB:`GBR, UK, Britain, Great Britain, England, Scotland, Wales, Northern Ireland`,GE:`GEO`,GH:`GHA`,GR:`GRC`,HK:`HKG`,ID:`IDN`,IE:`IRL`,IL:`ISR, Holy Land`,IN:`IND`,IQ:`IRQ`,IR:`IRN, Persia`,IT:`ITA`,JO:`JOR`,JP:`JPN`,KE:`KEN`,KP:`PRK, North Korea`,KR:`KOR, Korea, South Korea`,KW:`KWT`,LB:`LBN`,LK:`LKA, Ceylon`,LS:`LSO`,LY:`LBY`,MA:`MAR`,MG:`MDG`,MK:`MKD, Macedonia`,MM:`MMR, Burma`,MT:`MLT`,MU:`MUS`,MV:`MDV`,MW:`MWI`,MX:`MEX`,MY:`MYS`,MZ:`MOZ`,NA:`NAM`,NG:`NGA, Naija`,NL:`NLD, Holland, The Netherlands`,NO:`NOR`,NP:`NPL`,NZ:`NZL`,OM:`OMN`,PH:`PHL`,PK:`PAK`,PL:`POL`,PS:`PSE, Palestinian Territories`,PT:`PRT`,QA:`QAT`,RU:`RUS`,RW:`RWA`,SA:`SAU, KSA, Saudi`,SC:`SYC`,SD:`SDN`,SE:`SWE`,SG:`SGP`,SN:`SEN`,SO:`SOM`,SS:`SSD`,SY:`SYR`,SZ:`SWZ, Swaziland, eSwatini`,TH:`THA`,TL:`East Timor`,TN:`TUN`,TR:`TUR, Türkiye, Turkiye`,TZ:`TZA, Tanzania`,UA:`UKR`,UG:`UGA`,US:`USA, America, United States of America`,VN:`VNM`,YE:`YEM`,ZA:`ZAF, RSA`,ZM:`ZMB`,ZW:`ZWE, Zim`},r=new Intl.DisplayNames([`en`],{type:`region`}),i=e=>{try{return r.of(e)}catch{return e}},a=e=>t[e]??i(e),o=e=>String(e).normalize(`NFD`).replace(/[̀-ͯ]/g,``).replace(/[.'’]/g,``).toLowerCase().replace(/\s+/g,` `).trim(),s=e=>e?e.split(`,`).map(e=>e.trim()):[],c=e.map(e=>{let t=a(e);return{code:e,cc:e,name:t,keys:[t,e,i(e),...s(n[e])]}}).sort((e,t)=>e.name.localeCompare(t.name)),l=new Map(c.flatMap(e=>e.keys.map(t=>[o(t),e]))),u=`Kampala|UG|KLA, Kla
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
Bethlehem|PS|`.split(`
`).map(e=>{let[t,n,r]=e.split(`|`),i=s(r);return{city:t,cc:n,country:a(n),nicknames:i,keys:[t,...i]}}),d=new Map(u.flatMap(e=>e.nicknames.map(t=>[o(t),e.city]))),f=`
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
`,p=new Map(u.map(e=>[`${e.city}|${e.cc}`,e.nicknames])),m=f.trim().split(`
`).map(e=>{let[t,n,r,i]=e.split(`|`),o=p.get(`${n}|${i}`)??[];return{iata:t,city:n,airport:r,cc:i,country:a(i),keys:[t,n,...o,r]}}),ee=new Set(m.map(e=>`${e.city}|${e.cc}`)),h=[`Zanzibar`,`Uganda Holidays`,`Dubai`,`Maldives`,`Seychelles`,`Thailand`,`Egypt`,`Mauritius`,`Georgia`,`Namugongo Martyrs Shrine`,`Murchison Falls National Park`,`Queen Elizabeth National Park`,`Bwindi Impenetrable National Park`,`Pian Upe Wildlife Reserve`,`Masai Mara, Kenya`,`Rwanda Wildlife Safaris`];function g(e){let t=o(e),n=l.get(t);if(n)return{text:t,place:``,cc:n.code,loose:!1};let r=t.lastIndexOf(`,`),i=r>0&&l.get(t.slice(r+1).trim());if(i)return{text:t,place:t.slice(0,r).trim(),cc:i.code,loose:!1};let a=t.lastIndexOf(` `),s=a>0&&l.get(t.slice(a+1));return s?{text:t,place:t.slice(0,a).trim(),cc:s.code,loose:!0}:{text:t,place:t,cc:null,loose:!1}}function _(e,t){if(Math.abs(e.length-t.length)>1)return!1;let n=0,r=0,i=0;for(;n<e.length&&r<t.length;)if(e[n]===t[r])n++,r++;else{if(++i>1)return!1;e.length>t.length?n++:(t.length>e.length||n++,r++)}return i+(e.length-n)+(t.length-r)<=1}var te=100,ne=150,v=500,y=600;function re(e,t){let n=1/0;return e.forEach((e,r)=>{let i=o(e);i===t?n=Math.min(n,r):i.startsWith(t)?n=Math.min(n,200+r):i.includes(` ${t}`)?n=Math.min(n,300+r):t.length>=3&&i.includes(t)?n=Math.min(n,400+r):t.length>=4&&_(i.slice(0,t.length),t)&&(n=Math.min(n,v+r))}),n}var b=(e,t,n)=>t?e.map(e=>({score:re(e.keys,t),option:n(e)})).filter(e=>e.score<1/0):[];function x(e,t,n){if(!t.cc)return b(e,t.place,n);let r=e.filter(e=>e.cc===t.cc);if(!t.place)return[...b(e,t.text,n),...r.map(e=>({score:ne,option:n(e)}))];let i=b(r,t.place,n);return i.length||!t.loose?i:b(e,t.text,n)}var ie=e=>({value:`${e.city} (${e.iata})`,label:`${e.city} (${e.iata})`,detail:`${e.airport}, ${e.country}`,icon:`plane`}),S=e=>({value:`${e.city}, ${e.country}`,label:e.city,detail:e.country,icon:`pin`}),ae=e=>({value:e.name,label:e.name,detail:`Country`,icon:`flag`}),C=e=>({value:e,label:e,detail:`Aventra package`,icon:`star`});function w(e,t){let n=new Set,r=e.some(e=>e.score<v);return e.filter(e=>!r||e.score<v||e.score>=y).map((e,t)=>({...e,order:t})).sort((e,t)=>e.score-t.score||e.order-t.order).filter(({option:e})=>!n.has(o(e.value))&&n.add(o(e.value))).slice(0,t).map(({score:e,option:t})=>({...t,exact:e<te}))}var T=new Map;async function E(e,t,n){let r=`${o(e)}|${t??``}`;if(T.has(r))return T.get(r);let i=`https://geocoding-api.open-meteo.com/v1/search?count=8&language=en&format=json&name=${encodeURIComponent(e)}${t?`&countryCode=${t}`:``}`,a=await fetch(i,{signal:n});if(!a.ok)return[];let{results:s=[]}=await a.json(),c=s.filter(e=>e.country).map(e=>({score:y,option:{value:`${e.name}, ${e.country}`,label:e.name,detail:[e.admin1,e.country].filter(t=>t&&t!==e.name).join(`, `),icon:`pin`}}));return T.set(r,c),c}async function D(e,t){if(!e.place)return E(e.text,null,t);let n=await E(d.get(e.place)??e.place,e.cc,t);return n.length||!e.loose?n:E(e.text,null,t)}function O(e,t){let n=g(t),r=()=>b(c,n.text,ae),i=()=>x(u,n,S),a=(n.place||n.text).length>=2,o=(e,t)=>a?r=>D(n,r).then(n=>w([...e,...n],t)):null;switch(e){case`countries`:return{now:w(r(),8)};case`airports`:{let e=x(u.filter(e=>!ee.has(`${e.city}|${e.cc}`)),n,S),t=[...x(m,n,ie),...e,...r()],i=w(t,8);return{now:i,later:i.length<5?o(t,8):null}}case`trips`:{let e=[...n.text?b(h.map(e=>({name:e,keys:[e]})),n.text,e=>C(e.name)):h.map((e,t)=>({score:t,option:C(e)})),...r(),...i()];return{now:w(e,10),later:o(e,12)}}default:{let e=[...i(),...x(m,n,S),...r()];return{now:w(e,6),later:o(e,10)}}}}function k(e,t){if(!o(t))return null;let n=[...new Set(O(e,t).now.filter(e=>e.exact).map(e=>e.value))];return n.length===1?n[0]:null}var A={menu:`<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>`,close:`<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>`},j=document.getElementById(`mobile-nav`),M=document.getElementById(`menu-toggle`);function N(e){j.hidden=!e,M.setAttribute(`aria-expanded`,String(e)),M.setAttribute(`aria-label`,e?`Close navigation`:`Open navigation`),M.innerHTML=e?A.close:A.menu,document.getElementById(`site-header`).classList.toggle(`menu-open`,e)}M.addEventListener(`click`,()=>N(j.hidden)),j.querySelectorAll(`a`).forEach(e=>e.addEventListener(`click`,()=>N(!1)));var P=document.querySelectorAll(`.has-dropdown`);function F(e,t){e.classList.toggle(`open`,t),e.querySelector(`.dropdown-toggle`).setAttribute(`aria-expanded`,String(t))}P.forEach(e=>{let t=e.querySelector(`.dropdown-toggle`);t.addEventListener(`click`,()=>{let t=!e.classList.contains(`open`);P.forEach(e=>F(e,!1)),F(e,t)}),e.addEventListener(`keydown`,n=>{n.key===`Escape`&&e.classList.contains(`open`)&&(F(e,!1),t.focus())}),e.addEventListener(`focusout`,t=>{e.contains(t.relatedTarget)||F(e,!1)})}),document.addEventListener(`click`,e=>{P.forEach(t=>!t.contains(e.target)&&F(t,!1))});var I=document.getElementById(`site-header`),L=()=>I.classList.toggle(`is-scrolled`,window.scrollY>24);window.addEventListener(`scroll`,L,{passive:!0}),L();var R=e=>e.removeAttribute(`srcset`);document.addEventListener(`error`,e=>e.target.matches?.(`img[srcset]`)&&R(e.target),!0),document.querySelectorAll(`img[srcset]`).forEach(e=>e.complete&&e.currentSrc&&!e.naturalWidth&&R(e));var oe=document.querySelector(`.scroll-progress`),z=()=>{let e=document.documentElement.scrollHeight-window.innerHeight;oe.style.transform=`scaleX(${e>0?window.scrollY/e:0})`};window.addEventListener(`scroll`,z,{passive:!0}),window.addEventListener(`resize`,z),z();var B=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches,V=e=>{let t=Number(e?.dataset.speed);return Number.isFinite(t)&&t>0?t:1},H=e=>{e.defaultPlaybackRate=V(e),e.playbackRate=V(e)};document.querySelectorAll(`video[data-speed]`).forEach(H),document.querySelectorAll(`[data-framed]`).forEach(e=>{let t=getComputedStyle(e);e.style.setProperty(`--frame-radius-tl`,t.borderTopLeftRadius),e.style.setProperty(`--frame-radius-tr`,t.borderTopRightRadius),e.style.setProperty(`--frame-radius-br`,t.borderBottomRightRadius),e.style.setProperty(`--frame-radius-bl`,t.borderBottomLeftRadius)}),document.querySelectorAll(`[data-hero-slider]`).forEach(e=>{let t=e.closest(`section`)??e,n=[...e.querySelectorAll(`.hero-slide`)],r=0,i=t=>{r=(t+n.length)%n.length,n.forEach((e,t)=>{let n=t===r;e.classList.toggle(`is-active`,n),e.toggleAttribute(`aria-hidden`,!n),e.querySelectorAll(`a`).forEach(e=>n?e.removeAttribute(`tabindex`):e.tabIndex=-1)}),e.dispatchEvent(new CustomEvent(`hero:slide`,{detail:{index:r,count:n.length}}))},a=Number(e.dataset.slideSeconds),o=(Number.isFinite(a)&&a>0?a:3.5)*1e3,s=e=>{let r=t.querySelector(`[data-slide-video="${e%n.length}"]`);return r!==null&&r.preload!==`none`&&r.readyState<HTMLMediaElement.HAVE_FUTURE_DATA&&!t.hasAttribute(`data-videos-blocked`)},c=null,l=e=>{let t=s(r);(t||s(r+1))&&Date.now()<e?c=setTimeout(()=>t&&!s(r)?u():l(e),250):(i(r+1),u())},u=()=>{clearTimeout(c),c=setTimeout(()=>l(Date.now()+1e4),o)},d=e=>{i(r+e),u()};t.querySelector(`[data-hero-prev]`)?.addEventListener(`click`,()=>d(-1)),t.querySelector(`[data-hero-next]`)?.addEventListener(`click`,()=>d(1)),e.addEventListener(`focusin`,e=>e.target.matches(`:focus-visible`)&&clearTimeout(c)),e.addEventListener(`focusout`,u),u()}),document.querySelectorAll(`[data-hero-video]`).forEach(e=>{let t=e.closest(`section`)?.querySelector(`[data-hero-slider]`);if(!t)return;let n=t.querySelectorAll(`.hero-slide`).length,r=0;H(e);let i=()=>{let t=e.duration/n;return[r*t,(r+1)*t]},a=()=>{Number.isFinite(e.duration)&&(e.classList.add(`is-switching`),window.setTimeout(()=>{e.currentTime=i()[0]},250))};e.addEventListener(`seeked`,()=>e.classList.remove(`is-switching`)),e.addEventListener(`timeupdate`,()=>{if(!Number.isFinite(e.duration)||e.classList.contains(`is-switching`))return;let[t,n]=i();(e.currentTime>=n-.15||e.currentTime<t-.5)&&(e.currentTime=t)}),t.addEventListener(`hero:slide`,e=>{r=e.detail.index,a()})}),document.querySelectorAll(`[data-hero-slider]`).forEach(e=>{let t=e.closest(`section`),n=!(B||navigator.connection?.saveData),r=[...t.querySelectorAll(`[data-slide-video]`)];if(n||(t.querySelector(`[data-hero-still]`)?.classList.add(`is-shown`),r.forEach(e=>{e.pause(),e.classList.remove(`is-shown`)})),!r.length)return;let i=t.querySelector(`[data-hero-video]`),a=e.querySelectorAll(`.hero-slide`).length,o=e=>r.find(t=>Number(t.dataset.slideVideo)===e),s=0,c=e=>{let t=e&&(e.error||e.networkState===HTMLMediaElement.NETWORK_NO_SOURCE);e&&(e.preload!==`auto`||t)&&(e.preload=`auto`,e.load())},l=e=>{c(e),!e||e.readyState>=HTMLMediaElement.HAVE_FUTURE_DATA||!e.paused||e.play().then(()=>o(s)!==e&&e.pause()).catch(()=>{})},u=e=>{if(e?.name!==`NotAllowedError`||t.hasAttribute(`data-videos-blocked`))return;let n=t.querySelector(`[data-hero-still]`);t.setAttribute(`data-videos-blocked`,``),r.forEach(e=>e.classList.remove(`is-shown`)),n?.classList.add(`is-shown`),document.addEventListener(`touchend`,()=>{t.removeAttribute(`data-videos-blocked`),n?.classList.remove(`is-shown`),d(s)},{once:!0,passive:!0})},d=e=>{if(s=e,!n)return;let t=o(e),d=()=>r.forEach(e=>{e!==t&&(e.classList.remove(`is-shown`),e.pause())});t?(c(t),H(t),(!t.classList.contains(`is-shown`)||t.paused)&&(t.currentTime=0),t.play().then(()=>{s===e?(t.classList.add(`is-shown`),d(),i?.pause(),l(o((e+1)%a))):t.pause()}).catch(u)):(d(),i?.play().catch(()=>{}))};e.addEventListener(`hero:slide`,e=>d(e.detail.index)),d(0)}),document.querySelectorAll(`[data-hero-slider]`).forEach(e=>{let t=e.closest(`section`),n=[...t.querySelectorAll(`[data-slide-photo]`)],r=t.querySelector(`[data-hero-side]`);if(!n.length||!r)return;let i=e=>{let t=!1;n.forEach(n=>{let r=Number(n.dataset.slidePhoto)===e;t||=r,n.classList.toggle(`is-shown`,r),n.setAttribute(`aria-hidden`,String(!r))}),r.classList.toggle(`has-photo`,t)};e.addEventListener(`hero:slide`,e=>i(e.detail.index)),i(0)}),document.querySelectorAll(`[data-img-swap]`).forEach(e=>{let t=[...e.querySelectorAll(`.img-swap-alt`)],n=e.querySelector(`img:not(.img-swap-alt):not(.spotlight-inset)`)??e.querySelector(`video`),r=0,i=()=>{r=(r+1)%(t.length+1),t.forEach((e,t)=>{e.classList.toggle(`is-shown`,t+1===r),e.toggleAttribute(`aria-hidden`,t+1!==r)}),n?.toggleAttribute(`aria-hidden`,r!==0)};t.forEach(e=>e.setAttribute(`aria-hidden`,`true`));let a=null,o=!1,s=()=>{clearInterval(a),o&&(a=setInterval(i,3500))};new IntersectionObserver(([e])=>{o=e.isIntersecting,o?s():clearInterval(a)}).observe(e)});var U=document.querySelectorAll(`[data-bg-video]`);if(B||navigator.connection?.saveData)U.forEach(e=>e.pause());else{let e=new IntersectionObserver(e=>e.forEach(({target:e,isIntersecting:t})=>{t?e.play().catch(()=>{}):e.pause()}),{threshold:.15}),t=new IntersectionObserver(e=>e.forEach(({target:e,isIntersecting:n})=>{n&&(t.unobserve(e),e.preload!==`auto`&&(e.preload=`auto`,e.load()))}),{rootMargin:`800px 0px`});U.forEach(n=>{t.observe(n),e.observe(n)})}var W=[[`.page-hero-content > *`,`reveal-rise`],[`main .eyebrow`,`reveal-eyebrow`],[`main h1, main h2`,`reveal-words`],[`main .body-copy`,`reveal-rise`],[`main .wrap > h3`,`reveal-rise`],[`.card, .programme-tile, .destination-card, .trip-tile`,`reveal-zoom`],[`.offer-panel, .intern-panel`,`reveal-zoom`],[`.package-number`,`reveal-drop`],[`.package-text > *`,`reveal-rise`],[`.soft-panel, .cta-band, .explore-banner, .trip-notes`,`reveal-zoom`],[`.value-pill, .animal-item`,`reveal-pop`],[`.image-frame`,`reveal-side`],[`.spotlight-collage`,`reveal-collage`],[`.offer-list li, .spotlight-list li, .gorilla-list li, .contact-details > *`,`reveal-slide`],[`main .btn, main .view-all-link`,`reveal-pop`],[`.faq details`,`reveal-rise`],[`.photo-banner-content > *`,`reveal-rise`],[`.cta-split-content > *`,`reveal-rise`],[`.welcome-hero-text > *`,`reveal-rise`],[`.airline-grid`,`reveal-logos`],[`.site-footer > .wrap > *`,`reveal-rise`]],G=W.map(([e])=>e).join(`, `);function K(e){let t=e.textContent.trim().split(/\s+/);e.setAttribute(`aria-label`,e.textContent.trim()),e.textContent=``,t.forEach((n,r)=>{let i=document.createElement(`span`);i.className=`word`,i.setAttribute(`aria-hidden`,`true`),i.style.setProperty(`--i`,r),i.textContent=n,e.append(i,r<t.length-1?` `:``)})}if(!B){let e=[...document.querySelectorAll(G)].filter(e=>!e.closest(`.rise, dialog`)&&!e.parentElement.closest(G)),t=new WeakMap,n=(e,n=0)=>{e.style.setProperty(`--reveal-delay`,`${n}ms`),e.classList.add(`is-visible`);let r=n=>{n.target!==e||n.pseudoElement||(e.removeEventListener(`transitionend`,r),t.delete(e),e.classList.remove(`reveal`,`is-visible`,e.dataset.reveal))};t.set(e,r),e.addEventListener(`transitionend`,r)},r=e=>{let n=t.get(e);n&&(e.removeEventListener(`transitionend`,n),t.delete(e)),e.classList.remove(`is-visible`),e.classList.add(`reveal`,e.dataset.reveal)},i=new IntersectionObserver(e=>e.filter(e=>e.isIntersecting).forEach(({target:e},t)=>n(e,Math.min(t,6)*60)),{rootMargin:`0px 0px -6% 0px`}),a=new IntersectionObserver(e=>e.forEach(({target:e,isIntersecting:t})=>{if(t)return;let n=e.getBoundingClientRect();(n.bottom<=0||n.top>=window.innerHeight)&&r(e)}));e.forEach(e=>{let t=W.find(([t])=>e.matches(t))[1];t===`reveal-words`&&e.children.length>0&&(t=`reveal-rise`),t===`reveal-words`&&K(e),t===`reveal-side`&&(t=e.parentElement.firstElementChild===e?`reveal-from-left`:`reveal-from-right`),e.dataset.reveal=t,e.classList.add(`reveal`,t),i.observe(e),a.observe(e)});let o=()=>{window.innerHeight+window.scrollY<document.documentElement.scrollHeight-4||e.filter(e=>e.classList.contains(`reveal`)&&!e.classList.contains(`is-visible`)).filter(e=>{let t=e.getBoundingClientRect();return t.bottom>0&&t.top<window.innerHeight}).forEach(e=>n(e))},s=document.querySelectorAll(`main section.bg-mist, .photo-banner`);s.forEach(e=>e.classList.add(`scroll-zoom`));let c=document.querySelectorAll(`.photo-banner-img`),l=!1,u=()=>{let e=window.innerHeight,t=window.innerWidth<768?.9:.84;s.forEach(n=>{let r=n.getBoundingClientRect();if(r.bottom<0||r.top>e)return;let i=(e-r.top)/(e*.55),a=r.bottom/(e*.55),o=Math.max(0,Math.min(1,i,a));n.style.scale=(t+(1-t)*o).toFixed(4),n.style.borderRadius=`${((1-o)*48).toFixed(1)}px`}),c.forEach(t=>{let n=t.parentElement.getBoundingClientRect();n.bottom<0||n.top>e||(t.style.translate=`0 ${((n.top+n.height/2-e/2)*-.12).toFixed(1)}px`)}),o(),l=!1},d=()=>{let t=window.innerHeight;e.forEach(e=>{let i=e.getBoundingClientRect(),a=e.classList.contains(`reveal`)&&!e.classList.contains(`is-visible`);i.bottom<=0||i.top>=t?a||r(e):a&&i.top<t*.94&&n(e)}),o()},f=null;window.addEventListener(`scroll`,()=>{l||requestAnimationFrame(u),l=!0,clearTimeout(f),f=setTimeout(d,160)},{passive:!0}),window.addEventListener(`resize`,u),u()}document.querySelectorAll(`.enquiry-link`).forEach(e=>{let t=new URL(e.href);t.searchParams.set(`interest`,e.dataset.interest),t.hash=`contact`,e.href=t});var q=document.getElementById(`contact-interest`),J=new URLSearchParams(window.location.search).get(`interest`);q&&[...q.options].some(e=>e.value===J)&&(q.value=J);var Y={plane:`<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>`,flag:`<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><path d="M4 22v-7"/>`,pin:`<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>`,star:`<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>`};function se(e){let t=document.getElementById(e.getAttribute(`aria-controls`)),n=[],r=-1,i=null,a=null,o=n=>{r=n,[...t.children].forEach((e,t)=>e.setAttribute(`aria-selected`,String(t===n)));let i=t.children[n];i?(e.setAttribute(`aria-activedescendant`,i.id),i.scrollIntoView({block:`nearest`})):e.removeAttribute(`aria-activedescendant`)},s=()=>{t.hidden=!0,e.setAttribute(`aria-expanded`,`false`),o(-1)},c=t=>{e.value=t.value,s(),e.dispatchEvent(new Event(`change`,{bubbles:!0}))},l=r=>{n=r,t.replaceChildren(...r.map((e,n)=>{let r=document.createElement(`li`);return r.id=`${t.id}-${n}`,r.role=`option`,r.className=`place-option`,r.innerHTML=`<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${Y[e.icon]??Y.pin}</svg><span><strong></strong><small></small></span>`,r.querySelector(`strong`).textContent=e.label,r.querySelector(`small`).textContent=e.detail,r.addEventListener(`mousedown`,e=>e.preventDefault()),r.addEventListener(`click`,()=>c(e)),r})),t.hidden=r.length===0,e.setAttribute(`aria-expanded`,String(r.length>0)),o(-1)},u=()=>{clearTimeout(a),i?.abort();let t=e.value,{now:n,later:r}=O(e.dataset.places,t);l(n),r&&(a=setTimeout(()=>{i=new AbortController,r(i.signal).then(n=>e.value===t&&document.activeElement===e&&l(n)).catch(()=>{})},250))};e.addEventListener(`input`,u),e.addEventListener(`focus`,()=>{e.dataset.places===`trips`&&!e.value&&u()}),e.addEventListener(`blur`,()=>{s();let t=k(e.dataset.places,e.value);t&&t!==e.value&&(e.value=t,e.dispatchEvent(new Event(`change`,{bubbles:!0})))}),e.addEventListener(`keydown`,e=>{if(e.key===`ArrowDown`||e.key===`ArrowUp`){if(e.preventDefault(),t.hidden)return u();let i=e.key===`ArrowDown`?1:-1;o((r+i+n.length)%n.length)}else e.key===`Enter`&&!t.hidden&&r>=0?(e.preventDefault(),c(n[r])):e.key===`Escape`&&!t.hidden&&(e.stopPropagation(),e.preventDefault(),s())})}document.querySelectorAll(`[data-places]`).forEach(se),document.querySelectorAll(`.stepper`).forEach(e=>{let t=e.querySelector(`input`),[n,r]=e.querySelectorAll(`[data-step]`),i=()=>{n.disabled=Number(t.value)<=Number(t.min),r.disabled=Number(t.value)>=Number(t.max)};e.addEventListener(`click`,e=>{let n=e.target.closest(`[data-step]`);if(!n)return;let r=Number(t.value)+Number(n.dataset.step);t.value=Math.min(Number(t.max),Math.max(Number(t.min),r)),t.dispatchEvent(new Event(`change`,{bubbles:!0})),i()}),t.form?.addEventListener(`reset`,()=>setTimeout(i)),i()});function X(e){e.querySelectorAll(`[data-hide-when]`).forEach(t=>{let[n,r]=t.dataset.hideWhen.split(`=`),i=e.elements[n]?.value===r;t.hidden=i,t.querySelectorAll(`input, select, textarea`).forEach(e=>e.disabled=i)})}var Z=[[`departure`,`return_date`],[`check_in`,`check_out`]],Q=new Date(Date.now()-new Date().getTimezoneOffset()*6e4).toISOString().slice(0,10);document.querySelectorAll(`.enquiry-form`).forEach(e=>{e.querySelectorAll(`input[type="date"]:not([data-past-dates])`).forEach(e=>e.min=Q),e.addEventListener(`change`,t=>{X(e),Z.forEach(([n,r])=>{t.target.name===n&&e.elements[r]&&(e.elements[r].min=t.target.value||Q)})}),e.addEventListener(`reset`,()=>setTimeout(()=>X(e))),X(e)});function ce(e,{interest:t,destination:n,kind:r}){let i=e.querySelector(`form`);i.querySelector(`.form-status`).textContent=``;let a=i.elements.interest;a&&t&&(a.value=t),i.elements.kind&&(i.elements.kind.value=r??``),n&&i.elements.destination&&(i.elements.destination.value=n);let o=e.querySelector(`.enquiry-modal-context`),s=[r??t,n].filter(Boolean).join(` · `);o.textContent=s,o.hidden=!s,e.showModal()}document.addEventListener(`click`,e=>{let t=e.target.closest(`[data-enquiry]`);if(!t)return;let n=document.getElementById(`enquiry-${t.dataset.enquiry}`);n?.showModal&&(e.preventDefault(),ce(n,t.dataset))}),document.querySelectorAll(`.enquiry-modal`).forEach(e=>{e.querySelector(`[data-close]`).addEventListener(`click`,()=>e.close()),e.addEventListener(`click`,t=>t.target===e&&e.close())});var le=`Your enquiry could not be sent. Please try again or contact Aventra by email or WhatsApp.`;function $(e,t,n=!1){let r=e.querySelector(`.form-status`);r.textContent=t,r.style.color=n?`#a02826`:`#146b55`}function ue(e){let t=document.getElementById(`enquiry-thanks`),n=e.elements.full_name?.value.trim().split(/\s+/)[0]??``;e.reset(),$(e,``),t?.showModal?(t.querySelector(`[data-thanks-name]`).textContent=n?`, ${n}`:``,e.closest(`dialog`)?.close(),t.showModal()):$(e,t?.querySelector(`#enquiry-thanks-text`)?.textContent??`Thank you! We’ve received your enquiry.`)}function de(e){let{phone:t,email:n,adults:r,infants:i}=e.elements;if(!t.value.trim()&&!n.value.trim())return $(e,`Please enter a phone number or email address.`,!0),t.focus(),!1;for(let[t,n]of Z){let r=e.elements[t],i=e.elements[n];if(r&&i&&!i.disabled&&r.value&&i.value&&i.value<r.value)return $(e,`The return or check-out date must be on or after the start date.`,!0),i.focus(),!1}return i&&Number(i.value)>Number(r.value)?($(e,`Each infant needs to travel with an adult.`,!0),!1):e.reportValidity()}document.querySelectorAll(`.enquiry-form`).forEach(e=>e.addEventListener(`submit`,async t=>{if(t.preventDefault(),!de(e))return;let n=e.querySelector(`[type="submit"]`);n.disabled=!0,$(e,`Sending your enquiry…`);try{let t=await fetch(e.action,{method:`POST`,headers:{Accept:`application/json`},body:new FormData(e)});if(!t.ok)throw Error(t.statusText);ue(e)}catch{$(e,le,!0)}finally{n.disabled=!1}}));