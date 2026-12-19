<?php
/**
 * Service-area map for a city page.
 *
 * This was a 13-branch if/else chain of Google Maps embeds, each one pinned to
 * a specific Google Business listing belonging to the previous operator. Those
 * pins resolve to that company's premises, so showing them under the Sewika
 * name would point visitors at somebody else's address.
 *
 * Cities listed in $cityMapEmbeds use a real "Share > Embed a map" URL copied
 * from Google Maps itself - the most reliable way to get a clean area view
 * with no dropped pin. To add one for another city: open Google Maps, search
 * the city, use Share > Embed a map, and paste the iframe src it gives you as
 * a new entry here, keyed by the lower-case city name.
 *
 * Any city without an entry falls back to a generic embed built from its
 * lat/lon (from views/data/<state>.php), centred with no pin via the ll=
 * parameter. A locality with no coordinates on file falls back further, to a
 * name search, which does place a pin - Google's plain embed URL has no
 * "area only" mode for a text query.
 */

$cityMapEmbeds = [
    'siliguri' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110180.41159776012!2d88.34887082262561!3d26.71925410297445!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e44114f5441dcd%3A0xdeb5c4702063edff!2sSiliguri%2C%20West%20Bengal!5e1!3m2!1sen!2sin!4v1797373185701!5m2!1sen!2sin',

    'amarpur' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6985.00770967722!2d86.89884064222547!3d25.03805466125447!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f1ad348bd91cdb%3A0xaf4a8ec1943cc09b!2sAmarpur%2C%20Bihar%20813101!5e1!3m2!1sen!2sin!4v1797375420206!5m2!1sen!2sin',

    'araria' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55371.68518667732!2d87.40426432397717!3d26.131679692779727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef8eb5e81b7083%3A0x2c5f955ef8b784ea!2sAraria%2C%20Bihar!5e1!3m2!1sen!2sin!4v1797375461176!5m2!1sen!2sin',

    'arrah' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27820.528565099532!2d84.64945697228899!3d25.557640508731556!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398d5f58a0d42be1%3A0xb802c68a32c1aa04!2sArrah%2C%20Bihar!5e1!3m2!1sen!2sin!4v1797375501662!5m2!1sen!2sin',

    'arwal' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d223258.6733169337!2d84.49029243291702!3d25.181212327523085!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398d3df99f025af7%3A0x3a152f5043c3a896!2sArwal%2C%20Bihar!5e1!3m2!1sen!2sin!4v1797375568815!5m2!1sen!2sin',

    'asarganj' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6978.770247624982!2d86.68296569224037!3d25.147362860971192!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f1bbe7f022ef8f%3A0x55e232745a444e21!2sAsarganj%2C%20Bihar%20813201!5e1!3m2!1sen!2sin!4v1797375605090!5m2!1sen!2sin',

    'aurangabad' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28985.289114912197!2d84.35774738274121!3d24.755663641831827!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398cfc35b57ffe31%3A0xffea2031cb937478!2sAurangabad%2C%20Bihar%20824101!5e0!3m2!1sen!2sin!4v1797544724439!5m2!1sen!2sin',

    'bagaha' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56815.65105251909!2d84.04034313098272!3d27.125496889100134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39947777f8b27535%3A0xce546757e2dee9ad!2sBagaha%2C%20Bihar!5e0!3m2!1sen!2sin!4v1797544767520!5m2!1sen!2sin',

    'bahadurganj' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14311.960298890912!2d87.81624190519204!3d26.261985532653156!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e57302094897d7%3A0x431ea2dfa851f2c8!2sBahadurganj%2C%20Bihar%20855101!5e0!3m2!1sen!2sin!4v1797544802143!5m2!1sen!2sin',

    'bairagnia' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28506.07926338929!2d85.2529188869405!3d26.736080862153862!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ecbfe030119f3d%3A0xef4e19847ff0e932!2sBairgania%2C%20Bihar!5e0!3m2!1sen!2sin!4v1797544836841!5m2!1sen!2sin',

    'baisi' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14360.580362572158!2d87.73618330497992!3d25.86470168659394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e545c01c606ebb%3A0xfac9e75a774de43c!2sBaisi%2C%20Bihar%20854315!5e0!3m2!1sen!2sin!4v1797544869641!5m2!1sen!2sin',
];

$cityKey = strtolower(trim((string) $city));

if (isset($cityMapEmbeds[$cityKey])) {
    $mapSrc = $cityMapEmbeds[$cityKey];
} else {
    $hasCoords = isset($lat, $lon) && $lat !== '' && $lon !== '';

    $mapParams = $hasCoords
        ? 'll=' . rawurlencode($lat . ',' . $lon) . '&z=12'
        : 'q=' . rawurlencode($city . ', ' . $state . ', India') . '&z=11';

    $mapSrc = 'https://maps.google.com/maps?' . $mapParams . '&output=embed';
}

$label = 'Service area map for ' . $company3 . ' in ' . $city . ', ' . $state;
?>
<iframe src="<?= htmlspecialchars($mapSrc, ENT_QUOTES) ?>"
        width="100%" height="450" style="border:0;"
        allowfullscreen="" loading="lazy" frameborder="0"
        title="<?= htmlspecialchars($label, ENT_QUOTES) ?>"
        aria-label="<?= htmlspecialchars($label, ENT_QUOTES) ?>"
        referrerpolicy="no-referrer-when-downgrade"
        class="rounded shadow-sm w-100"></iframe>
