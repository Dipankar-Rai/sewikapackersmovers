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
    'siliguri' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d114041.1807373043!2d88.34887082262559!3d26.719254102974446!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e44114f5441dcd%3A0xdeb5c4702063edff!2sSiliguri%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1788650812242!5m2!1sen!2sin',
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
