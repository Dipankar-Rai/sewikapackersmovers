<?php
/**
 * Service-area map for a city page.
 *
 * This was a 13-branch if/else chain of Google Maps embeds, each one pinned to
 * a specific Google Business listing belonging to the previous operator. Those
 * pins resolve to that company's premises, so showing them under the Sewika
 * name would point visitors at somebody else's address.
 *
 * It is one embed now, centred on the city being viewed. $lat/$lon come from
 * the coordinates in views/data/<state>.php; the city name is the fallback
 * when a locality has no coordinates on file.
 */

$hasCoords = isset($lat, $lon) && $lat !== '' && $lon !== '';

$query = $hasCoords
    ? rawurlencode($lat . ',' . $lon)
    : rawurlencode($city . ', ' . $state . ', India');

$label = 'Map of ' . $city . ', ' . $state;
?>
<iframe src="https://maps.google.com/maps?q=<?= $query ?>&z=<?= $hasCoords ? 13 : 11 ?>&output=embed"
        width="100%" height="450" style="border:0;"
        allowfullscreen="" loading="lazy" frameborder="0"
        title="<?= htmlspecialchars($label, ENT_QUOTES) ?>"
        aria-label="<?= htmlspecialchars($label, ENT_QUOTES) ?>"
        referrerpolicy="no-referrer-when-downgrade"
        class="rounded shadow-sm w-100"></iframe>
