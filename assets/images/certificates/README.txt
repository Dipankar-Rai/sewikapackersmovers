Sewika certificate scans go here.

The certificate pages read their list from the `credentials` array in
application/third_party/MX/Controller.php. To show a scan on a card, drop the
image in this folder and set that entry's 'file' key to the filename, e.g.

    'file' => 'udyam.png',

Leave 'file' empty and the card shows an icon and the registration number
instead of an image.

The twelve scans that used to live in assets/images/gallery/ were removed:
they were the registration certificates of the site's previous operator and
carried that company's UDYAM number, address, phone and email.
