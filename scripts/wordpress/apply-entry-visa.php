<?php
/**
 * Seed native blocks once on the existing Entry & Visa page and its six guides.
 * Back up first. Re-running never refreshes or overwrites an editor's guide.
 */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$root = 'plan-your-trip/entry-visa';
$parent = get_page_by_path($root, OBJECT, 'page');
if (!$parent || $parent->post_status !== 'publish' || $parent->post_password ||
    !shortcode_exists('cws_entry_guides')) {
    WP_CLI::error('Install CWS Entry & Visa and check the public parent page first.');
}

$references = [
    'waiver' => ['Ministry of Foreign Affairs • Visa waiver list and FAQs', 'https://cs.mfa.gov.cn/lh/lhqz_149493/cjwd/'],
    'extension' => ['National Immigration Administration • Extension through 2028', 'https://en.nia.gov.cn/n147418/n147463/c243290/content.html'],
    'mission' => ['Find your Chinese embassy or consulate', 'https://www.mfa.gov.cn/eng/zwjg/'],
    'usa' => ['Chinese Embassy in the US • Application steps and documents', 'https://us.china-embassy.gov.cn/eng/lsfw/zj/qz2021/202509/t20250920_11712385.htm'],
    'london' => ['London Visa Centre • Tourist visa checklist', 'https://www.visaforchina.cn/LON4_EN/qianzhengyewu/jichuzhishi/banliliucheng/552365001621508097.html'],
    'center' => ['Find a Chinese Visa Application Service Center', 'https://www.visaforchina.cn/'],
    'transit' => ['National Immigration Administration • Nationalities, ports and permitted areas', 'https://en.nia.gov.cn/n147418/n147463/c183412/content.html?lang=en'],
    'conditions' => ['National Immigration Administration • Inspection procedures and timing', 'https://en.nia.gov.cn/n147418/n147468/c187308/content.html'],
    'newports' => ['National Immigration Administration • Transit and Hainan update', 'https://en.nia.gov.cn/n147418/n147468/c217849/content.html'],
    'transfer' => ['Shanghai government • Changing airports during a layover', 'https://english.shanghai.gov.cn/en-ServicesandGuides-FAQs-Visas/20261009/1ff0a7c168724f14b309324351a9c3a4.html'],
    'direct' => ['National Immigration Administration • Direct transfers at major airports', 'https://en.nia.gov.cn/n147413/c160935/content.html'],
    'card' => ['National Immigration Administration • Free service and fraud warnings', 'https://en.nia.gov.cn/n147418/n147463/c191530/content.html'],
    'form' => ['Fill in the official arrival card for free', 'https://s.nia.gov.cn/ArrivalCardFillingPC/'],
    'how' => ['Shanghai government • Arrival card instructions and exemptions', 'https://english.shanghai.gov.cn/en-ServicesandGuides-OnlineServices/20260805/698aae992e9b4232a58f00e9e49dd22b.html'],
    'stay' => ['National Immigration Administration • Accommodation registration', 'https://en.nia.gov.cn/n147418/n147468/c237295/content.html'],
    'gacc' => ['General Administration of Customs • Passenger baggage guide (Chinese)', 'https://online.customs.gov.cn/static/pages/guides/000629014002/000629014002.html'],
    'rules' => ['Shanghai government • Inbound customs clearance guide', 'https://english.shanghai.gov.cn/en-Individuals-ImmigrationandVisas-Customsclearance/20260813/8582012c04ad46be9f2fec3e99479278.html'],
    'meds' => ['Shanghai government • Personal and controlled medicines', 'https://english.shanghai.gov.cn/en-ImmigrationCustoms/20240516/632357dc3fbe483c923a5c296795b618.html'],
    'tobacco' => ['Shanghai government • Tobacco and vaping limits', 'https://english.shanghai.gov.cn/en-ServicesandGuides-FAQs-Visas/20261106/91569496c7d04f5793fca63a7f05e1a8.html'],
    'duty' => ['State Council Customs Tariff Commission • Duty rules (Chinese)', 'https://www.mofcom.gov.cn/zcfb/zgdwjjmywg/art/2025/art_1e3054b72cf8471abeed5b224eda0c8d.html'],
    'beijing' => ['Beijing government • Drone restrictions for visitors (Chinese)', 'https://www.beijing.gov.cn/fuwu/bmfw/sy/jrts/202612/t20261209_4978463.html'],
    'app' => ['Open the China Online Visa Application system (COVA)', 'https://consular.mfa.gov.cn/VISA/'],
];

$guides = [
    'visa-free-entry' => [
        'title' => 'Visa-Free Entry',
        'lead' => 'Check whether your passport covers a round trip to mainland China and how to count your days.',
        'sections' => [
            'Start with the passport you will use' => [
                'For a holiday, check the issuing country and passport type for everyone in your party, including children. Where you live or where your flight starts does not determine eligibility.',
                'China’s unilateral waiver covers ordinary passports from 50 countries. The list includes the UK, Canada, France, Germany, Italy, Spain and Australia. The current end date for 49 countries is 31 December 2028. Brunei has no stated end date. Check the full list below before booking.',
                'A US ordinary passport is outside this waiver. For a simple US–China–US holiday, check the tourist visa requirements. If you continue to another country or region, check the 240-hour transit rules instead.',
            ],
            'Which trips qualify?' => [
                'Tourism, business visits, visiting friends or family, exchanges and transit qualify for up to 30 days. You can travel independently and fly home directly. Employment, regular study and news reporting require the appropriate permissions.',
                'Your ordinary passport must cover the full visit. An emergency travel document does not qualify under this waiver. Carry your return or onward booking, accommodation details and any invitation that explains the visit. Border officers decide admission.',
            ],
            'Count from the day after arrival' => [
                'If you enter on 1 June, 2 June is day one and 1 July is day 30. Plan to leave by then. For a longer trip, obtain the right visa before departure. If an emergency changes your plans, contact local exit-entry authorities before your stay expires.',
                'You can use this waiver more than once if each visit qualifies. A trip to Hong Kong or Macao ends your mainland visit. Check the separate entry rules there and your eligibility to return to the mainland.',
            ],
            'If your country is missing' => [
                'Ask your Chinese consulate about bilateral agreements, which can have different limits. Hainan also has a separate waiver for eligible visitors. Permission limited to Hainan does not cover a side trip to Shanghai.',
            ],
        ],
        'sources' => ['waiver', 'extension', 'newports'],
        'links' => ['mission'],
    ],
    'tourist-visa' => [
        'title' => 'Tourist Visa (L Visa)',
        'lead' => 'Plan a holiday that needs a visa, from choosing the right office to checking the sticker in your passport.',
        'sections' => [
            '1. Choose the office that covers your address' => [
                'Use the L category for tourism if your trip falls outside a waiver. For work, study or a long family stay, check the relevant category with your consulate. Count every planned entry to the mainland, including a return from Hong Kong or Macao.',
                'Find the Chinese mission responsible for where you live. Follow its instructions to apply directly or through the designated visa centre. Check current fees, processing times, fingerprint rules and appointment requirements there before committing to travel.',
            ],
            '2. Prepare your documents' => [
                'Have your passport, a copy of its identity page and a recent application photo ready. Check blank pages and validity carefully. London asks for at least six months and two blank visa pages. The US embassy specifies more than six months and two blank visa pages.',
                'If you apply outside your country of citizenship, prepare proof of lawful stay or residence. Look for extra instructions for minors, applicants with previous Chinese nationality and anyone whose previous Chinese visas are in an old passport.',
                'London lists round-trip transport and hotel bookings or a qualifying invitation with the host’s identification. The US instructions generally waive bookings, itinerary and invitation for L applicants applying there. Your office can request further evidence.',
            ],
            '3. Submit the form, then the passport' => [
                'Use the portal linked by your office. Enter names exactly as printed in the passport, upload the files and save the application number. Monitor the review status and respond to requests for corrections.',
                'For example, the US process uses COVA. Wait for the passport submission status, then take the barcode page, passport and requested originals to the designated office. Online review alone does not give permission to travel.',
            ],
            '4. Collect and read the visa' => [
                'Follow your receipt for payment and collection. Check the name, passport number, category, entry deadline, number of entries and duration of each stay. Contact the issuing office about any error before flying.',
                'A single entry is used when you enter the mainland. A Shanghai–Hong Kong–Shanghai itinerary needs a second basis for entry even if the visa’s entry deadline is still in the future.',
            ],
        ],
        'sources' => ['usa', 'london'],
        'links' => ['mission', 'center', 'app'],
    ],
    '240-hour-visa-free-transit' => [
        'title' => '240-Hour Visa-Free Transit',
        'lead' => 'Test your onward route, entry port and planned stops before booking a mainland stopover of up to ten days.',
        'sections' => [
            'Check the two places either side of mainland China' => [
                'The place you arrive from and your next destination outside the mainland must be different countries or regions. Look at the actual flight segments, including connections.',
                'New York → Shanghai → Tokyo passes this route test. New York → Shanghai → Los Angeles fails because both sides are in the United States. Passing the route test is only the first step.',
            ],
            'Match your passport and onward ticket' => [
                'The current list covers 57 nationalities, including the US, Canada and the UK. Bring an eligible ordinary passport valid for at least three months and documents that let you enter the next destination.',
                'Carry a confirmed onward ticket showing your departure date and seat, plus your full itinerary. Do not rely on standby travel. If you booked separate tickets, check acceptance with the airline and port immigration office before purchase.',
            ],
            'Map every stop, including your exit' => [
                'Use the official port table below to check your entry and exit. It lists 65 ports across 24 provincial-level regions. You may cross provincial boundaries within permitted areas. Some provinces allow only named cities.',
                'Beijing Capital and Daxing, Shanghai Pudong and Hongqiao, Hangzhou Xiaoshan, Xi’an Xianyang and Guilin Liangjiang are examples. Shanghai, Jiangsu and Zhejiang are covered in full, so Shanghai, Suzhou and Hangzhou can fit one route. Guangxi covers selected cities including Guilin. Check every side trip.',
            ],
            'At check-in and on arrival' => [
                'Tell your airline you intend to use visa-free transit. Keep hotel details and the onward itinerary offline. On arrival, follow signs for temporary entry, complete the requested entry form and present your documents for inspection.',
                'The clock starts at midnight after entry. If you enter on 1 May, the ten days run from 2 through 11 May. Follow the deadline on your permit and allow time for delays. Contact local exit-entry authorities immediately if you risk missing it.',
                'Tourism and visits are allowed within the approved area. Work, study and reporting need separate permission. If the route or documents fail any test, check ordinary visa-free entry or arrange a visa before travelling.',
            ],
        ],
        'sources' => ['transit', 'newports', 'conditions'],
        'links' => ['form', 'mission'],
    ],
    'airport-transit' => [
        'title' => 'Airport Transit',
        'lead' => 'Find out whether you can stay airside or need permission to collect bags, change airports or sleep overnight.',
        'sections' => [
            'Can you stay in the international transfer area?' => [
                'The 24-hour visa-free transit policy covers all nationalities at open ports. You need a valid international travel document and confirmed onward travel by international plane, ship or train to a third country or region. Stay within the restricted area and keep the total transit within 24 hours.',
                'At some airports, including Beijing Capital and Shanghai Pudong, eligible international transfers can also bypass immigration inspection. Follow the transfer signs and staff instructions. This shortcut gives no permission to go into town.',
            ],
            'Ask your airline before booking' => [
                'Give the airline your passport nationality, flight numbers, terminals and booking references. Ask whether bags will be tagged to the final city, whether you can get the second boarding pass airside and whether the transfer route stays open overnight.',
                'Separate tickets can require a new check-in. A terminal change may have an airside shuttle. A domestic flight or a move between Shanghai Pudong (PVG) and Hongqiao (SHA) requires entering the mainland. Allow for baggage, immigration, ground travel, check-in deadlines and another security check.',
            ],
            'If you need to leave the restricted area' => [
                'If relying on 24-hour transit, request temporary entry from port immigration before crossing the border. Show your onward booking and explain where you need to go. Approval is discretionary. If you must enter to make your connection, confirm another valid entry option or change flights in advance.',
                'For a longer stop, check the separate 240-hour rules, ordinary visa-free entry or a visa. A delay does not automatically extend a permit. Contact the airline and immigration officers promptly if your flight changes.',
            ],
            'Where can you rest?' => [
                'Check which side of immigration your lounge, rest area or hotel is on. Confirm overnight opening hours and access from your terminal. Even a hotel inside the airport building may be landside. Keep medicines, a charger and a copy of the next ticket in your cabin bag.',
            ],
        ],
        'sources' => ['transit', 'direct', 'transfer'],
        'links' => ['conditions', 'mission'],
    ],
    'china-arrival-card' => [
        'title' => 'China Arrival Card',
        'lead' => 'Use the free government form, keep your receipt handy and know what to do if your phone is offline.',
        'sections' => [
            'Who needs a card?' => [
                'Most independent foreign visitors entering the mainland complete an arrival card, including travellers with a visa or ordinary visa-free entry. For temporary entry during transit, follow the officer’s instructions for the applicable card.',
                'Direct passengers staying in the restricted area for up to 24 hours are exempt. Other exemptions cover Chinese permanent resident ID holders, eligible non-Chinese Hong Kong and Macao mainland permit holders, group visas or qualifying visa-free groups, same-ship cruise arrivals and departures, designated fast lanes and foreign transport crew.',
            ],
            'Before you fly' => [
                'Use the National Immigration Administration (NIA) form linked below, the NIA 12367 app or the official WeChat or Alipay mini program. Filing is free. Leave any site that asks you to pay for an arrival card.',
                'Choose your language. Have your passport, arrival flight or train, port, travel dates and first accommodation address ready. Enter your visa or visa-free details as applicable. Compare the spelling, document number and dates with your passport and ticket before signing electronically.',
                'Save the receipt QR code offline for each traveller. Show it with your passport when asked. The receipt records your information. You still need to qualify for entry and declare any relevant goods separately.',
            ],
            'Lost QR code, incorrect number or no internet?' => [
                'Check your saved photos or email for the receipt. If you cannot retrieve it or spot a mistake, tell an officer before inspection. Ask to correct the record or complete a fresh card at the port. Official on-site devices and paper cards are available.',
            ],
            'After arrival, register where you stay' => [
                'Hotels handle accommodation registration. At a private home or other non-hotel address, you or your host must register with the local public security authorities within 24 hours of arrival there. Use the NIA online service or visit the local police in person. Keep the confirmation.',
            ],
        ],
        'sources' => ['card', 'how', 'stay'],
        'links' => ['form', 'conditions'],
    ],
    'customs-entry-regulations' => [
        'title' => 'Customs & Entry Regulations',
        'lead' => 'Check food, medicines, cash and gifts before packing, then choose the right customs channel on arrival.',
        'sections' => [
            'Red or green?' => [
                'After immigration and baggage collection, use the red channel if you have goods to declare or are unsure. Complete the baggage declaration and present the items, receipts and permits. Use green only if you have nothing to declare. Either channel can involve inspection.',
                'The arrival card does not cover customs. Declare commercial samples, goods for sale and separately shipped baggage. A declaration alone cannot make a prohibited item admissible.',
            ],
            'Gifts and cash' => [
                'For an occasional adult visitor who normally lives abroad, the general duty-free threshold is RMB 2,000 in total for personal items you intend to leave in China, such as gifts. Keep receipts. Your own used laptop that travels home with you is a different case from several boxed devices for other people.',
                'For foreign cash over the equivalent of US$5,000, declare it on entry and retain an endorsed copy if you will take it out again. The usual renminbi cash limit is RMB 20,000. At either threshold, check with the red-channel officer. Contact Customs before carrying larger sums or making repeated crossings.',
            ],
            'Food, plants and medicines' => [
                'Leave fresh fruit, meat snacks, seeds and soil at home. Animal and plant products can require quarantine checks or be prohibited even in sealed packets. Check permits before travelling with a pet.',
                'Pack a reasonable personal supply of medicine in labelled packaging. Bring your prescription or a medical letter with the active ingredient and dosage. Check narcotics and psychotropic medicines before departure. Diagnosis records, identity documents and strict quantity limits may apply even with a prescription.',
            ],
            'Alcohol, tobacco and repeat visits' => [
                'For adults arriving directly from outside Hong Kong and Macao who are not frequent crossers, common limits are 1.5 litres of strong alcoholic drinks and either 400 cigarettes, 20 cigars or 500 grams of tobacco. Check the official tables for alcohol strength, heated products and vapes.',
                'Lower allowances apply from Hong Kong and Macao. Entering more than once within 15 days can put you in the frequent-traveller category, even after a short side trip. Do not rely on the standard allowances for repeat trips or for travellers under 18.',
            ],
            'Special equipment and prohibited items' => [
                'Do not pack weapons, ammunition, explosives or illegal drugs. Check local restrictions as well as customs rules. For example, visitors cannot bring drones or their core components into Beijing, even when passing through. Ask the airline separately about batteries and cabin baggage.',
            ],
        ],
        'sources' => ['gacc', 'duty', 'beijing'],
        'links' => ['rules', 'meds', 'tobacco'],
    ],
];

$home = [
    'lead' => 'Planning a holiday or connecting through mainland China? Start with your passport and route, then check what to prepare for arrival.',
    'sections' => [
        'Before you book' => [
            'Check every traveller’s passport type, purpose, dates and stops. For a return trip, start with Visa-Free Entry or Tourist Visa. If you continue to a different country or region, check the transit guides. Hong Kong and Macao have separate entry rules.',
            'Rules can change before departure. Confirm your documents with the relevant Chinese mission and your airline. Border authorities make the final decision on entry.',
        ],
    ],
    'sources' => ['waiver', 'transit', 'rules'],
    'links' => ['mission', 'form'],
];

$paragraph = static function ($text, $class = '') {
    $attrs = $class ? ' ' . wp_json_encode(['className' => $class]) : '';
    $style = $class ? ' class="' . esc_attr($class) . '"' : '';
    return "<!-- wp:paragraph$attrs -->\n<p$style>$text</p>\n<!-- /wp:paragraph -->";
};
$heading = static function ($text, $class = '') {
    $attrs = $class ? ' ' . wp_json_encode(['className' => $class]) : '';
    $classes = esc_attr(trim('wp-block-heading ' . $class));
    return "<!-- wp:heading$attrs -->\n<h2 class=\"$classes\">" . esc_html($text) . "</h2>\n<!-- /wp:heading -->";
};
$build = static function ($data, $index = false) use ($paragraph, $heading, $references) {
    $nav = "<!-- wp:shortcode -->\n[cws_entry_guides]\n<!-- /wp:shortcode -->";
    $blocks = [
        $paragraph(esc_html($data['lead']), 'cws-entry-lead'),
        $paragraph('Last Verified Date: 24 December 2026', 'cws-entry-date'),
    ];
    if ($index) { $blocks[] = $nav; }
    foreach ($data['sections'] as $title => $copy) {
        $blocks[] = $heading($title);
        foreach ($copy as $text) {
            $blocks[] = $paragraph(esc_html($text));
        }
    }
    foreach (['sources' => 'Sources', 'links' => 'Official Links'] as $key => $label) {
        $blocks[] = $heading($label, 'sources' === $key ? 'cws-entry-sources' : '');
        foreach ($data[$key] as $ref) {
            [$name, $url] = $references[$ref];
            $blocks[] = $paragraph('<a href="' . esc_url($url) . '">' . esc_html($name) . '</a>', 'cws-entry-link');
        }
    }
    if (!$index) { $blocks[] = $nav; }
    return implode("\n\n", $blocks);
};

// Preflight every path before making any writes. Allow resuming a partial import.
$installed = get_post_meta($parent->ID, '_cws_entry_guide', true) === 'index';
if (!$installed && (get_post_meta($parent->ID, '_cws_content_status', true) !== 'placeholder'
    || !str_contains($parent->post_content, 'cws-managed-explore-architecture-v1')
    || !str_contains($parent->post_content, 'Our detailed practical guide is still being prepared'))) {
    WP_CLI::error('The existing Entry & Visa page is no longer the original placeholder. Review it manually.');
}
$pending = [];
$order = 0;
foreach ($guides as $slug => $data) {
    ++$order;
    $existing = get_page_by_path("$root/$slug", OBJECT, 'page');
    if ($existing) {
        if (get_post_meta($existing->ID, '_cws_entry_guide', true) !== 'detail'
            || $existing->post_status !== 'publish' || $existing->post_password) {
            WP_CLI::error("Review existing page: $slug");
        }
        continue;
    }
    if ($installed) {
        WP_CLI::error("A previously installed guide has moved or been removed: $slug");
    }
    $pending[] = [
        'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent->ID,
        'post_name' => $slug, 'menu_order' => $order, 'post_title' => $data['title'],
        'post_content' => $build($data), 'comment_status' => 'closed', 'ping_status' => 'closed',
        'meta_input' => ['_cws_entry_guide' => 'detail', '_cws_content_status' => 'complete'],
    ];
}
foreach ($pending as $post_data) {
    $id = wp_insert_post(wp_slash($post_data), true);
    if (is_wp_error($id)) { WP_CLI::error($id->get_error_message()); }
    WP_CLI::log('Created ' . get_permalink($id));
}
if (!$installed) {
    $result = wp_update_post(wp_slash([
        'ID' => $parent->ID, 'post_content' => $build($home, true),
        'post_excerpt' => $home['lead'],
        'meta_input' => ['_cws_entry_guide' => 'index', '_cws_content_status' => 'complete'],
    ]), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
}
WP_CLI::success($installed ? 'Existing editorial content preserved.' : 'Updated ' . get_permalink($parent));
